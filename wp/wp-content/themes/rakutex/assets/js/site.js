/*! Raku Tex BD. site.js — mobile menu + analytics events. No dependencies. */
(function () {
  'use strict';

  // Mobile menu
  var toggle = document.querySelector('.rt-menu-toggle');
  var panel = document.getElementById('rt-mobile-nav');
  if (toggle && panel) {
    toggle.addEventListener('click', function () {
      var open = toggle.getAttribute('aria-expanded') !== 'true';
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? toggle.dataset.labelClose : toggle.dataset.labelOpen);
      panel.classList.toggle('is-open', open);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') { toggle.click(); toggle.focus(); }
    });
  }

  // GA4 events: any element with data-rt-event="whatsapp_click|cta_click|…", plus mailto/tel clicks.
  function track(name, params) {
    if (typeof window.gtag === 'function') { window.gtag('event', name, params || {}); return; }
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push(Object.assign({ event: name }, params || {}));
  }
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a');
    if (!a) return;
    var name = a.dataset.rtEvent ||
      (a.href.indexOf('wa.me') > -1 ? 'whatsapp_click' : a.protocol === 'mailto:' ? 'email_click' : a.protocol === 'tel:' ? 'phone_click' : '');
    if (name) track(name, { link_url: a.href, link_text: (a.textContent || '').trim().slice(0, 80) });
  });
  // Gravity Forms success → generate_lead (only if Gravity Forms / jQuery are loaded).
  if (window.jQuery) {
    window.jQuery(document).on('gform_confirmation_loaded', function (_e, formId) { track('generate_lead', { form_id: formId }); });
  }
})();
