<?php
// For PHP's built-in server: serves /login as login.php, like .htaccess does on Apache.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('#^/(home|registration|login|index|logout|bad-inj|bad-inj-show)(\.php)?$#', $path, $m) && is_file(__DIR__ . "/$m[1].php")) {
    require __DIR__ . "/$m[1].php";
    return true;
}
if ($path === '/') {
    require __DIR__ . '/home.php';
    return true;
}
// Everything else, including database files and .git, stays private.
if (in_array($path, ['/css/style.css', '/favicon.svg'], true)) {
    return false;
}
http_response_code(404);
echo 'Not found';
return true;
