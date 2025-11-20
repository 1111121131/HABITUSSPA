// Mark early that the script file was requested (helps debugging when execution is blocked)
try { document.documentElement.setAttribute('data-contactanos-form-js', 'requested'); } catch(e) {}

(function () {
    var BASE_ANIMATE_DURATION_MS = 200;
    var CLEANUP_EXTRA_BUFFER_MS = 220;

    function applyGlobalAnimateDuration() {
        try {
            var root = document.documentElement;
            if (!root) return;
            var target = BASE_ANIMATE_DURATION_MS + 'ms';
            if (root.style.getPropertyValue('--animate-duration') !== target) {
                root.style.setProperty('--animate-duration', target);
            }
        } catch (e) {}
    }

    function readAnimateDurationMs(el) {
        try {
            var value = window.getComputedStyle(el).getPropertyValue('--animate-duration');
            if (!value) return NaN;
            value = value.trim();
            if (!value) return NaN;
            if (value.endsWith('ms')) {
                return parseFloat(value);
            }
            if (value.endsWith('s')) {
                return parseFloat(value) * 1000;
            }
            var numeric = parseFloat(value);
            return isNaN(numeric) ? NaN : numeric;
        } catch (e) {
            return NaN;
        }
    }

    function computeCleanupDelay(el) {
        var duration = readAnimateDurationMs(el);
        if (!(duration > 0)) {
            duration = BASE_ANIMATE_DURATION_MS;
        }
        return Math.max(duration + CLEANUP_EXTRA_BUFFER_MS, 480);
    }

    applyGlobalAnimateDuration();
    // Activar animación cuando el elemento entra en el viewport
    function isInViewport(el, offset) {
        var rect = el.getBoundingClientRect();
        var viewHeight = Math.max(document.documentElement.clientHeight, window.innerHeight || 0);
        return rect.top <= viewHeight - (offset || 0) && rect.bottom >= 0;
    }

    function initAnimateUp() {
        try {
            var elems = document.querySelectorAll('.js-animate-up');
            if (!elems || !elems.length) return;

            // helper: mark element visible and remove will-change after transition
            function markVisible(el) {
                if (el.classList.contains('is-visible')) return;
                try { el.classList.add('is-animating'); } catch (e) {}
                el.classList.add('is-visible');

                var done = false;
                function clearHint() {
                    if (!el.classList.contains('is-animating')) return;
                    try {
                        requestAnimationFrame(function () {
                            requestAnimationFrame(function () {
                                el.classList.remove('is-animating');
                            });
                        });
                    } catch (e) {
                        el.classList.remove('is-animating');
                    }
                }
                function onEnd(ev) {
                    if (ev && ev.propertyName && ev.propertyName !== 'transform' && ev.propertyName !== 'opacity') return;
                    if (done) return;
                    done = true;
                    el.removeEventListener('transitionend', onEnd);
                    clearHint();
                }
                el.addEventListener('transitionend', onEnd);
                window.setTimeout(function () {
                    if (!done) {
                        done = true;
                        el.removeEventListener('transitionend', onEnd);
                        clearHint();
                    }
                }, computeCleanupDelay(el));
            }

            var reduceMotion = (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
            if (reduceMotion) {
                var anyForced = false;
                elems.forEach(function (el) { if (el.hasAttribute('data-animate-force')) anyForced = true; });
                if (!anyForced) {
                    elems.forEach(function (el) { markVisible(el); });
                    return;
                }
            }

            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries, obs) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            markVisible(entry.target);
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });

                elems.forEach(function (el) { observer.observe(el); });

                var onScrollCheck = function () {
                    elems.forEach(function (el) {
                        if (!el.classList.contains('is-visible') && isInViewport(el, 80)) {
                            markVisible(el);
                        }
                    });
                };
                onScrollCheck();
                var ticking = false;
                window.addEventListener('scroll', function () {
                    if (ticking) return;
                    ticking = true;
                    requestAnimationFrame(function () { onScrollCheck(); ticking = false; });
                }, { passive: true });
                return;
            }

            var onScroll = function () {
                elems.forEach(function (el) {
                    if (!el.classList.contains('is-visible') && isInViewport(el, 80)) {
                        markVisible(el);
                    }
                });
            };
            onScroll();
            var throttled = false;
            window.addEventListener('scroll', function () {
                if (throttled) return;
                throttled = true;
                requestAnimationFrame(function () { onScroll(); throttled = false; });
            }, { passive: true });

        } catch (err) {
            // fail silently
        }
    }

    // Try to initialize normally when DOM ready
    function whenReady(fn) {
        if (document.readyState === 'complete' || document.readyState === 'interactive') {
            setTimeout(fn, 10);
        } else {
            document.addEventListener('DOMContentLoaded', fn);
        }
    }

    // Poll for the element if it's inserted later (e.g., dynamic render). Timeout after 2s.
    function pollForElementAndInit(timeoutMs) {
        var start = Date.now();
        var found = false;
        var id;
        id = setInterval(function () {
            if (document.querySelectorAll('.js-animate-up').length) {
                found = true;
                clearInterval(id);
                initAnimateUp();
            } else if (Date.now() - start > (timeoutMs || 2000)) {
                clearInterval(id);
                console.log('[animate-up] poll timeout, giving up');
            }
        }, 100);
    }

    whenReady(function () {
        try {
            // mark that script executed
            document.documentElement.setAttribute('data-contactanos-form-js', 'loaded');
        } catch (e) {}

        applyGlobalAnimateDuration();

        // First attempt normal init
        initAnimateUp();

        // If no elements found, poll for a short while (covers late DOM insertion)
        if (!document.querySelectorAll('.js-animate-up').length) {
            console.log('[animate-up] no elements on first pass, polling for insertion...');
            pollForElementAndInit(2000);
        }

        // DEBUG: If URL contains ?debug_animate=1, force the first .js-animate-up to become visible.
        // This is temporary and intended to help verify CSS transitions visually.
        try {
            if (window.location && window.location.search && window.location.search.indexOf('debug_animate=1') !== -1) {
                console.log('[animate-up] debug_animate=1 detected — forcing first .js-animate-up to .is-visible');
                var first = document.querySelector('.js-animate-up');
                if (first) {
                    // small timeout so stylesheets have a chance to apply
                    setTimeout(function () { first.classList.add('is-visible'); }, 50);
                } else {
                    console.log('[animate-up] debug: no .js-animate-up found to force');
                }
            }
        } catch (e) { console.warn('[animate-up] debug injector failed', e); }
    });

    // Expose init function so external scripts (like view transition handler) can re-run it
    try {
        window.initAnimateUp = initAnimateUp;
    } catch (e) {}

})();
