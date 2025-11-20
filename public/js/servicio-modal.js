(function(){
  var RAW_SERVICE_DATA = {
    'Servicios Judiciales': [
      'Estudio de título',
      'Tramitación de posesión efectiva',
      'Redacción y protocolización de escrituras',
      'Inscripción y trámites en Conservador de Bienes Raíces',
      'Regularización de servidumbres y derechos de paso',
      'Contratos inmobiliarios (arrendamiento, promesas, etc.)',
      'Demandas y procedimientos de saneamiento registral',
      'Gestión de particiones y acuerdos entre herederos'
    ],
    'Servicios Arquitectónicos': [
      'Visita Técnica',
      'Evaluación Normativa y Constructiva',
      'Informe de Factibilidad o Recomendaciones Básicas',
      'Visita Técnica y Levantamiento',
      'Planos Arquitectónicos Inmueble Original',
      'Planos Arquitectónicos Inmueble Actual para Regularizar',
      'Informe Normativo Básico',
      'Ingreso en DOM',
      'Seguimiento y Observaciones',
      'Visita Técnica + Levantamiento',
      'Revisión de Estado Legal y Normativo',
      'Informe Técnico del Inmueble',
      'Planos Tipo Inmobiliaria',
      'Render o Visualización para Publicación',
      'Asesoría en Valorización o Estrategia de Venta',
      'Planimetría Completa + Planimetría para Regularización',
      'Revisión Legal Final',
      'Ingreso DOM + Seguimiento'
    ]
  };

  var CATEGORY_DESCRIPTIONS = {
    'Servicios Judiciales': 'Asesoría y trámites legales inmobiliarios.',
    'Servicios Arquitectónicos': 'Regularización, planos y acompañamiento técnico.'
  };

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

  function normalizeLabel(str){
    if (!str) return '';
    var text = String(str).trim();
    if (text.normalize){
      text = text.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    }
    return text.toLowerCase().replace(/—/g, '-').replace(/\s+/g, ' ').trim();
  }

  var SERVICE_CATEGORIES = [];
  var CATEGORY_INDEX = {};
  var SERVICE_LOOKUP_BY_VALUE = {};
  var SERVICE_LOOKUP_BY_LABEL = {};
  var SERVICE_LOOKUP_BY_NORMALIZED = {};

  Object.keys(RAW_SERVICE_DATA).forEach(function(categoryName){
    var categoryId = slugify(categoryName);
    var category = {
      id: categoryId,
      label: categoryName,
      description: CATEGORY_DESCRIPTIONS[categoryName] || '',
      services: []
    };

    RAW_SERVICE_DATA[categoryName].forEach(function(serviceName){
      var serviceId = slugify(serviceName);
      var value = categoryId + '::' + serviceId;
      var label = serviceName + ' — ' + categoryName;
      var entry = {
        id: serviceId,
        name: serviceName,
        label: label,
        value: value,
        categoryId: categoryId,
        categoryLabel: categoryName
      };
      category.services.push(entry);
      SERVICE_LOOKUP_BY_VALUE[value] = entry;
      SERVICE_LOOKUP_BY_LABEL[label] = entry;
      SERVICE_LOOKUP_BY_NORMALIZED[normalizeLabel(label)] = entry;
    });

    SERVICE_CATEGORIES.push(category);
    CATEGORY_INDEX[categoryId] = category;
  });

  function createModal(){
    var existing = document.getElementById('services-dropdown');
    if (existing) return existing;

    var modal = document.createElement('div');
    modal.id = 'services-dropdown';
    modal.className = 'services-dropdown';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'false');
    modal.setAttribute('aria-hidden', 'true');
    modal.setAttribute('aria-labelledby', 'services-dropdown-title');

    var panel = document.createElement('div');
    panel.className = 'services-dropdown__panel';
    panel.setAttribute('role', 'document');

  var header = document.createElement('div');
  header.className = 'services-dropdown__header';

  var title = document.createElement('h3');
  title.id = 'services-dropdown-title';
  title.className = 'services-dropdown__title';
  title.textContent = 'Seleccionar servicio';
  header.appendChild(title);

    var grid = document.createElement('div');
    grid.className = 'services-dropdown__grid';
    grid.setAttribute('data-view', 'categories');

    SERVICE_CATEGORIES.forEach(function(category){
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'service-item';
      btn.setAttribute('data-value', category.id);
      btn.setAttribute('data-label', category.label);
      btn.setAttribute('aria-expanded', 'false');
      btn.innerHTML = '<strong>' + category.label + '</strong>' + (category.description ? '<div class="service-item__desc">' + category.description + '</div>' : '');
      grid.appendChild(btn);
    });

    panel.appendChild(grid);

    var subArea = document.createElement('div');
    subArea.className = 'services-dropdown__subarea';
    subArea.setAttribute('aria-hidden', 'true');
    panel.appendChild(subArea);

  // footer with clear and close buttons
    var clearBtn = document.createElement('button');
    clearBtn.type = 'button';
    clearBtn.className = 'services-dropdown__clear services-dropdown__clear--top';
    clearBtn.setAttribute('data-action', 'clear');
    clearBtn.setAttribute('aria-label', 'Limpiar selección');
    clearBtn.textContent = 'Limpiar selección';

    // footer contains only the cancel/close button now
    var footer = document.createElement('div');
    footer.className = 'services-dropdown__footer';

    var cancelBtn = document.createElement('button');
    cancelBtn.type = 'button';
    cancelBtn.className = 'services-dropdown__cancel';
    cancelBtn.setAttribute('data-action', 'close');
    cancelBtn.textContent = 'Cerrar';

    footer.appendChild(cancelBtn);
    panel.appendChild(footer);

    // append header (title + clear button) before grid
    header.appendChild(clearBtn);
    panel.insertBefore(header, grid);

    modal.appendChild(panel);
    modal.style.position = 'fixed';
    modal.style.minWidth = '240px';
    modal.style.zIndex = 300000;

    modal.addEventListener('click', function(e){
      var categoryBtn = e.target.closest('.service-item');
      if (categoryBtn){
        e.preventDefault();
        toggleCategory(modal, categoryBtn.getAttribute('data-value'));
        return;
      }

      var subBtn = e.target.closest('.service-subitem');
      if (subBtn){
        e.preventDefault();
        handleServiceClick(modal, subBtn);
        return;
      }

      var clearAction = e.target.closest('[data-action="clear"]');
      if (clearAction){
        e.preventDefault();
        clearSelection(modal);
        return;
      }

      var closeBtn = e.target.closest('[data-action="close"]');
      if (closeBtn){
        e.preventDefault();
        closeModal(modal);
        if (modal._toggle) modal._toggle.focus();
      }
    });

    document.body.appendChild(modal);
    return modal;
  }

  function trapFocus(modal){
    var focusable = modal.querySelectorAll('button, [href], input, textarea, [tabindex]:not([tabindex="-1"])');
    focusable = Array.prototype.filter.call(focusable, function(el){ return !el.hasAttribute('disabled'); });
    if (!focusable.length) return;
    var first = focusable[0];
    var last = focusable[focusable.length - 1];

    function onKey(e){
      if (e.key === 'Tab'){
        if (e.shiftKey){
          if (document.activeElement === first){
            e.preventDefault();
            last.focus();
          }
        } else if (document.activeElement === last){
          e.preventDefault();
          first.focus();
        }
      }

      if (e.key === 'Escape'){
        closeModal(modal);
        if (modal._toggle) modal._toggle.focus();
      }
    }

    modal._focusHandler = onKey;
    document.addEventListener('keydown', onKey);
  }

  function untrapFocus(modal){
    if (modal && modal._focusHandler){
      document.removeEventListener('keydown', modal._focusHandler);
      modal._focusHandler = null;
    }
  }

  function getValuesContainer(root){
    return root ? root.querySelector('#servicio-values') : null;
  }

  function getSelectedValues(root){
    var container = getValuesContainer(root);
    if (!container) return [];
    return Array.prototype.map.call(container.querySelectorAll('input[name="servicio[]"]'), function(input){
      return input.value;
    });
  }

  function isMobileViewport(){
    if (window.matchMedia) return window.matchMedia('(max-width: 722px)').matches;
    return window.innerWidth <= 722;
  }

  function updateToggleState(root){
    if (!root) return;
    var toggle = root.querySelector('#servicio-toggle');
    if (!toggle) return;
    var valuesContainer = getValuesContainer(root);
    var selections = valuesContainer ? Array.from(valuesContainer.querySelectorAll('input[name="servicio[]"]')) : [];

    if (selections.length === 0){
      toggle.textContent = 'Seleccionar servicio';
    } else if (selections.length === 1 && !isMobileViewport()){
      var label = selections[0].dataset.label || selections[0].dataset.fullLabel || selections[0].value;
      var category = selections[0].dataset.category || '';
      toggle.textContent = category ? label + ' — ' + category : label;
    } else {
      toggle.textContent = selections.length + ' servicios seleccionados';
    }

    try {
      var fieldWrap = (root.querySelector('.servicio-field') || toggle).closest('.field');
      if (fieldWrap){
        if (selections.length > 0){ fieldWrap.classList.add('filled'); }
        else { fieldWrap.classList.remove('filled'); }
      }
    } catch (err) { /* ignore */ }
  }

  function markCategoryCounts(modal, root){
    if (!modal || !root) return;
    var counts = {};
    getSelectedValues(root).forEach(function(value){
      var entry = SERVICE_LOOKUP_BY_VALUE[value];
      if (entry){
        counts[entry.categoryId] = (counts[entry.categoryId] || 0) + 1;
      }
    });

    modal.querySelectorAll('.service-item').forEach(function(btn){
      var catId = btn.getAttribute('data-value');
      var count = counts[catId] || 0;
      btn.classList.toggle('has-selection', count > 0);
      if (count > 0){ btn.setAttribute('data-selected-count', count); }
      else { btn.removeAttribute('data-selected-count'); }
    });
  }

  function updateCategoryActiveState(modal, activeId){
    modal.querySelectorAll('.service-item').forEach(function(btn){
      var isActive = btn.getAttribute('data-value') === activeId;
      btn.classList.toggle('is-active', !!isActive);
      btn.setAttribute('aria-expanded', isActive ? 'true' : 'false');
    });
  }

  function renderSubitems(modal, categoryId){
    var subArea = modal.querySelector('.services-dropdown__subarea');
    var category = CATEGORY_INDEX[categoryId];
    if (!subArea || !category) return;

    modal._currentCat = categoryId;
    modal._currentCatLabel = category.label;
    updateCategoryActiveState(modal, categoryId);

    var inner = document.createElement('div');
    inner.className = 'services-dropdown__subgrid';

    category.services.forEach(function(service){
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'service-subitem';
      btn.setAttribute('data-sub', service.id);
      btn.setAttribute('data-value', service.value);
      btn.setAttribute('data-label', service.name);
      // Show only the short name in the menu (strip any trailing ": description...")
      var shortName = String(service.name || '').split(':')[0].trim();
      if (!shortName) shortName = String(service.name || '').trim();
      btn.textContent = shortName;
      // keep full text available as tooltip / aria for accessibility
      btn.title = String(service.name || '');
      inner.appendChild(btn);
    });

    subArea.innerHTML = '';
    subArea.appendChild(inner);

    // mark category on subarea so CSS can adjust spacers for long lists (e.g. arquitectonicos)
    try {
      subArea.setAttribute('data-category', categoryId);
      if (categoryId === 'servicios-arquitectonicos'){
        subArea.classList.add('is-architect');
      } else {
        subArea.classList.remove('is-architect');
      }
    } catch (err) { /* ignore */ }

    var root = modal._root;
    if (root){
      var selectedValues = getSelectedValues(root);
      inner.querySelectorAll('.service-subitem').forEach(function(btn){
        var value = btn.getAttribute('data-value');
        if (selectedValues.indexOf(value) !== -1){
          btn.classList.add('selected');
        }
      });
    }

    subArea.setAttribute('aria-hidden', 'false');
    requestAnimationFrame(function(){ subArea.classList.add('is-open'); });

    setTimeout(function(){
      var first = inner.querySelector('.service-subitem');
      if (first) first.focus();
    }, 80);
  }

  function clearSubarea(modal){
    var subArea = modal.querySelector('.services-dropdown__subarea');
    if (!subArea) return;
    subArea.classList.remove('is-open');
    subArea.setAttribute('aria-hidden', 'true');
    subArea.innerHTML = '';
    // remove any category markers we added
    try { subArea.removeAttribute('data-category'); subArea.classList.remove('is-architect'); } catch (err) { /* ignore */ }
  }

  function toggleCategory(modal, categoryId){
    if (!modal) return;
    if (modal._currentCat === categoryId){
      modal._currentCat = null;
      modal._currentCatLabel = null;
      updateCategoryActiveState(modal, null);
      clearSubarea(modal);
      return;
    }

    renderSubitems(modal, categoryId);
  }

  function setSelection(root, entry, shouldSelect, domBtn, modal){
    var container = getValuesContainer(root);
    if (!container || !entry) return;
    var existing = container.querySelector('input[name="servicio[]"][value="' + entry.value + '"]');

    if (shouldSelect){
      if (!existing){
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'servicio[]';
        input.value = entry.value;
        input.dataset.label = entry.name;
        input.dataset.category = entry.categoryLabel;
        input.dataset.fullLabel = entry.label;
        container.appendChild(input);
      }
      if (domBtn) domBtn.classList.add('selected');
    } else {
      if (existing) existing.remove();
      if (domBtn) domBtn.classList.remove('selected');
    }

    updateToggleState(root);
    if (modal) markCategoryCounts(modal, root);
  }

  function toggleService(root, entry, domBtn, modal){
    var container = getValuesContainer(root);
    if (!container || !entry) return;
    var existing = container.querySelector('input[name="servicio[]"][value="' + entry.value + '"]');
    var shouldSelect = !existing;
    setSelection(root, entry, shouldSelect, domBtn, modal);
  }

  function handleServiceClick(modal, subBtn){
    if (!modal || !subBtn) return;
    var root = modal._root;
    if (!root) return;
    var value = subBtn.getAttribute('data-value');
    var entry = SERVICE_LOOKUP_BY_VALUE[value];
    if (!entry){
      var categoryId = modal._currentCat;
      var category = CATEGORY_INDEX[categoryId];
      if (category){
        entry = category.services.find(function(item){ return item.id === subBtn.getAttribute('data-sub'); });
      }
    }
    if (!entry) return;
    toggleService(root, entry, subBtn, modal);
  }

  function clearSelection(modal){
    if (!modal) return;
    var root = modal._root;
    if (!root) return;
    var container = getValuesContainer(root);
    if (container){
      Array.prototype.slice.call(container.querySelectorAll('input[name="servicio[]"]')).forEach(function(i){ i.remove(); });
    }

    // Clear UI states inside modal
    try {
      modal.querySelectorAll('.service-subitem.selected').forEach(function(btn){ btn.classList.remove('selected'); });
      modal.querySelectorAll('.service-item.has-selection').forEach(function(btn){ btn.classList.remove('has-selection'); btn.removeAttribute('data-selected-count'); });
    } catch (err) { /* ignore */ }

    updateToggleState(root);
    markCategoryCounts(modal, root);

    // Also remove any prefill query params so selections don't reappear after reload
    try {
      var url = new URL(window.location.href);
      var changed = false;
      if (url.searchParams.has('servicios_id')){ url.searchParams.delete('servicios_id'); changed = true; }
      if (url.searchParams.has('servicios')){ url.searchParams.delete('servicios'); changed = true; }
      if (changed){
        // Use replaceState so we don't create a new history entry
        var newUrl = url.pathname + (url.searchParams.toString() ? ('?' + url.searchParams.toString()) : '') + url.hash;
        window.history.replaceState({}, document.title, newUrl);
      }
    } catch (err) { /* ignore silently */ }

    // Clear cached prefill entries so future opens don't reuse stale data
    try { PREFILL_CACHE = undefined; } catch (e) { /* ignore */ }
  }

  var PREFILL_CACHE;

  function getPrefillEntries(){
    if (PREFILL_CACHE !== undefined) return PREFILL_CACHE;
    var params = new URLSearchParams(window.location.search);
    var entries = [];
    var seen = new Set();

    function addEntry(entry){
      if (!entry || seen.has(entry.value)) return;
      seen.add(entry.value);
      entries.push(entry);
    }

    var slugParam = params.get('servicios_id');
    if (slugParam){
      slugParam.split(',').map(function(part){ return part.trim(); }).forEach(function(value){
        if (!value) return;
        addEntry(SERVICE_LOOKUP_BY_VALUE[value]);
      });
    }

    if (entries.length === 0){
      var labelsParam = params.get('servicios');
      if (labelsParam){
        labelsParam.split(';').map(function(part){ return part.trim(); }).forEach(function(label){
          if (!label) return;
          var direct = SERVICE_LOOKUP_BY_LABEL[label] || SERVICE_LOOKUP_BY_NORMALIZED[normalizeLabel(label)];
          addEntry(direct);
        });
      }
    }

    PREFILL_CACHE = entries;
    return entries;
  }

  function prefillFromUrl(root){
    if (!root || root.dataset.prefillApplied === '1') return;
    root.dataset.prefillApplied = '1';
    var selections = getPrefillEntries();
    if (!selections || selections.length === 0) return;
    selections.forEach(function(entry){
      setSelection(root, entry, true, null, null);
    });
  }

  function openModal(modal){
    var root = modal._root;
    if (!root) return;
    var toggle = root.querySelector('#servicio-toggle');
    if (!toggle) return;
    modal._toggle = toggle;

    function updatePosition(){
      var rect = toggle.getBoundingClientRect();
      modal.style.left = rect.left + 'px';
      modal.style.top = rect.bottom + 6 + 'px';
      modal.style.minWidth = Math.max(rect.width, 260) + 'px';
    }

    updatePosition();
    modal.setAttribute('aria-hidden', 'false');
    modal.classList.add('is-open');
    window.setTimeout(function(){ modal.classList.add('is-visible'); }, 10);

    var first = modal.querySelector('.service-item');
    first && first.focus();

    trapFocus(modal);
    markCategoryCounts(modal, root);
    updateCategoryActiveState(modal, null);
    clearSubarea(modal);

    try {
      var fieldWrap = (root.querySelector('.servicio-field') || toggle).closest('.field');
      if (fieldWrap) fieldWrap.classList.add('filled');
    } catch (err) { /* ignore */ }

    modal._rafPending = false;
    modal._onScroll = function(){
      if (modal._rafPending) return;
      modal._rafPending = true;
      window.requestAnimationFrame(function(){
        updatePosition();
        modal._rafPending = false;
      });
    };

    window.addEventListener('scroll', modal._onScroll, true);
    window.addEventListener('resize', modal._resizeHandler = function(){ closeModal(modal); });

    modal._outsideHandler = function(e){
      var rootNode = modal._root || document;
      if (!modal.contains(e.target) && !rootNode.contains(e.target)){
        closeModal(modal);
      }
    };
    document.addEventListener('click', modal._outsideHandler, true);

    updatePosition();
  }

  function closeModal(modal){
    if (!modal) return;
    modal.classList.remove('is-visible');
    modal.setAttribute('aria-hidden', 'true');
    modal.classList.remove('is-open');
    untrapFocus(modal);

    try {
      if (modal._outsideHandler) document.removeEventListener('click', modal._outsideHandler, true);
      if (modal._resizeHandler) window.removeEventListener('resize', modal._resizeHandler);
      if (modal._onScroll) window.removeEventListener('scroll', modal._onScroll, true);
    } catch (err) { /* ignore */ }

    modal._outsideHandler = null;
    modal._resizeHandler = null;
    modal._onScroll = null;
    modal._rafPending = false;

    try {
      var root = modal._root;
      var container = getValuesContainer(root);
      var hasValues = container && container.querySelector('input[name="servicio[]"]');
      var fieldWrap = root && (root.querySelector('.servicio-field') || root.querySelector('#servicio-toggle'));
      fieldWrap = fieldWrap ? fieldWrap.closest('.field') : null;
      if (fieldWrap && !hasValues){ fieldWrap.classList.remove('filled'); }
    } catch (err) { /* ignore */ }

    modal._currentCat = null;
    modal._currentCatLabel = null;
  }

  function initServicioField(root){
    if (!root || root.dataset.servicioBound === '1') return;
    root.dataset.servicioBound = '1';

    var toggle = root.querySelector('#servicio-toggle');
    var valuesContainer = getValuesContainer(root);
    if (!toggle || !valuesContainer) return;

    var modal = createModal();

    toggle.addEventListener('click', function(){
      var isOpen = modal.classList.contains('is-open') && modal._root === root;
      if (isOpen){
        closeModal(modal);
        toggle.focus();
        return;
      }

      modal._root = root;
      modal._toggle = toggle;
      prefillFromUrl(root);
      markCategoryCounts(modal, root);
      openModal(modal);
    });

    prefillFromUrl(root);
    updateToggleState(root);
  }

  function initServicioModal(scope){
    var context = scope || document;
    Array.prototype.forEach.call(context.querySelectorAll('.servicio-field'), initServicioField);
  }

  window.initServicioModal = initServicioModal;

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function(){ initServicioModal(document); });
  } else {
    initServicioModal(document);
  }
})();
