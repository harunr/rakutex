(function () {
	'use strict';
	document.querySelectorAll('[data-rt-process="tabs"]').forEach(function (root) {
		var tabs = Array.prototype.slice.call(root.querySelectorAll('[data-rt-tab]'));
		var panels = Array.prototype.slice.call(root.querySelectorAll('[data-rt-panel]'));

		function activate(idx) {
			tabs.forEach(function (t, i) {
				var active = i === idx;
				t.setAttribute('aria-selected', active ? 'true' : 'false');
				t.style.background = active ? 'var(--rt-surface-brand)' : 'var(--rt-surface)';
				t.style.borderColor = active ? 'var(--rt-surface-brand)' : 'var(--rt-border)';
				t.style.color = active ? '#fff' : 'var(--rt-text)';
				var eye = t.querySelector('.rt-eyebrow');
				if (eye) eye.style.color = active ? 'var(--rt-color-gold-500)' : 'var(--rt-link)';
			});
			panels.forEach(function (p, i) {
				p.hidden = i !== idx;
			});
		}

		tabs.forEach(function (tab, i) {
			tab.addEventListener('click', function () { activate(i); });
		});

		root.querySelectorAll('[data-rt-prev]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var cur = parseInt(btn.getAttribute('data-rt-prev'), 10);
				if (cur > 0) activate(cur - 1);
			});
		});

		root.querySelectorAll('[data-rt-next]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var cur = parseInt(btn.getAttribute('data-rt-next'), 10);
				if (cur < tabs.length - 1) activate(cur + 1);
			});
		});
	});
})();
