(() => {
	const form = document.querySelector('.wajhat-catalog__form');
	if (!form) return;

	const sort = form.querySelector('[name="orderby"]');
	sort.addEventListener('change', () => form.requestSubmit());

	const open = form.querySelector('[data-filter-open]');
	const dialog = form.querySelector('[data-filter-dialog]');
	const panel = form.querySelector('[data-filter-panel]');
	const close = form.querySelector('[data-filter-close]');
	if (typeof dialog.showModal !== 'function') return;

	const narrow = matchMedia('(max-width: 767px)');
	const sync = () => {
		if (!narrow.matches && dialog.open) dialog.close();
		open.hidden = !narrow.matches;
		close.hidden = !narrow.matches;
		if (narrow.matches) dialog.append(panel);
		else dialog.before(panel);
	};
	open.addEventListener('click', () => {
		dialog.showModal();
		close.focus();
	});
	close.addEventListener('click', () => dialog.close());
	dialog.addEventListener('click', (event) => {
		if (event.target === dialog) dialog.close();
	});
	narrow.addEventListener('change', sync);
	sync();
})();
