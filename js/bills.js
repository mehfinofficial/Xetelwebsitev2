(function () {
  var track = document.querySelector('.bx-track');
  if (!track) return;
  var slides = track.querySelectorAll('.bx-slide');
  var dots = document.querySelectorAll('.bx-dots button');
  var current = 0, visible = false, held = false, timer;
  var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function mark(i) {
    current = i;
    slides.forEach(function (s, n) { s.classList.toggle('on', n === i); });
    dots.forEach(function (d, n) { d.setAttribute('aria-current', n === i); });
  }
  function go(i) { track.scrollTo({ left: i * slides[0].offsetWidth, behavior: calm ? 'auto' : 'smooth' }); }
  function play() {
    clearInterval(timer);
    if (visible && !held && !calm) timer = setInterval(function () { go((current + 1) % slides.length); }, 4500);
  }
  function hold(v) { held = v; play(); }

  track.addEventListener('scroll', function () {
    var i = Math.round(track.scrollLeft / slides[0].offsetWidth);
    if (i !== current && slides[i]) mark(i);
  }, { passive: true });
  dots.forEach(function (d, n) { d.addEventListener('click', function () { go(n); play(); }); });

  // touch swipes natively; this adds drag for the mouse
  var startX = null, startLeft = 0;
  track.addEventListener('pointerdown', function (e) {
    hold(true);
    if (e.pointerType !== 'mouse') return;
    startX = e.clientX; startLeft = track.scrollLeft; track.classList.add('drag');
  });
  window.addEventListener('pointermove', function (e) { if (startX !== null) track.scrollLeft = startLeft - (e.clientX - startX); });
  function release(e) {
    if (startX !== null) {
      var moved = e.clientX - startX, from = Math.round(startLeft / slides[0].offsetWidth);
      startX = null; track.classList.remove('drag');
      go(Math.abs(moved) > 50 ? Math.max(0, Math.min(slides.length - 1, from + (moved < 0 ? 1 : -1))) : from);
    }
    if (held) hold(false);
  }
  window.addEventListener('pointerup', release);
  window.addEventListener('pointercancel', release);
  track.addEventListener('touchstart', function () { hold(true); }, { passive: true });
  track.addEventListener('touchend', function () { hold(false); });

  new IntersectionObserver(function (e) { visible = e[0].isIntersecting; play(); }, { threshold: .4 }).observe(track);
  mark(0);
})();
