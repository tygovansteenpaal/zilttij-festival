/** Animated magenta gradient blobs that follow the mouse. */
export function startBackground(canvas) {
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  let w, h, mx = 0.5, my = 0.4, tx = 0.5, ty = 0.4;

  const size = () => { w = canvas.width = innerWidth / 2; h = canvas.height = innerHeight / 2; };
  size();
  addEventListener('resize', size);
  addEventListener('mousemove', (e) => { tx = e.clientX / innerWidth; ty = e.clientY / innerHeight; });

  (function draw(t) {
    mx += (tx - mx) * 0.03;
    my += (ty - my) * 0.03;
    ctx.fillStyle = '#e0006a';
    ctx.fillRect(0, 0, w, h);
    [
      [w * (0.3 + mx * 0.4) + Math.sin(t / 1700) * w * 0.08, h * (0.35 + my * 0.2) + Math.cos(t / 2100) * h * 0.1, w * 0.55, 'rgba(120,0,40,.9)'],
      [w * 0.75 + Math.cos(t / 2500) * w * 0.1, h * 0.75 + Math.sin(t / 1900) * h * 0.1, w * 0.4, 'rgba(255,40,140,.7)'],
      [w * 0.15 + Math.sin(t / 2300) * w * 0.05, h * 0.85, w * 0.35, 'rgba(255,0,120,.6)'],
    ].forEach(([x, y, r, c]) => {
      const g = ctx.createRadialGradient(x, y, 0, x, y, r);
      g.addColorStop(0, c);
      g.addColorStop(1, 'rgba(224,0,106,0)');
      ctx.fillStyle = g;
      ctx.fillRect(0, 0, w, h);
    });
    requestAnimationFrame(draw);
  })(0);
}
