jQuery(document).ready(function($) {
    const root = document.getElementById('rneowp_banner_option');
    if (!root) return;
    const field = name => document.getElementById('rneowp_banner_' + name);
    const tabs = Array.from(root.querySelectorAll('.rneowp-tab'));
    const panels = Array.from(root.querySelectorAll('.rneowp-panel'));
    const tabKey = 'rneowp_banner_tab_' + root.dataset.page;
    const saveBar = root.querySelector('.rneowp-save');
    const sample = field('sample');
    const frame = field('frame');
    const devices = Array.from(root.querySelectorAll('.rneowp-device'));
    let frameWidth = 1200;
    let plain = false;
    let touched = false;
    let initial = null;
    let timer = 0;
    const previewTabs = ['look', 'content'];
    const sampleCard = root.querySelector('.rneowp-sample-card');
    const colors = {};
    function openTab(id) {
        if (!tabs.some(tab => tab.dataset.tab === id)) id = tabs[0].dataset.tab;
        tabs.forEach(tab => {
            const active = tab.dataset.tab === id;
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.tabIndex = active ? 0 : -1;
        });
        panels.forEach(panel => panel.classList.toggle('rneowp-open', panel.dataset.tab === id));
        try { sessionStorage.setItem(tabKey, id); } catch (e) {}
        saveBar.style.display = !saveBar.dataset.tabs || saveBar.dataset.tabs.split(' ').includes(id) ? '' : 'none';
        if (!sampleCard) return;
        sampleCard.style.display = previewTabs.includes(id) ? '' : 'none';
        if (previewTabs.includes(id)) updateSample();
    }
    function updateLater() {
        clearTimeout(timer);
        timer = setTimeout(updateSample, 150);
    }
    function editorContent() {
        const editor = window.tinymce ? tinymce.get('rneowp_banner_content') : null;
        if (editor && editor.initialized && !editor.isHidden()) {
            const html = editor.getContent();
            if (initial === null) initial = html;
            if (html !== initial) touched = true;
            return touched ? html : null;
        }
        const text = field('content');
        if (!text) return null;
        if (text.value !== text.defaultValue) touched = true;
        return touched && window.switchEditors && switchEditors.wpautop ? switchEditors.wpautop(text.value) : null;
    }
    function bindEditor(editor) {
        if (!editor || editor.id !== 'rneowp_banner_content') return;
        if (initial === null) initial = editor.getContent();
        editor.on('input keyup change undo redo ExecCommand SetContent', updateLater);
    }
    function textCss(id) {
        const number = name => Math.min(199, parseInt(field(name).value, 10) || 0);
        const spacing = value => {
            const list = (value.match(/[0-9]+/g) || []).slice(0, 4).map(item => Math.min(999, parseInt(item, 10)) + 'px');
            return list.length ? 'padding:' + list.join(' ') + ';' : '';
        };
        const size = Math.min(99, number('font_size'));
        const line = number('line_height');
        const accent = Math.min(99, number('accent_size'));
        const bold = id + ' .rneowp_banner-text b, ' + id + ' .rneowp_banner-text strong';
        const css = [
            id + ' .rneowp_banner-content{' + (size ? 'font-size:' + size + 'px;' : '') + 'line-height:' + (line ? line + 'px' : '1.6') + ';' + spacing(field('padding').value) + 'text-align:' + field('align').value + ';}',
            colors.accent_color || accent ? bold + '{' + (colors.accent_color ? 'color:' + colors.accent_color + ';' : '') + (accent ? 'font-size:' + accent + 'px;line-height:1.4;' : '') + '}' : ''
        ];
        const points = Array.from(root.querySelectorAll('#rneowp_banner_points .rneowp-breakpoint')).map(row => {
            const point = {};
            row.querySelectorAll('[data-key]').forEach(input => { point[input.dataset.key] = input.type === 'checkbox' ? input.checked : input.value.trim(); });
            return point;
        }).filter(point => parseInt(point.width, 10) >= 200).sort((a, b) => parseInt(b.width, 10) - parseInt(a.width, 10));
        points.forEach(point => {
            const value = (key, min, max) => /^-?[0-9]+$/.test(point[key]) ? Math.max(min, Math.min(max, parseInt(point[key], 10))) : null;
            const x = value('bg_x', -3000, 3000), width = value('bg_width', 1, 3000), font = value('font_size', 1, 99), height = value('line_height', 1, 199);
            const background = (x !== null ? 'background-position:' + x + 'px bottom;' : '') + (width !== null ? 'background-size:' + width + 'px auto;' : '');
            const content = (font !== null ? 'font-size:' + font + 'px;' : '') + (height !== null ? 'line-height:' + height + 'px;' : '') + (point.padding ? spacing(point.padding) : '');
            const rules = (background ? id + '{' + background + '}' : '') + (content ? id + ' .rneowp_banner-content{' + content + '}' : '') + (point.nobreaks ? id + ' .rneowp_banner-content br{display:none!important;}' : '');
            if (rules) css.push('@media (max-width:' + Math.min(3000, parseInt(point.width, 10)) + '.98px){' + rules + '}');
        });
        return css.join('\n');
    }
    function buildCss() {
        const address = name => field(name).value.trim().replace(/["\\\n]/g, encodeURIComponent);
        const id = '#rneowp_banner';
        const image = address('bgimage');
        const mobile = address('bgimage_mobile');
        const button = id + ' .rneowp_banner-button';
        const close = id + ' #close-rneowp_banner';
        const background = image ? 'url("' + image + '") no-repeat scroll center bottom ' + colors.bgcolor : colors.bgcolor;
        return [
            plain ? 'body{font-family:Arial,sans-serif;}.container{margin:0 auto;max-width:1170px;}' : '',
            rneowp_banner_l10n.sample.css,
            id + '{background:' + background + ';color:' + colors.fontcolor + ';}',
            field('container').checked ? id + ' .container{position:relative;}' : '',
            close + '{color:' + colors.xcolor + ';right:' + Math.min(199, parseInt(field('close_right').value, 10) || 0) + 'px;top:' + Math.min(199, parseInt(field('close_top').value, 10) || 0) + 'px;}',
            close + ' svg{height:' + (Math.min(99, parseInt(field('close_size').value, 10) || 0) || 14) + 'px;width:' + (Math.min(99, parseInt(field('close_size').value, 10) || 0) || 14) + 'px;}',
            close + ':hover{color:' + (colors.xcolor_hover || colors.xcolor) + ';}',
            button + '{' + (colors.btn_bg ? 'background:' + colors.btn_bg + ';' : '') + (colors.btn_color ? 'color:' + colors.btn_color + ';' : '') + '}',
            textCss(id),
            mobile ? '@media (max-width:767.98px){' + id + '{background-image:url("' + mobile + '");background-position:center bottom;background-size:cover;}}' : '',
            field('hide_mobile').checked ? '@media (max-width:767.98px){' + id + '{display:none!important;}}' : '',
            field('hide_desktop').checked ? '@media (min-width:768px){' + id + '{display:none!important;}}' : '',
            'html,body{margin:0!important;overflow:hidden!important;}',
            id + '{bottom:auto!important;top:0!important;transform:none!important;transition:none!important;}'
        ].join('\n');
    }
    function secondsLeft() {
        const now = Date.parse(rneowp_banner_l10n.sample.now + 'Z') + performance.now();
        const end = new Date(field('date_to').value + 'Z');
        if (isNaN(end)) return 0;
        if (field('yearly').checked && field('date_from').value) {
            for (let i = 0; i < 200 && end <= now; i++) end.setUTCFullYear(end.getUTCFullYear() + 1);
        }
        return Math.ceil((end - now) / 1000);
    }
    function updateCountdown() {
        const doc = frame.contentDocument;
        const text = doc ? doc.querySelector('.rneowp_banner-text') : null;
        if (!text) return;
        let box = doc.querySelector('.rneowp_banner-countdown');
        const left = field('countdown').checked ? secondsLeft() : 0;
        if (left <= 0) {
            if (box) box.remove();
            return;
        }
        if (!box) {
            box = doc.createElement('div');
            box.className = 'rneowp_banner-countdown';
            text.insertAdjacentElement('afterend', box);
        }
        const parts = [[Math.floor(left / 86400), 'd'], [Math.floor(left / 3600) % 24, 'h'], [Math.floor(left / 60) % 60, 'min'], [left % 60, 's']];
        box.innerHTML = parts.filter((part, i) => i || part[0]).map(part => '<span>' + part[0] + ' <small>' + part[1] + '</small></span>').join('');
    }
    function updateSample() {
        const logo = root.querySelector('.rneowp-logo-item');
        if (logo) {
            logo.style.background = logo.parentNode.style.color = colors.fontcolor;
            logo.style.color = logo.parentNode.style.background = colors.bgcolor;
        }
        root.querySelectorAll('.rneowp-image').forEach(item => {
            item.querySelector('.rneowp-remove').style.display = item.querySelector('input').value.trim() ? '' : 'none';
        });
        field('pagelist').style.display = ['only', 'except'].includes(field('where').value) ? '' : 'none';
        field('xstyles').style.display = field('container').checked ? '' : 'none';
        const doc = frame.contentDocument;
        const style = doc ? doc.getElementById('rneowp_banner-style') : null;
        if (!style || !doc.getElementById('rneowp_banner')) return;
        style.textContent = buildCss();
        const content = editorContent();
        if (content !== null) doc.querySelector('.rneowp_banner-text').innerHTML = content;
        let link = doc.querySelector('.rneowp_banner-button');
        const text = field('btn_text').value.trim();
        const show = text !== '' && field('btn_url').value.trim() !== '';
        if (show && !link) {
            link = doc.createElement('a');
            link.className = 'rneowp_banner-button';
            link.href = '#';
            doc.querySelector('.rneowp_banner-content').appendChild(link);
        }
        if (show && link.textContent !== text) link.textContent = text;
        if (!show && link) link.remove();
        updateCountdown();
        const available = sample.clientWidth;
        if (!available) return;
        const scale = Math.min(1, available / frameWidth);
        frame.style.width = frameWidth + 'px';
        frame.style.transform = 'scale(' + scale + ')';
        frame.style.left = Math.max(0, (available - frameWidth * scale) / 2) + 'px';
        const height = Math.ceil(doc.getElementById('rneowp_banner').getBoundingClientRect().height);
        frame.style.height = height + 'px';
        field('hidden').style.display = height ? 'none' : '';
        sample.style.height = height ? Math.ceil(height * scale) + 'px' : '60px';
    }
    function loadPlain() {
        plain = true;
        frame.srcdoc = '<!doctype html><html><head><meta charset="utf-8"></head><body>' + rneowp_banner_l10n.sample.html + '<style id="rneowp_banner-style"></style></body></html>';
    }
    function frameLoaded() {
        let doc = null;
        try { doc = frame.contentDocument; } catch (e) {}
        if (doc && doc.URL === 'about:blank') return;
        const banner = doc ? doc.getElementById('rneowp_banner') : null;
        if (!banner) {
            if (!plain) loadPlain();
            return;
        }
        if (!doc.getElementById('rneowp_banner-style')) {
            const style = doc.createElement('style');
            style.id = 'rneowp_banner-style';
            doc.head.appendChild(style);
        }
        for (let node = banner; node && node !== doc.body; node = node.parentElement) {
            Array.from(node.parentElement.children).forEach(item => {
                if (item !== node) item.style.setProperty('display', 'none', 'important');
            });
        }
        banner.classList.add('rneowp-visible');
        doc.addEventListener('click', e => e.preventDefault(), true);
        doc.addEventListener('submit', e => e.preventDefault(), true);
        field(plain ? 'note_plain' : 'note_site').style.display = '';
        updateSample();
        if (doc.fonts && doc.fonts.ready) doc.fonts.ready.then(updateSample);
    }
    devices.forEach(device => device.addEventListener('click', () => {
        frameWidth = parseInt(device.dataset.width, 10);
        devices.forEach(item => item.setAttribute('aria-pressed', item === device ? 'true' : 'false'));
        updateSample();
    }));
    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => openTab(tab.dataset.tab));
        tab.addEventListener('keydown', e => {
            if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
            const next = tabs[(i + (e.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length];
            openTab(next.dataset.tab);
            next.focus();
        });
    });
    panels.forEach(panel => panel.addEventListener('invalid', () => openTab(panel.dataset.tab), true));
    root.querySelectorAll('.rneowp-color-field').forEach(input => {
        const name = input.id.replace('rneowp_banner_', '');
        colors[name] = input.value;
        $(input).wpColorPicker({
            change: function(event, ui) {
                colors[name] = ui.color.toString();
                updateSample();
            },
            clear: function() {
                colors[name] = '';
                updateSample();
            },
            hide: true
        });
    });
    if (frame) {
        field('container').addEventListener('change', updateSample);
        const lookPanel = document.getElementById('rneowp-panel-look');
        ['input', 'change'].forEach(name => lookPanel.addEventListener(name, updateLater));
        const points = field('points');
        const template = field('point_template');
        let added = 0;
        field('add_point').addEventListener('click', () => {
            if (points.children.length >= 6) return;
            added++;
            points.insertAdjacentHTML('beforeend', template.innerHTML.split('__i__').join('n' + added));
            const width = points.lastElementChild.querySelector('[data-key="width"]');
            width.focus();
            updateLater();
        });
        points.addEventListener('click', e => {
            const button = e.target.closest('.rneowp-remove-point');
            if (!button) return;
            button.closest('.rneowp-breakpoint').remove();
            updateLater();
        });
        $(document).on('tinymce-editor-init', (event, editor) => bindEditor(editor));
        if (window.tinymce && tinymce.get('rneowp_banner_content') && tinymce.get('rneowp_banner_content').initialized) bindEditor(tinymce.get('rneowp_banner_content'));
        const contentPanel = document.getElementById('rneowp-panel-content');
        ['input', 'keyup', 'click'].forEach(name => contentPanel.addEventListener(name, updateLater));
        window.addEventListener('resize', updateSample);
        ['hide_mobile', 'hide_desktop', 'where'].forEach(name => field(name).addEventListener('change', updateSample));
        ['btn_text', 'btn_url'].forEach(name => field(name).addEventListener('input', updateLater));
        root.querySelectorAll('.rneowp-image').forEach(item => {
            const input = item.querySelector('input');
            let mediaUploader;
            input.addEventListener('input', updateSample);
            item.querySelector('.rneowp-upload').addEventListener('click', function() {
                if (!mediaUploader) {
                    mediaUploader = wp.media({
                        title: rneowp_banner_l10n.title,
                        button: { text: rneowp_banner_l10n.button },
                        multiple: false
                    });
                    mediaUploader.on('select', function() {
                        input.value = mediaUploader.state().get('selection').first().toJSON().url;
                        updateSample();
                    });
                }
                mediaUploader.open();
            });
            item.querySelector('.rneowp-remove').addEventListener('click', function() {
                input.value = '';
                updateSample();
            });
        });
    }
    let saved = '';
    try { saved = sessionStorage.getItem(tabKey) || ''; } catch (e) {}
    openTab(saved);
    root.classList.add('rneowp-ready');
    const form = field('form');
    const snapshot = () => {
        const data = new FormData(form);
        data.delete('rneowp_banner_content');
        return new URLSearchParams(data).toString();
    };
    const clean = snapshot();
    let leaving = false;
    function contentChanged() {
        if (!frame) return false;
        const editor = window.tinymce ? tinymce.get('rneowp_banner_content') : null;
        if (editor && editor.initialized && !editor.isHidden()) return initial !== null && editor.getContent() !== initial;
        const text = field('content');
        if (!text) return false;
        if (initial === null || !window.switchEditors || !switchEditors.wpautop) return text.value !== text.defaultValue;
        const bare = html => html.replace(/\s+/g, '');
        return text.value !== text.defaultValue && bare(switchEditors.wpautop(text.value)) !== bare(initial);
    }
    form.addEventListener('submit', () => { leaving = true; });
    root.querySelectorAll('.rneowp-tool').forEach(tool => tool.addEventListener('submit', () => {
        leaving = tool.dataset.action !== 'duplicate';
        if (tool.dataset.action === 'export') setTimeout(() => { leaving = false; }, 3000);
    }));
    root.querySelectorAll('[data-confirm]').forEach(button => button.addEventListener('click', e => {
        if (button.form && button.form.checkValidity() && !window.confirm(button.dataset.confirm)) e.preventDefault();
    }));
    const order = field('order');
    if (order) $(root).find('.rneowp-items').sortable({
        axis: 'y',
        handle: '.rneowp-handle',
        items: '> .rneowp-item',
        placeholder: 'rneowp-placeholder',
        forcePlaceholderSize: true,
        tolerance: 'pointer',
        update: function() {
            order.elements.order.value = Array.from(root.querySelectorAll('.rneowp-item')).map(item => item.dataset.id).join(',');
            leaving = true;
            order.submit();
        }
    });
    window.addEventListener('beforeunload', e => {
        if (leaving || (snapshot() === clean && !contentChanged())) return;
        e.preventDefault();
        e.returnValue = '';
    });
    if (!frame) return;
    frame.addEventListener('load', frameLoaded);
    frame.src = rneowp_banner_l10n.sample.url;
    updateSample();
    setInterval(updateCountdown, 1000);
});