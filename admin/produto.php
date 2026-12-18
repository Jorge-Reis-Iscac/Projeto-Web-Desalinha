<?php
require __DIR__ . '/inc/so-admin.php';
$id = (int)($_GET['id'] ?? 0);
$titulo = $id ? 'Editar produto' : 'Novo produto';
$erro = '';
$produto = ['nome'=>'','descricao'=>'','preco'=>'','categoria_id'=>'','imagem'=>'','promocao'=>''];
if ($id) {
    $stmt = $bd->prepare('SELECT * FROM produtos WHERE id = ?');
    $stmt->execute([$id]);
    $produto = $stmt->fetch();
    if (!$produto) { http_response_code(404); exit('Produto não encontrado.'); }
}
$categorias = $bd->query('SELECT id, nome FROM categorias ORDER BY nome')->fetchAll();
// Só ficheiros de imagem existentes na pasta imagens podem ser selecionados.
$raiz = realpath(__DIR__ . '/..');
$imagens = [];
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($raiz . '/imagens', FilesystemIterator::SKIP_DOTS));
foreach ($iterator as $f) {
    if ($f->isFile() && in_array(strtolower($f->getExtension()), ['jpg','jpeg','png','webp'], true)) {
        $caminho = str_replace('\\', '/', substr($f->getPathname(), strlen($raiz) + 1));
        if ($caminho !== 'imagens/logo-desalinha.jpg') $imagens[] = $caminho;
    }
}
sort($imagens, SORT_NATURAL | SORT_FLAG_CASE);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    $produto = [
        'nome'=>trim((string)($_POST['nome'] ?? '')),
        'descricao'=>trim((string)($_POST['descricao'] ?? '')),
        'preco'=>str_replace(',', '.', trim((string)($_POST['preco'] ?? ''))),
        'categoria_id'=>(int)($_POST['categoria_id'] ?? 0),
        'imagem'=>(string)($_POST['imagem'] ?? ''),
        'promocao'=>(string)($_POST['promocao'] ?? ''),
    ];
    $ids = array_map('intval', array_column($categorias, 'id'));
    if ($produto['nome'] === '' || $produto['descricao'] === '' || strlen($produto['nome']) > 250 || strlen($produto['descricao']) > 2000) {
        $erro = 'Preenche um nome e uma descrição válidos.';
    } elseif (!is_numeric($produto['preco']) || !is_finite((float)$produto['preco']) || (float)$produto['preco'] < 0 || (float)$produto['preco'] > 99999) {
        $erro = 'Indica um preço válido.';
    } elseif (!in_array($produto['categoria_id'], $ids, true) || !in_array($produto['imagem'], $imagens, true) || !in_array($produto['promocao'], ['', 'metade', '3por2', 'ambas'], true)) {
        $erro = 'Seleciona uma categoria, uma imagem e uma promoção válidas.';
    } else {
        $dados = [$produto['nome'], $produto['descricao'], round((float)$produto['preco'], 2), $produto['categoria_id'], $produto['imagem'], $produto['promocao']];
        if ($id) {
            $stmt = $bd->prepare('UPDATE produtos SET nome=?, descricao=?, preco=?, categoria_id=?, imagem=?, promocao=? WHERE id=?');
            $dados[] = $id;
        } else {
            // Evita reutilizar referências antigas do carrinho quando há eliminações.
            $stmt = $bd->prepare('INSERT INTO produtos (id, nome, descricao, preco, categoria_id, imagem, promocao) SELECT MAX(COALESCE((SELECT MAX(id) FROM produtos), 0), ultimo_id) + 1, ?, ?, ?, ?, ?, ? FROM sequencia_produtos WHERE id = 1');
        }
        try {
            $stmt->execute($dados);
            redirecionar('produtos.php');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $erro = 'Não foi possível guardar o produto.';
        }
    }
}
require __DIR__ . '/inc/cabecalho.php';
?>
<p class="mt-2"><a class="admin-action" href="produtos.php">← Voltar aos produtos</a></p>
<?php if ($erro): ?><p role="alert" class="admin-error"><?= e($erro) ?></p><?php endif; ?>
<form method="post" class="admin-form admin-card">
<input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
<label for="nome">Nome</label><input id="nome" name="nome" value="<?= e($produto['nome']) ?>" maxlength="250" required>
<label for="descricao">Descrição</label><textarea id="descricao" name="descricao" rows="4" maxlength="2000" required><?= e($produto['descricao']) ?></textarea>
<label for="preco">Preço (€)</label><input id="preco" name="preco" type="number" min="0" max="99999" step="0.01" value="<?= e($produto['preco']) ?>" required>
<label for="categoria_id">Categoria</label><select id="categoria_id" name="categoria_id" required><option value="">Selecionar</option><?php foreach ($categorias as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$produto['categoria_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option><?php endforeach; ?></select>
<label for="imagem">Imagem (pasta imagens)</label><select id="imagem" name="imagem" required><option value="">Selecionar</option><?php foreach ($imagens as $img): ?><option value="<?= e($img) ?>" <?= $produto['imagem'] === $img ? 'selected' : '' ?>><?= e($img) ?></option><?php endforeach; ?></select>
<label for="promocao">Promoção</label><select id="promocao" name="promocao"><?php foreach ([''=>'Sem promoção','metade'=>'50% de desconto','3por2'=>'Leva 3, paga 2','ambas'=>'50% + Leva 3, paga 2'] as $v=>$nome): ?><option value="<?= e($v) ?>" <?= $produto['promocao'] === $v ? 'selected' : '' ?>><?= e($nome) ?></option><?php endforeach; ?></select>
<div class="admin-actions"><button type="submit">Guardar produto</button><a class="admin-action" href="produtos.php">Cancelar</a></div>
</form>
<?php require __DIR__ . '/inc/rodape.php'; ?>
