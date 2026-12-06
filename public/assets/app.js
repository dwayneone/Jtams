// Auto-calculate leave days (weekdays) on the leave form.
document.addEventListener('DOMContentLoaded', () => {
  const s = document.getElementById('f_start_date'), e = document.getElementById('f_end_date'), out = document.getElementById('leaveDays');
  if (s && e && out) {
    const calc = () => {
      if (!s.value || !e.value || e.value < s.value) { out.textContent = '–'; return; }
      let n = 0;
      for (let d = new Date(s.value + 'T00:00'), end = new Date(e.value + 'T00:00'); d <= end; d.setDate(d.getDate() + 1)) {
        const w = d.getDay(); if (w !== 0 && w !== 6) n++;
      }
      out.textContent = n;
    };
    s.addEventListener('change', calc); e.addEventListener('change', calc); calc();
  }

  // Client-side validation (usability only - the server validates everything again).
  // Uses Bootstrap's .was-validated styling so invalid fields turn red and show their message.
  document.querySelectorAll('form[method="post"]').forEach(form => {
    if (!form.querySelector('[required], [pattern], [min], [max], [minlength], [maxlength], [type="email"], [data-max-bytes]')) return;
    form.setAttribute('novalidate', '');
    form.addEventListener('submit', ev => {
      if (!form.checkValidity()) {
        ev.preventDefault();
        ev.stopImmediatePropagation();
        form.classList.add('was-validated');
        const first = form.querySelector(':invalid');
        if (first) first.focus();
      }
    });
  });

  // Matching passwords on the registration form.
  const pw = document.getElementById('f_password'), pw2 = document.getElementById('f_password2');
  if (pw && pw2) {
    const match = () => pw2.setCustomValidity(pw2.value && pw.value !== pw2.value ? 'Passwords do not match.' : '');
    pw.addEventListener('input', match); pw2.addEventListener('input', match);
  }

  // End date must not be before start date (leave form).
  if (s && e) {
    const order = () => e.setCustomValidity(s.value && e.value && e.value < s.value ? 'End date cannot be before the start date.' : '');
    s.addEventListener('change', order); e.addEventListener('change', order);
  }

  // File size check before upload (the server enforces the same limit).
  document.querySelectorAll('input[type="file"][data-max-bytes]').forEach(input => {
    input.addEventListener('change', () => {
      const max = parseInt(input.dataset.maxBytes, 10), f = input.files[0];
      input.setCustomValidity(f && f.size > max ? 'File is too large.' : '');
    });
  });
});
