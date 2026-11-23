// Student-level JavaScript: mobile navigation and friendly form interaction.
document.addEventListener('DOMContentLoaded', () => {
  const button = document.querySelector('.nav-toggle');
  const links = document.querySelector('.nav-links');
  if (button && links) {
    button.addEventListener('click', () => {
      const isOpen = links.classList.toggle('open');
      button.setAttribute('aria-expanded', String(isOpen));
      button.textContent = isOpen ? '✕' : '☰';
    });
  }
  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
      if (!window.confirm(form.dataset.confirm || 'Are you sure?')) event.preventDefault();
    });
  });
  document.querySelectorAll('form.validate-form').forEach(form => {
    form.addEventListener('submit', event => {
      // Browser checks required fields, lengths and email types before PHP runs.
      if (!form.checkValidity()) {
        event.preventDefault();
        form.reportValidity();
      }
      const pass = form.querySelector('[name="password"]');
      const confirm = form.querySelector('[name="confirm"]');
      if (pass && confirm && pass.value !== confirm.value) {
        event.preventDefault();
        confirm.setCustomValidity('The passwords do not match.');
        confirm.reportValidity();
      }
    });
  });
  const confirmPassword = document.querySelector('[name="confirm"]');
  if (confirmPassword) confirmPassword.addEventListener('input', () => confirmPassword.setCustomValidity(''));
});
