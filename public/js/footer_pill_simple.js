// Simple script to position the footer pill above the footer while keeping it
// part of the document (not fixed). It moves the pill element to the end of
// body and positions it absolutely so it won't be hidden by local stacking
// contexts created in intermediate sections.

(() => {
  function ready(fn){
    if(document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  ready(() => {
    const pill = document.getElementById('footer-pill');
    const footer = document.querySelector('.site-footer');
    if(!pill || !footer) return;
    // Keep pill inside footer; rely on CSS positioning, no JS repositioning needed.
  });
})();
