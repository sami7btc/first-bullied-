(() => {
	const dialog = document.createElement('dialog');
	if (!dialog.showModal) return;
	dialog.dir = 'rtl';
	dialog.className = 'wajhat-lightbox';
	dialog.setAttribute('aria-labelledby', 'wajhat-preview-title');
	dialog.innerHTML = '<header><strong id="wajhat-preview-title"></strong><button type="button" aria-label="إغلاق">×</button></header><div class="wj-proof"><img alt=""></div><nav aria-label="تصفّح المجموعة"><button type="button" data-prev aria-label="التصميم السابق">→</button><span aria-live="polite"></span><button type="button" data-next aria-label="التصميم التالي">←</button></nav><a class="wajhat-button"></a>';
	dialog.querySelector('button').onclick = () => dialog.close();
	dialog.addEventListener('click', event => {
		if (event.target !== dialog) return;
		const rect = dialog.getBoundingClientRect();
		if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
	});
	function enable() {
		document.querySelectorAll('.wajhat-preview[hidden][data-preview]').forEach(button => {
			if (button.dataset.preview) button.hidden = false;
		});
	}
	enable();
	document.addEventListener('wajhat:append', enable);
	const saved = document.querySelector('.wajhat-favorites');
	if (saved) new MutationObserver(enable).observe(saved, { childList:true, subtree:true });
	let items = [];
	let current = 0;
	const nav = dialog.querySelector('nav');
	function render(index) {
		current = (index + items.length) % items.length;
		const trigger = items[current];
		const card = trigger.closest('.wajhat-design-card');
		const action = card.querySelector('a.wajhat-button');
		const link = dialog.querySelector('a');
		const price = card.querySelector('.wajhat-design-card__price');
		const amount = price.querySelector('ins .amount') || price;
		dialog.querySelector('strong').textContent = [card.querySelector('h2').textContent, amount.textContent.trim()].filter(Boolean).join(' · ');
		const image = dialog.querySelector('img');
		image.alt = card.querySelector('h2').textContent.trim();
		image.src = trigger.dataset.preview;
		image.parentElement.dataset.shade = card.dataset.shade || '';
		nav.hidden = items.length < 2;
		nav.querySelector('span').textContent = (current + 1) + ' من ' + items.length;
		link.href = action.href;
		link.textContent = action.textContent;
		}
	nav.querySelector('[data-prev]').onclick = () => render(current - 1);
	nav.querySelector('[data-next]').onclick = () => render(current + 1);
	dialog.addEventListener('keydown', event => {
		if (!['ArrowLeft','ArrowRight'].includes(event.key)) return;
		event.preventDefault();
		render(current + (event.key === 'ArrowLeft' ? 1 : -1));
	});
	let start;
	dialog.querySelector('img').addEventListener('touchstart', e => { start = e.touches.length === 1 ? e.touches[0] : null; });
	dialog.querySelector('img').addEventListener('touchend', e => {
		if (!start) return;
		const dx = e.changedTouches[0].clientX - start.clientX;
		const dy = e.changedTouches[0].clientY - start.clientY;
		if (Math.abs(dx) > Math.max(55, Math.abs(dy) * 1.5)) render(current + (dx > 0 ? 1 : -1));
		start = null;
	});
	document.addEventListener('click', event => {
		const trigger = event.target.closest('.wajhat-preview');
		if (!trigger) return;
		const group = trigger.closest('.wajhat-design-grid') || trigger.closest('.wajhat-design-card');
		items = [...group.querySelectorAll('.wajhat-preview[data-preview]')].filter(item => item.getClientRects().length);
		if (!items.includes(trigger)) return;
		render(items.indexOf(trigger));
		document.body.append(dialog);
		dialog.showModal();
	});
})();
