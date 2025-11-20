(function(){
  function slugify(input){
    if (input == null) return '';
    var str = String(input).trim();
    if (str.normalize){
      str = str.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    }
    return str.toLowerCase()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/-{2,}/g, '-')
      .replace(/^-+|-+$/g, '');
  }

  function buildEntryFromCard(card){
    var name = card.dataset.serviceName || (card.querySelector('.service-card__name') ? card.querySelector('.service-card__name').textContent.trim() : 'Servicio');
    var category = card.dataset.serviceCategory || '';
    var categorySlug = card.dataset.serviceCategoryId || (category ? slugify(category) : 'general');
    var serviceSlug = card.dataset.serviceSlug || slugify(name);
    var key = categorySlug ? categorySlug + '::' + serviceSlug : serviceSlug;
    return {
      key: key,
      value: key,
      name: name,
      category: category,
      categorySlug: categorySlug,
      serviceSlug: serviceSlug,
      label: category ? name + ' — ' + category : name,
      card: card
    };
  }

  function initServicesSelection(){
  var panel = document.getElementById('services-selection');
  if (!panel) return;
  // allow re-initialization when navigating back (we avoid double-binding at the card level)
  var wasBound = panel.dataset.selectionBound === '1';

    // If DOM is still painting and cards aren't present yet, retry a few times.
    var retry = parseInt(panel.dataset.selectionRetry || '0', 10) || 0;
    var listEl = panel.querySelector('[data-selection-list]');
    var emptyEl = panel.querySelector('[data-selection-empty]');
    var countEl = panel.querySelector('[data-selection-count]');
    var clearBtn = panel.querySelector('[data-selection-clear]');
    var ctaEl = panel.querySelector('[data-selection-cta]');
    var titleEl = panel.querySelector('.services-selection__title');
    var cards = Array.from(document.querySelectorAll('.service-card'));

    if (!listEl || !emptyEl || !ctaEl || cards.length === 0){
      // allow up to 10 retries (total ~500ms)
      if (retry < 10){
        panel.dataset.selectionRetry = String(retry + 1);
        setTimeout(initServicesSelection, 50);
        return;
      }
      // give up and mark bound to avoid spamming
        panel.dataset.selectionBound = '1';
        panel._selectedMap = new Map(); // Initialize selected map
      console.debug('[services-selection] init aborted: required nodes not found after retries');
      return;
    }

    panel.dataset.selectionBound = '1';

      // Persist selection map on the panel so re-initializations (view transitions)
      // keep the current selections instead of losing them.
      var selected = panel._selectedMap || new Map();
      panel._selectedMap = selected;
    var baseCtaHref = ctaEl.getAttribute('href') || '/contactanos';

    function updateCta(items){
      if (!ctaEl) return;
      var url = new URL(baseCtaHref, window.location.origin);
      var labels = items.map(function(item){ return item.label; });
      var values = items.map(function(item){ return item.value; });

      if (labels.length){
        url.searchParams.set('servicios', labels.join('; '));
      } else {
        url.searchParams.delete('servicios');
      }

      if (values.length){
        url.searchParams.set('servicios_id', values.join(','));
      } else {
        url.searchParams.delete('servicios_id');
      }

      ctaEl.href = url.toString();

      if (items.length === 0){
        ctaEl.setAttribute('aria-disabled', 'true');
        ctaEl.setAttribute('tabindex', '-1');
        ctaEl.classList.remove('is-active');
      } else {
        ctaEl.removeAttribute('aria-disabled');
        ctaEl.removeAttribute('tabindex');
        ctaEl.classList.add('is-active');
      }
    }

    function deselectByKey(key){
      var entry = selected.get(key);
      if (!entry) return;
      selected.delete(key);
      if (entry.card) entry.card.classList.remove('is-selected');
      refreshPanel();
    }

    function refreshPanel(){
      var items = Array.from(selected.values());
      listEl.innerHTML = '';

      if (items.length === 0){
        panel.classList.remove('is-visible');
        panel.setAttribute('aria-hidden', 'true');
        emptyEl.hidden = false;
        if (countEl) countEl.textContent = 'Elige varias tarjetas y envíanos tu consulta.';
        if (titleEl) titleEl.textContent = 'Tu selección';
        updateCta(items);
        return;
      }

      panel.classList.add('is-visible');
      panel.setAttribute('aria-hidden', 'false');
      emptyEl.hidden = true;

      if (titleEl) titleEl.textContent = 'Tu selección (' + items.length + ')';
      if (countEl) countEl.textContent = 'Puedes quitar servicios tocando el ícono ×.';

      items.forEach(function(item){
        var li = document.createElement('li');
        li.className = 'services-selection__item';
        li.setAttribute('data-selection-key', item.key);

        var info = document.createElement('div');
        info.className = 'services-selection__item-info';

        var title = document.createElement('h3');
        title.className = 'services-selection__item-title';
        title.textContent = item.name;
        info.appendChild(title);

        if (item.category){
          var meta = document.createElement('p');
          meta.className = 'services-selection__item-meta';
          meta.textContent = item.category;
          info.appendChild(meta);
        }

        var removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'services-selection__remove';
        removeBtn.setAttribute('aria-label', 'Quitar ' + item.name + ' de la selección');
        removeBtn.innerHTML = '&times;';
        removeBtn.addEventListener('click', function(e){
          e.stopPropagation();
          deselectByKey(item.key);
        });

        li.appendChild(info);
        li.appendChild(removeBtn);
        listEl.appendChild(li);
      });

      updateCta(items);
    }

    function toggleCard(card){
      var entry = buildEntryFromCard(card);
      if (!entry || !entry.key) return;

      if (selected.has(entry.key)) {
        deselectByKey(entry.key);
        return;
      }

      selected.set(entry.key, entry);
      if (entry.card) entry.card.classList.add('is-selected');
      refreshPanel();
    }

    // Attach handlers to cards but avoid double-binding when this initializer runs multiple times
    cards.forEach(function(card){
      if (card.dataset.selectionListenerBound === '1') return;
      card.dataset.selectionListenerBound = '1';

      card.addEventListener('pointerdown', function(e){
        try { card.dataset.lastPointer = e.pointerType || 'mouse'; } catch (err) { /* ignore */ }
      });

      card.addEventListener('click', function(){
        toggleCard(card);
        if (card.dataset.lastPointer === 'mouse'){
          var leaveHandler = function(){
            try { card.blur(); } catch (err) { /* ignore */ }
            card.removeEventListener('mouseleave', leaveHandler);
            delete card.dataset.lastPointer;
          };
          card.addEventListener('mouseleave', leaveHandler);
        }
      });

      card.addEventListener('keydown', function(e){
        if (e.key === 'Enter' || e.key === ' '){
          e.preventDefault();
          toggleCard(card);
        }
      });
    });

    if (clearBtn && clearBtn.dataset.selectionClearBound !== '1'){
      clearBtn.dataset.selectionClearBound = '1';
      clearBtn.addEventListener('click', function(){
        if (selected.size === 0) return;
        selected.forEach(function(entry){
          if (entry.card) entry.card.classList.remove('is-selected');
        });
        selected.clear();
        refreshPanel();
      });
    }

    refreshPanel();
  }

  window.initServicesSelection = initServicesSelection;

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initServicesSelection);
  } else {
    initServicesSelection();
  }
})();
