<?php
// 1. Force error reporting to catch any internal issues
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Custom error handler to catch fatal errors before HTTP 500 triggers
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

// 2. Set up the base directory path
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
$base = realpath(__DIR__ . '/web');

if ($base === false || !is_dir($base)) {
    http_response_code(500);
    exit('Server configuration error.');
}

// 3. Clean the requested URI
$cleanUri = trim($uri, '/');

// Route the default landing page
if ($cleanUri === '' || $cleanUri === 'index.php') {
    chdir($base);
    require $base . '/index.php';
    exit;
}

// Route directly to the auth directory if requested
if ($cleanUri === 'auth') {
    chdir($base . '/auth');
    require $base . '/auth/index.php';
    exit;
}

// 4. Resolve requested files and static assets safely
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
            // Change working directory to the exact folder of the target PHP file
            chdir(dirname($realTarget));
            require $realTarget;
            exit;
        }
    }
}

// 5. Handle 404 Not Found
http_response_code(404);
exit('404 Not Found: ' . htmlspecialchars($cleanUri));
