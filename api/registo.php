<?php
require __DIR__ . '/../inc/api.php';
require __DIR__ . '/../inc/bootstrap.php';
apenasPost();
if ($utilizador) responder(['ok'=>false,'erro'=>'Já tens uma sessão iniciada.'], 409);

$nome = trim(campo('nome'));
$email = strtolower(trim(campo('email')));
$telefone = trim(campo('telefone'));
$passe = campo('palavra_passe');
$confirmacao = campo('confirmar');
$novidades = campo('aceita_novidades') === '1' ? 1 : 0;
if ($nome === '' || strlen($nome) > 200) responder(['ok'=>false,'erro'=>'Indica um nome válido.'], 422);
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) responder(['ok'=>false,'erro'=>'Indica um e-mail válido.'], 422);
if (strlen($telefone) > 40) responder(['ok'=>false,'erro'=>'Indica um telefone válido.'], 422);
if (strlen($passe) < 8 || strlen($passe) > 72) responder(['ok'=>false,'erro'=>'Escolhe uma palavra-passe de 8 a 72 bytes.'], 422);
if ($passe !== $confirmacao) responder(['ok'=>false,'erro'=>'As palavras-passe não coincidem.'], 422);

try {
    // O perfil vem do servidor (cliente), nunca dos dados do formulário.
    $stmt = $bd->prepare('INSERT INTO utilizadores (nome, email, palavra_passe, perfil, telefone, aceita_novidades) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$nome, $email, password_hash($passe, PASSWORD_DEFAULT), 'cliente', $telefone, $novidades]);
    responder(['ok'=>true,'mensagem'=>'Conta criada com sucesso. Já podes iniciar sessão.'], 201);
} catch (PDOException $ex) {
    if ($ex->getCode() === '23000') responder(['ok'=>false,'erro'=>'Já existe uma conta com este nome ou e-mail.'], 409);
    error_log($ex->getMessage());
    responder(['ok'=>false,'erro'=>'Não foi possível criar a conta. Tenta novamente mais tarde.'], 500);
}
