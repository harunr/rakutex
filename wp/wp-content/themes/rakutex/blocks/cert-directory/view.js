(function () {
	'use strict';
	document.querySelectorAll('[data-rt-cert-dir]').forEach(function (root) {
		var chips = root.querySelectorAll('[data-rt-group]');
		var cards = root.querySelectorAll('[data-rt-cert-card]');
		chips.forEach(function (chip) {
			chip.addEventListener('click', function () {
				var g = chip.getAttribute('data-rt-group') || 'all';
				chips.forEach(function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
				cards.forEach(function (card) {
					card.style.display = (g === 'all' || card.getAttribute('data-group') === g) ? '' : 'none';
				});
			});
		});
	});
})();
