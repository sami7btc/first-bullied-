// Move the existing controls. There is only one form, history and preview.
window.wjDesk = (studio, panel) => {
	const find = selector => studio.querySelector(selector);
	const area = find('.wajhat-studio__layout');
	const quick = find('.wajhat-studio__tabs');
	const advanced = find('.wj-nav');
	const rail = document.createElement('div');
	rail.className = 'wj-rail';
	const sheet = document.createElement('div');
	sheet.className = 'wj-sheet';
	const head = document.createElement('button');
	head.type = 'button';
	head.className = 'wj-sheet-head';
	head.innerHTML = '<strong></strong><span></span><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 9l7 7 7-7"/></svg>';
	const meter = head.querySelector('span');
	const labels = { details:'تفاصيل دعوتك', library:'اختر تصميمًا', style:'مظهر البطاقة', text:'تنسيق النصوص', photo:'إضافة صورة', art:'مكتبة الزخارف', layers:'ترتيب الطبقات' };
	const paths = {
		details:'M4 3h11v4M4 3v18h16v-9M7 8h5M7 12h3M11 17l1-4L20 5l3 3-8 8z',
		library:'M3 3h7v8H3zM14 3h7v8h-7zM3 15h7v6H3zM14 15h7v6h-7z',
		style:'M12 2a10 10 0 1 0 0 20c4 0-2-6 4-6h2c7 0 4-14-6-14ZM7 10h.8M11 6.8h.8M16 8h.8M6 15h.8'
	};
	for (const button of quick.querySelectorAll('[data-studio-tab]')) {
		button.insertAdjacentHTML('afterbegin','<svg aria-hidden="true" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="'+ paths[button.dataset.studioTab] +'"/></svg>');
	}
	const mobile = matchMedia('(max-width:767px)');
	const orient = () => quick.setAttribute('aria-orientation', rail.isConnected && !mobile.matches ? 'vertical' : 'horizontal');
	mobile.addEventListener('change',orient);
	quick.addEventListener('keydown', e => {
		if (quick.getAttribute('aria-orientation') !== 'vertical' || !['ArrowDown','ArrowUp'].includes(e.key)) return;
		e.preventDefault();
		const buttons = [...quick.children];
		const next = buttons[(buttons.indexOf(e.target)+(e.key === 'ArrowDown'?1:buttons.length-1))%buttons.length];
		next.click();
		next.focus();
	});
	function update() {
		const pro = studio.classList.contains('is-advanced');
		const tool = pro ? studio.dataset.toolActive : quick.querySelector('[aria-selected=true]')?.dataset.studioTab;
		head.querySelector('strong').textContent = labels[tool] || 'أدوات التصميم';
		meter.hidden = tool !== 'details';
		advanced.hidden = !pro;
		head.setAttribute('aria-label',head.title + '، ' + head.querySelector('strong').textContent);
	}
	function fold(collapsed) {
		sheet.classList.toggle('is-folded',collapsed);
		head.setAttribute('aria-expanded',String(!collapsed));
		head.title = collapsed ? 'إظهار الأدوات' : 'طي الأدوات';
		head.setAttribute('aria-label',head.title + '، ' + head.querySelector('strong').textContent);
		if (collapsed) head.focus({preventScroll:true});
	}
	head.onclick = () => fold(!sheet.classList.contains('is-folded'));
	const reveal = () => { if (sheet.isConnected && sheet.classList.contains('is-folded')) fold(false); };
	studio.addEventListener('invalid',reveal,true);
	studio.addEventListener('pointerdown', e => {
		if (e.target.closest('[data-focus-field],.wj-handle')) reveal();
	},true);
	studio.addEventListener('click', e => {
		if (e.target.closest('[data-focus-field],[data-mode],[data-studio-tab],[data-tool],.wj-handle')) reveal();
	},true);
	// Keep keyboard navigation in the visible panel, including when the keyboard shrinks the viewport.
	studio.addEventListener('focusin', event => {
		const field = event.target;
		if (!sheet.isConnected || !panel.contains(field) || !field.matches('input,select,textarea')) return;
		requestAnimationFrame(() => {
			if (document.activeElement !== field) return;
			const rect = field.getBoundingClientRect(), bounds = panel.getBoundingClientRect();
			if (rect.top < bounds.top || rect.bottom > bounds.bottom) panel.scrollTop += rect.top - bounds.top - 30;
		});
	});
	const observer = new MutationObserver(update);
	const locations = [panel,quick,advanced].map(node => [node, document.createComment('editor slot')]);
	return {
		mount() {
			for (const [node,slot] of locations) node.before(slot);
			rail.append(quick,advanced);
			sheet.append(head,panel);
			area.prepend(rail,sheet);
			studio.classList.add('wj-desk');
			fold(false);
			orient();
			update();
			observer.observe(studio, {attributes:true,subtree:true,attributeFilter:['data-tool-active','aria-selected','class']});
		},
		unmount() {
			observer.disconnect();
			for (const [node,slot] of locations) slot.replaceWith(node);
			rail.remove();
			sheet.remove();
			advanced.hidden = false;
			studio.classList.remove('wj-desk');
			orient();
		},
		progress(done,total) {
			meter.textContent = done === total ? 'مكتملة ✓' : done + ' / ' + total;
			meter.setAttribute('aria-label','اكتمل ' + done + ' من ' + total + ' حقول مطلوبة');
			meter.style.setProperty('--done', (100 * done / total) + '%');
		}
	};
};
