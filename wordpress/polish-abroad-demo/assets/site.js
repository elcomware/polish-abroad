function startPolishAbroadPreview(){
 document.querySelectorAll('.demo-form:not(.pa-test-form)').forEach(form=>{const validate=event=>{event.preventDefault();if(!form.reportValidity())return;form.querySelector('.form-result').textContent=form.dataset.lang==='pl'?'Formularz został sprawdzony. To demonstracja: nic nie zapisano ani nie wysłano.':'The form passed validation. This is a demonstration: nothing was stored or sent.';form.reset();};form.addEventListener('submit',validate);const btn=form.querySelector('button');if(btn){btn.type='button';btn.addEventListener('click',validate);}});
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',startPolishAbroadPreview);else startPolishAbroadPreview();
