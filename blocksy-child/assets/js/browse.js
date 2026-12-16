(() => {
	// Let the browser warm only links to public designs on deliberate interaction.
	if (!HTMLScriptElement.supports?.('speculationrules') || navigator.connection?.saveData ||
		/2g/.test(navigator.connection?.effectiveType || '') || !document.querySelector('.wajhat-design-grid')) return;
	const spec = document.createElement('script');
	spec.type = 'speculationrules';
	spec.textContent = JSON.stringify({prefetch:[{source:'document', eagerness:'moderate',
		where:{and:[{selector_matches:'.wj-paper, .wajhat-design-card__body a, .wajhat-catalog__categories a, .wajhat-occasion-card__cover, .wajhat-hero__actions a:not([href^="#"])'},
		{href_matches:location.origin+'/*'}]}}]});
	document.head.append(spec);
})();