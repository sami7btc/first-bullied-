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

	form.classList.add('has-drawer');
	open.hidden = false;
	close.hidden = false;
	dialog.append(panel);
	open.addEventListener('click', () => {
		dialog.showModal();
		close.focus();
	});
	close.addEventListener('click', () => dialog.close());
	dialog.addEventListener('click', (event) => {
		if (event.target === dialog) dialog.close();
	});
	form.addEventListener('submit', () => dialog.close());
})();

(() => {
	const group = document.querySelector('.wj-density');
	if (!group) return;
	const grid = group.closest('.wajhat-catalog__results').querySelector('.wajhat-design-grid');
	function display(value) {
		grid.classList.toggle('is-large', value === 'large');
		for (const button of group.children) button.setAttribute('aria-pressed', String(button.dataset.view === value));
	}
	group.hidden = false;
	try { if (localStorage.getItem('wj-view') === 'large') display('large'); } catch {}
	for (const button of group.children) button.onclick = () => {
		display(button.dataset.view);
		try { localStorage.setItem('wj-view', button.dataset.view); } catch {}
	};
})();

(() => {
	const results = document.querySelector('.wajhat-catalog__results');
	const grid = results?.querySelector('.wajhat-design-grid');
	const pagination = results?.querySelector('.woocommerce-pagination, .ct-pagination');
	const next = node => node.querySelector('a.next, a[rel="next"]');
	if (!grid || !pagination || !next(pagination)) return;
	let url = next(pagination).href;
	const more = document.createElement('button');
	more.type = 'button';
	more.className = 'wajhat-button wajhat-button--outline wj-more';
	more.textContent = 'عرض المزيد';
	pagination.before(more);
	if (!pagination.querySelector('a.prev, a[rel=prev]')) pagination.style.display = 'none';
	const status = document.createElement('p');
	status.className = 'screen-reader-text';
	status.setAttribute('role','status');
	more.before(status);
	more.onclick = async () => {
		if (more.disabled || !url) return;
		more.disabled = true;
		more.textContent = 'نحمّل التصاميم…';
		try {
			const response = await fetch(url, {mode:'same-origin'});
			if (!response.ok) throw Error();
			const page = new DOMParser().parseFromString(await response.text(), 'text/html');
			const existing = new Set([...grid.querySelectorAll('.wj-paper')].map(a => a.href));
			const items = [...page.querySelectorAll('.wajhat-catalog__results .wajhat-design-grid > li')].filter(card => !existing.has(card.querySelector('.wj-paper').href));
			if (!items.length) throw Error();
			const links = page.querySelector('.woocommerce-pagination, .ct-pagination');
			url = links && next(links)?.href;
			grid.append(...items);
			document.dispatchEvent(new Event('wajhat:append'));
			status.textContent = 'أضفنا ' + items.length + ' من التصاميم';
			items[0].querySelector('.wj-paper').focus({preventScroll:true});
			items[0].scrollIntoView({block:'start',behavior:'instant'});
			if (!url) more.remove();
		} catch {
			pagination.style.removeProperty('display');
			status.textContent = 'تعذر التحميل، استخدم روابط الصفحات';
			more.textContent = 'فتح الصفحة التالية';
			more.onclick = () => location.assign(url);
			return;
		} finally {
			more.disabled = false;
		}
		more.textContent = 'عرض المزيد';
	};
})();
