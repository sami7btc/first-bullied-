(() => {
	for (const studio of document.querySelectorAll('[data-wajhat-studio]')) {
		const form = studio.closest('form');
		if (!form) continue;

		const fieldPrefix = 'wajhat_card[';
		const controls = [...studio.querySelectorAll('[name^="wajhat_card["]')];
		const fieldKey = (control) => control.name.slice(fieldPrefix.length, -1);
		const gather = () => Object.fromEntries(
			controls.filter((control) => control.type !== 'radio' || control.checked)
				.map((control) => [fieldKey(control), control.value])
		);
		const defaults = gather();
		const blueprint = JSON.parse(studio.dataset.blueprint || '{}');
		const draft = window.wajhatStudioDraft;
		const owner = studio.querySelector('.wj-cloud').dataset.user;
		const key = studio.dataset.draft + (owner === '0' ? '' : '-account-' + owner);
		const stage = studio.querySelector('[data-studio-canvas]');
		const thumbnail = studio.querySelector('[data-studio-thumbnail]');
		const renderError = studio.querySelector('[data-studio-render-error]');
		const draftStatus = studio.querySelector('[data-studio-draft-status]');
		const undo = studio.querySelector('[data-studio-undo]');
		const redo = studio.querySelector('[data-studio-redo]');
		const tabs = [...studio.querySelectorAll('[data-studio-tab]')];
		const panels = [...studio.querySelectorAll('[data-studio-panel]')];
		const dialog = studio.querySelector('[data-studio-review]');
		const review = dialog.querySelector('[data-review-canvas]');
		const reviewStatus = dialog.querySelector('[data-review-status]');
		const confirm = dialog.querySelector('[data-studio-confirm]');
		const close = dialog.querySelector('[data-studio-close]');
		const warning = studio.querySelector('[data-copy-warning]');
		const zoom = dialog.querySelector('[data-review-zoom]');
		const fields = { title:'العنوان', names:'الأسماء', message:'نص الدعوة', date:'التاريخ والوقت', venue:'المكان' };
		function copyHint(art) {
			const reduced = Object.keys(fields).filter(k => art.regions[k]?.reduced).map(k => fields[k]);
			return reduced.length ? 'صغّرنا الخط ليتّسع النص في ' + reduced.join(' و') + '. اختصر النص لقراءة أوضح.' : '';
		}
		function magnify(on) {
			dialog.classList.toggle('is-magnified', on);
			zoom.setAttribute('aria-pressed', String(on));
			zoom.textContent = on ? 'تصغير' : 'تكبير';
			const box = review.parentElement;
			box.scrollTop = 0;
			box.scrollLeft = -(box.scrollWidth - box.clientWidth) / 2;
		}
		zoom.onclick = () => magnify(!dialog.classList.contains('is-magnified'));
		const enlarge = studio.querySelectorAll('[data-studio-enlarge]');
		const submit = form.querySelector('.single_add_to_cart_button');
		let history = [];
		let position = 0;
		let revision = 0;
		let frame = 0;
		let recordDelay;
		let reviewRequest = 0;
		let approved = false;

		function apply(values) {
			for (const control of controls) {
				const name = fieldKey(control);
				const value = values[name];
				if (control.type === 'radio') {
					const selected = controls.some((option) => option.type === 'radio' && option.name === control.name && option.value === value);
					control.checked = control.value === (selected ? value : defaults[name]);
				} else {
					const limit = control.maxLength > 0 ? control.maxLength : 12;
					control.value = typeof value === 'string' && value.length <= limit ? value : defaults[name];
				}
			}
		}

		function updateHistoryButtons() {
			undo.disabled = position === 0;
			redo.disabled = position === history.length - 1;
		}

		function record() {
			clearTimeout(recordDelay);
			const current = JSON.stringify(gather());
			if (history[position] !== current) {
				history.splice(position + 1, history.length, current);
				history = history.slice(-40);
				position = history.length - 1;
			}
			updateHistoryButtons();
		}

		function artworkLabel(values) {
			return ['معاينة الدعوة', values.names, values.date, values.time, values.venue].filter(Boolean).join('، ');
		}

		function render() {
			const generation = ++revision;
			cancelAnimationFrame(frame);
			frame = requestAnimationFrame(async () => {
				const values = gather();
				try {
					const artwork = await window.wajhatRenderCard({ ...values, _template: blueprint }, { preview: true });
					if (generation !== revision) return;
					stage.getContext('2d').drawImage(artwork, 0, 0);
					thumbnail.getContext('2d').drawImage(artwork, 0, 0, thumbnail.width, thumbnail.height);
					stage.setAttribute('aria-label', artworkLabel(values));
					layout.position(artwork.regions);
					const note = copyHint(artwork);
					warning.textContent = note && matchMedia('(max-width:767px)').matches ? 'صغّرنا الخط تلقائيًا. اختصر النص لقراءة أوضح.' : note;
					warning.title = note;
					warning.hidden = !warning.textContent;
					renderError.hidden = true;
				} catch (error) {
					if (generation !== revision) return;
					warning.hidden = true;
					renderError.textContent = error.message === 'Empty caption' ? 'اكتب نصًا حرًا دون أقواس زاوية أو احذف طبقته.' : error instanceof RangeError ? 'النص أطول من المساحة المتاحة. اختصره لتحديث المعاينة.' : 'تعذّر تحديث المعاينة. حاول مرة ثانية.';
					renderError.hidden = false;
				}
			});
		}

		function store() {
			if (cloud.changed()) return;
			const values = gather();
			const changed = JSON.stringify(values) !== JSON.stringify(defaults);
			const saved = changed ? draft.save(key, values) : draft.clear(key);
			studio.dataset.draftSaved = String(saved);
			const text = !saved ? 'التخزين على هذا الجهاز غير متاح.' : changed ? 'المسودة محفوظة على هذا الجهاز.' : 'تُحفظ المسودة على جهازك.';
			if (draftStatus.textContent !== text) draftStatus.textContent = text;
		}

		function openTab(name, focus = false) {
			for (const tab of tabs) {
				const selected = tab.dataset.studioTab === name;
				tab.setAttribute('aria-selected', String(selected));
				tab.tabIndex = selected ? 0 : -1;
				if (selected && focus) tab.focus();
			}
			for (const panel of panels) panel.hidden = panel.dataset.studioPanel !== name;
		}

		async function openReview(purchasing) {
			if (layers.busy()) {
				draftStatus.textContent = 'انتظر اكتمال تجهيز الصورة ثم راجع الدعوة.';
				return;
			}
			const current = ++reviewRequest;
			const values = gather();
			dialog.querySelector('[data-review-title]').textContent = purchasing ? 'راجع دعوتك قبل الإضافة' : 'معاينة الدعوة';
			confirm.hidden = !purchasing;
			confirm.disabled = true;
			review.hidden = true;
			reviewStatus.textContent = 'جاري تجهيز المعاينة…';
			zoom.disabled = true;
			magnify(false);
			if (!dialog.open) dialog.showModal();
			try {
				const artwork = await window.wajhatRenderCard({ ...values, _template: blueprint }, { preview: true, fullSize: true });
				if (!dialog.open || current !== reviewRequest) return;
				review.getContext('2d').drawImage(artwork, 0, 0);
				review.setAttribute('aria-label', artworkLabel(values));
				review.hidden = false;
				zoom.disabled = false;
				reviewStatus.textContent = copyHint(artwork);
				confirm.disabled = false;
			} catch (error) {
				if (dialog.open && current === reviewRequest) reviewStatus.textContent = error.message === 'Empty caption' ? 'اكتب نصًا حرًا دون أقواس زاوية أو احذف طبقته.' : error instanceof RangeError ? 'اختصر النص ليظهر كاملًا داخل البطاقة.' : 'تعذّر تحميل المعاينة. ارجع وحاول مرة ثانية.';
			}
		}

		const direct = window.wjDirect(studio, record);
		const layout = window.wajhatLayout(studio, record, openTab, direct);
		const layers = window.wajhatLayers(studio, record, layout.openTool, direct);
		const cloud = window.wjAccountDraft(studio, gather, layers);
		let saved = cloud.initial || draft.load(key);
		if (!cloud.initial && owner !== '0') {
			try {
				const transfer = 'wj-login-' + studio.dataset.draft;
				if (Number(sessionStorage.getItem(transfer)) > Date.now()) saved = draft.load(studio.dataset.draft);
				sessionStorage.removeItem(transfer);
			} catch {}
		}
		if (Object.keys(saved).length && !saved.fit) saved.fit = 'legacy';
		apply(saved);
		layout.sync();
		layers.sync();
		history = [JSON.stringify(gather())];
		studio.classList.add('is-ready');
		for (const element of studio.querySelectorAll('[data-studio-enhanced]')) element.hidden = false;
		for (const panel of panels) {
			panel.setAttribute('role', 'tabpanel');
			panel.setAttribute('aria-labelledby', tabs.find((tab) => tab.dataset.studioTab === panel.dataset.studioPanel).id);
		}
		openTab('details');
		store();
		render();
		updateHistoryButtons();

		for (const tab of tabs) {
			tab.addEventListener('click', () => openTab(tab.dataset.studioTab));
			tab.addEventListener('keydown', (event) => {
				if (!['ArrowRight', 'ArrowLeft', 'Home', 'End'].includes(event.key)) return;
				event.preventDefault();
				const next = event.key === 'Home' ? tabs[0] : event.key === 'End' ? tabs.at(-1) : tabs[(tabs.indexOf(tab) + (event.key === 'ArrowLeft' ? 1 : -1) + tabs.length) % tabs.length];
				openTab(next.dataset.studioTab, true);
			});
		}
		for (const button of studio.querySelectorAll('[data-focus-field]')) {
			button.addEventListener('click', event => {
				if (direct.dragged(button,event)) return;
				const name = button.dataset.focusField;
				if (!layout.select(name)) openTab('details');
				const field = studio.querySelector('[data-card-field="' + name + '"]');
				if (name === 'date') field.focus();
				else direct.edit(button,field);
			});
		}
		studio.addEventListener('input', (event) => {
			if (!controls.includes(event.target)) return;
			clearTimeout(recordDelay);
			if (!direct.busy()) recordDelay = setTimeout(record, 380);
			undo.disabled = JSON.stringify(gather()) === history[0];
			render();
			store();
		});
		studio.addEventListener('change', (event) => {
			if (controls.includes(event.target)) record();
		});
		for (const [button, step] of [[undo, -1], [redo, 1]]) {
			button.addEventListener('click', () => {
				record();
				position = Math.min(history.length - 1, Math.max(0, position + step));
				apply(JSON.parse(history[position]));
				layout.sync();
				layers.sync();
				updateHistoryButtons();
				store();
				render();
			});
		}
		studio.querySelector('[data-studio-wording]').addEventListener('change', (event) => {
			if (!event.target.value) return;
			record();
			const message = studio.querySelector('[data-card-field="message"]');
			message.value = event.target.value;
			message.dispatchEvent(new Event('input', { bubbles: true }));
			event.target.value = '';
			record();
		});
		studio.querySelector('[data-studio-reset]').addEventListener('click', () => {
			record();
			apply(defaults);
			layout.quick();
			layout.sync();
			layers.sync();
			record();
			store();
			render();
			openTab('details');
		});
		form.addEventListener('invalid', (event) => {
			if (studio.contains(event.target)) {
				layout.quick();
				openTab('details');
			}
		}, true);

		const viewport = window.visualViewport;
		if (viewport) {
			const adjustPurchaseBar = () => {
				const active = document.activeElement;
				const typing = active && active.matches('input:not([type="radio"]), textarea') && studio.contains(active);
				form.classList.toggle('wajhat-keyboard-open', typing && window.innerHeight - viewport.height > 140);
			};
			viewport.addEventListener('resize', adjustPurchaseBar);
			studio.addEventListener('focusin', adjustPurchaseBar);
			studio.addEventListener('focusout', () => requestAnimationFrame(adjustPurchaseBar));
		}

		if (typeof dialog.showModal === 'function') {
			if (submit) submit.textContent = 'راجع الدعوة وأضفها للسلة';
			for (const button of enlarge) button.addEventListener('click', () => openReview(false));
			close.addEventListener('click', () => dialog.close());
			dialog.addEventListener('click', (event) => {
				if (event.target === dialog) dialog.close();
			});
			confirm.addEventListener('click', () => {
				if (!dialog.open || confirm.disabled) return;
				confirm.disabled = true;
				dialog.close();
				approved = true;
				form.dataset.wjSubmitting = '1';
				setTimeout(() => { delete form.dataset.wjSubmitting; }, 2000);
				try {
					form.requestSubmit(submit);
				} finally {
					approved = false;
				}
			});
			form.addEventListener('submit', (event) => {
				if (approved || !submit || (event.submitter && event.submitter !== submit)) return;
				// Blocksy can send an AJAX request even for a cancelled submit.
				// Only the confirmed submit should reach the theme.
				event.preventDefault();
				event.stopImmediatePropagation();
				record();
				openReview(true);
			}, true);
		} else {
			for (const button of enlarge) button.hidden = true;
		}
	}
})();
