(() => {
	const source = document.querySelector('template[data-wajhat-suggestions]');
	if (!source) return;
	const normalize = s => s.trim().toLowerCase().replace(/[ً-ْـ]/g, '').replace(/[أإآ]/g, 'ا').replace(/ة/g, 'ه');
	const links = [...source.content.querySelectorAll('a')];
	for (const form of document.querySelectorAll('.wajhat-header-search')) {
		const input = form.querySelector('input[type=search]');
		const panel = document.createElement('div');
		panel.className = 'wajhat-suggestions';
		panel.hidden = true;
		form.append(panel);
		const close = () => { panel.hidden = true; };
		function update() {
			const term = normalize(input.value);
			const matches = term ? links.filter(a => normalize(a.querySelector('span').textContent).includes(term)).slice(0, 5) : [];
			panel.replaceChildren(...matches.map(a => a.cloneNode(true)));
			panel.hidden = !matches.length;
		}
		input.addEventListener('input', update);
		input.addEventListener('focus', update);
		form.addEventListener('focusout', event => {
			if (!form.contains(event.relatedTarget)) close();
		});
		panel.addEventListener('mousedown', event => event.preventDefault());
		form.addEventListener('keydown', event => {
			if (panel.hidden) return;
			const items = [input, ...panel.children];
			if (event.key === 'Escape') {
				event.preventDefault();
				input.focus();
				close();
			} else if (['ArrowDown', 'ArrowUp'].includes(event.key)) {
				event.preventDefault();
				const offset = event.key === 'ArrowDown' ? 1 : -1;
				items[(items.indexOf(event.target) + offset + items.length) % items.length].focus();
			}
		});
	}
})();
