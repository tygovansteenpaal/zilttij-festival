/** Line-up reel: hover or click an act to show its photo and details. */
export function initReel(section) {
  if (!section) return;
  const acts = JSON.parse(section.dataset.acts);
  const $ = (id) => document.getElementById(id);
  const items = [...section.querySelectorAll('.lists li')];
  let current = 0;

  function show(i) {
    current = (i + acts.length) % acts.length;
    const act = acts[current];
    items.forEach((li) => li.classList.toggle('on', +li.dataset.i === current));
    $('mTitle').textContent = act.name;
    $('mGenre').textContent = act.genre;
    $('mWhen').textContent = `${act.day} ${act.time}, ${act.stage}`;
    $('mDesc').textContent = act.bio;
    $('mOpen').href = $('thumb').href = act.url;
    $('thumb').style.backgroundImage = `url(${act.image})`;
    $('tint').style.background = `radial-gradient(circle at 30% 30%, ${act.color}, #200010 75%)`;
    const photo = $('photo');
    photo.classList.add('swap');
    setTimeout(() => {
      photo.style.backgroundImage = `url(${act.image})`;
      photo.classList.remove('swap');
      photo.style.transform = `scale(${1.04 + (current % 2) * 0.05})`;
    }, 220);
  }

  items.forEach((li) => {
    li.addEventListener('mouseenter', () => show(+li.dataset.i));
    li.addEventListener('click', () => show(+li.dataset.i));
  });
  $('prev').addEventListener('click', () => show(current - 1));
  $('next').addEventListener('click', () => show(current + 1));
  show(0);
}
