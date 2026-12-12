/* Polish Abroad site behaviour: announcement bar, cookie choices and the announcement pop-up.
   Saved into the footer as an inline script by 02-content.php. No cookies: choices live in localStorage.
   Other code can read the visitor's choice with window.paConsent() or listen for the "pa:consent" event. */
(() => {
  const read = (key) => { try { return JSON.parse(localStorage.getItem(key)); } catch (_) { return null; } };
  const write = (key, value) => { try { localStorage.setItem(key, JSON.stringify(value)); } catch (_) {} };
  // A short fingerprint of the text: editing an announcement shows it again to people who closed the old one.
  const hash = (text) => { let h = 0; for (const c of text) h = (h * 31 + c.charCodeAt(0)) | 0; return (h >>> 0).toString(36); };

  /* Announcement bar (header): hidden for good once closed, until its text changes. */
  document.querySelectorAll('.pa-announce').forEach((bar) => {
    const key = 'pa-announce-' + hash(bar.textContent.trim());
    if (read(key)) { bar.hidden = true; return; }
    const close = bar.querySelector('.pa-announce-close');
    if (!close) return;
    close.hidden = false;
    close.addEventListener('click', () => { write(key, 1); bar.hidden = true; });
  });

  /* Side rail: show after the visitor scrolls past the first screen; Back to top moves focus to the page top. */
  const rail = document.querySelector('.pa-rail');
  if (rail) {
    const refresh = () => rail.classList.toggle('is-hidden', scrollY < 320);
    addEventListener('scroll', refresh, { passive: true }); refresh();
    const top = rail.querySelector('.pa-rail-top');
    if (top) top.addEventListener('click', (e) => {
      e.preventDefault();
      scrollTo({ top: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
      const skip = document.querySelector('.skip-link, a[href="#wp--skip-link--target"]') || document.body;
      if (skip !== document.body) skip.focus({ preventScroll: true });
    });
  }

  /* Newsletter without a provider: send the sign-up as a ready-made email to the office and say what happened. */
  document.querySelectorAll('form[data-pa-mailto]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const email = form.querySelector('input[type="email"]').value.trim();
      const href = 'mailto:' + form.dataset.paMailto + '?subject=' + encodeURIComponent(form.dataset.paSubject)
        + '&body=' + encodeURIComponent(form.dataset.paBody + ' ' + email);
      const status = form.querySelector('.pa-newsletter-status');
      if (status) { status.textContent = status.dataset.paDone; status.hidden = false; }
      location.href = href;
    });
  });

  /* Cookie choices. */
  const CONSENT = 'pa-consent';
  const VERSION = 1;
  const panel = document.querySelector('.pa-consent');
  const saved = read(CONSENT);
  const current = () => { const c = read(CONSENT); return c && c.v === VERSION ? c : null; };
  window.paConsent = () => current() || { v: VERSION, analytics: false, media: false };

  const apply = (choice) => {
    document.documentElement.dataset.consentAnalytics = choice.analytics ? 'yes' : 'no';
    document.documentElement.dataset.consentMedia = choice.media ? 'yes' : 'no';
    document.dispatchEvent(new CustomEvent('pa:consent', { detail: choice }));
  };

  let afterChoice = () => {};
  if (panel) {
    const form = panel.querySelector('form');
    const options = panel.querySelector('.pa-consent-options');
    const chooseBtn = panel.querySelector('[data-consent="choose"]');
    const saveBtn = panel.querySelector('[data-consent="save"]');
    const box = (name) => form.querySelector(`input[name="${name}"]`);
    const show = (expanded) => {
      const c = window.paConsent();
      box('analytics').checked = !!c.analytics;
      box('media').checked = !!c.media;
      options.hidden = !expanded; saveBtn.hidden = !expanded; chooseBtn.hidden = expanded;
      chooseBtn.setAttribute('aria-expanded', String(expanded));
      panel.hidden = false;
    };
    const decide = (analytics, media) => {
      const choice = { v: VERSION, analytics, media, at: new Date().toISOString().slice(0, 10) };
      write(CONSENT, choice); apply(choice); panel.hidden = true; afterChoice();
    };
    panel.querySelector('[data-consent="accept"]').addEventListener('click', () => decide(true, true));
    panel.querySelector('[data-consent="reject"]').addEventListener('click', () => decide(false, false));
    chooseBtn.addEventListener('click', () => { show(true); box('analytics').focus(); });
    form.addEventListener('submit', (e) => { e.preventDefault(); decide(box('analytics').checked, box('media').checked); });
    document.addEventListener('click', (e) => {
      const open = e.target.closest('a[href="#cookie-settings"], .pa-consent-open');
      if (!open) return;
      e.preventDefault(); show(true); box('analytics').focus();
    });
    if (current()) apply(current()); else show(false);
  } else if (saved) {
    apply(window.paConsent());
  }

  /* Announcement pop-up (footer group "pa-popup"): once per visitor per text, after cookie choices, never over a form. */
  const popup = document.querySelector('.pa-popup');
  if (popup && 'HTMLDialogElement' in window && !document.querySelector('.ecs-request-form')) {
    const key = 'pa-popup-' + hash(popup.textContent.trim());
    const dialog = document.createElement('dialog');
    dialog.className = 'pa-popup-dialog';
    const heading = popup.querySelector('h2, h3');
    if (heading) { heading.id = heading.id || 'pa-popup-title'; dialog.setAttribute('aria-labelledby', heading.id); }
    popup.parentNode.insertBefore(dialog, popup);
    dialog.appendChild(popup);
    const close = () => { write(key, 1); dialog.close(); };
    popup.querySelectorAll('.pa-popup-close').forEach((b) => { b.hidden = false; b.addEventListener('click', close); });
    popup.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => write(key, 1)));
    dialog.addEventListener('cancel', () => write(key, 1));
    dialog.addEventListener('click', (e) => { if (e.target === dialog) close(); });
    const open = () => { if (!read(key)) setTimeout(() => { if (!dialog.open && (!panel || panel.hidden)) dialog.showModal(); }, 2500); };
    if (!panel || current()) open(); else afterChoice = open;
  }

  /* Header: the announcement bar and the top strip scroll away; only the main row (logo, menu, Enquire) stays at the top.
     The header keeps position:sticky and is pulled up by the strip's height, measured here (it changes when the bar closes or wraps). */
  const mast = document.querySelector('header .ec-mast.ec-preset--youth');
  const navRow = mast && mast.querySelector('.ec-nav-row');
  if (navRow) {
    const measure = () => document.documentElement.style.setProperty('--pa-strip', navRow.offsetTop + 'px');
    measure();
    if ('ResizeObserver' in window) new ResizeObserver(measure).observe(mast);
    window.addEventListener('resize', measure);
    /* Once the strip has gone, the pinned row turns gradually see-through (frosted), from solid to about 78% over 480 px. */
    const root = document.documentElement;
    let ticking = false;
    const fade = () => {
      ticking = false;
      const past = window.scrollY - navRow.offsetTop;
      const k = Math.max(0, Math.min(1, past / 480));
      root.classList.toggle('pa-scrolled', past > 0);
      root.style.setProperty('--pa-mast-alpha', (1 - 0.22 * k).toFixed(3));
    };
    window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(fade); } }, { passive: true });
    fade();
  }
})();
