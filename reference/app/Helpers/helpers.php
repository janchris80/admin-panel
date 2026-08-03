<?php

use App\Helpers\Helper;
use Core\Request;

function abort($statusCode, $message = ''): void
{
    Helper::abort($statusCode, $message);
}

function redirect(string $url, int $statusCode = 302, string $message = null): void
{
    Helper::redirect($url, $statusCode, $message);
}

function request(): Request
{
    static $request = null;

    if ($request === null) {
        $request = new Request();
    }

    return $request;
}

function view(string $path, array $data = [], $layout = 'layouts/base'): string
{
    return Helper::view($path, $data, $layout);
}

function response(): \Core\Response
{
    return (new App\Helpers\Helper)->response();
}