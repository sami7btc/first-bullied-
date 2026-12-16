(() => {
	function enable() {
		for (const group of document.querySelectorAll('.wj-colours[hidden]')) group.hidden = false;
	}
	enable();
	document.addEventListener('wajhat:append', enable);
	const saved = document.querySelector('.wajhat-favorites');
	if (saved) new MutationObserver(enable).observe(saved, {childList:true,subtree:true});
	document.addEventListener('click', event => {
		const button = event.target.closest('.wj-colours button');
		if (!button) return;
		const card = button.closest('.wajhat-design-card');
		const shade = button.getAttribute('aria-pressed') === 'true' ? '' : button.dataset.colour;
		card.dataset.shade = shade;
		for (const swatch of button.parentElement.children) swatch.setAttribute('aria-pressed', String(swatch.dataset.colour === shade));
		for (const link of card.querySelectorAll('a')) {
			const url = new URL(link.href);
			if (shade) url.searchParams.set('wj_palette', shade);
			else url.searchParams.delete('wj_palette');
			link.href = url.href;
		}
	});
	document.addEventListener('DOMContentLoaded', () => {
		const url = new URL(location.href);
		const shade = url.searchParams.get('wj_palette');
		if (!['pearl','rose','olive'].includes(shade)) return;
		const match = [...document.querySelectorAll('.wajhat-studio.is-ready [data-choice="palette"] input')].find(control => control.value === shade);
		if (!match) return;
		match.click();
		url.searchParams.delete('wj_palette');
		history.replaceState(history.state, '', url);
	});
})();
