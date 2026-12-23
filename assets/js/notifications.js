(function() {
  function refresh() {
    if (!window.APP) return;
    fetch(window.APP.baseUrl + '/api/notifications/fetch.php', { credentials: 'same-origin' })
      .then(function(r) { return r.json(); })
      .then(function(data) {
        if (!data.success) return;
        var badge = document.getElementById('notifCount');
        if (badge) {
          if (data.unread > 0) { badge.textContent = data.unread; badge.style.display = 'inline-block'; }
          else { badge.style.display = 'none'; }
        }
      })
      .catch(function() {});
  }
  document.addEventListener('DOMContentLoaded', function() { refresh(); setInterval(refresh, 20000); });
})();