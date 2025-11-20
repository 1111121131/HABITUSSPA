
(function(){
  function init() {
    const fields = document.querySelectorAll('.contact-form .field');
    if(!fields.length) return;

    fields.forEach(field => {
      const input = field.querySelector('input, textarea');
      if(!input) return;

      const check = () => {
        if(input.value && input.value.trim() !== '') field.classList.add('filled');
        else field.classList.remove('filled');
      };

      // init state
      check();

      input.addEventListener('input', check);
      input.addEventListener('change', check);

      input.addEventListener('focus', () => field.classList.add('focused'));
      input.addEventListener('blur', () => field.classList.remove('focused'));
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
