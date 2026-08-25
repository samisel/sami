(function () {
  'use strict';

  var input = document.getElementById('nav-search-input');
  if (input) {
    input.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        input.value = '';
        input.blur();
      }
    });
  }

  var resultsEmpty = document.querySelector('[data-search-empty]');
  var searchForm = document.querySelector('.search-page__form');
  if (searchForm && resultsEmpty) {
    searchForm.addEventListener('submit', function (e) {
      var q = searchForm.querySelector('input[name="q"]');
      if (q && q.value.trim() === '') {
        e.preventDefault();
        q.focus();
      }
    });
  }
})();
