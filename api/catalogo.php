<?php
require __DIR__ . '/../inc/api.php';
require __DIR__ . '/../bd/ligacao.php';
$categorias = $bd->query('SELECT id, nome, slug FROM categorias ORDER BY nome COLLATE NOCASE')->fetchAll();
if (($_GET['apenas'] ?? '') === 'categorias') {
    responder(['categorias' => $categorias]);
}
$produtos = $bd->query('SELECT p.id, p.nome AS name, p.descricao AS description,
    p.preco AS price, c.slug AS category, p.imagem AS image, p.promocao
    FROM produtos p JOIN categorias c ON c.id = p.categoria_id ORDER BY p.id')->fetchAll();
foreach ($produtos as &$p) {
    $p['id'] = (int)$p['id'];
    $p['price'] = (float)$p['price'];
}
unset($p);
responder(['produtos' => $produtos, 'categorias' => $categorias]);
