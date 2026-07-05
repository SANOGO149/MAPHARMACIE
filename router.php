<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Redirect /backoffice to /backoffice/ for proper relative paths
if ($uri === '/backoffice') {
    header("Location: /backoffice/");
    exit;
}

// Block direct access to sensitive directories and configuration files
if (
    preg_match('#^/(config|database|mobile|node_modules|\.git|\.expo)#i', $uri) ||
    preg_match('#\.(sql|env|ini|log|json|sh|bat)$#i', $uri)
) {
    if (!preg_match('#manifest\.json$#i', $uri)) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        echo "403 Forbidden - Direct access to this resource is denied.";
        exit;
    }
}

$file = __DIR__ . $uri;

// Resolve directory requests to index.html or index.php
if (is_dir($file)) {
    if (file_exists($file . '/index.html')) {
        $file = $file . '/index.html';
    } elseif (file_exists($file . '/index.php')) {
        $file = $file . '/index.php';
    }
}

if (file_exists($file) && !is_dir($file)) {
    // Basic path traversal / public root validation
    $realPath = realpath($file);
    $allowedPaths = [
        realpath(__DIR__ . '/public'),
        realpath(__DIR__ . '/backoffice'),
        realpath(__DIR__ . '/api'),
        realpath(__DIR__ . '/uploads'),
    ];

    $allowed = false;
    foreach ($allowedPaths as $allowedPath) {
        if ($allowedPath && str_starts_with($realPath, $allowedPath)) {
            $allowed = true;
            break;
        }
    }

    if ($realPath === realpath(__DIR__ . '/index.php') || $realPath === realpath(__DIR__ . '/index.html')) {
        $allowed = true;
    }

    if (!$allowed) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        echo "403 Forbidden - Direct access is restricted.";
        exit;
    }

    // Let the built-in server handle execution/serving
    return false;
}

// Fallback: If uri is /, serve the patient front page
if ($uri === '/' || $uri === '/index.html') {
    header('Content-Type: text/html; charset=utf-8');
    readfile(__DIR__ . '/public/index.html');
    exit;
}

// Fallback for backoffice root with trailing slash
if ($uri === '/backoffice/') {
    header('Content-Type: text/html; charset=utf-8');
    readfile(__DIR__ . '/backoffice/index.html');
    exit;
}

http_response_code(404);
header('Content-Type: text/plain; charset=utf-8');
echo "404 Not Found";
exit;
