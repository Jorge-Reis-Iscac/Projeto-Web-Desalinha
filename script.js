// As páginas e a apresentação continuam em HTML, CSS e JavaScript.
// O PHP consulta SQLite e devolve produtos e categorias em JSON.
async function inicializarCatalogo() {
  const resposta = await fetch('api/catalogo.php', {cache:'no-store'});
  if (!resposta.ok) throw new Error('Não foi possível consultar a base de dados.');
  const {produtos: products, categorias: categories} = await resposta.json();
  const categoryGrid = document.querySelector('#categories');
  const icons = {acessorios:'👜',bebe:'🧸',bonecos:'🧶',brincos:'💎',decoracao:'🏡',natal:'🎄',plantas:'🪴',porta_chaves:'🔑',roupa:'👗',sapatos:'👟'};
  if (categoryGrid) {
    for (const c of categories) {
      const btn = document.createElement('button');
      btn.className = 'category-card';
      btn.type = 'button';
      btn.dataset.category = c.slug;
      const art = document.createElement('span');
      art.className = 'category-art';
      art.setAttribute('aria-hidden', 'true');
      art.textContent = icons[c.slug] || '🧶';
      const nome = document.createElement('span');
      nome.textContent = c.nome;
      btn.append(art, nome);
      categoryGrid.append(btn);
    }
  }
  const halfIds = products.filter(p => ['metade', 'ambas'].includes(p.promocao)).map(p => p.id);
  const threeIds = products.filter(p => ['3por2', 'ambas'].includes(p.promocao)).map(p => p.id);
  const escapeHtml = value => String(value).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const imagePath = path => path.split('/').map(encodeURIComponent).join('/');
  const readStorage = (key, fallback) => {
    try { return JSON.parse(sessionStorage.getItem(key) || fallback); } catch { return JSON.parse(fallback); }
  };
  const validIds = new Set(products.map(p => p.id));
  const promoPage = document.body.classList.contains('promo-page');
  const unitPrice = p => halfIds.includes(p.id) ? Math.round(p.price * 50) / 100 : p.price;
  const euros = amount => new Intl.NumberFormat('pt-PT', {style:'currency', currency:'EUR'}).format(amount);
  const cart = new Map(readStorage("desalinha-cart-bd", "[]").filter(([id,qty]) => validIds.has(id) && Number.isInteger(qty) && qty > 0 && qty <= 999));
  const favorites = new Set(readStorage("desalinha-favorites-bd", "[]").filter(id => validIds.has(id)));
  let activeCategory = '';
  let favoritesOnly = false;
  let showAll = false;
  const grid = document.querySelector('#product-grid');
  const threeGrid = document.querySelector('#three-grid');
  const heading = document.querySelector('#product-heading');
  const onCatalogPage = document.body.classList.contains('catalog-page');
  const search = document.querySelector('#search');
  const drawer = document.querySelector('#cart-drawer');
  const overlay = document.querySelector('#overlay');

  function matchesCategory(p, category) {
    if (!category) return true;
    return p.category === category;
  }

  function renderProducts() {
    sessionStorage.setItem("desalinha-favorites-bd", JSON.stringify([...favorites]));
    
    const term = search.value.trim().toLocaleLowerCase('pt-PT');
    
    const filtered = products.filter(p => matchesCategory(p, activeCategory) && (!favoritesOnly || favorites.has(p.id)) && `${p.name} ${p.description}`.toLocaleLowerCase('pt-PT').includes(term));
    
    const featuredOnly = !showAll && !favoritesOnly && !term && !activeCategory;
    let visibleProducts = filtered.filter(p => !(promoPage || featuredOnly) || halfIds.includes(p.id));

if (featuredOnly && !promoPage) {
    visibleProducts = visibleProducts.slice(0, 8);
}

    if (heading) {
      heading.textContent = favoritesOnly ? 'Favoritos' : term ? 'Resultados da pesquisa' : activeCategory ? (categories.find(c => c.slug === activeCategory)?.nome || 'Produtos') : showAll ? 'Todos os produtos' : 'Produtos em destaque';
    }
    const renderCards = items => items.map(p => `
      <article class="product-card">
        <div class="product-image">
          <img loading="lazy" src="${escapeHtml(imagePath(p.image))}" alt="${escapeHtml(p.name)}">
          <button class="favorite ${favorites.has(p.id) ? 'active' : ''}" data-favorite="${p.id}" aria-label="${favorites.has(p.id) ? 'Remover dos' : 'Adicionar aos'} favoritos" aria-pressed="${favorites.has(p.id)}">${favorites.has(p.id) ? '♥' : '♡'}</button>
        </div>
        <div class="product-info">
          <h3 class="product-name">${escapeHtml(p.name)}</h3>
          <p class="product-detail">${escapeHtml(p.description)}</p>${halfIds.includes(p.id) ? '<p class="promo-label">−50%</p>' : ''}${threeIds.includes(p.id) ? '<p class="promo-label">Leva 3, paga 2</p>' : ''}
          <div class="product-bottom"><span class="price">${halfIds.includes(p.id) ? `<del>${euros(p.price)}</del> ${euros(unitPrice(p))}` : euros(p.price)}</span><button class="add-button" data-add="${p.id}">+ Adicionar</button></div>
        </div>
      </article>`).join('');
    grid.innerHTML = renderCards(visibleProducts);
    document.querySelector('#empty-message').hidden = visibleProducts.length > 0;
    if (promoPage && threeGrid) {
      const threeProducts = filtered.filter(p => threeIds.includes(p.id));
      threeGrid.innerHTML = renderCards(threeProducts);
      document.querySelector('#three-empty-message').hidden = threeProducts.length > 0;
    }
    document.querySelectorAll('[data-category]').forEach(el => el.classList.toggle('active', el.dataset.category === activeCategory));
    document.querySelector('#favorites-count').textContent = favorites.size;
  }

  function renderCart() {
    const entries = [...cart.entries()];
    sessionStorage.setItem("desalinha-cart-bd", JSON.stringify(entries));
    const count = entries.reduce((sum, [,qty]) => sum + qty, 0);
    document.querySelector('#cart-count').textContent = count;
    document.querySelector('#cart-items').innerHTML = entries.length ? entries.map(([id,qty]) => {
      const p = products.find(p => p.id === id);
      return `<div class="cart-item"><img class="cart-item-thumb" src="${escapeHtml(imagePath(p.image))}" alt="${escapeHtml(p.name)}"><div><strong>${escapeHtml(p.name)}</strong><small>${qty} × ${euros(unitPrice(p))}</small></div><button class="remove-item" data-remove="${id}" aria-label="Remover uma unidade de ${escapeHtml(p.name)}">−</button></div>`;
    }).join('') : '<p class="cart-empty">O teu carrinho ainda está vazio ♡</p>';
    // Uma unidade de menor preço é oferecida por cada três elegíveis.
    const eligiblePrices = entries.flatMap(([id,qty]) => threeIds.includes(id) ? Array(qty).fill(unitPrice(products.find(p=>p.id===id))) : []).sort((a,b)=>a-b);
    const discount = eligiblePrices.slice(0, Math.floor(eligiblePrices.length/3)).reduce((sum, price)=>sum+price, 0);
    const total = entries.reduce((sum,[id,qty]) => sum + unitPrice(products.find(p=>p.id===id)) * qty,0) - discount;
    if(discount) document.querySelector("#cart-items").insertAdjacentHTML("beforeend", `<p>Desconto Leva 3, paga 2: −${euros(discount)}</p>`);
    document.querySelector('#cart-total').textContent = euros(total);
    const lines = entries.map(([id,qty]) => {const p=products.find(p=>p.id===id);return `${qty} x ${p.name} — ${euros(unitPrice(p)*qty)}`;});
    const subject = encodeURIComponent('Pedido de peças de croché - Desalinha');
    const body = encodeURIComponent(`Olá! Quero encomendar:\n\n${lines.join('\n') || '(Ainda sem produtos)'}\n\nDesconto Leva 3, paga 2: ${euros(discount)}\nTotal: ${euros(total)}\n\nNome:\nMorada:\nObservações:`);
    document.querySelector('#checkout-link').href = `mailto:lilianac95@hotmail.com?subject=${subject}&body=${body}`;
    document.querySelector('#checkout-link').style.pointerEvents = entries.length ? 'auto' : 'none';
    document.querySelector('#checkout-link').style.opacity = entries.length ? '1' : '.45';
  }

  function openCart(){drawer.classList.add('open');drawer.setAttribute('aria-hidden','false');overlay.hidden=false;document.querySelector('#close-cart').focus();}
  function closeCart(){drawer.classList.remove('open');drawer.setAttribute('aria-hidden','true');overlay.hidden=true;document.querySelector('#cart-button').focus();}

  document.addEventListener('click', event => {
    const add = event.target.closest('[data-add]');
    const fav = event.target.closest('[data-favorite]');
    const remove = event.target.closest('[data-remove]');
    const category = event.target.closest('[data-category]');
    if(add){const id=Number(add.dataset.add);if(!validIds.has(id))return;cart.set(id,Math.min(999,(cart.get(id)||0)+1));renderCart();openCart();}
    if(fav){const id=Number(fav.dataset.favorite);favorites.has(id)?favorites.delete(id):favorites.add(id);renderProducts();}
    if(remove){const id=Number(remove.dataset.remove);const qty=cart.get(id);qty<=1?cart.delete(id):cart.set(id,qty-1);renderCart();}
    if(category){
      if (!onCatalogPage) { window.location.href = `produtos.html?categoria=${encodeURIComponent(category.dataset.category)}`; return; }
      activeCategory=category.dataset.category;favoritesOnly=false;showAll=false;search.value='';renderProducts();document.querySelector('#produtos').scrollIntoView({behavior:'smooth'});
    }
  });

  search.addEventListener('input',()=>{activeCategory='';favoritesOnly=false;showAll=false;renderProducts();});
  document.querySelector('#show-all')?.addEventListener('click',()=>{activeCategory='';favoritesOnly=false;showAll=true;search.value='';renderProducts();});
  document.querySelector('#favorites-button').addEventListener('click',()=>{favoritesOnly=!favoritesOnly;activeCategory='';showAll=false;search.value='';renderProducts();document.querySelector('#produtos').scrollIntoView({behavior:'smooth'});});
  document.querySelector('#cart-button').addEventListener('click',openCart);
  document.querySelector('#close-cart').addEventListener('click',closeCart);
  overlay.addEventListener('click',closeCart);
  document.addEventListener('keydown', e=>{if(e.key==='Escape'&&drawer.classList.contains('open'))closeCart();});
  const requestedCategory = new URLSearchParams(location.search).get('categoria');
  if (onCatalogPage && categories.some(c => c.slug === requestedCategory)) activeCategory=requestedCategory;
  document.querySelector('#year').textContent=new Date().getFullYear();
  renderProducts();
  renderCart();
}
inicializarCatalogo().catch(erro => {
  console.error(erro);
  const mensagem = document.querySelector('#empty-message');
  if (mensagem) {
    mensagem.hidden = false;
    mensagem.textContent = 'Não foi possível carregar os produtos. Confirma que o servidor PHP está a funcionar.';
  }
});
