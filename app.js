(function () {
  const BASE = document.body.dataset.base || '';

  /* ---------- Animasi angka ---------- */
  document.querySelectorAll('[data-count]').forEach(el => {
    const target = parseInt(el.dataset.count, 10);
    if (isNaN(target)) return;
    const t0 = performance.now(), dur = 900;
    (function step(now) {
      const p = Math.min((now - t0) / dur, 1);
      el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))).toLocaleString('id-ID');
      if (p < 1) requestAnimationFrame(step);
    })(t0);
  });

  /* ---------- Notifikasi (toast) ---------- */
  function toast(msg, type) {
    const z = document.getElementById('toastZone');
    if (!z) return;
    const t = document.createElement('div');
    t.className = 'toast ' + (type || '');
    t.textContent = msg;
    z.appendChild(t);
    setTimeout(() => t.classList.add('hide'), 3000);
    setTimeout(() => t.remove(), 3500);
  }

  // Alert flash otomatis memudar
  document.querySelectorAll('.alert').forEach(a => setTimeout(() => a.classList.add('hide'), 4500));

  /* ---------- Konfirmasi hapus ---------- */
  document.querySelectorAll('form[data-confirm]').forEach(f =>
    f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));

  /* ---------- Tombol loading saat submit ---------- */
  document.querySelectorAll('form').forEach(f =>
    f.addEventListener('submit', () => {
      const b = f.querySelector('button.btn');
      if (b && navigator.onLine) b.classList.add('loading');
    }));

  /* ---------- Tampil/sembunyi kolom pangkalan ---------- */
  const roleSel = document.getElementById('roleSel');
  function toggleRole() {
    const isP = roleSel.value === 'pangkalan';
    document.querySelectorAll('.pangkalan-only').forEach(el => el.classList.toggle('hidden', !isP));
  }
  if (roleSel) { roleSel.addEventListener('change', toggleRole); toggleRole(); }

  /* ---------- Status online / offline ---------- */
  const net = document.getElementById('netStatus');
  function setNet() {
    if (!net) return;
    const on = navigator.onLine;
    net.textContent = on ? '● Online' : '● Offline';
    net.className = 'net ' + (on ? 'online' : 'offline');
  }
  window.addEventListener('online', () => { setNet(); flushQueue(); });
  window.addEventListener('offline', setNet);
  setNet();

  /* ---------- Antrian penyaluran offline ---------- */
  const QKEY = 'gm_queue_penyaluran';
  const getQueue = () => { try { return JSON.parse(localStorage.getItem(QKEY)) || []; } catch (e) { return []; } };
  const setQueue = q => localStorage.setItem(QKEY, JSON.stringify(q));

  // ID unik per item, agar pengiriman ulang tidak membuat data ganda
  function newClientId() {
    if (window.crypto && crypto.randomUUID) return crypto.randomUUID();
    return 'c' + Date.now().toString(36) + Math.random().toString(36).slice(2, 12);
  }

  let flushing = false;

  async function flushQueue() {
    if (!navigator.onLine || flushing) return;
    flushing = true;
    try {
      const q = getQueue();
      if (!q.length) return;
      const rest = [];
      let sent = 0;
      for (const item of q) {
        try {
          const body = new URLSearchParams({ ...item, ajax: '1' });
          const r = await fetch(BASE + '/penyaluran.php', { method: 'POST', body, credentials: 'same-origin' });
          const j = await r.json();
          if (j.ok) sent++;
          else toast('Data offline ditolak: ' + j.msg, 'warn'); // ditolak server: dibuang, tidak diulang
        } catch (err) {
          rest.push(item); // gagal jaringan: simpan dan coba lagi nanti
        }
      }
      setQueue(rest);
      if (sent) toast(sent + ' data offline berhasil disinkronkan.');
      updatePending();
    } finally {
      flushing = false;
    }
  }

  function updatePending() {
    const n = getQueue().length;
    if (net && n) net.textContent = '● Offline · ' + n + ' antrian';
  }

  const formP = document.getElementById('formPenyaluran');
  if (formP) {
    formP.addEventListener('submit', e => {
      if (navigator.onLine) return; // kirim biasa saat online
      e.preventDefault();
      const data = Object.fromEntries(new FormData(formP).entries());
      data.client_id = newClientId();
      const q = getQueue();
      q.push(data);
      setQueue(q);
      formP.reset();
      toast('Tersimpan offline. Akan dikirim otomatis saat online.', 'warn');
      updatePending();
    });
  }
  flushQueue();

  /* ---------- Daftarkan Service Worker (PWA) ---------- */
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () =>
      navigator.serviceWorker.register(BASE + '/sw.js').catch(err => console.warn('SW gagal:', err)));
  }
})();