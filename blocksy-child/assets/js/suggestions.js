(() => {
	const source = document.querySelector('template[data-wajhat-suggestions]');
	if (!source) return;
	const normalize = s => s.trim().toLowerCase().replace(/[ً-ْـ]/g, '').replace(/[أإآ]/g, 'ا').replace(/ة/g, 'ه');
	const links = [...source.content.querySelectorAll('a')];
	let loading;
	function products() {
		if (!loading) loading = fetch(source.dataset.source).then(response => {
			if (!response.ok) throw Error('Search unavailable');
			return response.json();
		}).then(items => {
			const cards = items.map(item => {
				const link = document.createElement('a');
				const title = document.createElement('span');
				const type = document.createElement('small');
				title.textContent = item.name;
				type.textContent = 'تصميم';
				link.href = item.url;
				if (item.image) {
					const image = document.createElement('img');
					image.alt = '';
					image.loading = 'lazy';
					image.dataset.src = item.image;
					link.append(image);
				}
				link.append(title, type);
				return link;
			});
			links.unshift(...cards);
		}).catch(() => { loading = null; });
		return loading;
	}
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
			for (const image of panel.querySelectorAll('img[data-src]')) image.src = image.dataset.src;
			panel.hidden = !matches.length;
		}
		input.addEventListener('input', update);
		input.addEventListener('focus', () => {
			update();
			products().then(() => { if (document.activeElement === input) update(); });
		});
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
