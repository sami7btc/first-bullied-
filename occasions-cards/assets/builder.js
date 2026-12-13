(() => {
	const form = document.querySelector('.wajhat-builder .wb-grid');
	if (!form) return;
	const canvas = form.querySelector('canvas');
	const status = form.querySelector('[role="status"]');
	const save = form.querySelector('[type="submit"]');
	const layout = JSON.parse(form.elements.layout.value || '{}');
	let request = 0;
	let background = form.dataset.art;

	for (const layer of form.querySelectorAll('[data-layer]')) {
		const key = layer.dataset.layer;
		const style = layout[key] || (layout[key] = {});
		for (const input of layer.querySelectorAll('[data-style]')) {
			const prop = input.dataset.style;
			if (prop in style) input.value = style[prop];
			const sync = () => {
				if (input.validity.valid) style[prop] = input.type === 'number' ? input.valueAsNumber : input.value;
			};
			sync();
			input.addEventListener('input', sync);
		}
	}

	async function render() {
		const current = ++request;
		save.disabled = true;
		status.textContent = 'جارٍ تحديث المعاينة…';
		form.elements.layout.value = JSON.stringify(layout);
		const fields = Object.fromEntries(new FormData(form));
		try {
			const art = await window.wajhatRenderCard({
				...fields, date: '2027-01-01', venue: 'الرياض', _template: { background, motif: fields.motif }
			}, { preview: true });
			if (current !== request) return;
			canvas.getContext('2d').drawImage(art, 0, 0);
			status.textContent = 'التاريخ والمكان للتجربة فقط';
			save.disabled = false;
		} catch {
			if (current === request) status.textContent = 'تعذّر عرض التصميم. راجع الخلفية واتصالك ثم أعد المحاولة.';
		}
	}

	form.querySelector('[data-choose]').onclick = () => {
		const picker = wp.media({ title: 'خلفية البطاقة', multiple: false, library: { type: 'image' } });
		picker.on('select', () => {
			const image = picker.state().get('selection').first().toJSON();
			form.elements.art.value = image.id;
			background = image.url;
			render();
		});
		picker.open();
	};
	form.querySelector('[data-clear]').onclick = () => {
		form.elements.art.value = '0';
		background = '';
		render();
	};
	form.addEventListener('input', render);
	form.addEventListener('submit', (event) => {
		if (save.disabled) event.preventDefault();
		else save.disabled = true;
	});
	render();
})();
