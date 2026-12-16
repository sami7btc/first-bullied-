(() => {
	const transferKey = 'wajhat:transfer:1';
	for (const studio of document.querySelectorAll('[data-wajhat-studio].is-ready')) {
		const find = s => studio.querySelector(s);
		const all = s => [...studio.querySelectorAll(s)];
		const panel = find('[data-studio-panel="style"]');
		const fields = all('[data-card-field]');
		const blueprint = JSON.parse(studio.dataset.blueprint);
		const names = find('[data-card-field="names"]');
		const samples = all('[data-font-sample]');
		const frames = all('[data-tone], [data-frame]');
		let revision = 0;
		let timer;
		function refresh() {
			const generation = ++revision;
			clearTimeout(timer);
			if (panel.hidden) return;
			for (const sample of samples) sample.textContent = names.value.trim() || names.placeholder;
			timer = setTimeout(async () => {
				const data = Object.fromEntries(all('[name^="wajhat_card["]').filter(item => item.type !== 'radio' || item.checked)
					.map(item => [item.name.slice('wajhat_card['.length, -1), item.value]));
				for (const preview of frames) {
					if (generation !== revision || panel.hidden) return;
					try {
						const variant = preview.dataset.tone ? { palette:preview.dataset.tone } : { frame:preview.dataset.frame };
						const art = await window.wajhatRenderCard({ ...data, ...variant, _template: blueprint }, { preview:true, miniature:true });
						if (generation !== revision) return;
						preview.getContext('2d').drawImage(art, 0, 0, preview.width, preview.height);
						preview.hidden = false;
					} catch { preview.hidden = true; }
				}
			}, 100);
		}
		studio.addEventListener('input', refresh);
		for (const button of all('[data-studio-tab="style"],[data-studio-undo],[data-studio-redo]')) button.addEventListener('click', refresh);
		new MutationObserver(refresh).observe(panel, { attributes:true, attributeFilter:['hidden'] });
		for (const link of all('[data-switch-to]')) {
			link.addEventListener('click', event => {
				event.preventDefault();
				try {
					if (link.origin !== location.origin) throw Error();
					if (find('[data-upload]')?.disabled) {
						find('[data-switch-error]').textContent = 'انتظر اكتمال تجهيز الصورة.';
						return;
					}
					const values = Object.fromEntries(fields.map(field => [field.dataset.cardField, field.value]));
					if (studio.dataset.draftSaved !== 'true') throw Error();
					sessionStorage.setItem(transferKey, JSON.stringify({ to:link.dataset.switchTo, values, expires:Date.now()+120000 }));
					location.assign(link.href);
				} catch {
					find('[data-switch-error]').textContent = 'تعذّر حفظ التفاصيل على هذا الجهاز. بقي تصميمك مفتوحًا.';
				}
			});
		}
		let pending;
		try {
			pending = JSON.parse(sessionStorage.getItem(transferKey));
			if (!pending || pending.to !== studio.dataset.draft) continue;
			sessionStorage.removeItem(transferKey);
		} catch { continue; }
		if (!(pending.expires > Date.now()) || !pending.values) continue;
		const changes = fields.filter(field => {
			const value = pending.values[field.dataset.cardField];
			return typeof value === 'string' && value.trim() && value !== field.value &&
				value.length <= (field.maxLength > 0 ? field.maxLength : 12);
		});
		if (!changes.length) continue;
		const apply = () => {
			for (const field of changes) {
				field.value = pending.values[field.dataset.cardField];
				field.dispatchEvent(new Event('input', { bubbles:true }));
			}
			changes[0].dispatchEvent(new Event('change', { bubbles:true }));
		};
		if (!changes.some(field => field.value && field.value !== field.defaultValue)) {
			apply();
			continue;
		}
		const prompt = document.createElement('div');
		prompt.className = 'wj-transfer';
		prompt.textContent = 'لديك مسودة لهذا التصميم. أي تفاصيل تفضّل؟';
		for (const label of ['نقل التفاصيل السابقة', 'إبقاء المسودة']) {
			const button = document.createElement('button');
			button.type = 'button';
			button.textContent = label;
			button.onclick = () => {
				if (button === prompt.firstElementChild) apply();
				prompt.remove();
			};
			prompt.append(button);
		}
		find('.wajhat-studio__panel').prepend(prompt);
	}
})();
