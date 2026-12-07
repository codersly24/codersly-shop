/* Reviews: show only first 5, rest hidden under See more (ES5-safe) */
(function(){
  function ready(fn){
    if(document.readyState === 'loading'){
      document.addEventListener('DOMContentLoaded', fn);
    }else{
      fn();
    }
  }

  function qs(sel, ctx){ return (ctx || document).querySelector(sel); }

  ready(function(){
    // Only on product pages where #reviews exists
    var reviews = qs('#reviews');
    if(!reviews) return;

    var list = qs('#reviews #comments ol.commentlist');
    if(!list) return;

    var items = list.children;
    if(!items || items.length <= 5) return;

    // hide items beyond 5
    var i;
    for(i=5; i<items.length; i++){
      if(items[i] && items[i].classList){
        items[i].classList.add('bt-hidden');
      }
    }

    // create toggle button
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'bt-reviews-toggle';
    btn.setAttribute('aria-expanded','false');
    btn.textContent = 'See more reviews';

    btn.onclick = function(){
      var expanded = btn.getAttribute('aria-expanded') === 'true';
      if(expanded){
        // collapse
        for(i=5; i<items.length; i++){
          if(items[i] && items[i].classList){
            items[i].classList.add('bt-hidden');
          }
        }
        btn.setAttribute('aria-expanded','false');
        btn.textContent = 'See more reviews';
      }else{
        // expand
        for(i=5; i<items.length; i++){
          if(items[i] && items[i].classList){
            items[i].classList.remove('bt-hidden');
          }
        }
        btn.setAttribute('aria-expanded','true');
        btn.textContent = 'See less';
      }
    };

    // insert button after list
    if(list.parentNode){
      list.parentNode.appendChild(btn);
    }
  });
})();
