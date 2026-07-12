<?php

function appBasePath(): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '';
    $normalized = str_replace('\\', '/', $scriptName);

    if ($normalized === '') {
        return '';
    }

    $basePath = $normalized;
    $basePath = preg_replace('#/(?:views|assets|config|controllers)(?:/.*)?$#', '', $basePath);

    if ($basePath === $normalized) {
        $basePath = dirname($normalized);
        $basePath = preg_replace('#/(?:views|assets|config|controllers)(?:/.*)?$#', '', $basePath);
    }

    $basePath = rtrim($basePath, '/');

    return $basePath === '/' ? '' : $basePath;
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
