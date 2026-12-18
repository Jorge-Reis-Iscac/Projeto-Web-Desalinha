<aside class="admin-sidebar bg-escuro text-white">
  <div class="border-b border-escuro-realce pb-4">
    <img src="../imagens/logo-desalinha.jpg" alt="" width="58" height="58" class="rounded mb-2">
    <span class="block font-titulo text-2xl font-bold">Desalinha</span>
    <span class="text-xs uppercase tracking-widest text-slate-400">Administração</span>
  </div>
  <nav aria-label="Administração" class="flex flex-col gap-1">
    <?php foreach (['index.php'=>'Painel','produtos.php'=>'Produtos','categorias.php'=>'Categorias','utilizadores.php'=>'Utilizadores','palavra-passe.php'=>'Alterar palavra-passe'] as $link=>$nome): ?>
    <a href="<?= e($link) ?>" <?= basename($_SERVER['SCRIPT_NAME']) === $link ? 'aria-current="page"' : '' ?>><?= e($nome) ?></a>
    <?php endforeach; ?>
    <a href="../index.html">Ver website ↗</a>
  </nav>
  <div class="mt-auto">
    <p class="text-sm px-3 py-2"><?= e($utilizador['nome']) ?><br><span class="text-xs text-slate-400">Administrador</span></p>
    <form action="sair.php" method="post"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><button type="submit">Terminar sessão</button></form>
  </div>
</aside>
