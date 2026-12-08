(() => {
	for (const editor of document.querySelectorAll('[data-wajhat-customizer]')) {
		const key = 'wajhat-card:' + editor.dataset.draft;
		const fields = Array.from(editor.querySelectorAll('[data-card-field]'));
		const clear = editor.querySelector('[data-clear-draft]');

		try {
			const draft = JSON.parse(localStorage.getItem(key)) || {};
			for (const field of fields) {
				const value = draft[field.dataset.cardField];
				if (typeof value === 'string' && value.length <= (field.maxLength > 0 ? field.maxLength : 10)) {
					field.value = value;
					field.dispatchEvent(new Event('input'));
				}
			}
		} catch {
			// Customization remains available if local storage is disabled.
		}

		const save = () => {
			const draft = Object.fromEntries(fields.map((field) => [field.dataset.cardField, field.value]));
			clear.hidden = fields.every((field) => field.value === '');
			try {
				if (clear.hidden) localStorage.removeItem(key);
				else localStorage.setItem(key, JSON.stringify(draft));
			} catch {
				// Browsers can restrict local storage.
			}
		};
		editor.addEventListener('input', save);
		clear.addEventListener('click', () => {
			for (const field of fields) {
				field.value = '';
				field.dispatchEvent(new Event('input'));
			}
		});
		clear.hidden = fields.every((field) => field.value === '');
	}
})();
