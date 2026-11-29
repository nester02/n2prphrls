const invalidField = document.querySelector('[aria-invalid="true"]');
if (invalidField) invalidField.focus();

const categorySelect = document.getElementById('catalog-category');
if (categorySelect) {
  const form = categorySelect.form;
  categorySelect.addEventListener('change', () => form.requestSubmit());
  form.querySelector('button[type="submit"]').hidden = true;
}
