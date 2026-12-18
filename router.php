<?php
// Usar com: php -S localhost:8000 router.php
// O servidor interno do PHP não lê os ficheiros .htaccess.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$path = str_replace('\\', '/', $path);
$parts = explode('/', strtolower($path));
if (in_array('bd', $parts, true) || in_array('inc', $parts, true)
    || in_array('..', $parts, true) || preg_match('/\.(sqlite|sqlite3|db)([-.]|$)/i', $path)
    || preg_match('~(?:^|/)\.~', $path)) {
    http_response_code(403);
    exit('Acesso reservado.');
}
return false;
