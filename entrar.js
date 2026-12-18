const statusLogin = document.getElementById('login-status');
if (new URLSearchParams(location.search).get('registado') === '1') {
  statusLogin.textContent = 'Conta criada com sucesso. Já podes iniciar sessão.';
}
document.querySelector('#login').addEventListener('submit', async e => {
  e.preventDefault();
  const form = e.currentTarget;
  const botao = form.querySelector('button[type="submit"]');
  botao.disabled = true;
  statusLogin.textContent = 'A iniciar sessão...';
  try {
    const sessao = await window.desalinhaConta;
    if (!sessao?.csrf) throw new Error('Não foi possível ligar ao servidor PHP.');
    const dados = new FormData(form);
    dados.set('csrf', sessao.csrf);
    const resposta = await fetch('api/entrar.php', {method:'POST', body:dados, credentials:'same-origin'});
    const resultado = await resposta.json();
    if (!resposta.ok || !resultado.ok) throw new Error(resultado.erro || 'Não foi possível iniciar sessão.');
    location.href = resultado.destino;
  } catch (erro) {
    statusLogin.textContent = erro.message;
  } finally {
    botao.disabled = false;
  }
});
