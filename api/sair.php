<?php
require __DIR__ . '/../inc/api.php';
require __DIR__ . '/../inc/sessao.php';
apenasPost();
$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(session_name(), '', time() - 42000, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
session_destroy();
responder(['ok'=>true]);
