(function() {
  document.addEventListener('DOMContentLoaded', function() {
    function submitAction(path, fd) {
      fetch(window.APP.baseUrl + path, {
        method: 'POST', body: fd, credentials: 'same-origin',
        headers: { 'X-CSRF-Token': window.APP.csrfToken }
      }).then(function(r) { return r.json(); })
        .then(function(d) {
          if (d.success) { toast(d.message, 'success'); setTimeout(function(){ location.reload(); }, 700); }
          else toast(d.message || 'Action failed', 'error');
        }).catch(function() { toast('Network error', 'error'); });
    }
    document.querySelectorAll('[data-action="approve"]').forEach(function(btn) {
      btn.addEventListener('click', function() {
        if (!confirm('Approve this OD request?')) return;
        var fd = new FormData();
        fd.append('csrf_token', window.APP.csrfToken);
        fd.append('od_id', this.getAttribute('data-id'));
        submitAction('/api/hod/approve.php', fd);
      });
    });
    document.querySelectorAll('[data-action="reject"]').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var reason = prompt('Enter rejection reason (required, min 5 chars):');
        if (reason === null) return;
        reason = reason.trim();
        if (reason.length < 5) { toast('Rejection reason is required (min 5 chars).', 'error'); return; }
        var fd = new FormData();
        fd.append('csrf_token', window.APP.csrfToken);
        fd.append('od_id', this.getAttribute('data-id'));
        fd.append('reason', reason);
        submitAction('/api/hod/reject.php', fd);
      });
    });
  });
})();