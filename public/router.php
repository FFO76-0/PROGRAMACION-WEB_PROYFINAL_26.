<?php

$documentRoot = realpath(__DIR__);
$requestPath = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$requestedFile = realpath($documentRoot . DIRECTORY_SEPARATOR . ltrim($requestPath, '/\\'));
$documentRootPrefix = $documentRoot . DIRECTORY_SEPARATOR;

if (
    $requestedFile !== false
    && is_file($requestedFile)
    && strncasecmp($requestedFile, $documentRootPrefix, strlen($documentRootPrefix)) === 0
) {
    return false;
}

$_SERVER['PATH_INFO'] = $requestPath;
require __DIR__ . '/index.php';
