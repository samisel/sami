(function () {
  'use strict';

  /* ---------------- Sidebar Drawer (Mobile) ---------------- */
  var drawerToggle = document.getElementById('admin-drawer-toggle');
  var sidebar = document.getElementById('admin-sidebar');
  if (drawerToggle && sidebar) {
    drawerToggle.addEventListener('click', function () {
      sidebar.classList.toggle('is-open');
    });
    document.addEventListener('click', function (e) {
      if (sidebar.classList.contains('is-open') && !sidebar.contains(e.target) && e.target !== drawerToggle) {
        sidebar.classList.remove('is-open');
      }
    });
  }

  /* ---------------- Delete Confirmation ---------------- */
  document.querySelectorAll('[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var message = form.getAttribute('data-confirm') || 'هل أنت متأكد من تنفيذ هذا الإجراء؟';
      if (!window.confirm(message)) {
        e.preventDefault();
      }
    });
  });

  /* ---------------- File Input Preview ---------------- */
  document.querySelectorAll('input[type="file"][data-filename-target]').forEach(function (input) {
    input.addEventListener('change', function () {
      var targetId = input.getAttribute('data-filename-target');
      var target = document.getElementById(targetId);
      if (target) {
        target.textContent = input.files.length ? input.files[0].name : 'لم يتم اختيار ملف';
      }
    });
  });

  /* ---------------- Toast Notifications ---------------- */
  window.hkbToast = function (message) {
    var container = document.querySelector('.toast-container');
    if (!container) {
      container = document.createElement('div');
      container.className = 'toast-container';
      document.body.appendChild(container);
    }
    var toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = message;
    container.appendChild(toast);
    setTimeout(function () { toast.remove(); }, 4000);
  };

  document.querySelectorAll('[data-toast]').forEach(function (el) {
    window.hkbToast(el.getAttribute('data-toast'));
  });
})();
