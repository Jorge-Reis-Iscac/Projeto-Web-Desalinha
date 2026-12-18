// As páginas continuam a ser HTML. Este pequeno módulo consulta o PHP
// para saber se existe sessão; a permissão real é sempre verificada no servidor.
window.desalinhaConta = (async function () {
  try {
    const resposta = await fetch('api/sessao.php', {cache:'no-store', credentials:'same-origin'});
    if (!resposta.ok) throw new Error('Sessão indisponível');
    const sessao = await resposta.json();
    if (!sessao.utilizador) return sessao;
    const nav = document.querySelector('.main-nav');
    if (!nav) return sessao;
    nav.querySelector('a[href="registo.html"]')?.remove();
    nav.querySelector('a[href="entrar.html"]')?.remove();
    const nome = document.createElement('span');
    nome.textContent = 'Olá, ' + sessao.utilizador.nome.split(' ')[0] + '!';
    if (sessao.utilizador.admin) {
      const admin = document.createElement('a');
      admin.href = 'admin/index.php';
      admin.textContent = 'Administração';
      nav.append(admin);
    }
    nav.append(nome);
    const sair = document.createElement('button');
    sair.className = 'text-button';
    sair.type = 'button';
    sair.textContent = 'Sair';
    sair.addEventListener('click', async () => {
      sair.disabled = true;
      try {
        const dados = new FormData();
        dados.set('csrf', sessao.csrf);
        const r = await fetch('api/sair.php', {method:'POST', body:dados, credentials:'same-origin'});
        if (!r.ok || !(await r.json()).ok) throw new Error();
        location.href = 'index.html';
      } catch {
        alert('Não foi possível terminar sessão. Tenta novamente.');
        sair.disabled = false;
      }
    });
    nav.append(sair);
    return sessao;
  } catch (erro) {
    console.error('Não foi possível consultar a sessão.', erro);
    return null;
  }
})();
