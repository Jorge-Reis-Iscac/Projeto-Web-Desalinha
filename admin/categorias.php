<?php
require __DIR__ . '/inc/so-admin.php';
$titulo = 'Categorias';
$erro = '';
$id = (int)($_GET['id'] ?? 0);
$nome = '';
$slug = '';
if ($id) {
    $stmt = $bd->prepare('SELECT nome, slug FROM categorias WHERE id = ?');
    $stmt->execute([$id]);
    $c = $stmt->fetch();
    if (!$c) { http_response_code(404); exit('Categoria não encontrada.'); }
    $nome = $c['nome']; $slug = $c['slug'];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    $acao = $_POST['acao'] ?? '';
    try {
        if ($acao === 'apagar') {
            $stmt = $bd->prepare('DELETE FROM categorias WHERE id = ?');
            $stmt->execute([(int)($_POST['id'] ?? 0)]);
            redirecionar('categorias.php');
        } elseif ($acao === 'guardar') {
            $nome = trim((string)($_POST['nome'] ?? ''));
            $slug = trim((string)($_POST['slug'] ?? ''));
            if ($nome === '' || strlen($nome) > 100 || !preg_match('/^[a-z0-9_-]{1,60}$/D', $slug)) {
                $erro = 'Indica um nome e um identificador válido (letras minúsculas, números, hífen ou underscore).';
            } else {
                if ($id) {
                    $stmt = $bd->prepare('UPDATE categorias SET nome = ?, slug = ? WHERE id = ?');
                    $stmt->execute([$nome, $slug, $id]);
                } else {
                    $stmt = $bd->prepare('INSERT INTO categorias (nome, slug) VALUES (?, ?)');
                    $stmt->execute([$nome, $slug]);
                }
                redirecionar('categorias.php');
            }
        }
    } catch (PDOException $ex) {
        $erro = $acao === 'apagar' ? 'Não é possível apagar uma categoria que ainda tem produtos.' : 'Não foi possível guardar. O identificador tem de ser único.';
    }
}
$lista = $bd->query('SELECT c.id, c.nome, c.slug, COUNT(p.id) AS total FROM categorias c LEFT JOIN produtos p ON p.categoria_id=c.id GROUP BY c.id ORDER BY c.nome')->fetchAll();
require __DIR__ . '/inc/cabecalho.php';
?>
<p class="mt-2">As categorias apresentadas na loja e na personalização são carregadas diretamente desta tabela.</p>
<?php if ($erro): ?><p role="alert" class="admin-error"><?= e($erro) ?></p><?php endif; ?>
<form method="post" class="admin-form admin-card">
<h2 class="font-titulo text-xl font-bold"><?= $id ? 'Editar categoria' : 'Nova categoria' ?></h2>
<input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="acao" value="guardar">
<label for="nome">Nome</label><input id="nome" name="nome" value="<?= e($nome) ?>" maxlength="100" required>
<label for="slug">Identificador (slug)</label><input id="slug" name="slug" value="<?= e($slug) ?>" pattern="[a-z0-9_-]{1,60}" maxlength="60" required>
<div class="admin-actions"><button type="submit">Guardar categoria</button><?php if ($id): ?><a href="categorias.php" class="admin-action">Cancelar</a><?php endif; ?></div>
</form>
<div class="admin-table"><table><thead><tr><th>Nome</th><th>Identificador</th><th>Produtos</th><th>Ações</th></tr></thead><tbody>
<?php foreach ($lista as $c): ?><tr><td><?= e($c['nome']) ?></td><td><?= e($c['slug']) ?></td><td><?= (int)$c['total'] ?></td><td><div class="flex gap-3"><a class="admin-action" href="categorias.php?id=<?= (int)$c['id'] ?>">Editar</a><?php if (!(int)$c['total']): ?><form method="post" action="categorias.php" onsubmit="return confirm('Apagar esta categoria?')"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="acao" value="apagar"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="admin-delete" type="submit">Apagar</button></form><?php endif; ?></div></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/inc/rodape.php'; ?>
