/** Scroll effects: staircase, counters and image reveals. */
export function initScroll() {
  const stairs = document.getElementById('stairs');
  if (stairs) {
    const steps = [...stairs.querySelectorAll('.step')];
    const statement = document.getElementById('statement');
    const onScroll = () => {
      const r = stairs.getBoundingClientRect();
      const p = Math.min(1, Math.max(0, -r.top / (r.height - innerHeight)));
      steps.forEach((s, i) => { s.style.transform = `scaleX(${Math.min(1, Math.max(0, p * 1.6 - i * 0.12))})`; });
      statement.classList.toggle('show', p > 0.35);
    };
    addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  const counters = new IntersectionObserver((entries) => entries.forEach((e) => {
    if (!e.isIntersecting) return;
    const el = e.target;
    const end = +el.dataset.count;
    const t0 = performance.now();
    (function tick(t) {
      const k = Math.min(1, (t - t0) / 1200);
      el.textContent = Math.round(end * (1 - Math.pow(1 - k, 3)));
      if (k < 1) requestAnimationFrame(tick);
    })(t0);
    counters.unobserve(el);
  }), { threshold: 0.5 });
  document.querySelectorAll('[data-count]').forEach((el) => counters.observe(el));

  const reveal = new IntersectionObserver((entries) => entries.forEach((e) => e.isIntersecting && e.target.classList.add('in')), { threshold: 0.2 });
  document.querySelectorAll('figure').forEach((f) => reveal.observe(f));
}
