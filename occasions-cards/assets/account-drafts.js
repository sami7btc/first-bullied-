window.wjAccountDraft = (studio, gather, layers) => {
	const modal = studio.querySelector('.wj-cloud');
	const find = s => modal.querySelector(s);
	const launch = studio.querySelector('[data-cloud-open]');
	const status = studio.querySelector('[data-studio-draft-status]');
	const title = find('[data-draft-title]');
	const save = find('[data-save]');
	const copy = find('[data-copy-draft]');
	const note = find('[data-cloud-message]');
	const state = modal.dataset;
	const initial = state.fields ? JSON.parse(state.fields) : null;
	let last = null;
	let busy = false;
	launch.hidden = false;
	function refresh() {
		if (!save) return;
		copy.hidden = !state.id;
		save.textContent = state.id ? 'تحديث المسودة' : 'حفظ المسودة';
	}
	function changed() {
		if (!state.id) return false;
		const snapshot = JSON.stringify(gather());
		if (last === null) last = snapshot;
		const dirty = snapshot !== last;
		studio.dataset.draftSaved = String(!dirty);
		launch.textContent = dirty ? 'حفظ •' : 'تم الحفظ';
		status.textContent = dirty ? 'تعديلات غير محفوظة في حسابك. اضغط حفظ.' : 'محفوظة في حسابك على كل أجهزتك.';
		return true;
	}
	window.addEventListener('beforeunload', event => {
		if (busy || (state.id && !studio.closest('form')?.dataset.wjSubmitting && JSON.stringify(gather()) !== last)) {
			event.preventDefault();
			event.returnValue = '';
		}
	});
	launch.onclick = () => {
		if (note) note.textContent = '';
		refresh();
		modal.showModal();
	};
	find('[data-dismiss]').onclick = () => modal.close();
	if (save) {
		title.onkeydown = e => { if (e.key === 'Enter') { e.preventDefault(); save.click(); } };
		async function persist(asCopy) {
			if (busy || layers.busy()) { note.textContent = 'انتظر تجهيز الصورة.'; return; }
			if (!title.value.trim()) { note.textContent = 'اكتب اسمًا للمسودة.'; title.focus(); return; }
			busy = copy.disabled = save.disabled = title.disabled = true;
			note.textContent = 'جارٍ الحفظ…';
			const fields = gather();
			const data = new FormData();
			for (const [k,v] of Object.entries(fields)) data.set('fields[' + k + ']', v);
			for (const [k,v] of Object.entries({action:'wj_save_draft', nonce:state.nonce, product:state.product, title:title.value.trim(),
				id:asCopy ? '' : state.id, revision:state.revision})) data.set(k,v);
			try {
				const response = await fetch(state.url,{method:'POST', body:data, credentials:'same-origin'});
				const result = await response.json();
				if (!result?.success) {
					note.textContent = result?.data || 'تأكد من تسجيل دخولك وحدّث الصفحة.';
					return;
				}
				state.id = result.data.id;
				state.revision = result.data.revision;
				title.value = result.data.title;
				last = JSON.stringify(fields);
				changed();
				refresh();
				note.textContent = 'تم الحفظ. تقدر تكمل من حسابي ← مسوداتي.';
				const url = new URL(location.href);
				url.searchParams.set('wj_draft',state.id);
				history.replaceState(history.state,'',url);
			} catch {
				note.textContent = 'تعذّر تأكيد الحفظ. راجع مسوداتك أو أعد المحاولة.';
			} finally {
				busy = copy.disabled = save.disabled = title.disabled = false;
			}
		}
		save.onclick = () => persist(false);
		copy.onclick = () => persist(true);
	} else {
		find('[data-reload]').onclick = () => {
			try {
				if (studio.dataset.draftSaved !== 'true') throw Error();
				sessionStorage.setItem('wj-login-' + studio.dataset.draft, String(Date.now() + 120000));
				location.reload();
			} catch {
				find('p').textContent = 'تعذّر حفظ المسودة في هذا الجهاز. لا تغلق الصفحة.';
			}
		};
	}
	return {initial, changed};
};
