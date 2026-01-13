// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', (e) => {
    const id = a.getAttribute('href');
    const el = document.querySelector(id);
    if (!el) return;
    e.preventDefault();
    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
});

// Scroll-to-top button
const btn = document.createElement('button');
btn.textContent = '↑ Top';
btn.className = 'toTop';
btn.style.display = 'none';
document.body.appendChild(btn);

btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

window.addEventListener('scroll', () => {
  btn.style.display = window.scrollY > 500 ? 'block' : 'none';
});
