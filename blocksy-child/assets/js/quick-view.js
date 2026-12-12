(() => {
	const dialog = document.createElement('dialog');
	if (!dialog.showModal) return;
	dialog.dir = 'rtl';
	dialog.className = 'wajhat-lightbox';
	dialog.setAttribute('aria-labelledby', 'wajhat-preview-title');
	dialog.innerHTML = '<header><strong id="wajhat-preview-title"></strong><button type="button" aria-label="إغلاق">×</button></header><img alt=""><a class="wajhat-button"></a>';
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
	const saved = document.querySelector('.wajhat-favorites');
	if (saved) new MutationObserver(enable).observe(saved, { childList:true, subtree:true });
	document.addEventListener('click', event => {
		const trigger = event.target.closest('.wajhat-preview');
		if (!trigger) return;
		const card = trigger.closest('.wajhat-design-card');
		const action = card.querySelector('a.wajhat-button');
		const link = dialog.querySelector('a');
		const price = card.querySelector('.wajhat-design-card__price');
		const amount = price.querySelector('ins .amount') || price;
		dialog.querySelector('strong').textContent = [card.querySelector('h2').textContent, amount.textContent.trim()].filter(Boolean).join(' · ');
		dialog.querySelector('img').src = trigger.dataset.preview;
		link.href = action.href;
		link.textContent = action.textContent;
		document.body.append(dialog);
		dialog.showModal();
	});
})();
