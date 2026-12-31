<?php

/**
 * Give the static files that the web server can't reach, before Laravel starts.
 *
 * Only public/index.php loads this file. The web root is the public folder there, like on
 * Laravel Cloud, so the files of the modules and the addresses that start with public/ are
 * out of its reach. Anything else, also a file that doesn't exist, goes on to Laravel.
 */
(function () {
    $path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH));

    if (! in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD']) || str_contains($path, "\0")) {
        return;
    }

    if (! preg_match('#^/(public|modules/[A-Za-z0-9]+/Resources/assets)/(.+)$#', $path, $matches)) {
        return;
    }

    $types = [
        'css'   => 'text/css',
        'js'    => 'text/javascript',
        'json'  => 'application/json',
        'svg'   => 'image/svg+xml',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'gif'   => 'image/gif',
        'webp'  => 'image/webp',
        'ico'   => 'image/x-icon',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
        'otf'   => 'font/otf',
        'eot'   => 'application/vnd.ms-fontobject',
        'xls'   => 'application/vnd.ms-excel',
        'xlsx'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    ];

    $type = $types[strtolower(pathinfo($path, PATHINFO_EXTENSION))] ?? null;
    $folder = realpath(__DIR__ . '/../' . $matches[1]);
    $file = realpath(__DIR__ . '/../' . $matches[1] . '/' . $matches[2]);

    // The real path has to be in the folder, so ../ can't reach another file
    if (! $type || ! $folder || ! $file || ! is_file($file) || ! str_starts_with($file, $folder . DIRECTORY_SEPARATOR)) {
        return;
    }

    $etag = '"' . dechex(filemtime($file)) . '-' . dechex(filesize($file)) . '"';

    header('Cache-Control: public, max-age=86400');
    header('ETag: ' . $etag);

    // The browser already has the file
    if (str_contains($_SERVER['HTTP_IF_NONE_MATCH'] ?? '', $etag)) {
        http_response_code(304);

        exit;
    }

    header('Content-Type: ' . $type);
    header('Content-Length: ' . filesize($file));

    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        readfile($file);
    }

    exit;
})();
