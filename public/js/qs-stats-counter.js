(function () {
    var GROUP_SELECTOR = '.qs-stats';
    var STAT_SELECTOR = '.qs-stat__num';
    var DEFAULT_DURATION = 900;
    var EPSILON = 1e-4;
    var ATTR_INITIALIZED = 'data-qs-counter-init';

    function onReady(cb) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', cb);
        } else {
            cb();
        }
    }

    function toArray(list) {
        if (!list) return [];
        if (Array.from) {
            try { return Array.from(list); } catch (e) {}
        }
        var arr = [];
        for (var i = 0; i < list.length; i++) arr.push(list[i]);
        return arr;
    }

    function matchesSelector(el, selector) {
        if (!el || el.nodeType !== 1) return false;
        var fn = el.matches || el.matchesSelector || el.msMatchesSelector || el.webkitMatchesSelector;
        if (!fn) return false;
        try { return fn.call(el, selector); } catch (e) { return false; }
    }

    function closestStat(el) {
        if (!el) return null;
        if (el.closest) {
            try { return el.closest('.qs-stat'); } catch (e) {}
        }
        var node = el;
        while (node) {
            if (matchesSelector(node, '.qs-stat')) return node;
            node = node.parentElement || node.parentNode;
        }
        return null;
    }

    function parseCounter(el) {
        if (!el) return null;
        var rawText = el.textContent || '';
        if (!rawText.trim()) return null;

        var match = /[-+]?\d+(?:[.,]\d+)?/.exec(rawText);
        if (!match) return null;

        var numberText = match[0];
        var prefix = rawText.slice(0, match.index);
        var suffix = rawText.slice(match.index + numberText.length);
        var normalized = numberText.replace(',', '.');
        var target = parseFloat(normalized);
        if (!isFinite(target)) return null;

        var decimalSeparator = numberText.indexOf(',') !== -1 ? ',' : '.';
        var decimalIndex = normalized.indexOf('.');
        var decimals = decimalIndex === -1 ? 0 : (normalized.length - decimalIndex - 1);
        var showPlus = numberText.trim().charAt(0) === '+';
        var durationAttr = parseInt(el.getAttribute('data-count-duration'), 10);

        return {
            el: el,
            prefix: prefix,
            suffix: suffix,
            target: target,
            decimals: decimals,
            decimalSeparator: decimalSeparator,
            showPlus: showPlus,
            duration: isFinite(durationAttr) && durationAttr > 0 ? durationAttr : DEFAULT_DURATION,
            started: false
        };
    }

    function formatValue(counter, value) {
        if (Math.abs(value) < EPSILON) value = 0;

        var text;
        if (counter.decimals > 0) {
            text = value.toFixed(counter.decimals);
            if (counter.decimalSeparator === ',' && text.indexOf('.') !== -1) {
                text = text.replace('.', ',');
            }
        } else {
            text = String(Math.round(value));
        }

        if (counter.showPlus && text.charAt(0) !== '-' && text.charAt(0) !== '+') {
            text = '+' + text;
        }

        return counter.prefix + text + counter.suffix;
    }

    function render(counter, value) {
        counter.el.textContent = formatValue(counter, value);
    }

    function animateCounter(counter) {
        if (counter.started) return;
        counter.started = true;
        var startTime = null;

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            var progress = Math.min((timestamp - startTime) / counter.duration, 1);
            var value = progress === 1 ? counter.target : counter.target * progress;
            render(counter, value);
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                render(counter, counter.target);
            }
        }

        render(counter, 0);
        requestAnimationFrame(step);
    }

    function isInViewport(el) {
        var rect = el.getBoundingClientRect();
        var vh = window.innerHeight || document.documentElement.clientHeight || 0;
        return rect.top <= vh * 0.85 && rect.bottom >= 0;
    }

    function collectGroups(scope) {
        var root = scope && typeof scope.querySelectorAll === 'function' ? scope : document;
        var groups = toArray(root.querySelectorAll(GROUP_SELECTOR));
        if (root && root !== document && root.nodeType === 1 && typeof root.matches === 'function' && root.matches(GROUP_SELECTOR)) {
            groups.unshift(root);
        }
        return groups.filter(function (el) { return !el.hasAttribute(ATTR_INITIALIZED); });
    }

    function initCounters(scope) {
        var groups = collectGroups(scope);
        if (!groups.length) return;

        var groupData = [];

        groups.forEach(function (groupEl) {
            var counters = toArray(groupEl.querySelectorAll(STAT_SELECTOR))
                .map(parseCounter)
                .filter(Boolean);
            if (!counters.length) return;
            groupEl.setAttribute(ATTR_INITIALIZED, '1');
            var force = groupEl.hasAttribute('data-count-force') || groupEl.hasAttribute('data-animate-force');
            groupData.push({ el: groupEl, counters: counters, started: false, force: force });
        });

        if (!groupData.length) return;

        var reduceMotion = false;
        try {
            reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        } catch (e) {}

        if (reduceMotion) {
            var animateGroups = [];
            groupData.forEach(function (group) {
                if (group.force) {
                    animateGroups.push(group);
                } else {
                    group.started = true;
                    group.counters.forEach(function (counter) {
                        render(counter, counter.target);
                    });
                }
            });
            if (!animateGroups.length) {
                return;
            }
            groupData = animateGroups;
        }

        function startGroup(group) {
            if (group.started) return;
            group.started = true;
            try { group.el.classList.add('is-counting'); } catch (e) {}
            group.counters.forEach(function (counter) {
                animateCounter(counter);
                var wrapper = closestStat(counter.el);
                if (wrapper) {
                    try { wrapper.classList.add('is-counting'); } catch (e) {}
                }
            });
        }

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        var target = entry.target;
                        var group = target && target.__qsCounterGroup;
                        if (group) {
                            startGroup(group);
                            observer.unobserve(target);
                        }
                    }
                });
            }, { threshold: 0.3 });

            groupData.forEach(function (group) {
                group.el.__qsCounterGroup = group;
                observer.observe(group.el);
            });
            return;
        }

        // Fallback for very old browsers without IntersectionObserver
        var pending = groupData.slice();
        var ticking = false;

        function check() {
            pending.forEach(function (group) {
                if (!group.started && isInViewport(group.el)) {
                    startGroup(group);
                }
            });
        }

        check();
        window.addEventListener('scroll', function () {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(function () {
                check();
                ticking = false;
            });
        }, { passive: true });
        window.addEventListener('resize', function () {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(function () {
                check();
                ticking = false;
            });
        });
    }

    onReady(function () { initCounters(document); });

    try { window.initQsStatsCounter = initCounters; } catch (e) {}
})();
