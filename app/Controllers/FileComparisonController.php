<?php

namespace App\Controllers;

use Core\Controller;

class FileComparisonController extends Controller
{
    public function index()
    {
        // Code to show all FileComparison records
        return $this->view('file_comparison.index');
    }

    public function create()
    {
        // Code to show create form
        return $this->view('file_comparison.create');
    }

    public function store()
    {
        // Code to store new FileComparison record
    }

    public function edit($id)
    {
        // Code to show edit form
        return $this->view('file_comparison.edit');
    }

    public function update($id)
    {
        // Code to update FileComparison record
    }

    public function destroy($id)
    {
        // Code to delete FileComparison record
    }
}
