(function () {
	'use strict';
	document.querySelectorAll('[data-rt-process="tabs"]').forEach(function (root) {
		var tabs = root.querySelectorAll('[data-rt-tab]');
		var panels = root.querySelectorAll('[data-rt-panel]');
		tabs.forEach(function (tab) {
			tab.addEventListener('click', function () {
				var idx = tab.getAttribute('data-rt-tab');
				tabs.forEach(function (t) {
					var active = t === tab;
					t.setAttribute('aria-selected', active ? 'true' : 'false');
					t.setAttribute('aria-pressed', active ? 'true' : 'false');
				});
				panels.forEach(function (p) {
					p.hidden = p.getAttribute('data-rt-panel') !== idx;
				});
			});
		});
	});
})();
