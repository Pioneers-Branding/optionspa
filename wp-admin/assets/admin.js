(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
  const api = (path, opts = {}) => fetch(WPA.base + path, { credentials: 'same-origin', ...opts, headers: { 'X-WP-Nonce': WPA.nonce, ...(opts.headers || {}) } })
    .then(async (r) => { const j = await r.json().catch(() => ({ error: 'Unexpected server response (' + r.status + ')' })); if (!r.ok && !j.error) j.error = 'Request failed (' + r.status + ')'; j._status = r.status; return j; });
  const kb = (n) => n > 1048576 ? (n / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(n / 1024)) + ' KB';
  const url = (rel) => '/' + rel.replace(/^\/+/, '');

  // ------------------------------------------------------------ uploads
  function upload(files, progressEl) {
    const jobs = Array.from(files).map((f) => {
      const row = document.createElement('div');
      row.textContent = 'Uploading ' + f.name + '…';
      progressEl && progressEl.prepend(row);
      const fd = new FormData();
      fd.append('async-upload', f);
      fd.append('_wpnonce', WPA.nonce);
      return api('media.php?action=upload', { method: 'POST', body: fd }).then((j) => {
        if (j.error) { row.className = 'err'; row.textContent = '“' + f.name + '” has failed to upload. ' + j.error; return null; }
        row.className = 'ok'; row.textContent = f.name + ' uploaded.';
        return j.files[0];
      });
    });
    return Promise.all(jobs).then((r) => r.filter(Boolean));
  }
  function dropzone(zone, onDone) {
    const input = $('[data-upload-input]', zone);
    const prog = $('[data-upload-progress]', zone) || $('[data-upload-progress]');
    input && input.addEventListener('change', () => { upload(input.files, prog).then(onDone); input.value = ''; });
    ['dragenter', 'dragover'].forEach((e) => zone.addEventListener(e, (ev) => { ev.preventDefault(); zone.classList.add('drag'); }));
    ['dragleave', 'drop'].forEach((e) => zone.addEventListener(e, (ev) => { ev.preventDefault(); zone.classList.remove('drag'); }));
    zone.addEventListener('drop', (ev) => upload(ev.dataTransfer.files, prog).then(onDone));
  }

  // ------------------------------------------------------------ media grid (library page + picker)
  function mediaGrid(root, { onSelect, onOpen, type = '' } = {}) {
    const grid = $('[data-media-grid]', root), more = $('[data-media-more]', root), count = $('[data-media-count]', root);
    const search = $('[data-media-search]', root), typeSel = $('[data-media-type]', root);
    let page = 1, q = '', t = type, timer;
    const tile = (m) => {
      const li = document.createElement('li');
      li.className = 'attachment'; li.tabIndex = 0; li.title = m.name;
      li.innerHTML = m.type === 'image' ? '<img loading="lazy" src="' + esc(url(m.rel)) + '" alt="">' : '<div class="doc"><b>' + esc(m.ext.toUpperCase()) + '</b>' + esc(m.name) + '</div>';
      const pick = () => { $$('.attachment.selected', grid).forEach((x) => x.classList.remove('selected')); li.classList.add('selected'); (onSelect || onOpen)(m, li); };
      li.addEventListener('click', pick);
      li.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); pick(); } });
      return li;
    };
    const load = (reset) => {
      if (reset) { page = 1; grid.innerHTML = ''; }
      api('media.php?action=list&paged=' + page + '&s=' + encodeURIComponent(q) + '&type=' + encodeURIComponent(t)).then((j) => {
        j.items.forEach((m) => grid.appendChild(tile(m)));
        if (count) count.textContent = j.total + ' item' + (j.total === 1 ? '' : 's');
        if (more) more.hidden = grid.children.length >= j.total;
      });
    };
    search && search.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(() => { q = search.value.trim(); load(true); }, 250); });
    typeSel && typeSel.addEventListener('change', () => { t = typeSel.value; load(true); });
    more && more.addEventListener('click', () => { page++; load(false); });
    load(true);
    return { reload: () => load(true) };
  }

  // ------------------------------------------------------------ media picker modal
  function pickMedia({ title = 'Select or Upload Media', button = 'Select', type = 'image', alt = '' } = {}) {
    return new Promise((resolve) => {
      const back = document.createElement('div'); back.className = 'media-modal-backdrop';
      const m = document.createElement('div'); m.className = 'media-modal'; m.setAttribute('role', 'dialog'); m.setAttribute('aria-modal', 'true');
      m.innerHTML = '<div class="media-modal-head"><h1>' + esc(title) + '</h1><button type="button" class="media-modal-close" aria-label="Close">✕</button></div>' +
        '<div class="media-modal-tabs"><button type="button" data-tab="upload">Upload files</button><button type="button" class="active" data-tab="library">Media Library</button></div>' +
        '<div class="media-modal-body"><div class="media-modal-main">' +
        '<div data-pane="library"><div class="wp-filter"><span class="media-count" data-media-count></span><input type="search" placeholder="Search media" data-media-search></div><ul class="attachments" data-media-grid></ul><p class="load-more-wrapper"><button type="button" class="button" data-media-more hidden>Load more</button></p></div>' +
        '<div data-pane="upload" hidden><div class="uploader-inline big" data-dropzone><h2>Drop files to upload</h2><p>or</p><p><label class="button button-hero">Select Files<input type="file" multiple hidden data-upload-input accept="image/*,.pdf"></label></p><p class="max-upload-size">Maximum upload file size: 20 MB.</p><div class="upload-progress" data-upload-progress></div></div></div>' +
        '</div><div class="media-sidebar" data-side><h2>Attachment details</h2><p class="description">Select a file.</p></div></div>' +
        '<div class="media-modal-foot"><button type="button" class="button button-primary button-large" data-choose disabled>' + esc(button) + '</button></div>';
      document.body.append(back, m);
      let chosen = null;
      const side = $('[data-side]', m), choose = $('[data-choose]', m);
      const close = (val) => { back.remove(); m.remove(); document.removeEventListener('keydown', onKey); resolve(val); };
      const onKey = (e) => { if (e.key === 'Escape') close(null); };
      document.addEventListener('keydown', onKey);
      $('.media-modal-close', m).onclick = () => close(null);
      back.onclick = () => close(null);
      const show = (pane) => { $$('[data-tab]', m).forEach((b) => b.classList.toggle('active', b.dataset.tab === pane)); $$('[data-pane]', m).forEach((p) => p.hidden = p.dataset.pane !== pane); };
      $$('[data-tab]', m).forEach((b) => b.onclick = () => show(b.dataset.tab));
      const select = (item) => {
        chosen = item; choose.disabled = false;
        side.innerHTML = '<h2>Attachment details</h2>' + (item.type === 'image' ? '<img src="' + esc(url(item.rel)) + '" alt="">' : '') +
          '<div class="meta"><b>' + esc(item.name) + '</b><br>' + (item.size ? kb(item.size) : '') + '</div>' +
          (item.type === 'image' ? '<label>Alternative Text <textarea rows="2" data-alt>' + esc(alt) + '</textarea></label><p class="description">Describe the picture for people who cannot see it.</p>' : '') +
          '<label>File URL <input type="text" readonly value="' + esc(WPA.site + item.rel) + '"></label>';
      };
      const grid = mediaGrid(m, { onSelect: select, type: type === 'any' ? '' : type });
      dropzone($('[data-dropzone]', m), (files) => { if (files.length) { show('library'); grid.reload(); select({ rel: files[0].rel, name: files[0].name, type: /\.(pdf|mp4|webm)$/i.test(files[0].rel) ? 'document' : 'image' }); } });
      choose.onclick = () => { const a = $('[data-alt]', side); close({ ...chosen, url: url(chosen.rel), alt: a ? a.value.trim() : '' }); };
    });
  }
  window.wpaPickMedia = pickMedia;

  // ------------------------------------------------------------ media library page
  const lib = $('[data-media-library]');
  if (lib) {
    const details = $('[data-media-details]');
    const g = mediaGrid(lib, {
      onOpen: (m) => api('media.php?action=details&rel=' + encodeURIComponent(m.rel)).then((d) => {
        details.hidden = false;
        details.innerHTML = '<div class="details-card"><button type="button" class="close" aria-label="Close">✕</button><div class="preview">' +
          (m.type === 'image' ? '<img src="' + esc(url(m.rel)) + '" alt="">' : '<a class="button" href="' + esc(url(m.rel)) + '" target="_blank">Open file</a>') + '</div><div class="side">' +
          '<h2>' + esc(m.name) + '</h2><p class="description">Uploaded ' + new Date(d.mtime * 1000).toLocaleDateString() + ' · ' + kb(d.size) + (d.width ? ' · ' + d.width + ' × ' + d.height + ' pixels' : '') + '</p>' +
          '<label>File URL <input type="text" readonly value="' + esc(d.url) + '" onclick="this.select()"></label><p><button type="button" class="button" data-copy>Copy URL to clipboard</button></p>' +
          '<p><b>Used on:</b> ' + (d.used.length ? d.used.map((f) => '<code>' + esc(f) + '</code>').join(' ') : 'not used on any page') + '</p>' +
          '<p><a href="' + esc(url(m.rel)) + '" target="_blank">View media file</a> | <button type="button" class="button-link delete" data-del>Delete permanently</button></p></div></div>';
        const close = () => { details.hidden = true; details.innerHTML = ''; };
        $('.close', details).onclick = close;
        details.onclick = (e) => { if (e.target === details) close(); };
        $('[data-copy]', details).onclick = (e) => { navigator.clipboard.writeText(d.url); e.target.textContent = 'Copied!'; };
        $('[data-del]', details).onclick = () => {
          const warn = d.used.length ? 'This file is used on ' + d.used.length + ' page(s): ' + d.used.join(', ') + '. Deleting it will break the picture there.\n\n' : '';
          if (!confirm(warn + 'You are about to permanently delete this item from your site.\n"Cancel" to stop, "OK" to delete.')) return;
          const fd = new FormData(); fd.append('_wpnonce', WPA.nonce); fd.append('rel', m.rel); if (d.used.length) fd.append('force', '1');
          api('media.php?action=delete', { method: 'POST', body: fd }).then((j) => { if (j.error) alert(j.error); else { close(); g.reload(); } });
        };
      }),
    });
    const zone = $('[data-dropzone]', lib);
    zone && dropzone(zone, () => g.reload());
  }
  const bigZone = !lib && $('[data-dropzone]');
  if (bigZone) dropzone(bigZone, () => {});

  // ------------------------------------------------------------ classic editor
  const ed = $('[data-editor]');
  if (ed) {
    const vis = $('.wpa-visual', ed), txt = $('.wpa-text', ed);
    const original = txt.value;
    let mode = 'visual', dirty = false;
    vis.innerHTML = txt.value;
    const sync = () => { if (mode === 'visual' && dirty) txt.value = vis.innerHTML; };
    const words = () => { const w = (mode === 'visual' ? vis.innerText : txt.value.replace(/<[^>]+>/g, ' ')).trim().split(/\s+/).filter(Boolean).length; $('[data-wordcount]', ed).textContent = 'Word count: ' + w; seoChecks(); };
    vis.addEventListener('input', () => { dirty = true; words(); });
    txt.addEventListener('input', () => { dirty = true; words(); });
    $$('.wp-switch-editor', ed).forEach((b) => b.addEventListener('click', () => {
      if (b.dataset.tab === mode) return;
      if (b.dataset.tab === 'text') { sync(); ed.classList.add('text-mode'); } else { vis.innerHTML = txt.value; ed.classList.remove('text-mode'); }
      mode = b.dataset.tab;
      $$('.wp-switch-editor', ed).forEach((x) => x.classList.toggle('active', x === b));
    }));
    const exec = (cmd, val) => {
      vis.focus();
      if (cmd === 'link') { const u = prompt('Link URL (a page address like "contact", or a full https:// address):', 'https://'); if (u) document.execCommand('createLink', false, u); }
      else document.execCommand(cmd, false, val);
      dirty = true; words();
    };
    $$('.mce-toolbar [data-cmd]', ed).forEach((b) => {
      if (b.tagName === 'SELECT') b.addEventListener('change', () => { exec('formatBlock', b.value); });
      else b.addEventListener('mousedown', (e) => { e.preventDefault(); exec(b.dataset.cmd, b.dataset.val || null); });
    });
    $('[data-insert-media]', ed).addEventListener('click', () => {
      const sel = document.getSelection(); const range = sel.rangeCount && vis.contains(sel.anchorNode) ? sel.getRangeAt(0) : null;
      pickMedia({ title: 'Add Media', button: 'Insert into post', type: 'any' }).then((m) => {
        if (!m) return;
        const html = m.type === 'image' ? '<img src="' + esc(m.url) + '" alt="' + esc(m.alt) + '" loading="lazy">' : '<a href="' + esc(m.url) + '">' + esc(m.name) + '</a>';
        if (mode === 'text') { const p = txt.selectionStart; txt.value = txt.value.slice(0, p) + html + txt.value.slice(p); }
        else { vis.focus(); if (range) { sel.removeAllRanges(); sel.addRange(range); } document.execCommand('insertHTML', false, html); }
        dirty = true; words();
      });
    });
    const form = ed.closest('form');
    form.addEventListener('submit', () => { sync(); if (!dirty) txt.value = original; });
    words();
  }

  // ------------------------------------------------------------ post form: actions, SEO, featured image
  const pform = $('form.post-form');
  if (pform) {
    let submitting = false;
    $$('[data-do]', pform).forEach((b) => b.addEventListener('click', () => { $('#do-field').value = b.dataset.do; }));
    const title = $('#title'), slug = $('#post_name');
    if (title && slug && !slug.value) {
      title.addEventListener('input', () => { if (!slug.dataset.touched) slug.value = title.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 90); seoChecks(); });
      slug.addEventListener('input', () => { slug.dataset.touched = 1; });
    }
    $$('[data-count]', pform).forEach((f) => {
      const c = f.parentNode.querySelector('.counter');
      const upd = () => { const n = f.value.length, max = +f.dataset.count; c.textContent = n + ' / ' + max + ' characters'; c.className = 'counter ' + (n > max ? 'over' : n >= max * 0.5 ? 'good' : ''); seoChecks(); };
      f.addEventListener('input', upd); upd();
    });
    $('#focus') && $('#focus').addEventListener('input', seoChecks);
    let changed = false;
    pform.addEventListener('input', () => { changed = true; });
    pform.addEventListener('submit', () => { submitting = true; });
    window.addEventListener('beforeunload', (e) => { if (changed && !submitting) { e.preventDefault(); e.returnValue = ''; } });
    const pf = $('[data-pick-featured]', pform);
    pf && pf.addEventListener('click', (e) => {
      e.preventDefault();
      pickMedia({ title: 'Featured image', button: 'Set featured image', alt: $('[data-featured-alt]', pform).value }).then((m) => {
        if (!m) return;
        $('[data-featured]', pform).value = m.rel; $('[data-featured-alt]', pform).value = m.alt;
        pf.innerHTML = '<img src="' + esc(m.url) + '" alt="">'; changed = true; seoChecks();
      });
    });
    seoChecks();
  }

  function seoChecks() {
    const box = $('[data-seo-checks]');
    if (!box) return;
    const f = (id) => ($('#' + id) || {}).value || '';
    const t = f('seo_title') || f('title'), d = f('seo_desc'), k = f('focus').trim().toLowerCase();
    $('[data-sp-title]').textContent = t || '(no title)';
    $('[data-sp-desc]').textContent = d || 'Add a meta description: Google shows it under the title.';
    const ed = $('[data-editor]');
    const bodyHtml = ed ? (ed.classList.contains('text-mode') ? $('.wpa-text', ed).value : $('.wpa-visual', ed).innerHTML) : '';
    const tmp = document.createElement('div'); tmp.innerHTML = bodyHtml;
    const text = tmp.textContent.toLowerCase(), wordCount = text.split(/\s+/).filter(Boolean).length;
    const firstP = (tmp.querySelector('p') || { textContent: '' }).textContent.toLowerCase();
    const imgs = $$('img', tmp), noAlt = imgs.filter((i) => !i.getAttribute('alt')).length;
    const links = $$('a[href]', tmp).map((a) => a.getAttribute('href'));
    const internal = links.filter((h) => !/^https?:/i.test(h) || h.startsWith(WPA.site)).length;
    const slugVal = (f('post_name') || location.search).toLowerCase();
    const checks = [
      [t.length > 0 && t.length <= 60 ? 'pass' : (t.length ? 'warn' : 'fail'), 'SEO title is ' + t.length + ' characters (aim for 30–60).'],
      [d.length >= 120 && d.length <= 160 ? 'pass' : (d.length ? 'warn' : 'fail'), 'Meta description is ' + d.length + ' characters (aim for 120–160).'],
    ];
    if (k) {
      const kSlug = k.replace(/[^a-z0-9]+/g, '-');
      checks.push([t.toLowerCase().includes(k) ? 'pass' : 'fail', 'Focus keyword in the SEO title.']);
      checks.push([d.toLowerCase().includes(k) ? 'pass' : 'fail', 'Focus keyword in the meta description.']);
      if (ed) checks.push([firstP.includes(k) ? 'pass' : 'warn', 'Focus keyword in the first paragraph.']);
      checks.push([slugVal.includes(kSlug) || kSlug.split('-').filter((w) => w.length > 3).every((w) => slugVal.includes(w)) ? 'pass' : 'warn', 'Focus keyword in the URL.']);
    } else checks.push(['warn', 'Set a focus keyword to get keyword checks.']);
    if (ed) {
      checks.push([wordCount >= 600 ? 'pass' : (wordCount >= 300 ? 'warn' : 'fail'), 'Content is ' + wordCount + ' words (600+ recommended for posts).']);
      checks.push([internal >= 2 ? 'pass' : 'warn', internal + ' internal link' + (internal === 1 ? '' : 's') + ' (link to at least 2 related pages).']);
      if (imgs.length) checks.push([noAlt ? 'warn' : 'pass', noAlt ? noAlt + ' image(s) without alt text.' : 'All images have alt text.']);
    }
    box.innerHTML = checks.map(([s, m]) => '<li class="' + s + '">' + esc(m) + '</li>').join('');
  }

  // ------------------------------------------------------------ visual editor
  const frame = $('#ve-frame');
  if (frame) {
    const status = $('[data-ve-status]'), save = $('[data-ve-save]'), hrefWrap = $('.ve-href'), hrefIn = $('[data-ve-href]');
    let hash = frame.dataset.hash, orig = {}, edits = {}, active = null, saving = false;
    const doc = () => frame.contentDocument;
    const mark = () => {
      const n = Object.keys(edits).length;
      status.textContent = n ? n + ' unsaved change' + (n === 1 ? '' : 's') : 'No changes';
      status.className = 've-status' + (n ? ' dirty' : '');
      save.disabled = !n || saving;
    };
    const record = (el) => {
      const id = el.dataset.wpa;
      if (el.tagName === 'IMG') return;
      const e = edits[id] || {};
      if (el.innerHTML !== orig[id].html) e.html = el.innerHTML; else delete e.html;
      if (Object.keys(e).length) edits[id] = e; else delete edits[id];
      el.classList.toggle('wpa-changed', !!edits[id]);
      mark();
    };
    const deactivate = () => {
      if (!active) return;
      active.removeAttribute('contenteditable'); record(active); active = null; hrefWrap.hidden = true;
    };
    frame.addEventListener('load', () => {
      const d = doc();
      if (!d) return;
      orig = {}; edits = {}; active = null; mark();
      $$('[data-wpa]', d).forEach((el) => { orig[el.dataset.wpa] = { html: el.innerHTML, href: el.getAttribute('href'), src: el.getAttribute('src'), alt: el.getAttribute('alt') }; });
      d.addEventListener('click', (e) => {
        const a = e.target.closest('a'); if (a) e.preventDefault();
        const el = e.target.closest('[data-wpa]');
        if (!el) { deactivate(); return; }
        e.preventDefault();
        if (el.tagName === 'IMG') {
          deactivate();
          pickMedia({ title: 'Replace image', button: 'Use this image', alt: el.getAttribute('alt') || '' }).then((m) => {
            if (!m) return;
            el.removeAttribute('srcset'); el.removeAttribute('sizes'); el.src = m.url; el.alt = m.alt;
            edits[el.dataset.wpa] = { src: m.rel, alt: m.alt }; el.classList.add('wpa-changed'); mark();
          });
          return;
        }
        if (active === el) return;
        deactivate();
        active = el; el.setAttribute('contenteditable', 'true'); el.focus();
        if (el.tagName === 'A') { hrefWrap.hidden = false; hrefIn.value = (edits[el.dataset.wpa] || {}).href ?? el.getAttribute('href') ?? ''; }
      }, true);
      d.addEventListener('submit', (e) => e.preventDefault(), true);
      d.addEventListener('input', (e) => { const el = e.target.closest && e.target.closest('[data-wpa]'); if (el) record(el); });
      d.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key === 's') { e.preventDefault(); doSave(); }
        if (e.key === 'Escape') deactivate();
        if (e.key === 'Enter' && active && /^(H[1-6]|A|BUTTON|SPAN|LI|TD|TH|DT|DD)$/.test(active.tagName)) e.preventDefault();
      });
      d.addEventListener('paste', (e) => {
        if (!active) return;
        e.preventDefault();
        d.execCommand('insertText', false, (e.clipboardData || window.clipboardData).getData('text/plain'));
      });
    });
    hrefIn.addEventListener('input', () => {
      if (!active || active.tagName !== 'A') return;
      const id = active.dataset.wpa, e = edits[id] || {};
      if (hrefIn.value !== orig[id].href) e.href = hrefIn.value; else delete e.href;
      if (Object.keys(e).length) edits[id] = e; else delete edits[id];
      active.classList.toggle('wpa-changed', !!edits[id]); mark();
    });
    $$('[data-ve-cmd]').forEach((b) => b.addEventListener('mousedown', (e) => {
      e.preventDefault();
      if (!active) { alert('Click a piece of text on the page first.'); return; }
      const cmd = b.dataset.veCmd;
      if (cmd === 'createLink') { const u = prompt('Link URL:', 'https://'); if (u) doc().execCommand('createLink', false, u); }
      else doc().execCommand(cmd, false, null);
      record(active);
    }));
    $$('[data-ve-width]').forEach((b) => b.addEventListener('click', () => { frame.style.width = b.dataset.veWidth ? b.dataset.veWidth + 'px' : '100%'; }));
    const doSave = () => {
      if (active) record(active);
      if (!Object.keys(edits).length || saving) return;
      saving = true; mark(); status.textContent = 'Saving…';
      api(frame.dataset.save, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ hash, edits }) }).then((j) => {
        saving = false;
        if (j.error) { status.className = 've-status dirty'; status.textContent = 'Not saved'; alert(j.error); mark(); return; }
        hash = j.hash; frame.dataset.hash = j.hash; edits = {};
        const y = frame.contentWindow.scrollY;
        frame.addEventListener('load', () => { frame.contentWindow.scrollTo(0, y); status.textContent = 'Saved'; status.className = 've-status saved'; }, { once: true });
        frame.contentWindow.location.reload();
      });
    };
    save.addEventListener('click', doSave);
    document.addEventListener('keydown', (e) => { if ((e.metaKey || e.ctrlKey) && e.key === 's') { e.preventDefault(); doSave(); } });
    window.addEventListener('beforeunload', (e) => { if (Object.keys(edits).length) { e.preventDefault(); e.returnValue = ''; } });
  }
})();
