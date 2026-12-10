(() => {
	const header = document.querySelector('[data-wajhat-header]');
	if (!header) return;

	const menu = header.querySelector('[data-wajhat-mobile-menu]');
	const panel = header.querySelector('[data-wajhat-menu-panel]');
	const menuDialog = header.querySelector('[data-wajhat-menu-dialog]');
	const searchDialog = header.querySelector('[data-wajhat-search-dialog]');
	const search = header.querySelector('[data-wajhat-open-search]');
	const occasions = [...header.querySelectorAll('[data-occasion-menu]')];
	for (const item of occasions) {
		item.addEventListener('toggle', () => {
			if (!item.open) return;
			for (const other of occasions) if (other !== item) other.open = false;
		});
		item.addEventListener('keydown', (event) => {
			if (event.key !== 'Escape' || !item.open) return;
			item.open = false;
			item.querySelector('summary').focus();
		});
	}
	document.addEventListener('click', (event) => {
		for (const item of occasions) if (item.open && !item.contains(event.target)) item.open = false;
	});

	if (typeof menuDialog.showModal === 'function') {
		const menuButton = menu.querySelector('summary');
		menuDialog.append(panel);
		panel.querySelector('[data-wajhat-close-dialog]').hidden = false;
		menuButton.setAttribute('aria-haspopup', 'dialog');
		search.setAttribute('aria-haspopup', 'dialog');

		menuButton.addEventListener('click', (event) => {
			event.preventDefault();
			menuDialog.showModal();
			panel.querySelector('[data-wajhat-close-dialog]').focus();
		});
		search.addEventListener('click', (event) => {
			if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
			event.preventDefault();
			searchDialog.showModal();
			searchDialog.querySelector('input[type=search]').focus();
		});
		for (const dialog of [menuDialog, searchDialog]) {
			dialog.querySelector('[data-wajhat-close-dialog]').addEventListener('click', () => dialog.close());
			dialog.addEventListener('click', (event) => {
				if (event.target === dialog) {
					dialog.close();
					return;
				}
				if (dialog === menuDialog && event.target.closest('a[href]')) dialog.close();
			});
		}

		const desktop = matchMedia('(min-width: 768px)');
		desktop.addEventListener('change', () => {
			if (desktop.matches) {
				for (const dialog of [menuDialog, searchDialog]) if (dialog.open) dialog.close();
			} else {
				for (const item of occasions) item.open = false;
			}
		});
	}

	function refreshCartBadge() {
		if (window.jQuery && window.wc_cart_fragments_params) {
			window.jQuery(document.body).trigger('wc_fragment_refresh');
		}
	}
	document.body.addEventListener('wc-blocks_added_to_cart', refreshCartBadge);
	document.body.addEventListener('wc-blocks_removed_from_cart', refreshCartBadge);
})();
