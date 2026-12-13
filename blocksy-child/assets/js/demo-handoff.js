(() => {
	const key = 'wajhat:sample:v1';
	const link = document.querySelector('[data-start-design]');
	if (link) {
		const sample = link.closest('[data-wajhat-customizer]');
		const names = sample.querySelector('[data-card-field="names"]');
		const date = sample.querySelector('[data-card-field="date"]');
		const label = sample.querySelector('[data-card-preview="names"]');
		names.addEventListener('input', () => {
			label.style.fontSize = names.value.length > 36 ? '1.1rem' : names.value.length > 18 ? '1.5rem' : '';
		});
		link.addEventListener('click', event => {
			if (event.ctrlKey || event.metaKey || event.shiftKey) return;
			try {
				sessionStorage.removeItem(key);
				if (names.value.trim() || date.value) {
					sessionStorage.setItem(key, JSON.stringify({
						product:link.dataset.startDesign, names:names.value.trim(), date:date.value, time:Date.now()
					}));
				}
			} catch { /* Opening the product still works without session storage. */ }
		});
		return;
	}
	document.addEventListener('DOMContentLoaded', () => {
		const editor = document.querySelector('[data-wajhat-studio].is-ready');
		if (!editor) return;
		let sample;
		try {
			sample = JSON.parse(sessionStorage.getItem(key));
			if (!sample || !editor.dataset.draft.startsWith(sample.product + '-')) return;
			sessionStorage.removeItem(key);
		} catch { return; }
		if (Date.now() - sample.time > 120000) return;
		const changes = ['names','date'].map(name => [editor.querySelector('[data-card-field="' + name + '"]'), sample[name]])
			.filter(([input,value]) => input && typeof value === 'string' && value && value !== input.value);
		if (!changes.length) return;
		const apply = () => {
			for (const [input,value] of changes) {
				input.value = value;
				input.dispatchEvent(new Event('input', { bubbles:true }));
			}
		};
		if (!changes.some(([input]) => input.value)) return apply();
		const button = document.createElement('button');
		button.type = 'button';
		button.textContent = 'استخدام بيانات المعاينة من الرئيسية';
		button.className = 'wajhat-button';
		button.onclick = () => { apply(); button.remove(); };
		editor.querySelector('.wajhat-studio__panel').prepend(button);
	});
})();
