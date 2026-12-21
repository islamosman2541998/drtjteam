/* Dashboard behaviour: notifications, confirmations, toggles, bulk actions, drag ordering, forms. */
(function () {
  'use strict';
  const A = window.Admin || { t: {} };
  const t = A.t;
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

  // ------------------------------------------------------------ notifications
  toastr.options = {
    positionClass: A.rtl ? 'toast-top-left' : 'toast-top-right',
    progressBar: true, closeButton: true, newestOnTop: true, timeOut: 4500, rtl: A.rtl,
  };
  Object.entries(A.flash || {}).forEach(([type, message]) => message && toastr[type](message));
  if ((A.errors || []).length) {
    toastr.error(A.errors.slice(0, 4).join('<br>'));
  }

  const confirmBox = (options = {}) => Swal.fire({
    icon: options.icon || 'warning',
    title: options.title || t.confirmTitle,
    text: options.text || t.confirmText,
    showCancelButton: true,
    confirmButtonText: options.confirm || t.yes,
    cancelButtonText: t.cancel,
    confirmButtonColor: options.danger === false ? '#1aa439' : '#dc3545',
    reverseButtons: A.rtl,
    focusCancel: true,
  }).then(r => r.isConfirmed);

  const post = (url, data = {}) => {
    const body = new FormData();
    Object.entries(data).forEach(([k, v]) => Array.isArray(v) ? v.forEach(x => body.append(k + '[]', x)) : body.append(k, v));
    return fetch(url, { method: 'POST', body, headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
      .then(async r => {
        const json = await r.json().catch(() => ({}));
        if (!r.ok || json.ok === false) throw new Error(json.message || t.failed);
        return json;
      });
  };

  // ------------------------------------------------------------ sidebar (mobile)
  document.querySelector('[data-sidebar-toggle]')?.addEventListener('click', () => document.body.classList.toggle('sidebar-open'));
  document.querySelector('[data-sidebar-close]')?.addEventListener('click', () => document.body.classList.remove('sidebar-open'));

  // ------------------------------------------------------------ toggle switches
  document.addEventListener('change', event => {
    const input = event.target.closest('[data-toggle-url]');
    if (!input) return;
    input.disabled = true;
    post(input.dataset.toggleUrl, { value: input.checked ? 1 : 0 })
      .then(res => { input.checked = !!res.value; toastr.success(res.message); })
      .catch(err => { input.checked = !input.checked; toastr.error(err.message); })
      .finally(() => { input.disabled = false; });
  });

  // ------------------------------------------------------------ appointment status
  document.addEventListener('change', event => {
    const select = event.target.closest('[data-status-url]');
    if (!select) return;
    post(select.dataset.statusUrl, { status: select.value })
      .then(res => {
        select.className = select.className.replace(/\b(border|text)-(primary|info|success|secondary|danger|light)\b/g, '');
        select.classList.add('border-' + res.color, 'text-' + res.color);
        toastr.success(res.message);
      })
      .catch(err => toastr.error(err.message));
  });

  // ------------------------------------------------------------ delete
  document.addEventListener('click', async event => {
    const btn = event.target.closest('[data-delete-url]');
    if (!btn) return;
    event.preventDefault();
    if (!(await confirmBox())) return;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = btn.dataset.deleteUrl;
    form.innerHTML = `<input type="hidden" name="_token" value="${csrf}"><input type="hidden" name="_method" value="DELETE">`;
    document.body.appendChild(form);
    window.__leaving = true;
    if (btn.dataset.redirect) {
      post(btn.dataset.deleteUrl, { _method: 'DELETE' })
        .then(() => { location.href = btn.dataset.redirect; })
        .catch(err => toastr.error(err.message));
      return;
    }
    form.submit();
  });

  // ------------------------------------------------------------ bulk actions
  const bulk = document.querySelector('[data-bulk]');
  if (bulk) {
    const checks = () => [...bulk.querySelectorAll('[data-row-check]')];
    const counter = bulk.querySelector('[data-selected-count]');
    const refresh = () => { counter.textContent = checks().filter(c => c.checked).length; };
    bulk.querySelector('[data-check-all]')?.addEventListener('change', e => { checks().forEach(c => { c.checked = e.target.checked; }); refresh(); });
    bulk.addEventListener('change', e => { if (e.target.matches('[data-row-check]')) refresh(); });
    bulk.addEventListener('submit', async event => {
      event.preventDefault();
      const count = checks().filter(c => c.checked).length;
      const action = bulk.querySelector('[name=action]');
      if (!count) return toastr.warning(t.chooseRows);
      if (!action.value) return toastr.warning(t.chooseAction);
      const danger = action.selectedOptions[0]?.dataset.danger === '1';
      const ok = await confirmBox({ text: t.confirmBulk.replace(':count', count), danger, icon: danger ? 'warning' : 'question', title: action.selectedOptions[0].textContent });
      if (ok) { window.__leaving = true; bulk.submit(); }
    });
  }

  // ------------------------------------------------------------ filters submit on change
  document.querySelectorAll('[data-auto-submit]').forEach(form => {
    form.addEventListener('change', e => { if (e.target.matches('select, input[type=date]')) form.requestSubmit(); });
  });

  // ------------------------------------------------------------ drag ordering
  const dragList = (container, itemSelector, onDrop) => {
    let dragging = null;
    container.addEventListener('dragstart', e => {
      dragging = e.target.closest(itemSelector);
      if (!dragging) return;
      dragging.classList.add('dragging');
      e.dataTransfer.effectAllowed = 'move';
    });
    container.addEventListener('dragend', () => {
      if (!dragging) return;
      dragging.classList.remove('dragging');
      dragging = null;
      onDrop();
    });
    container.addEventListener('dragover', e => {
      if (!dragging) return;
      e.preventDefault();
      const over = e.target.closest(itemSelector);
      if (!over || over === dragging) return;
      const rect = over.getBoundingClientRect();
      const after = e.clientY > rect.top + rect.height / 2;
      over.parentNode.insertBefore(dragging, after ? over.nextSibling : over);
    });
  };
  document.querySelectorAll('tbody[data-sort-url]').forEach(tbody => {
    dragList(tbody, 'tr[data-id]', () => {
      const ids = [...tbody.querySelectorAll('tr[data-id]')].map(tr => tr.dataset.id);
      post(tbody.dataset.sortUrl, { ids }).then(res => toastr.success(res.message)).catch(err => toastr.error(err.message));
    });
  });

  // Home sections order (settings)
  document.querySelectorAll('[data-sections]').forEach(list => {
    dragList(list, 'li', () => {});
    list.addEventListener('click', e => {
      const btn = e.target.closest('[data-move]');
      if (!btn) return;
      const li = btn.closest('li');
      if (btn.dataset.move === 'up' && li.previousElementSibling) li.parentNode.insertBefore(li, li.previousElementSibling);
      if (btn.dataset.move === 'down' && li.nextElementSibling) li.parentNode.insertBefore(li.nextElementSibling, li);
      markDirty();
    });
  });

  // ------------------------------------------------------------ languages in forms
  const showLang = (scope, lang) => {
    scope.querySelectorAll('.lang-pane[data-lang]').forEach(p => { p.hidden = p.dataset.lang !== lang; });
    scope.querySelectorAll('[data-lang-btn]').forEach(b => b.classList.toggle('active', b.dataset.langBtn === lang));
  };
  document.addEventListener('click', e => {
    const one = e.target.closest('[data-lang-btn]');
    if (one) showLang(one.closest('.trans-field'), one.dataset.langBtn);
    const all = e.target.closest('[data-lang-all-btn]');
    if (all) {
      const form = all.closest('form') || document;
      showLang(form, all.dataset.langAllBtn);
      all.parentNode.querySelectorAll('[data-lang-all-btn]').forEach(b => b.classList.toggle('active', b === all));
    }
  });
  // Show the English pane when it holds the error, and mark fields that have English text.
  document.querySelectorAll('.trans-field').forEach(field => {
    const en = field.querySelector('.lang-pane[data-lang=en]');
    if (en?.querySelector('.is-invalid, .invalid-feedback')) showLang(field, 'en');
    const input = en?.querySelector('input, textarea');
    if (input && input.value.trim()) field.classList.add('has-en');
  });

  // ------------------------------------------------------------ slug
  document.querySelectorAll('[data-slug-source]').forEach(slug => {
    const form = slug.closest('form');
    const source = form.querySelector(`[name="${slug.dataset.slugSource}[ar]"]`) || form.querySelector(`[name="${slug.dataset.slugSource}"]`);
    let touched = slug.value.trim() !== '';
    slug.addEventListener('input', () => { touched = slug.value.trim() !== ''; });
    let timer;
    source?.addEventListener('input', () => {
      if (touched) return;
      clearTimeout(timer);
      timer = setTimeout(() => {
        fetch(slug.dataset.slugUrl + '?text=' + encodeURIComponent(source.value), { headers: { Accept: 'application/json' } })
          .then(r => r.json()).then(j => { if (!touched) slug.placeholder = j.slug; });
      }, 300);
    });
  });

  // ------------------------------------------------------------ character counters
  document.querySelectorAll('[data-counter]').forEach(input => {
    const max = +input.dataset.counter;
    const out = document.createElement('div');
    out.className = 'counter';
    input.insertAdjacentElement('afterend', out);
    const update = () => { const n = input.value.length; out.textContent = `${n} / ${max} ${t.chars}`; out.classList.toggle('over', n > max); };
    input.addEventListener('input', update);
    update();
  });

  // ------------------------------------------------------------ Google preview
  document.querySelectorAll('[data-google-preview]').forEach(box => {
    const form = box.closest('form');
    const lang = () => form.querySelector('[data-lang-all-btn].active')?.dataset.langAllBtn || 'ar';
    const val = name => form.querySelector(`[name="${name}[${lang()}]"]`)?.value.trim() || form.querySelector(`[name="${name}[ar]"]`)?.value.trim() || '';
    const strip = html => { const d = document.createElement('div'); d.innerHTML = html; return d.textContent.replace(/\s+/g, ' ').trim(); };
    const titleEl = box.querySelector('.gp-title');
    const descEl = box.querySelector('.gp-desc');
    const update = () => {
      let title, desc;
      if (box.dataset.settings) {
        title = val('seo_home_title') || val('site_name');
        desc = val('seo_home_description') || val('seo_description');
      } else {
        const site = box.dataset.site || '';
        title = val('meta_title') || ((val('title') || val('name')) + (site ? ' - ' + site : ''));
        let content = val('excerpt') || val('content') || val('description');
        if (window.tinymce) {
          const ed = tinymce.get(`f_content_${lang()}`) || tinymce.get('f_content_ar');
          if (!content && ed) content = ed.getContent();
        }
        desc = val('meta_description') || strip(content);
      }
      titleEl.textContent = title.length > 62 ? title.slice(0, 60) + '…' : title;
      descEl.textContent = desc.length > 162 ? desc.slice(0, 158) + '…' : desc;
    };
    form.addEventListener('input', update);
    form.addEventListener('click', e => { if (e.target.closest('[data-lang-all-btn]')) setTimeout(update); });
    update();
  });

  // ------------------------------------------------------------ media fields
  document.querySelectorAll('[data-media]').forEach(box => {
    const file = box.querySelector('input[type=file]');
    const preview = box.querySelector('.media-preview');
    const img = preview?.querySelector('img');
    const path = box.querySelector('[data-media-path]');
    file?.addEventListener('change', () => {
      const f = file.files[0];
      if (!f) return;
      if (img && f.type.startsWith('image/')) { img.src = URL.createObjectURL(f); preview.classList.remove('d-none'); }
      const link = preview?.querySelector('[data-file-link]');
      if (link) { link.textContent = f.name; preview.classList.remove('d-none'); }
    });
    path?.addEventListener('change', () => {
      if (img && path.value) { img.src = /^(https?:)?\/\//.test(path.value) ? path.value : '/' + path.value.replace(/^\//, ''); preview.classList.remove('d-none'); }
    });
    box.querySelector('[data-media-remove]')?.addEventListener('change', e => preview?.classList.toggle('opacity-25', e.target.checked));
  });

  // Colour pickers mirror their text box
  document.querySelectorAll('[data-color-sync]').forEach(picker => {
    const text = document.getElementById(picker.dataset.colorSync);
    picker.addEventListener('input', () => { text.value = picker.value; text.dispatchEvent(new Event('input', { bubbles: true })); });
    text.addEventListener('input', () => { if (/^#[0-9a-f]{6}$/i.test(text.value)) picker.value = text.value; });
  });

  // Loading screen live preview
  const demo = document.querySelector('.pp-demo');
  if (demo) {
    const bind = (name, prop) => document.querySelector(`[name="${name}"]`)?.addEventListener('input', e => demo.style.setProperty(prop, e.target.value));
    bind('preloader_bg', '--pp-bg'); bind('preloader_accent', '--pp-accent'); bind('preloader_dark', '--pp-dark');
    document.querySelector('[name="preloader_text[ar]"]')?.addEventListener('input', e => { demo.querySelector('[data-pp-text]').textContent = e.target.value; });
    document.querySelector('[name="preloader_logo_file"]')?.addEventListener('change', e => {
      const f = e.target.files[0]; if (f) demo.querySelector('[data-pp-logo]').src = URL.createObjectURL(f);
    });
  }

  // Copy buttons
  document.addEventListener('click', e => {
    const btn = e.target.closest('[data-copy-text]');
    if (!btn) return;
    navigator.clipboard?.writeText(btn.dataset.copyText).then(() => toastr.info(t.copied));
  });

  // ------------------------------------------------------------ rich text editor
  if (window.tinymce) {
    document.querySelectorAll('textarea.js-editor').forEach(area => {
      const mini = area.dataset.mini === '1';
      tinymce.init({
        target: area,
        license_key: 'gpl',
        directionality: area.dataset.dir || (A.rtl ? 'rtl' : 'ltr'),
        height: mini ? 220 : 480,
        menubar: !mini,
        branding: false,
        promotion: false,
        // Keep the original theme markup exactly as it is (classes, data attributes, empty spans…).
        valid_elements: '*[*]',
        extended_valid_elements: '*[*]',
        valid_children: '+body[style|link|section],+div[style|link|section],+a[div|h1|h2|h3|h4|h5|p|span|img|figure|section],+section[style|link]',
        convert_urls: false,
        entity_encoding: 'raw',
        allow_unsafe_link_target: true,
        pad_empty_with_br: false,
        remove_trailing_brs: false,
        keep_styles: true,
        plugins: 'advlist autolink lists link image media table code fullscreen preview searchreplace wordcount directionality charmap',
        toolbar: mini
          ? 'bold italic underline | link | bullist numlist | ltr rtl | removeformat code'
          : 'undo redo | blocks | bold italic underline forecolor | alignright aligncenter alignleft alignjustify | ltr rtl | bullist numlist | link image media table | removeformat | code fullscreen',
        content_style: 'body { font-family: Cairo, Arial, sans-serif; font-size: 16px; line-height: 1.8; } img { max-width: 100%; height: auto; }',
        content_css: false,
        images_upload_handler: blob => new Promise((resolve, reject) => {
          const body = new FormData();
          body.append('file', blob.blob(), blob.filename());
          fetch(A.uploadUrl, { method: 'POST', body, headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } })
            .then(r => r.ok ? r.json() : r.json().then(j => Promise.reject(j.message || t.failed)))
            .then(j => resolve(j.location))
            .catch(err => reject(typeof err === 'string' ? err : t.failed));
        }),
        file_picker_types: 'image file',
        file_picker_callback: (callback, value, meta) => {
          const input = document.createElement('input');
          input.type = 'file';
          if (meta.filetype === 'image') input.accept = 'image/*';
          input.onchange = () => {
            const body = new FormData();
            body.append('file', input.files[0]);
            fetch(A.uploadUrl, { method: 'POST', body, headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } })
              .then(r => r.json()).then(j => callback(j.location, { title: input.files[0].name })).catch(() => toastr.error(t.failed));
          };
          input.click();
        },
        setup: editor => {
          editor.on('change input', () => { editor.save(); markDirty(); area.dispatchEvent(new Event('input', { bubbles: true })); });
        },
      });
    });
  }

  // ------------------------------------------------------------ unsaved changes warning
  let dirty = false;
  function markDirty() { dirty = true; }
  document.querySelectorAll('form[data-unsaved]').forEach(form => {
    form.addEventListener('input', markDirty);
    form.addEventListener('change', markDirty);
    form.addEventListener('submit', () => { window.__leaving = true; if (window.tinymce) tinymce.triggerSave(); });
  });
  window.addEventListener('beforeunload', e => {
    if (dirty && !window.__leaving) { e.preventDefault(); e.returnValue = t.unsaved; }
  });

  // Bootstrap tooltips
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
})();
