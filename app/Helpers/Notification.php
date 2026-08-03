<?php

namespace AppOld\Helpers;

use CoreOld\Session;

class Notification
{
    public static function success(string $message): void
    {
        Session::set('notification', [
            'type' => 'success',
            'message' => $message
        ]);
    }

    public static function error(string $message): void
    {
        Session::set('notification', [
            'type' => 'error',
            'message' => $message
        ]);
    }

    public static function info(string $message): void
    {
        Session::set('notification', [
            'type' => 'info',
            'message' => $message
        ]);
    }

    public static function warning(string $message): void
    {
        Session::set('notification', [
            'type' => 'warning',
            'message' => $message
        ]);
    }

    public static function get(): ?array
    {
        $notification = Session::get('notification');
        if ($notification) {
            Session::forget('notification');
            return $notification;
        }
        return null;
    }

    public static function render(): string
    {
        $notification = self::get();
        if (!$notification) {
            return '';
        }

        $type = $notification['type'];
        $message = $notification['message'];

        $colors = [
            'success' => 'bg-green-50 border-green-200 text-green-700',
            'error' => 'bg-red-50 border-red-200 text-red-700',
            'info' => 'bg-blue-50 border-blue-200 text-blue-700',
            'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-700'
        ];

        $icons = [
            'success' => 'fas fa-check-circle',
            'error' => 'fas fa-exclamation-circle',
            'info' => 'fas fa-info-circle',
            'warning' => 'fas fa-exclamation-triangle'
        ];

        $colorClass = $colors[$type] ?? $colors['info'];
        $iconClass = $icons[$type] ?? $icons['info'];

        return "
        <div id='notification' class='fixed top-4 right-4 z-50 max-w-sm w-full'>
            <div class='{$colorClass} border px-4 py-3 rounded-md shadow-lg'>
                <div class='flex items-center'>
                    <i class='{$iconClass} mr-2'></i>
                    <span class='text-sm font-medium'>{$message}</span>
                    <button onclick='this.parentElement.parentElement.parentElement.remove()' class='ml-auto text-gray-400 hover:text-gray-600'>
                        <i class='fas fa-times'></i>
                    </button>
                </div>
            </div>
        </div>
        <script>
            setTimeout(function() {
                const notification = document.getElementById('notification');
                if (notification) {
                    notification.remove();
                }
            }, 5000);
        </script>";
    }
}
