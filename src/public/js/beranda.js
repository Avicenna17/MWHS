document.addEventListener('DOMContentLoaded', function(){
  var buttons = document.querySelectorAll('.btn-explore');
  buttons.forEach(function(btn){
    btn.addEventListener('click', function(e){
      e.preventDefault();
      // short pressed animation then scroll or redirect
      btn.classList.add('pressed');
      setTimeout(function(){
        btn.classList.remove('pressed');
        var targetSelector = btn.getAttribute('data-target') || '#features';
        var target = document.querySelector(targetSelector);
        if(target){
          target.scrollIntoView({ behavior: 'smooth' });
        } else {
          window.location.href = '/layanan';
        }
      }, 150);
    });
  });
});
