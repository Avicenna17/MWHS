document.addEventListener('DOMContentLoaded', function(){
  var grid = document.getElementById('article-grid');
  if(!grid) return;
  var items = Array.prototype.slice.call(grid.querySelectorAll('.article-item'));
  var pageInfo = document.getElementById('page-info');
  var prevBtn = document.getElementById('prev-page');
  var nextBtn = document.getElementById('next-page');

  // items per page: choose 8 (4 cols x 2 rows) — responsive grid will control columns
  var perPage = 8;
  var current = 1;
  var totalPages = Math.max(1, Math.ceil(items.length / perPage));

  function render(){
    var start = (current-1)*perPage;
    var end = start + perPage;
    items.forEach(function(it, idx){
      if(idx >= start && idx < end){ it.style.display = ''; }
      else { it.style.display = 'none'; }
    });
    pageInfo.textContent = 'Page ' + current + ' / ' + totalPages;
    prevBtn.disabled = current <= 1;
    nextBtn.disabled = current >= totalPages;
    if(prevBtn.disabled) prevBtn.classList.add('btn-outline-secondary'); else prevBtn.classList.remove('btn-outline-secondary');
  }

  prevBtn.addEventListener('click', function(e){ e.preventDefault(); if(current>1){ current--; render(); window.scrollTo({top: grid.getBoundingClientRect().top + window.scrollY - 80, behavior: 'smooth'}); } });
  nextBtn.addEventListener('click', function(e){ e.preventDefault(); if(current<totalPages){ current++; render(); window.scrollTo({top: grid.getBoundingClientRect().top + window.scrollY - 80, behavior: 'smooth'}); } });

  // init
  render();
});
