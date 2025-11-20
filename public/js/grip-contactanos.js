(function(){
  // Initialize one widget per [data-service-select]
  var roots = document.querySelectorAll('[data-service-select]');
  if (!roots || !roots.length) return;
  function isMobileViewport(){
    if (window.matchMedia) return window.matchMedia('(max-width: 722px)').matches;
    return window.innerWidth <= 722;
  }

  roots.forEach(function(root){
    // Prefer data-attributes to avoid duplicate ID collisions when multiple instances exist on the page.
    var toggle = root.querySelector('[data-service-toggle]') || root.querySelector('#service-toggle') || root.querySelector('.custom-select__button');
    var panel = root.querySelector('[data-service-panel]') || root.querySelector('#service-panel');
    var search = root.querySelector('[data-service-search]') || root.querySelector('#service-search');
    var list = root.querySelector('[data-service-list]') || root.querySelector('#service-list');
    var hiddenWrap = root.querySelector('[data-servicio-hidden-wrap]') || root.querySelector('#servicio-hidden-wrap');
    var closeBtn = root.querySelector('.custom-select__close');
    var noresults = root.querySelector('.custom-select__noresults');
    var error = root.querySelector('.custom-select__error') || (function(){ var d = document.createElement('div'); d.className='custom-select__error'; d.setAttribute('aria-live','polite'); d.textContent='Por favor selecciona un servicio.'; root.appendChild(d); return d; })();

    var items = Array.from(list ? list.querySelectorAll('.custom-select__item') : []);
    var activeIndex = -1;
    var selected = new Map();

    function refreshItems(){ items = Array.from(list.querySelectorAll('.custom-select__item')).filter(function(i){ return i.style.display !== 'none'; }); }

    function positionPanelInBody(){
      try{
        var rect = toggle.getBoundingClientRect();
        var spaceBelow = window.innerHeight - rect.bottom;
        var spaceAbove = rect.top;
  // preferHeight is the height we would like the panel to be if possible
  var preferHeight = Math.min(320, Math.floor(window.innerHeight * 0.6));
  // Force opening downward: always position the panel below the toggle.

        var left = rect.left + window.pageXOffset;
        var viewportWidth = window.innerWidth;
        var maxWidth = Math.max(280, Math.min(520, viewportWidth - 32));
        var width = Math.min(Math.max(rect.width, 320), maxWidth);

        // Always set inline positioning when panel is moved to body so CSS rules like
        // `left:0; right:0` don't force full-width. Use inline top/left and width.
        panel.style.right = 'auto';
        var desiredLeft = rect.right + window.pageXOffset - width;
        var minLeft = window.pageXOffset + 16;
        var maxLeft = window.pageXOffset + viewportWidth - width - 16;
        var clampedLeft = Math.max(minLeft, Math.min(desiredLeft, maxLeft));
        panel.style.left = clampedLeft + 'px';
        panel.style.width = width + 'px';

        // Position below the toggle. If there's not enough space below, clamp
        // the panel height so it fits and becomes scrollable, but still stays
        // visually attached below the toggle.
        var maxHeight = Math.max(120, spaceBelow - 40);
        // If spaceBelow is very small (e.g. negative), allow a reasonable max
        // by using preferHeight but never exceed viewport.
        var computedMax = Math.min(Math.max(maxHeight, Math.min(preferHeight, Math.floor(window.innerHeight * 0.8))), Math.floor(window.innerHeight * 0.95));
        panel.style.top = (rect.bottom + window.pageYOffset + 8) + 'px';
        panel.style.maxHeight = computedMax + 'px';
        panel.style.transformOrigin = 'top center';
        panel.classList.remove('open-up');
      } catch(e) {
        panel.style.top = '';
        panel.style.left = '';
        panel.style.width = '';
        panel.style.maxHeight = '320px';
        panel.classList.remove('open-up');
      }
    }

    function openPanel(){
      if (panel.parentElement !== document.body) document.body.appendChild(panel);
      panel.hidden = false;
      toggle.setAttribute('aria-expanded','true');
      search && (search.value = '');
      filter('');
      refreshItems();
      activeIndex = -1;
      positionPanelInBody();
      setTimeout(function(){ if (search) search.focus(); },30);
    }
    function closePanel(){ panel.hidden = true; toggle.setAttribute('aria-expanded','false'); activeIndex = -1; updateActive(); }

    function updateActive(){ Array.from(list.querySelectorAll('.custom-select__item')).forEach(function(li, idx){ if (idx===activeIndex) { li.classList.add('active'); li.setAttribute('aria-selected','true'); li.scrollIntoView({block:'nearest'}); } else { li.classList.remove('active'); li.setAttribute('aria-selected','false'); } }); }

    function updateButtonLabel(){
      var btnLabel = root.querySelector('[data-service-value]') || root.querySelector('#service-value') || root.querySelector('.custom-select__button span');
      if (!btnLabel) return;
      if (selected.size === 0) btnLabel.textContent = 'Selecciona un servicio';
      else if (selected.size === 1 && !isMobileViewport()) btnLabel.textContent = Array.from(selected.values())[0];
      else btnLabel.textContent = selected.size + ' servicios seleccionados';
      var summary = root.querySelector('[data-service-summary]') || root.querySelector('#service-summary'); if (summary) summary.textContent = btnLabel.textContent;
    }

    function createHiddenInput(value){
      var ih = document.createElement('input');
      ih.type = 'hidden';
      ih.name = 'servicio[]';
      ih.value = value;
      ih.dataset.servicioValue = value;
      hiddenWrap.appendChild(ih);
      return ih;
    }

    function removeHiddenInput(value){
      var ih = hiddenWrap.querySelector('input[name="servicio[]"][value="'+value+'"]');
      if (ih) ih.remove();
    }

    function toggleSelect(li){
      var value = li.dataset.value;
      var title = li.querySelector('.item-title').textContent.trim();
      if (selected.has(value)){
        selected.delete(value);
        li.setAttribute('aria-selected','false');
        li.classList.remove('active');
        removeHiddenInput(value);
      } else {
        selected.set(value, title);
        li.setAttribute('aria-selected','true');
        li.classList.add('active');
        createHiddenInput(value);
      }
      error.style.display='none';
      updateButtonLabel();
    }

    function filter(q){ q = (q||'').trim().toLowerCase(); var any=false; Array.from(list.querySelectorAll('.custom-select__item')).forEach(function(li){ var txt = (li.querySelector('.item-title').textContent + ' ' + (li.querySelector('.item-desc')? li.querySelector('.item-desc').textContent : '')).toLowerCase(); var show = txt.indexOf(q) !== -1; li.style.display = show ? '' : 'none'; if (show) any = true; }); if (noresults) noresults.style.display = any ? 'none' : ''; refreshItems(); }

    toggle.addEventListener('click', function(e){ if (panel.hidden) openPanel(); else closePanel(); });
    closeBtn && closeBtn.addEventListener('click', closePanel);

    list.addEventListener('click', function(e){ var li = e.target.closest('.custom-select__item'); if (!li) return; toggleSelect(li); });

    search && search.addEventListener('input', function(){ filter(this.value); });

    search && search.addEventListener('keydown', function(e){ if (e.key==='ArrowDown' || e.key==='ArrowUp'){ e.preventDefault(); if (!items.length) return; if (e.key==='ArrowDown'){ activeIndex = Math.min(items.length-1, activeIndex+1); } else { activeIndex = Math.max(0, activeIndex-1); } updateActive(); items[activeIndex].focus(); } if (e.key==='Enter'){ e.preventDefault(); if (activeIndex>=0 && items[activeIndex]) toggleSelect(items[activeIndex]); }
      if (e.key==='Escape') closePanel(); });

    items.forEach(function(li, idx){ li.tabIndex = 0; li.addEventListener('keydown', function(e){ if (e.key==='Enter' || e.key===' ') { e.preventDefault(); toggleSelect(li); } if (e.key==='ArrowDown'){ e.preventDefault(); var next = items[Math.min(items.length-1, idx+1)]; next && next.focus(); } if (e.key==='ArrowUp'){ e.preventDefault(); var prev = items[Math.max(0, idx-1)]; prev && prev.focus(); } if (e.key==='Escape') { closePanel(); toggle.focus(); } }); });

    var form = root.closest('form'); if (form){ form.addEventListener('submit', function(e){ var count = hiddenWrap.querySelectorAll('input[name="servicio[]"]').length; if (count === 0){ e.preventDefault(); error.style.display='block'; openPanel(); search && search.focus(); } }); }

    document.addEventListener('click', function(e){ if (!root.contains(e.target) && !panel.contains(e.target)) closePanel(); });

    window.addEventListener('resize', function(){ if (!panel.hidden) positionPanelInBody(); });
    window.addEventListener('scroll', function(){ if (!panel.hidden) positionPanelInBody(); }, true);

  });
})();
