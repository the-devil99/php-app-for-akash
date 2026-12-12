/* ===== PACKAGE PAGES ===== */
(() => {
  // Photo lightbox for the gallery and room photos
  const lb = document.getElementById('lightbox'), lbImg = document.getElementById('lbImg');
  if (lb && !document.getElementById('home')) {
    const open = src => { lbImg.src = src; lb.classList.add('show'); };
    document.querySelectorAll('.pd-shot img, .pd-stay img, .pk-thumb').forEach(img =>
      (img.closest('.pd-shot') || img).addEventListener('click', e => { e.preventDefault(); e.stopPropagation(); open(img.src); }));
    document.getElementById('closeLb').onclick = () => lb.classList.remove('show');
    lb.addEventListener('click', e => { if (e.target === lb) lb.classList.remove('show'); });
    addEventListener('keydown', e => { if (e.key === 'Escape') lb.classList.remove('show'); });
  }

  // Filters on the /packages/ page
  const filterBtns = document.querySelectorAll('.room-filters button');
  if (filterBtns.length && !document.getElementById('home')) {
    filterBtns.forEach(btn => btn.addEventListener('click', () => {
      document.querySelector('.room-filters .on').classList.remove('on');
      btn.classList.add('on');
      const r = btn.dataset.r;
      document.querySelector('.pk-grid').classList.toggle('filtered', r !== 'all');
      document.querySelectorAll('.pk').forEach(c => c.classList.toggle('hide', r !== 'all' && !c.dataset.cat.split(' ').includes(r)));
    }));
  }

  // Guest counter and live total on a package page
  const card = document.querySelector('.pd-card');
  if (!card) return;
  const price = +card.dataset.price, input = document.getElementById('pdGuests');
  const total = document.getElementById('pdTotal'), book = document.getElementById('pdBook');
  const inr = n => '₹' + n.toLocaleString('en-IN');
  const update = () => {
    const n = Math.max(1, Math.min(20, Math.round(+input.value || 1)));
    total.textContent = inr(price * n);
    book.href = book.dataset.base + '&guests=' + n;
    return n;
  };
  card.querySelectorAll('[data-step]').forEach(b => b.addEventListener('click', () => {
    input.value = Math.max(1, Math.min(20, (+input.value || 1) + +b.dataset.step)); update();
  }));
  input.addEventListener('input', update);
  input.addEventListener('blur', () => { input.value = update(); });
  update();
})();