(function() {
  document.addEventListener('DOMContentLoaded', function() {
    var role = 'student';
    var roleOptions = document.querySelectorAll('.role-option');
    roleOptions.forEach(function(opt) {
      opt.addEventListener('click', function() {
        roleOptions.forEach(function(o) { o.classList.remove('active'); });
        opt.classList.add('active');
        role = opt.getAttribute('data-role');
        document.getElementById('roleInput').value = role;
      });
    });

    var toggle = document.querySelector('.toggle-pass');
    if (toggle) {
      toggle.addEventListener('click', function() {
        var input = document.getElementById('password');
        var icon = toggle.querySelector('i');
        if (input.type === 'password') { input.type = 'text'; icon.className = 'fas fa-eye-slash'; }
        else { input.type = 'password'; icon.className = 'fas fa-eye'; }
      });
    }

    var form = document.getElementById('loginForm');
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      var errBox = document.getElementById('loginError');
      errBox.style.display = 'none';
      var btn = document.getElementById('loginBtn');
      var orig = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner"></span> Signing in...';

      var fd = new FormData(form);
      fd.set('role', role);
      fetch(window.APP.baseUrl + '/api/auth/login.php', {
        method: 'POST', body: fd, credentials: 'same-origin',
        headers: { 'X-CSRF-Token': window.APP.csrfToken }
      }).then(function(r) { return r.json(); })
        .then(function(data) {
          if (data.success) { window.location.href = data.redirect; return; }
          errBox.textContent = data.message || 'Login failed';
          errBox.style.display = 'block';
          btn.disabled = false; btn.innerHTML = orig;
        })
        .catch(function() {
          errBox.textContent = 'Network error. Please try again.';
          errBox.style.display = 'block';
          btn.disabled = false; btn.innerHTML = orig;
        });
    });
  });
})();