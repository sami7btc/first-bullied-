(() => {
	for (const item of document.querySelectorAll('.wajhat-card-management')) {
		const button = item.querySelector('[data-wajhat-copy]');
		const input = item.querySelector('[data-wajhat-share-url]');
		const status = item.querySelector('[data-wajhat-copy-status]');
		if (!button || !input || !status) continue;

		button.hidden = false;
		button.addEventListener('click', async () => {
			try {
				await navigator.clipboard.writeText(input.value);
				status.textContent = 'تم نسخ رابط الدعوة.';
			} catch {
				input.focus();
				input.select();
				status.textContent = 'انسخ الرابط المحدد.';
			}
		});
	}
})();
