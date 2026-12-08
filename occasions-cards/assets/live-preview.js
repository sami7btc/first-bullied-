(() => {
	for (const editor of document.querySelectorAll('[data-wajhat-customizer]')) {
		for (const input of editor.querySelectorAll('[data-card-field]')) {
			const preview = editor.querySelector('[data-card-preview="' + input.dataset.cardField + '"]');
			if (!preview) continue;

			const example = preview.textContent;
			const update = () => {
				preview.textContent = input.value.trim() || example;
			};
			input.addEventListener('input', update);
			update();
		}
	}
})();
