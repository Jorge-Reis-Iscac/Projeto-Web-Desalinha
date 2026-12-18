// Mantém o formulário HTML e os estilos existentes; envia agora para PHP.
document.querySelector('#registration').addEventListener('submit', async e => {
  e.preventDefault();
  const form = e.currentTarget;
  const status = document.getElementById('registration-status');
  const botao = form.querySelector('button[type="submit"]');
  botao.disabled = true;
  status.textContent = 'A criar a tua conta...';
  try {
    const sessao = await window.desalinhaConta;
    if (!sessao?.csrf) throw new Error('Não foi possível ligar ao servidor PHP. Confirma que está a funcionar.');
    const dados = new FormData(form);
    dados.set('csrf', sessao.csrf);
    const resposta = await fetch('api/registo.php', {method:'POST', body:dados, credentials:'same-origin'});
    const resultado = await resposta.json();
    if (!resposta.ok || !resultado.ok) throw new Error(resultado.erro || 'Não foi possível registar.');
    form.reset();
    location.href = 'entrar.html?registado=1';
  } catch (erro) {
    status.textContent = erro.message;
  } finally {
    botao.disabled = false;
  }
});
