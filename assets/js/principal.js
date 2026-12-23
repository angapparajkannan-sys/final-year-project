(function() {
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-action="override"]').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var id = this.getAttribute('data-id');
        var target = this.getAttribute('data-target');
        var reason = prompt('Override decision to ' + target + '.\nEnter reason (required, min 5 chars):');
        if (reason === null) return;
        reason = reason.trim();
        if (reason.length < 5) { toast('Override reason is required (min 5 chars).', 'error'); return; }
        var fd = new FormData();
        fd.append('csrf_token', window.APP.csrfToken);
        fd.append('od_id', id);
        fd.append('decision', target);
        fd.append('reason', reason);
        fetch(window.APP.baseUrl + '/api/principal/override.php', {
          method: 'POST', body: fd, credentials: 'same-origin',
          headers: { 'X-CSRF-Token': window.APP.csrfToken }
        }).then(function(r) { return r.json(); })
          .then(function(d) {
            if (d.success) { toast(d.message, 'success'); setTimeout(function(){ location.reload(); }, 700); }
            else toast(d.message || 'Failed', 'error');
          }).catch(function() { toast('Network error', 'error'); });
      });
    });
  });
})();