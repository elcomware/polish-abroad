(function () {
    'use strict';
    function enhance(nav) {
        if (nav.dataset.elcoReady === 'true') return;
        nav.dataset.elcoReady = 'true';
        const panels = Array.from(nav.querySelectorAll('.elco-menu-disclosure'));
        const mobile = nav.querySelector('.elco-menu-mobile');
        const compact = window.matchMedia('(max-width: 700px)');
        const summary = panel => panel.querySelector('summary');
        let pointerOpened = null, closeTimer = 0;
        function close(panel, restore) {
            if (!panel || !panel.open) return;
            if (restore) summary(panel).focus();
            panel.open = false;
            if (pointerOpened === panel) pointerOpened = null;
        }
        function others(panel) { panels.filter(item => item !== panel).forEach(item => close(item, false)); }
        function setMobile(open, restore) {
            nav.classList.toggle('elco-menu-mobile-open', open);
            if (mobile) mobile.setAttribute('aria-expanded', String(open));
            if (!open) panels.forEach(panel => close(panel, false));
            if (restore && mobile) mobile.focus();
        }
        nav.classList.add('elco-menu-enhanced');
        if (mobile) mobile.addEventListener('click', () => setMobile(!nav.classList.contains('elco-menu-mobile-open'), false));
        panels.forEach(panel => {
            const control = summary(panel);
            control.addEventListener('click', event => {
                if (panel.open && pointerOpened === panel) { event.preventDefault(); pointerOpened = null; }
                else if (!panel.open) others(panel);
            });
            control.addEventListener('keydown', event => {
                if (event.key !== 'ArrowDown') return;
                event.preventDefault(); others(panel); panel.open = true; pointerOpened = null;
                const first = panel.querySelector('.elco-menu-overview, .elco-menu-link, .elco-menu-feature');
                if (first) first.focus();
            });
            panel.addEventListener('toggle', () => { if (panel.open) others(panel); });
            if (nav.dataset.hover === 'true') {
                panel.addEventListener('pointerenter', event => {
                    if (compact.matches || event.pointerType !== 'mouse' || !window.matchMedia('(hover: hover)').matches) return;
                    if (panels.some(item => item !== panel && item.open && item.contains(document.activeElement))) return;
                    clearTimeout(closeTimer); others(panel);
                    if (!panel.open) { panel.open = true; pointerOpened = panel; }
                });
                panel.addEventListener('pointerleave', event => {
                    if (event.pointerType !== 'mouse' || pointerOpened !== panel) return;
                    closeTimer = window.setTimeout(() => { if (!panel.contains(document.activeElement)) close(panel, false); }, 180);
                });
            }
        });
        document.addEventListener('keydown', event => {
            if (event.key !== 'Escape') return;
            const open = panels.find(panel => panel.open && panel.contains(document.activeElement)) || panels.find(panel => panel.open);
            if (open) { event.preventDefault(); close(open, true); }
            else if (compact.matches && nav.classList.contains('elco-menu-mobile-open') && nav.contains(document.activeElement)) { event.preventDefault(); setMobile(false, true); }
        });
        document.addEventListener('click', event => {
            if (nav.contains(event.target)) return;
            const restore = nav.contains(document.activeElement);
            panels.forEach(panel => close(panel, panel.contains(document.activeElement)));
            if (compact.matches && nav.classList.contains('elco-menu-mobile-open')) setMobile(false, restore);
        });
        nav.addEventListener('focusout', event => {
            if (event.relatedTarget && !nav.contains(event.relatedTarget)) {
                panels.forEach(panel => close(panel, false));
                if (compact.matches) setMobile(false, false);
            }
        });
        compact.addEventListener('change', () => {
            const restore = nav.contains(document.activeElement);
            if (compact.matches) setMobile(false, restore);
            else { panels.forEach(panel => close(panel, panel.contains(document.activeElement))); setMobile(false, false); }
        });
    }
    function start() { document.querySelectorAll('[data-elco-menu]').forEach(enhance); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
    else start();
})();