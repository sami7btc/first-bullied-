(() => {
	for (const editor of document.querySelectorAll('[data-wajhat-customizer]')) {
		for (const input of editor.querySelectorAll('[data-card-field]')) {
			const targets = [...editor.querySelectorAll('[data-card-preview="' + input.dataset.cardField + '"]')];
			const examples = targets.map((target) => target.textContent);
			const update = () => {
				targets.forEach((target, index) => {
					target.textContent = input.value.trim() || examples[index];
				});
			};
			input.addEventListener('input', update);
			update();
		}

		const dialog = editor.querySelector('[data-preview-dialog]');
		if (!dialog || typeof dialog.showModal !== 'function') continue;
		const original = editor.querySelector('.wajhat-card-preview');
		const large = dialog.querySelector('[data-preview-large]');
		const openers = editor.querySelectorAll('[data-preview-open]');
		editor.querySelector('[data-preview-strip]').hidden = false;
		for (const opener of openers) {
			opener.hidden = false;
			opener.addEventListener('click', () => {
				large.replaceChildren(original.cloneNode(true));
				dialog.showModal();
			});
		}
		dialog.querySelector('[data-preview-close]').addEventListener('click', () => dialog.close());
		dialog.addEventListener('click', (event) => {
			if (event.target === dialog) dialog.close();
		});
		dialog.addEventListener('close', () => large.replaceChildren());

		const form = editor.closest('form');
		const viewport = window.visualViewport;
		if (form && viewport) {
			const adjust = () => {
				const active = document.activeElement;
				const isField = active && active.matches('input, textarea') && editor.contains(active);
				const keyboardOpen = isField && window.innerHeight - viewport.height > 140;
				form.classList.toggle('wajhat-keyboard-open', keyboardOpen);
			};
			viewport.addEventListener('resize', adjust);
			editor.addEventListener('focusin', adjust);
			editor.addEventListener('focusout', () => requestAnimationFrame(adjust));
		}
	}
})();
