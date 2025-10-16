(function(){
  function qs(sel, ctx){ return (ctx||document).querySelector(sel); }
  function qsa(sel, ctx){ return Array.from((ctx||document).querySelectorAll(sel)); }

  document.addEventListener('submit', function(e){
    var form = e.target;
    if(form.matches('[data-validate="auth"]')){
      var email = qs('input[name="email"]', form);
      var password = qs('input[name="password"]', form);
      var errs = [];
      if(!email.value || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email.value)) errs.push('Valid email required');
      if(!password.value || password.value.length < 6) errs.push('Password must be at least 6 chars');
      if(errs.length){
        e.preventDefault();
        alert(errs.join('\n'));
      }
    }
  });
})();
