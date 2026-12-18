<?php
require __DIR__ . '/inc/sessao.php';
if (!$utilizador) redirecionar('../entrar.html');
redirecionar('index.php');
