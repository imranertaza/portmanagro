/* ============================================================
   Portman Agro – Home Page Script
   Auto-generated from portmanagro_template/index.html
   ============================================================ */

(function () {
  'use strict';

  /* SVG Sprite – product illustrations */
  const SPRITE = '<svg width="0" height="0" style="position:absolute" aria-hidden="true">' +
    '<symbol id="jar" viewBox="0 0 100 130">' +
    '<rect x="22" y="4" width="56" height="16" rx="4" fill="#3F4142"/>' +
    '<path d="M18 24h64v14c8 6 8 20 8 34v38c0 10-6 16-16 16H26c-10 0-16-6-16-16V72c0-14 0-28 8-34z" fill="#D9822B"/>' +
    '<path d="M18 24h64v14H18z" fill="#fff" opacity=".35"/>' +
    '<rect x="22" y="62" width="56" height="42" rx="6" fill="#fff"/>' +
    '<path d="M50 70c-6 8-9 12-9 17a9 9 0 0018 0c0-5-3-9-9-17z" fill="#6CCBEF"/>' +
    '</symbol>' +
    '<symbol id="bag" viewBox="0 0 100 130">' +
    '<path d="M14 18h72l6 100c0 6-4 10-10 10H18c-6 0-10-4-10-10z" fill="#8A5A2B"/>' +
    '<path d="M14 18h72l1 14H13z" fill="#6E4520"/>' +
    '<rect x="22" y="52" width="56" height="52" rx="8" fill="#fff"/>' +
    '<path d="M50 96c-14-8-14-26 0-34 14 8 14 26 0 34z" fill="#2E9E4F"/>' +
    '</symbol>' +
    '<symbol id="pack" viewBox="0 0 100 130">' +
    '<path d="M16 10h68l4 112c0 4-3 6-6 6H18c-3 0-6-2-6-6z" fill="#2E9E4F"/>' +
    '<path d="M16 10h68v12H16z" fill="#237A3D"/>' +
    '<rect x="24" y="48" width="52" height="54" rx="8" fill="#fff"/>' +
    '<circle cx="50" cy="75" r="14" fill="#D9822B"/><circle cx="50" cy="75" r="6" fill="#FBE7C4"/>' +
    '</symbol>' +
    '<symbol id="bottle" viewBox="0 0 100 130">' +
    '<rect x="38" y="4" width="24" height="18" rx="4" fill="#3F4142"/>' +
    '<path d="M34 22h32v12c10 8 14 14 14 28v52c0 8-5 14-14 14H34c-9 0-14-6-14-14V62c0-14 4-20 14-28z" fill="#6CCBEF"/>' +
    '<rect x="28" y="64" width="44" height="42" rx="6" fill="#fff"/>' +
    '<path d="M50 72c-5 7-8 10-8 14a8 8 0 0016 0c0-4-3-7-8-14z" fill="#2E9E4F"/>' +
    '</symbol>' +
    '</svg>';

  /* Product data */
  const P = [
    { id: 1, n: 'Raw Forest Honey 500g', c: 'Honey', p: 850, o: 1050, s: 'jar', bg: '#FBE7C4', t: '20% off' },
    { id: 2, n: 'Mustard Flower Honey 500g', c: 'Honey', p: 650, s: 'jar', bg: '#FDF1D6' },
    { id: 3, n: 'Roasted Almonds 250g', c: 'Nuts & seeds', p: 720, s: 'bag', bg: '#EADFCB', t: 'New', g: 1 },
    { id: 4, n: 'Cashew Nuts 250g', c: 'Nuts & seeds', p: 780, s: 'bag', bg: '#F1E6D2' },
    { id: 5, n: 'Premium Medjool Dates 500g', c: 'Healthy foods', p: 950, s: 'pack', bg: '#D8EDD8' },
    { id: 6, n: 'Rolled Oats 1kg', c: 'Healthy foods', p: 420, s: 'pack', bg: '#E3F2E1', t: 'New', g: 1 },
    { id: 7, n: 'Cold-Pressed Mustard Oil 1L', c: 'Natural foods', p: 580, s: 'bottle', bg: '#D5EFFA' },
    { id: 8, n: 'Pure Cow Ghee 500g', c: 'Natural foods', p: 1150, o: 1350, s: 'jar', bg: '#FFF4D6', t: '15% off' }
  ];

  const $ = function (s) { return document.querySelector(s); };
  const tk = function (n) { return '\u09F3' + Math.round(n).toLocaleString('en-IN'); };
  const pg = document.body.dataset.pg;
  var cart = {};
  try { cart = JSON.parse(localStorage.getItem('pcart') || '{}'); } catch (e) { }
  const get = function (id) { return P.find(function (p) { return p.id == id; }); };
  const cnt = function () { return Object.values(cart).reduce(function (a, b) { return a + b; }, 0); };

  var rerender = function () { };

  function commit() {
    try { localStorage.setItem('pcart', JSON.stringify(cart)); } catch (e) { }
    var countEl = $('#count');
    if (countEl) countEl.textContent = cnt();
    rerender();
  }

  /* Inject SVG sprite */
  document.body.insertAdjacentHTML('afterbegin', SPRITE);

  /* Product card template */
  var card = function (x) {
    return '<article class="card"><a class="pic" href="product.html?id=' + x.id + '" style="background:' + x.bg + '">' +
      (x.t ? '<span class="tag ' + (x.g ? 'g' : '') + '">' + x.t + '</span>' : '') +
      '<svg viewBox="0 0 100 130"><use href="#' + x.s + '"/></svg></a>' +
      '<div class="info"><small>' + x.c + '</small>' +
      '<h3><a href="product.html?id=' + x.id + '">' + x.n + '</a></h3>' +
      '<div class="stars">\u2605\u2605\u2605\u2605\u2605<em>(' + (20 + x.id * 13) + ')</em></div>' +
      '<div class="buy"><span class="price">' + tk(x.p) + (x.o ? '<s>' + tk(x.o) + '</s>' : '') + '</span>' +
      '<button class="add" data-id="' + x.id + '">Add to cart</button></div></div></article>';
  };

  /* Click handler for add-to-cart */
  document.addEventListener('click', function (e) {
    var a = e.target.closest('.add');
    if (a) {
      cart[a.dataset.id] = (cart[a.dataset.id] || 0) + 1;
      commit();
      a.textContent = 'Added \u2713';
      setTimeout(function () { a.textContent = 'Add to cart'; }, 900);
      return;
    }
    var d = e.target.closest('[data-d]');
    if (d) {
      var i = d.dataset.id;
      cart[i] += +d.dataset.d;
      if (cart[i] < 1) delete cart[i];
      commit();
      return;
    }
    var r = e.target.closest('[data-rm]');
    if (r) { delete cart[r.dataset.rm]; commit(); }
  });

  /* Home page – render products */
  if (pg === 'home') {
    var productsEl = $('#products');
    if (productsEl) productsEl.innerHTML = P.map(card).join('');
  }

  /* Initialize cart badge */
  commit();
})();

