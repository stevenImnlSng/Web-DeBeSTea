// Toggle dropdown, menu mobile, dan modal
document.addEventListener('click', function (ev) {
  const t = ev.target.closest('[data-toggle]');
  if (t) {
    const el = document.getElementById(t.dataset.toggle);
    document.querySelectorAll('.dropdown-menu.open').forEach(m => { if (m !== el) m.classList.remove('open'); });
    if (el) el.classList.toggle('open');
    ev.stopPropagation();
    return;
  }
  if (!ev.target.closest('.dropdown-menu')) {
    document.querySelectorAll('.dropdown-menu.open').forEach(m => m.classList.remove('open'));
  }
  const open = ev.target.closest('[data-modal]');
  if (open) {
    const modal = document.getElementById(open.dataset.modal);
    if (modal) {
      // Isi form modal dari data-json (mode ubah) atau kosongkan (mode tambah)
      const form = modal.querySelector('form');
      if (form && open.dataset.json !== undefined) {
        form.reset();
        const data = open.dataset.json ? JSON.parse(open.dataset.json) : {};
        Object.entries(data).forEach(([k, v]) => {
          const f = form.elements[k];
          if (!f) return;
          if (f.type === 'checkbox') f.checked = String(v) === '1';
          else if (f.type !== 'file') f.value = v ?? '';
        });
        const title = modal.querySelector('[data-title]');
        if (title) title.textContent = data.id ? title.dataset.edit : title.dataset.add;
        modal.querySelectorAll('img[data-preview]').forEach(img => {
          const src = data[img.dataset.preview];
          img.src = src ? img.dataset.base + src : '';
          img.style.display = src ? 'block' : 'none';
        });
      }
      modal.classList.add('open');
    }
    return;
  }
  if (ev.target.classList.contains('modal') || ev.target.closest('[data-close]')) {
    ev.target.closest('.modal').classList.remove('open');
  }
});

// Tombol "Salin" nomor rekening
document.addEventListener('click', function (ev) {
  const b = ev.target.closest('[data-copy]');
  if (!b) return;
  const done = () => { const t = b.textContent; b.textContent = 'Tersalin ✓'; setTimeout(() => b.textContent = t, 1500); };
  if (navigator.clipboard) navigator.clipboard.writeText(b.dataset.copy).then(done);
  else { const i = document.createElement('input'); i.value = b.dataset.copy; document.body.appendChild(i); i.select(); document.execCommand('copy'); i.remove(); done(); }
});

// Konfirmasi sebelum hapus
document.addEventListener('submit', function (ev) {
  const msg = ev.target.dataset.confirm;
  if (msg && !confirm(msg)) ev.preventDefault();
});

// Pratinjau gambar sebelum diunggah
document.addEventListener('change', function (ev) {
  const input = ev.target;
  if (input.type !== 'file' || !input.files[0]) return;
  const img = input.parentElement.querySelector('img.preview-img');
  if (img) { img.src = URL.createObjectURL(input.files[0]); img.style.display = 'block'; }
});

// Galeri informasi produk & hitung total checkout
document.querySelectorAll('.thumbs .ph').forEach(th => th.addEventListener('click', () => {
  const main = document.querySelector('.gallery .ph.main img');
  const src = th.querySelector('img');
  if (main && src) main.src = src.src;
}));

const coTable = document.querySelector('.co-table');
if (coTable) {
  const fmt = n => 'Rp' + n.toLocaleString('id-ID');
  const recalc = () => {
    let total = 0, items = 0;
    coTable.querySelectorAll('tbody tr').forEach(tr => {
      const q = Math.max(0, parseInt(tr.querySelector('input').value) || 0);
      const sub = q * Number(tr.dataset.price);
      tr.querySelector('.sub').textContent = fmt(sub);
      total += sub; items += q;
    });
    document.querySelectorAll('[data-total]').forEach(el => el.textContent = fmt(total));
    document.querySelectorAll('[data-items]').forEach(el => el.textContent = items);
  };
  coTable.addEventListener('input', recalc);
  recalc();
}
