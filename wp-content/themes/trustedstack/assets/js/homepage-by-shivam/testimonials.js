(function () {
  const root = document.querySelector('[data-hbs-carousel]');
  if (!root) {
    return;
  }

  const slides = Array.from(root.querySelectorAll('.hbs-testimonials__slide'));
  const dots = Array.from(root.querySelectorAll('.hbs-testimonials__dot'));
  if (slides.length === 0) {
    return;
  }

  let index = 0;
  let timer = null;
  const intervalMs = 7000;

  function show(nextIndex) {
    index = (nextIndex + slides.length) % slides.length;
    slides.forEach((slide, i) => {
      slide.classList.toggle('is-active', i === index);
    });
    dots.forEach((dot, i) => {
      dot.classList.toggle('is-active', i === index);
    });
  }

  function start() {
    stop();
    timer = window.setInterval(() => show(index + 1), intervalMs);
  }

  function stop() {
    if (timer !== null) {
      window.clearInterval(timer);
      timer = null;
    }
  }

  dots.forEach((dot) => {
    dot.addEventListener('click', () => {
      const goto = parseInt(dot.getAttribute('data-goto') || '0', 10);
      show(goto);
      start();
    });
  });

  root.addEventListener('mouseenter', stop);
  root.addEventListener('mouseleave', start);

  start();
})();
