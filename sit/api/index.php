<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
$base = realpath(__DIR__ . '/web');

if ($base === false || !is_dir($base)) {
    http_response_code(500);
    exit('Server configuration error.');
}

$cleanUri = trim($uri, '/');

// 1. Home page
if ($cleanUri === '' || $cleanUri === 'index.php') {
    chdir($base);
    require $base . '/index.php';
    exit;
}

// 2. Main auth directory
if ($cleanUri === 'auth' || $cleanUri === 'auth/') {
    chdir($base . '/auth');
    require $base . '/auth/index.php';
    exit;
}

// 3. Extract clean filename without duplicating the auth folder
$strippedAuth = preg_replace('#^auth/#', '', $cleanUri);
$filename = basename($cleanUri);

$candidates = [
    $base . '/' . $cleanUri,
    $base . '/' . $cleanUri . '.php',
    $base . '/auth/' . $strippedAuth,
    $base . '/auth/' . $strippedAuth . '.php',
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
    'json'  => 'application/json',
];

foreach ($candidates as $target) {
    $realTarget = realpath($target);

    if ($realTarget !== false && is_file($realTarget) && strpos($realTarget, $base . DIRECTORY_SEPARATOR) === 0) {
        $ext = strtolower(pathinfo($realTarget, PATHINFO_EXTENSION));

        if (isset($mimes[$ext])) {
            header('Content-Type: ' . $mimes[$ext]);
            header('Content-Length: ' . filesize($realTarget));
            readfile($realTarget);
            exit;
        }

        if ($ext === 'php') {
            chdir(dirname($realTarget));
            require $realTarget;
            exit;
        }
    }
}

http_response_code(404);
exit('404 Not Found: ' . htmlspecialchars($cleanUri));
