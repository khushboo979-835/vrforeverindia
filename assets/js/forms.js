// AJAX Form Handling & Validation
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('form[data-ajax-form]').forEach((form) => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = form.querySelector('button[type="submit"]');
      const alertBox = form.querySelector('.form-alert');
      const phoneInput = form.querySelector('input[name="phone"]');

      if (phoneInput && !/^[6-9]\d{9}$/.test(phoneInput.value.trim())) {
        if (alertBox) {
          alertBox.innerHTML = '<div class="alert alert-error">Please enter a valid 10-digit Indian mobile number.</div>';
        }
        phoneInput.focus();
        return;
      }

      const originalText = btn ? btn.innerHTML : '';
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = 'Submitting...';
      }

      try {
        const res = await fetch(form.action, {
          method: 'POST',
          body: new FormData(form),
        });
        const data = await res.json();
        if (alertBox) {
          alertBox.innerHTML = `<div class="alert ${data.success ? 'alert-success' : 'alert-error'}">${data.message}</div>`;
        }
        if (data.success) {
          form.reset();
        }
      } catch (err) {
        if (alertBox) {
          alertBox.innerHTML = '<div class="alert alert-error">Network error. Please try again.</div>';
        }
      } finally {
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = originalText;
        }
      }
    });
  });
});
