(() => {
  const form = document.querySelector('.store-contact__form');
  if (!form || !window.fetch) return;
  const fields = [...form.querySelectorAll('[required]')];
  const button = form.querySelector('button[type=submit]');
  const failure = form.querySelector('.store-contact__failure');
  const panel = form.querySelector('.store-contact__panel');
  form.noValidate = true;

  function setError(field, message) {
    const hint = document.getElementById('error-' + field.name);
    hint.textContent = message;
    if (message) {
      field.setAttribute('aria-invalid', 'true');
      field.setAttribute('aria-describedby', hint.id);
    } else {
      field.removeAttribute('aria-invalid');
      field.removeAttribute('aria-describedby');
    }
  }

  function localError(field) {
    if (!field.value.trim()) return 'Please fill in this field.';
    return field.validity.typeMismatch ? 'Please enter a valid email address.' : '';
  }

  for (const field of fields) {
    field.addEventListener('input', () => {
      if (field.hasAttribute('aria-invalid')) setError(field, localError(field));
    });
  }

  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (button.disabled || panel.classList.contains('is-sent')) return;
    failure.textContent = '';
    for (const field of fields) setError(field, localError(field));
    const firstInvalid = fields.find(field => field.hasAttribute('aria-invalid'));
    if (firstInvalid) {
      firstInvalid.focus();
      return;
    }

    button.disabled = true;
    try {
      const response = await fetch(form.action, {
        method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' }
      });
      if (response.status === 403) {
        failure.textContent = 'Your session has expired. Refresh the page and try again.';
        return;
      }
      const result = await response.json();
      if (response.status === 422) {
        for (const field of fields) setError(field, result.errors[field.name] || '');
        form.querySelector('[aria-invalid=true]')?.focus();
        return;
      }
      if (!response.ok || !result.sent) throw new Error('Submission failed');
      panel.classList.add('is-sent');
      panel.querySelector('.store-contact__fields').inert = true;
      const thanks = panel.querySelector('.store-contact__thanks');
      thanks.setAttribute('aria-hidden', 'false');
      thanks.querySelector('h3').focus({ preventScroll: true });
    } catch {
      failure.textContent = 'Your message could not be sent. Please try again.';
    } finally {
      button.disabled = false;
    }
  });
})();
