(() => {
	const config = window.wajhatFavorites;
	const limit = 60;
	const storageKey = 'wajhat-favorites:' + new URL(config.page).pathname;
	const page = document.querySelector('[data-favorites-page]');
	const parseIds = (value) => Array.isArray(value)
		? [...new Set(value.map(String).filter((id) => /^[1-9]\d{0,14}$/.test(id)))].slice(0, limit)
		: [];
	const readSaved = () => {
		try { return parseIds(JSON.parse(localStorage.getItem(storageKey))); }
		catch { return []; }
	};
	let saved = readSaved();
	document.addEventListener('wajhat:append', refreshButtons);
	let activeRequest;
	let visibleIds = [];
	const status = page?.querySelector('[data-favorites-status]');
	const shared = new URL(location.href).searchParams.get('designs');
	const isShared = shared !== null;

	function refreshButtons() {
		for (const button of document.querySelectorAll('[data-favorite-toggle]')) {
			const chosen = saved.includes(button.dataset.favoriteToggle);
			button.setAttribute('aria-pressed', String(chosen));
			button.setAttribute('aria-label', chosen ? 'إزالة من المفضلة' : 'حفظ في المفضلة');
			button.firstElementChild.textContent = chosen ? '♥' : '♡';
			button.hidden = false;
		}
		for (const count of document.querySelectorAll('[data-favorites-count]')) {
			count.textContent = saved.length || '';
		}
	}
	function updateSaved(ids) {
		saved = ids;
		try { localStorage.setItem(storageKey, JSON.stringify(ids)); }
		catch { /* The current tab can still hold the selection. */ }
		refreshButtons();
		if (page && !isShared) refreshPage();
	}
	async function refreshPage() {
		activeRequest?.abort();
		const controller = new AbortController();
		activeRequest = controller;
		const ids = isShared ? parseIds(shared.split(',')) : saved;
		const grid = page.querySelector('[data-favorites-grid]');
		const actions = page.querySelector('[data-favorite-actions]');
		grid.replaceChildren();
		actions.hidden = true;
		visibleIds = [];
		page.querySelector('[data-favorites-share-field]').hidden = true;
		if (!ids.length) {
			status.textContent = 'ما فيه تصاميم محفوظة هنا.';
			return;
		}
		status.textContent = 'جاري تحميل التصاميم…';
		try {
			const url = new URL(config.endpoint);
			url.searchParams.set('ids', ids.join(','));
			const response = await fetch(url, { signal: controller.signal });
			if (!response.ok) throw new Error('Failed to load saved designs');
			const result = await response.json();
			if (controller.signal.aborted) return;
			visibleIds = parseIds(result.ids);
			grid.innerHTML = result.html;
			status.textContent = visibleIds.length ? visibleIds.length + ' تصاميم' : 'التصاميم المحفوظة غير متاحة الآن.';
			actions.hidden = isShared || !saved.length;
			page.querySelector('[data-favorites-share]').hidden = !visibleIds.length;
			refreshButtons();
		} catch (error) {
			if (error.name !== 'AbortError') status.textContent = 'تعذّر تحميل القائمة. حدّث الصفحة وحاول مرة ثانية.';
		}
	}

	document.addEventListener('click', (event) => {
		const toggle = event.target.closest('[data-favorite-toggle]');
		if (!toggle) return;
		const id = toggle.dataset.favoriteToggle;
		updateSaved(saved.includes(id) ? saved.filter((entry) => entry !== id) : [id, ...saved].slice(0, limit));
	});
	window.addEventListener('storage', (event) => {
		if (event.key !== storageKey && event.key !== null) return;
		saved = readSaved();
		refreshButtons();
		if (page && !isShared) refreshPage();
	});
	refreshButtons();
	if (!page) return;
	if (isShared) {
		page.querySelector('[data-favorites-title]').textContent = 'قائمة تصاميم مشتركة';
		page.querySelector('[data-favorites-note]').textContent = 'تقدر تحفظ أي تصميم يعجبك في مفضلتك.';
	}
	page.querySelector('[data-favorites-clear]').addEventListener('click', () => updateSaved([]));
	page.querySelector('[data-favorites-share]').addEventListener('click', async () => {
		if (!visibleIds.length) return;
		const url = new URL(config.page);
		url.searchParams.set('designs', visibleIds.join(','));
		const field = page.querySelector('[data-favorites-share-field]');
		const input = field.querySelector('input');
		input.value = url.href;
		field.hidden = false;
		try {
			await navigator.clipboard.writeText(url.href);
			status.textContent = 'تم نسخ رابط القائمة.';
		} catch {
			input.focus();
			input.select();
		}
	});
	refreshPage();
})();
