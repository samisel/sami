(function () {
  'use strict';

  var shapes = document.querySelectorAll('.hero__shape');
  if (!shapes.length) return;

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduceMotion) return;

  var ticking = false;

  function update() {
    var scrollY = window.scrollY || window.pageYOffset;
    shapes.forEach(function (shape, index) {
      var speed = 0.08 + index * 0.05;
      shape.style.transform = 'translateY(' + (scrollY * speed).toFixed(1) + 'px)';
    });
    ticking = false;
  }

  window.addEventListener('scroll', function () {
    if (!ticking) {
      window.requestAnimationFrame(update);
      ticking = true;
    }
  }, { passive: true });
})();
