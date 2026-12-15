// public/assets/js/app.js — 3 ta interaktiv imkoniyat (§5.1):
// 1) forma qiymatlarini tekshirish  2) jonli qidiruv/filtrlash  3) mavzuga oid hisoblash (o'qish vaqti, baho o'rtachasi)
document.addEventListener('DOMContentLoaded', () => {
  const $ = (s, c=document) => c.querySelector(s);
  const $$ = (s, c=document) => [...c.querySelectorAll(s)];

  // Mobil menyu
  $('#menuBtn')?.addEventListener('click', () => $('#mainNav')?.classList.toggle('open'));

  // Tasdiqlash (o'chirish/almashtirish)
  $$('form[data-confirm]').forEach(f => f.addEventListener('submit', e => {
    if (!confirm(f.dataset.confirm)) e.preventDefault();
  }));

  // --- 1) Forma validatsiyasi (server ham tekshiradi — bu faqat qulaylik) ---
  function mark(input, msg) {
    input.classList.toggle('invalid', !!msg);
    let err = input.parentElement.querySelector('.field-error');
    if (msg) { if (!err) { err = document.createElement('span'); err.className = 'field-error'; input.after(err); } err.textContent = msg; }
    else err?.remove();
  }
  function bindValidation(form, rules) {
    if (!form) return;
    form.addEventListener('submit', e => {
      let ok = true;
      for (const [sel, fn] of Object.entries(rules)) {
        const el = $(sel, form); if (!el) continue;
        const msg = fn(el.value.trim()); mark(el, msg); if (msg) ok = false;
      }
      if (!ok) { e.preventDefault(); form.querySelector('.invalid')?.focus(); }
    });
    form.addEventListener('input', e => { if (e.target.matches('input,textarea,select')) mark(e.target, ''); });
  }
  bindValidation($('#articleForm'), {
    '#f_title': v => v.length < 10 ? 'Sarlavha kamida 10 belgi bo‘lsin' : '',
    '#f_abstract': v => v.length < 40 ? 'Annotatsiya kamida 40 belgi bo‘lsin' : '',
    '#f_body': v => v.replace(/<[^>]+>/g, '').trim().length < 200 ? 'Matn kamida 200 belgidan iborat bo‘lsin' : '',
  });
  bindValidation($('#contactForm'), {
    'input[name="message"]': v => v.length < 10 ? 'Xabar kamida 10 belgi bo‘lsin' : '',
    'input[name="name"]': v => v.length < 2 ? 'Ismni kiriting' : '',
  });
  bindValidation($('#registerForm') || $('#loginForm'), {
    'input[name="password"]': v => v.length < 8 ? 'Parol kamida 8 belgi' : '',
  });

  // --- 3a) Maqola formasi: so'zlar soni + o'qish vaqti jonli hisoblash ---
  const body = $('#f_body'), stats = $('#bodyStats'), reading = $('#readingBox'), abst = $('#f_abstract'), abstCount = $('#abstractCount');
  function updateReading() {
    if (!body) return;
    const words = body.value.replace(/<[^>]+>/g, ' ').trim().split(/\s+/).filter(Boolean).length;
    const mins = Math.max(1, Math.ceil(words / 200));
    if (stats) stats.textContent = `(${words} so‘z)`;
    if (reading) reading.textContent = `⏱ O‘qish vaqti: taxminan ${mins} daqiqa · ${words} so‘z (server ham shu qoidada hisoblaydi)`;
    if (abst && abstCount) abstCount.textContent = `(${abst.value.trim().length}/600)`;
  }
  body?.addEventListener('input', updateReading); abst?.addEventListener('input', updateReading); updateReading();

  // --- 3b) Taqriz formasi: baholar o'rtachasi + qaror tavsiyasi jonli ---
  const scoreBox = $('#scoreBox');
  function updateScore() {
    if (!scoreBox) return;
    const vals = ['#sc1','#sc2','#sc3'].map(s => parseFloat($(s)?.value) || 0);
    const avg = vals.reduce((a,b)=>a+b,0)/3;
    const hint = avg >= 4 ? '✅ Qabul qilish tavsiya etiladi' : avg >= 2.5 ? '⚠️ Tuzatish talab etish mantiqiy' : '⛔ Rad etish ko‘rib chiqilishi mumkin';
    scoreBox.innerHTML = `⭐ O‘rtacha baho: <b>${avg.toFixed(1)}/5</b> — ${hint} <span class="muted small">(tavsiya, yakuniy qaror muharrirda)</span>`;
  }
  ['#sc1','#sc2','#sc3'].forEach(s => $(s)?.addEventListener('input', updateScore)); updateScore();

  // --- 2) Jonli qidiruv/filtrlash (maqolalar ro'yxati) ---
  const search = $('#liveSearch'), grid = $('#articleGrid'), hint = $('#liveHint'), filterForm = $('#filterForm');
  let debounce;
  function liveFilter() {
    if (!search || !grid) return;
    const q = search.value.trim().toLowerCase();
    let visible = 0;
    $$('.article-card', grid).forEach(card => {
      const hit = !q || card.dataset.search.includes(q);
      card.style.display = hit ? '' : 'none'; if (hit) visible++;
    });
    if (hint) hint.textContent = q ? `Jonli qidiruv: “${q}” bo‘yicha ${visible} ta karta ko‘rinmoqda (server natijasi sahifalab beriladi).` : '';
  }
  search?.addEventListener('input', () => {
    liveFilter();
    clearTimeout(debounce);
    debounce = setTimeout(() => { if (filterForm && search.value.trim().length >= 2) filterForm.submit(); }, 900);
  });
  $('#filterCategory')?.addEventListener('change', () => filterForm?.submit());

  // Fayl yuklash: tanlangan fayl hajmi/turni oldindan ko'rsatish
  const fileInput = $('input[name="file"]', $('#uploadForm') || document);
  fileInput?.addEventListener('change', () => {
    const f = fileInput.files[0], info = $('#fileInfo'); if (!f || !info) return;
    const mb = (f.size/1048576).toFixed(2);
    const limit = f.type.startsWith('image/') ? 2 : f.type === 'application/pdf' ? 5 : 20;
    info.textContent = `📎 ${f.name} — ${mb} MB (limit ${limit} MB) ${f.size > limit*1048576 ? '⚠️ Hajm limitdan oshgan, server rad etadi!' : ''}`;
  });
});
