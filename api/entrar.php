<?php
require __DIR__ . '/../inc/api.php';
require __DIR__ . '/../inc/bootstrap.php';
apenasPost();
if ($utilizador) responder(['ok'=>true, 'destino'=>eAdmin($utilizador) ? 'admin/index.php' : 'index.html']);

$email = strtolower(trim(campo('email')));
$passe = campo('palavra_passe');
$stmt = $bd->prepare('SELECT id, nome, email, palavra_passe, perfil FROM utilizadores WHERE email = ? COLLATE NOCASE');
$stmt->execute([$email]);
$conta = $stmt->fetch();
if (!$conta || !password_verify($passe, $conta['palavra_passe'])) {
    responder(['ok'=>false,'erro'=>'E-mail ou palavra-passe incorretos.'], 401);
}

session_regenerate_id(true);
$_SESSION['utilizador_id'] = (int)$conta['id'];
unset($_SESSION['admin_verificado'], $_SESSION['pendente']);
if (eAdmin($conta)) {
    // Segundo passo didático igual ao web-turma (não é um SMS real).
    $_SESSION['pendente'] = [
        'id' => (int)$conta['id'], 'codigo' => (string)random_int(100000, 999999),
        'expira' => time() + 300, 'tentativas' => 3,
    ];
    responder(['ok'=>true, 'destino'=>'admin/verificar.php']);
}
responder(['ok'=>true, 'destino'=>'index.html']);
