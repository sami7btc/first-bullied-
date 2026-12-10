(() => {
	const container = document.querySelector('[data-shared-invitation]');
	if (!container) return;
	const fields = JSON.parse(container.dataset.sharedInvitation);
	window.wajhatRenderWeddingNoorV2(fields).then((canvas) => {
		canvas.setAttribute('aria-hidden', 'true');
		container.prepend(canvas);
		container.classList.add('wajhat-shared-card--rendered');
	}).catch(() => {
		// The invitation details remain visible if a bundled asset cannot load.
	});
})();
