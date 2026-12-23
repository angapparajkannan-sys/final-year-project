(function() {
  function init() {
    var form = document.getElementById('applyOdForm');
    if (!form) return;

    var startInput = document.getElementById('start_date');
    var endInput = document.getElementById('end_date');
    var hoursContainer = document.getElementById('hoursContainer');

    function renderHours() {
      var start = startInput.value, end = endInput.value;
      hoursContainer.innerHTML = '';
      if (!start || !end) return;
      var s = new Date(start + 'T00:00:00');
      var e = new Date(end + 'T00:00:00');
      if (e < s) return;
      var d = new Date(s);
      while (d <= e) {
        var y = d.getFullYear(), m = ('0'+(d.getMonth()+1)).slice(-2), day = ('0'+d.getDate()).slice(-2);
        var ymd = y + '-' + m + '-' + day;
        var block = document.createElement('div');
        block.className = 'date-block';
        var lbl = document.createElement('div');
        lbl.className = 'date-label';
        lbl.textContent = d.toDateString();
        block.appendChild(lbl);
        var grid = document.createElement('div');
        grid.className = 'hours-grid';
        for (var h = 1; h <= 5; h++) {
          var chip = document.createElement('div');
          chip.className = 'hour-chip';
          chip.textContent = 'Hour ' + h;
          chip.setAttribute('data-date', ymd);
          chip.setAttribute('data-hour', h);
          chip.addEventListener('click', (function(c) {
            return function() { c.classList.toggle('selected'); updateSummary(); };
          })(chip));
          grid.appendChild(chip);
        }
        block.appendChild(grid);
        hoursContainer.appendChild(block);
        d.setDate(d.getDate() + 1);
      }
      updateSummary();
    }

    function updateSummary() {
      var summary = document.getElementById('hoursSummary');
      var chips = document.querySelectorAll('.hour-chip.selected');
      if (chips.length === 0) {
        summary.innerHTML = '<span class="text-muted">No hours selected yet.</span>';
        return;
      }
      var map = {};
      chips.forEach(function(c) {
        var dt = c.getAttribute('data-date');
        if (!map[dt]) map[dt] = [];
        map[dt].push(parseInt(c.getAttribute('data-hour'), 10));
      });
      var html = '';
      Object.keys(map).sort().forEach(function(dt) {
        map[dt].sort(function(a,b){return a-b;});
        html += '<div style="margin-bottom:4px;"><strong>' + dt + ':</strong> Hours ' + map[dt].join(', ') + '</div>';
      });
      summary.innerHTML = html;
    }

    startInput.addEventListener('change', renderHours);
    endInput.addEventListener('change', renderHours);

    form.addEventListener('submit', function(e) {
      e.preventDefault();
      var errBox = document.getElementById('formError');
      errBox.style.display = 'none';

      var title = document.getElementById('od_title').value.trim();
      var desc = document.getElementById('od_description').value.trim();
      var start = startInput.value, end = endInput.value;

      if (!title) { errBox.textContent = 'OD title is required.'; errBox.style.display = 'block'; return; }
      if (desc.length < 10) { errBox.textContent = 'Description must be at least 10 characters.'; errBox.style.display = 'block'; return; }
      if (!start || !end) { errBox.textContent = 'Please select start and end dates.'; errBox.style.display = 'block'; return; }
      if (new Date(end) < new Date(start)) { errBox.textContent = 'End date cannot be before start date.'; errBox.style.display = 'block'; return; }

      var chips = document.querySelectorAll('.hour-chip.selected');
      if (chips.length === 0) { errBox.textContent = 'Please select at least one hour.'; errBox.style.display = 'block'; return; }

      if (!confirm('Submit this OD request with ' + chips.length + ' hour(s) selected?')) return;

      var fd = new FormData();
      fd.append('csrf_token', window.APP.csrfToken);
      fd.append('od_title', title);
      fd.append('od_description', desc);
      fd.append('start_date', start);
      fd.append('end_date', end);
      chips.forEach(function(c) {
        fd.append('hours[' + c.getAttribute('data-date') + '][]', c.getAttribute('data-hour'));
      });

      var btn = document.getElementById('submitBtn');
      var orig = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner"></span> Submitting...';

      fetch(window.APP.baseUrl + '/api/student/apply-od.php', {
        method: 'POST', body: fd, credentials: 'same-origin',
        headers: { 'X-CSRF-Token': window.APP.csrfToken }
      }).then(function(r) { return r.json(); })
        .then(function(data) {
          if (data.success) {
            toast(data.message, 'success');
            setTimeout(function() { window.location.href = window.APP.baseUrl + '/student/my-ods.php'; }, 800);
            return;
          }
          errBox.textContent = data.message || 'Failed to submit';
          errBox.style.display = 'block';
          btn.disabled = false; btn.innerHTML = orig;
        })
        .catch(function() {
          errBox.textContent = 'Network error. Please try again.';
          errBox.style.display = 'block';
          btn.disabled = false; btn.innerHTML = orig;
        });
    });
  }
  document.addEventListener('DOMContentLoaded', init);
})();