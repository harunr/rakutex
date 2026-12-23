(function () {
	'use strict';
	document.querySelectorAll('[data-rt-gallery]').forEach(function (root) {
		var stage = root.querySelector('[data-rt-gallery-stage] img');
		var thumbs = root.querySelectorAll('[data-rt-thumb]');
		if (!stage || !thumbs.length) return;
		thumbs.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var src = btn.getAttribute('data-rt-thumb');
				if (src) {
					stage.src = src;
					stage.removeAttribute('srcset');
				}
				thumbs.forEach(function (b) {
					var active = b === btn;
					b.setAttribute('aria-pressed', active ? 'true' : 'false');
					b.style.borderColor = active ? 'var(--rt-color-olive-500)' : 'var(--rt-border)';
				});
			});
		});
	});
})();
