<?php
require __DIR__ . '/../inc/api.php';
require __DIR__ . '/../inc/bootstrap.php';
responder([
    'utilizador' => $utilizador ? [
        'nome' => $utilizador['nome'],
        'admin' => eAdmin($utilizador),
    ] : null,
    'csrf' => csrf(),
]);
