(function () {
	'use strict';
	document.querySelectorAll('[data-rt-category-grid]').forEach(function (root) {
		var activeFamily = 'all';
		var query = '';
		var chips = root.querySelectorAll('[data-rt-family]');
		var search = root.querySelector('[data-rt-search]');
		var cards = root.querySelectorAll('[data-rt-card]');
		var counter = root.querySelector('[data-rt-count]');

		function applyFilter() {
			var shown = 0;
			cards.forEach(function (card) {
				var fams = (card.getAttribute('data-families') || '').split(/\s+/);
				var title = card.getAttribute('data-title') || '';
				var matchFam = activeFamily === 'all' || fams.indexOf(activeFamily) !== -1;
				var matchQ = !query || title.indexOf(query) !== -1;
				var vis = matchFam && matchQ;
				card.style.display = vis ? '' : 'none';
				if (vis) shown++;
			});
			if (counter) {
				counter.textContent = 'Showing ' + shown + ' of ' + cards.length + ' categories';
			}
		}

		chips.forEach(function (chip) {
			chip.addEventListener('click', function () {
				activeFamily = chip.getAttribute('data-rt-family') || 'all';
				chips.forEach(function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
				applyFilter();
			});
		});

		if (search) {
			search.addEventListener('input', function () {
				query = (search.value || '').trim().toLowerCase();
				applyFilter();
			});
		}
	});
})();
