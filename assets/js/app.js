(function() {
  window.toast = function(message, type) {
    type = type || 'info';
    var c = document.getElementById('toastContainer');
    if (!c) { c = document.createElement('div'); c.id = 'toastContainer'; document.body.appendChild(c); }
    var t = document.createElement('div');
    t.className = 'toast ' + type;
    t.textContent = message;
    c.appendChild(t);
    setTimeout(function() {
      t.style.opacity = '0'; t.style.transform = 'translateX(100%)'; t.style.transition = 'all .3s';
      setTimeout(function() { t.remove(); }, 300);
    }, 3500);
  };
  window.openModal = function(id) { var e = document.getElementById(id); if (e) e.classList.add('active'); };
  window.closeModal = function(id) { var e = document.getElementById(id); if (e) e.classList.remove('active'); };
  document.addEventListener('DOMContentLoaded', function() {
    var toggle = document.getElementById('menuToggle');
    var sidebar = document.getElementById('sidebar');
    if (toggle && sidebar) toggle.addEventListener('click', function() { sidebar.classList.toggle('open'); });
    document.addEventListener('click', function(e) {
      if (window.innerWidth <= 1024 && sidebar && sidebar.classList.contains('open')) {
        if (!sidebar.contains(e.target) && !toggle.contains(e.target)) sidebar.classList.remove('open');
      }
    });
  });
})();