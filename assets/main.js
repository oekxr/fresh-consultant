const $$ = (s, el = document) => [...el.querySelectorAll(s)];
const burger = document.querySelector('.burger');
burger.onclick = () => burger.setAttribute('aria-expanded', document.querySelector('.menu').classList.toggle('open'));

function toast(msg, ok) {
  const t = document.createElement('div');
  t.className = 'toast' + (ok ? '' : ' fail');
  t.setAttribute('role', 'alert');
  t.textContent = msg;
  document.body.append(t);
  setTimeout(() => t.remove(), 5000);
}
function valid(input) {
  const v = input.value.trim();
  let msg = '';
  if (input.required && !v) msg = 'Kolom ini wajib diisi.';
  else if (input.type === 'email' && v && !/^\S+@\S+\.\S+$/.test(v)) msg = 'Format email tidak valid.';
  else if (input.type === 'tel' && v && !/^\+?[0-9 \-]{9,16}$/.test(v)) msg = 'Nomor HP 9-16 digit.';
  else if (!input.validity.valid) msg = 'Isian tidak valid.';
  const field = input.closest('.field');
  field.querySelector('.err')?.remove();
  input.classList.toggle('bad', !!msg);
  if (msg) field.insertAdjacentHTML('beforeend', `<span class="err">${msg}</span>`);
  return !msg;
}
$$('.fc-form').forEach(form => {
  const steps = $$('.step', form), back = form.querySelector('.back'), btn = form.querySelector('.next') || form.querySelector('.btn');
  const label = btn.textContent;
  let now = 0;
  const show = n => {
    now = n;
    steps.forEach((s, i) => s.classList.toggle('on', i === n));
    $$('.bar i', form).forEach((b, i) => b.classList.toggle('on', i <= n));
    form.querySelector('.count').textContent = `Langkah ${n + 1} dari ${steps.length}`;
    back.hidden = !n;
    btn.textContent = n === steps.length - 1 ? 'Kirim Pendaftaran' : label;
  };
  if (back) back.onclick = () => now > 0 && show(now - 1);
  form.addEventListener('input', e => e.target.classList.contains('bad') && valid(e.target));
  form.onsubmit = async e => {
    e.preventDefault();
    const inputs = $$('.field input', steps[now] || form);
    if (!inputs.map(valid).every(Boolean)) return toast('Periksa kembali isian Anda.', false);
    if (now < steps.length - 1) return show(now + 1);
    const data = new FormData(form);
    data.append('action', 'fc_daftar');
    data.append('nonce', FC.nonce);
    btn.disabled = true;
    try {
      const res = await (await fetch(FC.ajax, { method: 'POST', body: data })).json();
      toast(res.data, res.success);
      if (res.success) { form.reset(); if (steps.length) show(0); }
    } catch { toast('Gagal terkirim. Periksa koneksi lalu coba lagi.', false); }
    btn.disabled = false;
  };
});
const tabs = $$('.tabs a');
const spy = new IntersectionObserver(es => es.forEach(e => e.isIntersecting && tabs.forEach(a => a.classList.toggle('on', a.hash === '#' + e.target.id))), { rootMargin: '-20% 0px -70%' });
tabs.forEach(a => spy.observe(document.querySelector(a.hash)));
