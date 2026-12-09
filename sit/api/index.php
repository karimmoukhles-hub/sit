<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. Set up the base directory path
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
$base = realpath(__DIR__ . '/web');

if ($base === false || !is_dir($base)) {
    http_response_code(500);
    exit('Server configuration error.');
}

chdir($base);

// 2. Clean the requested URI
$cleanUri = trim($uri, '/');

// Route the default landing page
if ($cleanUri === '' || $cleanUri === 'index.php') {
    require $base . '/index.php';
    exit;
}

// Route directly to the auth directory if requested
if ($cleanUri === 'auth') {
    require $base . '/auth/index.php';
    exit;
}

// 3. Resolve requested files and static assets safely
$filename = basename($cleanUri);
$candidates = [
    $base . '/' . $cleanUri,
    $base . '/' . $cleanUri . '.php',
    $base . '/auth/' . $cleanUri,
    $base . '/auth/' . $cleanUri . '.php',
    $base . '/auth/res/' . $filename,
    $base . '/res/' . $filename,
];

$mimes = [
    'css'   => 'text/css',
    'js'    => 'application/javascript',
    'png'   => 'image/png',
    'jpg'   => 'image/jpeg',
    'jpeg'  => 'image/jpeg',
    'gif'   => 'image/gif',
    'svg'   => 'image/svg+xml',
    'ico'   => 'image/x-icon',
    'woff'  => 'font/woff',
    'woff2' => 'font/woff2',
    'ttf'   => 'font/ttf',
];

foreach ($candidates as $target) {
    $realTarget = realpath($target);

    if ($realTarget !== false && is_file($realTarget) && str_starts_with($realTarget, $base . DIRECTORY_SEPARATOR)) {
        $ext = strtolower(pathinfo($realTarget, PATHINFO_EXTENSION));

        if (isset($mimes[$ext])) {
            header('Content-Type: ' . $mimes[$ext]);
            header('Content-Length: ' . filesize($realTarget));
            readfile($realTarget);
            exit;
        }

        if ($ext === 'php') {
            require $realTarget;
            exit;
        }
    }
}

// 4. Handle 404 Not Found
http_response_code(404);
exit('404 Not Found: ' . htmlspecialchars($cleanUri));
