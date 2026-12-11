document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.pa-test-form').forEach(function (form) {
    form.addEventListener('submit', function (event) { event.preventDefault(); });
    const button = form.querySelector('[data-demo-submit]');
    if (!button) return;
    button.addEventListener('click', function () {
      if (!form.reportValidity()) return;
      form.querySelector('.form-result').textContent = form.dataset.lang === 'pl'
        ? 'Formularz został sprawdzony. To demonstracja: nic nie zapisano ani nie wysłano.'
        : 'The form passed validation. This is a demonstration: nothing was stored or sent.';
      form.reset();
    });
  });
});

