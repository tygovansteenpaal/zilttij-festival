import { startBackground } from './background';
import { initReel } from './reel';
import { initScroll } from './scroll';

startBackground(document.getElementById('bg'));
initReel(document.getElementById('lineup'));
initScroll();

addEventListener('load', () => setTimeout(() => document.body.classList.add('loaded'), 1200));

const cursor = document.getElementById('cursor');
addEventListener('mousemove', (e) => {
  cursor.style.left = `${e.clientX}px`;
  cursor.style.top = `${e.clientY}px`;
});
document.addEventListener('mouseover', (e) => cursor.classList.toggle('big', !!e.target.closest('a,button,li')));
