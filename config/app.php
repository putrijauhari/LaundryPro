<?php

function appBasePath(): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $directory = str_replace('\\', '/', dirname($scriptName));
    $root = dirname(dirname(dirname($directory)));

    return rtrim($root, '/');
}

function appUrl(string $path = ''): string
{
    $basePath = appBasePath();
    $trimmedPath = ltrim($path, '/');

    if ($trimmedPath === '') {
        return $basePath === '' ? '/' : $basePath . '/';
    }

    return ($basePath === '' ? '' : $basePath) . '/' . $trimmedPath;
}
