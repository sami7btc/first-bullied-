(() => {
	for (const studio of document.querySelectorAll('[data-wajhat-studio].is-ready')) {
		const form = studio.closest('form');
		const bar = form.querySelector('.wajhat-purchase-bar');
		const find = selector => studio.querySelector(selector);
		const panel = find('.wajhat-studio__panel');
		const fields = [...studio.querySelectorAll('[data-card-field]')];
		const required = fields.filter(field => field.required);
		const workspace = document.createElement('dialog');
		if (!bar || !workspace.showModal) continue;
		workspace.className = 'wj-workspace';
		workspace.dir = 'rtl';
		workspace.setAttribute('aria-label', 'تخصيص الدعوة');
		studio.before(workspace);
		const launch = find('[data-workspace]');
		launch.hidden = false;
		const progress = find('[data-progress]');
		const desk = window.wjDesk(studio, panel);
		function updateProgress() {
			const missing = required.filter(field => !field.value.trim() || !field.validity.valid);
			desk.progress(required.length - missing.length, required.length);
			progress.textContent = missing.length
				? 'باقي ' + missing.map(field => field.closest('label').querySelector('span').textContent).join('، ')
				: 'تفاصيلك جاهزة للمراجعة';
		}
		updateProgress();
		studio.addEventListener('input', updateProgress);
		studio.addEventListener('click', updateProgress);
		const anchor = document.createComment('purchase');
		bar.before(anchor);
		function resize() {
			if (!workspace.open) return;
			const view = window.visualViewport;
			workspace.style.height = (view?.height || innerHeight) + 'px';
			workspace.style.top = (view?.offsetTop || 0) + 'px';
			workspace.classList.toggle('is-short', workspace.clientHeight < 540);
		}
		function open() {
			if (workspace.open) return;
			workspace.append(studio, bar);
			desk.mount();
			launch.textContent = 'رجوع';
			workspace.showModal();
			resize();
			window.visualViewport?.addEventListener('resize', resize);
			window.visualViewport?.addEventListener('scroll', resize);
			window.addEventListener('resize', resize);
			panel.scrollTop = 0;
		}
		function leave() {
			if (workspace.open) workspace.close();
			if (!workspace.contains(studio)) return;
			window.visualViewport?.removeEventListener('resize', resize);
			window.visualViewport?.removeEventListener('scroll', resize);
			window.removeEventListener('resize', resize);
			desk.unmount();
			workspace.after(studio);
			anchor.after(bar);
			launch.textContent = 'تخصيص بملء الشاشة';
			launch.focus({ preventScroll:true });
		}
		workspace.addEventListener('cancel', event => { event.preventDefault(); leave(); });
		launch.addEventListener('click', () => workspace.open ? leave() : open());
		const targets = [...studio.querySelectorAll('[data-focus-field]')];
		function highlight(field) {
			const name = field.dataset.cardField;
			for (const target of targets) {
				target.classList.toggle('wj-editing', target.dataset.focusField === (name === 'time' ? 'date' : name));
			}
		}
		for (const field of fields) {
			field.addEventListener('focus', () => highlight(field));
			field.addEventListener('blur', () => highlight({ dataset:{} }));
		}
		studio.addEventListener('click', event => {
			if (!workspace.open) return;
			const target = event.target.closest('[data-focus-field]');
			if (target) {
				const field = fields.find(item => item.dataset.cardField === target.dataset.focusField);
				if (field) panel.scrollTop += field.getBoundingClientRect().top - panel.getBoundingClientRect().top - 50;
			} else if (event.target.closest('[data-mode],[data-tool],[data-studio-tab],.wj-handle,[data-add]')) {
				panel.scrollTop = 0;
			}
		});
		const slider = find('[data-zoom]');
		const art = find('.wajhat-studio__art');
		const viewport = document.createElement('div');
		viewport.className = 'wj-viewport';
		art.before(viewport);
		viewport.append(art);
		function zoom() {
			art.style.setProperty('--wj-scale', slider.value / 100);
			find('[data-fit]').textContent = slider.value + '%';
			viewport.scrollLeft = (viewport.scrollWidth - viewport.clientWidth) / 2;
			viewport.scrollTop = (viewport.scrollHeight - viewport.clientHeight) / 2;
		}
		slider.oninput = zoom;
		find('[data-fit]').onclick = () => { slider.value = '100'; zoom(); };
		const entry = !location.hash || location.hash === '#customize';
		if (entry && !document.querySelector('.woocommerce-error,.woocommerce-message,.wc-block-components-notice-banner') &&
			!new URLSearchParams(location.search).has('add-to-cart')) open();
	}
})();
