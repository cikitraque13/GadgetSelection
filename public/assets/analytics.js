(function () {
    'use strict';

    var CONSENT_KEY = 'gs_analytics_consent_v1';

    function sendEvent(name, params) {
        if (typeof window.gtag !== 'function') return;
        try { window.gtag('event', name, params || {}); } catch (_) {}
    }

    function readContext(el) {
        return {
            world_id: el.dataset.worldId || undefined,
            need_id: el.dataset.needId || undefined
        };
    }

    function pathParts(href) {
        try {
            var url = new URL(href, window.location.origin);
            if (url.origin !== window.location.origin) return [];
            return url.pathname.split('/').filter(Boolean);
        } catch (_) {
            return [];
        }
    }

    function navigationParams(el, scope) {
        scope = scope || el;
        var destinationType = el.dataset.gaNavDestinationType || scope.dataset.gaNavDestinationType || undefined;
        var navArea = el.dataset.gaNavArea || scope.dataset.gaNavArea || undefined;
        var parts = pathParts(el.getAttribute('href') || '');
        var destinationId = el.dataset.gaNavDestinationId || (parts.length ? parts[parts.length - 1] : (destinationType === 'home' ? 'home' : undefined));
        var worldId = el.dataset.gaNavWorldId || scope.dataset.gaNavWorldId || undefined;
        var needId = el.dataset.gaNavNeedId || scope.dataset.gaNavNeedId || undefined;
        var pageContext = (navArea === 'world' || (navArea === 'need' && destinationType === 'section'))
            ? document.querySelector('[data-ga-world-view], [data-ga-need-view]')
            : null;

        if (!worldId && pageContext) worldId = pageContext.dataset.worldId || undefined;
        if (!needId && pageContext && destinationType === 'section') needId = pageContext.dataset.needId || undefined;
        if (destinationType === 'world' && !worldId) worldId = destinationId;
        if (destinationType === 'need') {
            if (!needId) needId = destinationId;
            if (!worldId && parts.length > 1) worldId = parts[0];
        }

        return {
            nav_area: navArea,
            nav_group: el.dataset.gaNavGroup || scope.dataset.gaNavGroup || undefined,
            nav_item: el.dataset.gaNavItem || destinationId,
            destination_type: destinationType,
            destination_id: destinationId,
            world_id: worldId,
            need_id: needId
        };
    }

    function updateConsent(granted) {
        if (typeof window.gtag !== 'function') return;
        window.gtag('consent', 'update', {
            analytics_storage: granted ? 'granted' : 'denied',
            ad_storage: 'denied',
            ad_user_data: 'denied',
            ad_personalization: 'denied'
        });
    }

    function storeConsent(value) {
        try { window.localStorage.setItem(CONSENT_KEY, value); } catch (_) {}
    }

    function getStoredConsent() {
        try {
            var value = window.localStorage.getItem(CONSENT_KEY);
            return value === 'granted' || value === 'denied' ? value : null;
        } catch (_) {
            return null;
        }
    }

    function hideBanner() {
        var banner = document.getElementById('cookie-consent-banner');
        if (banner) banner.hidden = true;
    }

    function setConsent(value) {
        var granted = value === 'granted';
        storeConsent(value);
        updateConsent(granted);
        hideBanner();
    }

    var storedConsent = getStoredConsent();
    if (storedConsent) {
        updateConsent(storedConsent === 'granted');
    }

    document.addEventListener('DOMContentLoaded', function () {
        var banner = document.getElementById('cookie-consent-banner');
        if (banner) {
            if (storedConsent) {
                banner.hidden = true;
            } else {
                banner.hidden = false;
            }

            var accept = document.getElementById('cookie-consent-accept');
            var reject = document.getElementById('cookie-consent-reject');
            if (accept) accept.addEventListener('click', function () { setConsent('granted'); });
            if (reject) reject.addEventListener('click', function () { setConsent('denied'); });
        }

        var world = document.querySelector('[data-ga-world-view]');
        if (world) {
            sendEvent('world_view', { world_id: world.dataset.worldId });
        }

        var need = document.querySelector('[data-ga-need-view]');
        if (need) {
            sendEvent('need_view', readContext(need));
        }

        var gadgets = document.querySelectorAll('[data-ga-gadget-view]');
        if ('IntersectionObserver' in window) {
            var seen = new WeakSet();
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting || seen.has(entry.target)) return;
                    seen.add(entry.target);
                    var el = entry.target;
                    sendEvent('gadget_view', {
                        world_id: el.dataset.worldId || undefined,
                        need_id: el.dataset.needId || undefined,
                        gadget_id: el.dataset.gadgetId || undefined,
                        brand: el.dataset.brand || undefined,
                        ranking: el.dataset.ranking || undefined
                    });
                    observer.unobserve(el);
                });
            }, { threshold: 0.25 });
            gadgets.forEach(function (el) { observer.observe(el); });
        } else {
            gadgets.forEach(function (el) {
                sendEvent('gadget_view', {
                    world_id: el.dataset.worldId || undefined,
                    need_id: el.dataset.needId || undefined,
                    gadget_id: el.dataset.gadgetId || undefined,
                    brand: el.dataset.brand || undefined,
                    ranking: el.dataset.ranking || undefined
                });
            });
        }

        document.addEventListener('click', function (event) {
            var amazonLink = event.target.closest('[data-ga-amazon-click]');
            if (amazonLink) {
                var gadgetCard = amazonLink.closest('[data-ga-gadget-view]');
                sendEvent('amazon_click', {
                    gadget_id: amazonLink.dataset.gadgetId || undefined,
                    need_id: amazonLink.dataset.needId || undefined,
                    world_id: amazonLink.dataset.worldId || undefined,
                    brand: gadgetCard ? (gadgetCard.dataset.brand || undefined) : undefined,
                    ranking: gadgetCard ? (gadgetCard.dataset.ranking || undefined) : undefined,
                    destination: 'amazon'
                });
            }

            var navElement = event.target.closest('[data-ga-nav]');
            var navScope = null;

            if (navElement && navElement.tagName === 'FORM') navElement = null;

            if (!navElement) {
                var internalLink = event.target.closest('a[href]');
                navScope = internalLink ? internalLink.closest('[data-ga-nav-scope]') : null;
                if (internalLink && navScope) navElement = internalLink;
            }

            if (!navElement) return;
            sendEvent('navigation_click', navigationParams(navElement, navScope || navElement));
        }, true);

        document.addEventListener('submit', function (event) {
            var form = event.target.closest('form[data-ga-nav]');
            if (!form) return;

            var params = navigationParams(form, form);
            var destination = form.elements && form.elements.world ? form.elements.world.value : '';
            var parts = pathParts(destination);

            if (parts.length) {
                params.destination_id = parts[parts.length - 1];
                params.nav_item = params.destination_id;
                params.world_id = params.destination_id;
            }

            sendEvent('navigation_click', params);
        }, true);
    });
})();
