<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. Catch fatal PHP errors and display them clearly
register_shutdown_function(function () {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        http_response_code(200);
        echo "<div style='font-family:sans-serif; padding:20px; background:#fee; border:1px solid #f00; color:#900;'>";
        echo "<h3>PHP Fatal Error Detected:</h3>";
        echo "<p><strong>Message:</strong> " . htmlspecialchars($error['message']) . "</p>";
        echo "<p><strong>File:</strong> " . htmlspecialchars($error['file']) . " (Line " . $error['line'] . ")</p>";
        echo "</div>";
    }
});

// 2. Parse the request URI and locate the base web directory
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
$base = realpath(__DIR__ . '/web');

if ($base === false || !is_dir($base)) {
    http_response_code(500);
    exit('Server configuration error: web directory not found.');
}

$cleanUri = trim($uri, '/');

// 3. Route the main Home page
if ($cleanUri === '' || $cleanUri === 'index.php') {
    if (is_file($base . '/index.php')) {
        chdir($base);
        require $base . '/index.php';
        exit;
    }
}

// 4. Route the main auth directory
if ($cleanUri === 'auth' || $cleanUri === 'auth/') {
    if (is_file($base . '/auth/index.php')) {
        chdir($base . '/auth');
        require $base . '/auth/index.php';
        exit;
    }
}

// 5. Extract clean paths without breaking subfolder structures
$strippedAuth = preg_replace('#^auth/#', '', $cleanUri);
$filename = basename($cleanUri);

// 6. Ordered candidate paths for pages, subdirectories, and static assets
$candidates = [
    $base . '/' . $cleanUri,
    $base . '/' . $cleanUri . '.php',
    $base . '/' . $cleanUri . '/index.php',
    $base . '/auth/' . $strippedAuth,
    $base . '/auth/' . $strippedAuth . '.php',
    $base . '/auth/' . $strippedAuth . '/index.php',
    $base . '/res/' . $cleanUri,
    $base . '/auth/res/' . $strippedAuth,
    $base . '/res/' . $filename,
    $base . '/auth/res/' . $filename,
];

// 7. Supported MIME types for static files
$mimes = [
    'css'   => 'text/css; charset=utf-8',
    'js'    => 'application/javascript; charset=utf-8',
    'png'   => 'image/png',
    'jpg'   => 'image/jpeg',
    'jpeg'  => 'image/jpeg',
    'gif'   => 'image/gif',
    'svg'   => 'image/svg+xml',
    'ico'   => 'image/x-icon',
    'webp'  => 'image/webp',
    'woff'  => 'font/woff',
    'woff2' => 'font/woff2',
    'ttf'   => 'font/ttf',
    'eot'   => 'application/vnd.ms-fontobject',
    'json'  => 'application/json; charset=utf-8',
];

// 8. Locate, validate security, and serve the requested file
foreach ($candidates as $target) {
    $realTarget = realpath($target);

    if ($realTarget !== false && is_file($realTarget) && strpos($realTarget, $base . DIRECTORY_SEPARATOR) === 0) {
        $ext = strtolower(pathinfo($realTarget, PATHINFO_EXTENSION));

        // Serve static assets (CSS, JS, images, fonts)
        if (isset($mimes[$ext])) {
            header('Content-Type: ' . $mimes[$ext]);
            header('Content-Length: ' . filesize($realTarget));
            header('Cache-Control: public, max-age=86400');
            readfile($realTarget);
            exit;
        }

        // Execute PHP files
        if ($ext === 'php') {
            chdir(dirname($realTarget));
            require $realTarget;
            exit;
        }
    }
}

// 9. Fallback 404 response if no matching file is found
http_response_code(404);
exit('404 Not Found: ' . htmlspecialchars($cleanUri));
