(() => {
  'use strict';
  const cfg = window.siteConfig || { texts: {} };
  const rtl = document.documentElement.dir === 'rtl';
  const $ = window.jQuery;

  const notify = (type, message) => {
    if (window.toastr) {
      toastr.options = { positionClass: rtl ? 'toast-top-left' : 'toast-top-right', progressBar: true, closeButton: true, timeOut: 6000, rtl };
      toastr[type](message);
    } else {
      alert(message);
    }
  };

  // Load Toastr only when a form needs it.
  let toastrLoading;
  const loadToastr = () => toastrLoading ||= new Promise(resolve => {
    if (window.toastr) return resolve();
    const base = document.querySelector('meta[name="dt-vendor"]')?.content || '/vendor';
    const css = document.createElement('link');
    css.rel = 'stylesheet';
    css.href = base + '/toastr/toastr.min.css';
    document.head.append(css);
    const js = document.createElement('script');
    js.src = base + '/toastr/toastr.min.js';
    js.onload = resolve;
    js.onerror = resolve;
    document.head.append(js);
  });

  // Remember where a visitor came from (ads/campaign links) for 30 days, so a booking made
  // later on another page is still credited to the right campaign.
  const UTM_KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid', 'ttclid', 'sccid'];
  const attribution = (() => {
    try {
      const params = new URLSearchParams(location.search);
      const found = {};
      UTM_KEYS.forEach(k => { if (params.get(k)) found[k] = params.get(k).slice(0, 190); });
      if (!found.utm_source) {
        if (found.gclid) found.utm_source = 'google';
        else if (found.fbclid) found.utm_source = 'facebook';
        else if (found.ttclid) found.utm_source = 'tiktok';
        else if (found.sccid) found.utm_source = 'snapchat';
        if (found.utm_source) found.utm_medium = found.utm_medium || 'cpc';
      }
      if (!found.utm_source && document.referrer && new URL(document.referrer).host !== location.host) {
        found.utm_source = new URL(document.referrer).host.replace(/^www\./, '');
        found.utm_medium = 'referral';
      }
      if (found.utm_source) {
        localStorage.setItem('dt_attr', JSON.stringify({ ...found, landing: location.href.slice(0, 250), t: Date.now() }));
        return found;
      }
      const saved = JSON.parse(localStorage.getItem('dt_attr') || 'null');
      return saved && Date.now() - saved.t < 30 * 864e5 ? saved : {};
    } catch (e) { return {}; }
  })();

  const submit = async (form, onSuccess) => {
    form.querySelectorAll('.dt-field-error').forEach(el => el.classList.remove('dt-field-error'));
    if (!form.reportValidity()) return;
    form.classList.add('is-sending');
    await loadToastr();
    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: (() => {
          const body = new FormData(form);
          if (form.matches('[data-booking]')) {
            body.set('source_url', location.href.slice(0, 250));
            ['utm_source', 'utm_medium', 'utm_campaign'].forEach(k => attribution[k] && body.set(k, attribution[k]));
          }
          return body;
        })(),
      });
      const data = await response.json().catch(() => ({}));
      if (response.ok && data.ok) {
        notify('success', data.message);
        form.reset();
        onSuccess && onSuccess(data);
      } else {
        Object.keys(data.errors || {}).forEach(name => {
          const field = form.elements.namedItem(name);
          if (field && field.classList) field.classList.add('dt-field-error');
        });
        notify(response.status === 429 ? 'warning' : 'error', data.message || cfg.texts.error);
      }
    } catch (e) {
      notify('error', cfg.texts.error);
    } finally {
      form.classList.remove('is-sending');
    }
  };

  document.addEventListener('submit', event => {
    const form = event.target;
    if (form.matches('[data-booking]')) {
      event.preventDefault();
      submit(form, data => data.lead && window.dtTrack && window.dtTrack('lead', { form: 'booking' }));
    } else if (form.matches('[data-comment]')) {
      event.preventDefault();
      submit(form);
    }
  });

  // Contact clicks (phone, WhatsApp, email) are conversion events for ads.
  document.addEventListener('click', event => {
    const link = event.target.closest('a[href^="tel:"], a[href*="wa.me"], a[href^="mailto:"]');
    if (link && window.dtTrack) window.dtTrack('contact', { method: link.href.split(':')[0] });
    const shareToggle = event.target.closest('.dt-share-wrap > .aux-tooltip-socials');
    const shareWrap = shareToggle && shareToggle.parentElement;
    const opening = shareWrap && !shareWrap.classList.contains('is-open');
    document.querySelectorAll('.dt-share-wrap.is-open').forEach(wrap => {
      if (wrap === shareWrap || !wrap.contains(event.target)) wrap.classList.remove('is-open');
    });
    if (opening) {
      if (navigator.share && matchMedia('(pointer: coarse)').matches) {
        navigator.share({ title: document.title, url: shareWrap.querySelector('[data-copy]')?.dataset.copy || location.href }).catch(() => {});
      } else {
        shareWrap.classList.add('is-open');
      }
    }
    const copy = event.target.closest('[data-copy]');
    if (copy) {
      navigator.clipboard?.writeText(copy.dataset.copy).then(async () => {
        await loadToastr();
        notify('success', cfg.texts.copied);
      });
    }
  });

  // Scrolls to a section, stopping below the sticky header so its title is not hidden under it.
  const scrollToSection = (target, smooth) => {
    const header = document.querySelector('.aux-elementor-header');
    const top = target.getBoundingClientRect().top + window.scrollY - (header ? header.offsetHeight : 0) - 12;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: Math.max(0, top), behavior: smooth && !reduce ? 'smooth' : 'auto' });
  };
  const sectionFor = hash => {
    if (!hash || hash.length < 2) return null;
    try {
      const el = document.getElementById(decodeURIComponent(hash.slice(1)));
      return el && el.matches('section') ? el : null;
    } catch (err) {
      return null;
    }
  };

  // A link to a section that is on this page (e.g. the menu's "Book an appointment" -> /contact-us/#booking
  // while on the home page) scrolls down to it here instead of opening another page.
  document.addEventListener('click', e => {
    const link = e.target.closest && e.target.closest('a[href*="#"]');
    if (!link || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || link.target === '_blank') return;
    const url = new URL(link.href, location.href);
    const target = sectionFor(url.hash);
    if (!target) return;
    e.preventDefault();
    // Close the mobile menu if the link was in it.
    const menu = link.closest('.aux-fs-popup, .aux-offcanvas-menu');
    const close = menu && menu.querySelector('.aux-panel-close, .aux-close');
    if (close) close.click();
    scrollToSection(target, true);
    if (history.replaceState) history.replaceState(null, '', url.hash);
  });

  // Arriving from another page with #booking: once the page has its final height, place the section below the header.
  window.addEventListener('load', () => {
    const target = sectionFor(location.hash);
    if (target) setTimeout(() => scrollToSection(target, false), 60);
  });

  // A file opened directly cannot start the PDF worker in most browsers.
  const book = document.getElementById('df_438');
  if (book && location.protocol === 'file:') {
    const viewer = document.createElement('iframe');
    viewer.src = window.option_df_438 && window.option_df_438.source;
    viewer.style.cssText = 'width:100%;height:75vh;border:none';
    book.replaceWith(viewer);
  }
})();
