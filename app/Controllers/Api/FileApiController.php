<?php

namespace AppOld\Controllers\Api;

use AppOld\Controllers\ApiController;
use AppOld\Models\System;
use AppOld\Services\FileService;
use Exception;

class FileApiController extends ApiController
{
    private FileService $fileService;

    public function __construct()
    {
        parent::__construct();
        $this->fileService = new FileService();
    }

    /**
     * Get file listing from a system
     */
    public function getFileListing(): void
    {
        if (!$this->requirePermission('migration.access')) {
            return;
        }

        $systemId = (int)$this->getInputValue('system_id');
        $path = $this->getInputValue('path', '/');

        if (!$systemId) {
            $this->validationError(['system_id' => 'System ID is required']);
            return;
        }

        try {
            $system = System::find($systemId);
            if (!$system) {
                $this->notFound('System not found');
                return;
            }

            $files = $this->fileService->getFileListing($system, $path);
            
            $this->success([
                'files' => $files,
                'path' => $path,
                'system' => [
                    'id' => $system->id,
                    'name' => $system->name,
                    'directory_path' => $system->directory_path
                ]
            ], 'File listing retrieved successfully');

        } catch (Exception $e) {
            $this->serverError('Error retrieving file listing: ' . $e->getMessage());
        }
    }

    /**
     * Run integrity check on files
     */
    public function runIntegrityCheck(): void
    {
        if (!$this->requirePermission('migration.access')) {
            return;
        }

        $sourceSystemId = (int)$this->getInputValue('source_system_id');
        $targetSystemIds = $this->getInputValue('target_system_ids', []);
        $filePaths = $this->getInputValue('file_paths', []);

        if (!$sourceSystemId) {
            $this->validationError(['source_system_id' => 'Source system ID is required']);
            return;
        }

        if (empty($targetSystemIds)) {
            $this->validationError(['target_system_ids' => 'At least one target system is required']);
            return;
        }

        try {
            $sourceSystem = System::find($sourceSystemId);
            if (!$sourceSystem) {
                $this->notFound('Source system not found');
                return;
            }

            $targetSystems = [];
            foreach ($targetSystemIds as $targetId) {
                $system = System::find((int)$targetId);
                if ($system) {
                    $targetSystems[] = $system;
                }
            }

            if (empty($targetSystems)) {
                $this->validationError(['target_system_ids' => 'No valid target systems found']);
                return;
            }

            $results = $this->performIntegrityCheck($sourceSystem, $targetSystems, $filePaths);
            
            $this->success([
                'results' => $results,
                'summary' => [
                    'total_files' => count($results),
                    'source_system' => $sourceSystem->name,
                    'target_systems' => array_map(fn($s) => $s->name, $targetSystems)
                ]
            ], 'Integrity check completed successfully');

        } catch (Exception $e) {
            $this->serverError('Error running integrity check: ' . $e->getMessage());
        }
    }

    /**
     * Get file content for comparison
     */
    public function getFileContent(): void
    {
        if (!$this->requirePermission('migration.access')) {
            return;
        }

        $systemId = (int)$this->getInputValue('system_id');
        $filePath = $this->getInputValue('file_path');

        if (!$systemId || !$filePath) {
            $this->validationError([
                'system_id' => 'System ID is required',
                'file_path' => 'File path is required'
            ]);
            return;
        }

        try {
            $system = System::find($systemId);
            if (!$system) {
                $this->notFound('System not found');
                return;
            }

            $content = $this->fileService->getFileContent($system, $filePath);
            
            $this->success([
                'content' => $content,
                'hash' => hash('sha256', $content),
                'size' => strlen($content),
                'file_path' => $filePath,
                'system' => $system->name
            ], 'File content retrieved successfully');

        } catch (Exception $e) {
            $this->serverError('Error retrieving file content: ' . $e->getMessage());
        }
    }

    /**
     * Perform integrity check between source and target systems
     */
    private function performIntegrityCheck(System $sourceSystem, array $targetSystems, array $filePaths = []): array
    {
        $results = [];

        // If no specific files provided, get all files from source system
        if (empty($filePaths)) {
            $allFiles = $this->fileService->getFileListing($sourceSystem, '/');
            $filePaths = array_filter(
                array_column($allFiles, 'path'),
                fn($path) => $path !== '/' && !str_ends_with($path, '/')
            );
        }

        foreach ($filePaths as $filePath) {
            $result = [
                'file_path' => $filePath,
                'file_name' => basename($filePath),
                'source_system' => [
                    'id' => $sourceSystem->id,
                    'name' => $sourceSystem->name,
                    'status' => 'exists',
                    'hash' => null,
                    'modified' => null
                ],
                'target_systems' => []
            ];

            try {
                // Get source file hash and modified time
                $result['source_system']['hash'] = $this->fileService->getFileHash($sourceSystem, $filePath);
                $result['source_system']['modified'] = $this->fileService->getFileModifiedTime($sourceSystem, $filePath);
            } catch (Exception $e) {
                $result['source_system']['status'] = 'error';
                $result['source_system']['error'] = $e->getMessage();
            }

            // Check each target system
            foreach ($targetSystems as $targetSystem) {
                $targetResult = [
                    'id' => $targetSystem->id,
                    'name' => $targetSystem->name,
                    'status' => 'unknown',
                    'hash' => null,
                    'modified' => null,
                    'diff_status' => 'unknown'
                ];

                try {
                    if ($this->fileService->fileExists($targetSystem, $filePath)) {
                        $targetResult['status'] = 'exists';
                        $targetResult['hash'] = $this->fileService->getFileHash($targetSystem, $filePath);
                        $targetResult['modified'] = $this->fileService->getFileModifiedTime($targetSystem, $filePath);
                        
                        // Compare with source
                        if ($result['source_system']['hash'] && $targetResult['hash']) {
                            if ($result['source_system']['hash'] === $targetResult['hash']) {
                                $targetResult['diff_status'] = 'match';
                            } else {
                                $targetResult['diff_status'] = 'diff';
                            }
                        }
                    } else {
                        $targetResult['status'] = 'missing';
                        $targetResult['diff_status'] = 'missing';
                    }
                } catch (Exception $e) {
                    $targetResult['status'] = 'error';
                    $targetResult['diff_status'] = 'error';
                    $targetResult['error'] = $e->getMessage();
                }

                $result['target_systems'][] = $targetResult;
            }

            $results[] = $result;
        }

        return $results;
    }
}
