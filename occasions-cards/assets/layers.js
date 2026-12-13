window.wajhatLayers = (studio, record, openTool) => {
	const find = selector => studio.querySelector(selector);
	const art = find('.wajhat-studio__art');
	const stack = find('[data-stack]');
	const photo = find('[data-photo]');
	const file = find('[data-file]');
	const upload = find('[data-upload]');
	const status = find('[data-layer-status]');
	const list = find('[data-list]');
	const props = [...studio.querySelectorAll('[data-prop]')];
	const order = [...studio.querySelectorAll('[data-step]')];
	const remove = find('[data-remove]');
	const labels = { photo: 'الصورة', bloom: 'زهرة', heart: 'قلب', spark: 'نجمة', leaf: 'غصن' };
	let items = ['text'], selected = 0, handles = [], request = 0;
	const clamp = (value, min, max) => Math.max(min, Math.min(max, Math.round(value)));
	const hasPhoto = () => items.some(item => item.kind === 'photo');

	function refresh() {
		const active = items[selected];
		find('[data-empty]').hidden = items.length > 1;
		find('[data-clone]').disabled = active.kind === 'photo' || items.length >= 9;
		find('[data-layer-tools]').hidden = items.length === 1;
		find('[data-transform]').hidden = remove.disabled = active === 'text';
		upload.textContent = hasPhoto() ? 'تبديل الصورة' : '＋ صورة';
		list.value = String(selected);
		for (const button of order) button.disabled = !items[selected + Number(button.dataset.step)];
		if (active !== 'text') {
			const radius = Math.ceil(active.size / 2);
			active.x = clamp(active.x, radius, 1200 - radius);
			active.y = clamp(active.y, radius, 1680 - radius);
			for (const control of props) {
				const key = control.dataset.prop;
				if (key === 'x' || key === 'y') {
					control.min = radius;
					control.max = (key === 'x' ? 1200 : 1680) - radius;
				}
				control.value = active[key];
				if (control.type === 'range') control.closest('label').querySelector('output').value = active[key];
			}
		}
		handles.forEach((button, index) => {
			if (!button) return;
			const item = items[index];
			button.style.left = item.x / 12 + '%';
			button.style.top = item.y / 16.8 + '%';
			button.style.width = item.size / 12 + '%';
			button.style.height = item.size / 16.8 + '%';
			button.style.zIndex = index === selected ? 12 : index + 1;
			button.setAttribute('aria-pressed', String(index === selected));
		});
		for (const node of art.querySelectorAll('[data-focus-field]')) node.style.zIndex = items.indexOf('text') + 1;
	}

	function save() {
		refresh();
		stack.value = items.length === 1 ? '' : JSON.stringify(items);
		if (!hasPhoto()) photo.value = '';
		stack.dispatchEvent(new Event('input', { bubbles: true }));
	}

	function handle(item, index) {
		if (item === 'text') return null;
		const node = document.createElement('button');
		node.type = 'button';
		node.className = 'wj-handle';
		node.setAttribute('aria-label', labels[item.kind] + ' ' + (index + 1));
		art.append(node);
		let drag;
		node.onclick = () => { openTool('layers'); selected = index; refresh(); };
		node.onpointerdown = event => {
			if (!event.isPrimary || event.button !== 0) return;
			record();
			openTool('layers');
			selected = index;
			refresh();
			drag = { id:event.pointerId, x:item.x, y:item.y, left:event.clientX, top:event.clientY };
			node.setPointerCapture(event.pointerId);
		};
		node.onpointermove = event => {
			if (drag?.id !== event.pointerId || !node.hasPointerCapture(event.pointerId)) return;
			item.x = drag.x + (event.clientX - drag.left) * 1200 / art.clientWidth;
			item.y = drag.y + (event.clientY - drag.top) * 1680 / art.clientHeight;
			save();
		};
		node.onlostpointercapture = () => { drag = null; record(); };
		node.onkeydown = event => {
			const delta = {ArrowUp:[0,-1],ArrowDown:[0,1],ArrowLeft:[-1,0],ArrowRight:[1,0]}[event.key];
			if (!delta) return;
			event.preventDefault();
			openTool('layers');
			selected = index;
			item.x += delta[0] * (event.shiftKey ? 20 : 5);
			item.y += delta[1] * (event.shiftKey ? 20 : 5);
			save();
		};
		return node;
	}

	function rebuild() {
		for (const node of handles) node?.remove();
		handles = items.map(handle);
		list.size = Math.min(4, items.length);
		list.replaceChildren(...items.map((item, i) => new Option((i + 1) + ' · ' + (item === 'text' ? 'نصوص البطاقة' : labels[item.kind]), i)).reverse());
		refresh();
	}
	function commit() {
		rebuild();
		save();
		record();
	}
	function add(kind, data) {
		const existing = kind === 'photo' ? items.findIndex(item => item.kind === kind) : -1;
		if (existing < 0 && items.length >= 9) {
			status.textContent = 'وصلت إلى ٨ عناصر. احذف عنصرًا لإضافة آخر.';
			return;
		}
		record();
		openTool('layers');
		status.textContent = 'اسحب العنصر على البطاقة أو عدّل موضعه من الأدوات.';
		if (data) photo.value = data;
		if (existing >= 0) selected = existing;
		else {
			selected = items.length;
			items.push({ kind, x: selected % 2 ? 944 : 256, y: 220 + Math.floor((selected - 1) / 2) * 400,
				size: kind === 'photo' ? 320 : 148, angle: 0, ink: 'gold' });
		}
		commit();
	}

	for (const button of studio.querySelectorAll('[data-add]')) button.onclick = () => add(button.dataset.add);
	list.onchange = () => { selected = Number(list.value); refresh(); };
	for (const control of props) {
		control.oninput = () => {
			if (items[selected] === 'text') return;
			items[selected][control.dataset.prop] = control.type === 'range' ? Number(control.value) : control.value;
			save();
		};
		control.onchange = record;
	}
	for (const button of order) button.onclick = () => {
		const next = selected + Number(button.dataset.step);
		if (!items[next]) return;
		record();
		[items[next], items[selected]] = [items[selected], items[next]];
		selected = next;
		commit();
	};
	for (const tool of ['center', 'clone', 'reset-shape']) {
		find('[data-' + tool + ']').onclick = () => {
			const active = items[selected];
			if (active === 'text') return;
			record();
			if (tool === 'center') active.x = 600;
			if (tool === 'reset-shape') {
				active.size = active.kind === 'photo' ? 320 : 148;
				active.angle = 0;
			}
			if (tool === 'clone') {
				if (active.kind === 'photo' || items.length >= 9) return;
				items.splice(++selected, 0, { ...active, x:active.x + (active.x > 600 ? -80 : 80), y:active.y + (active.y > 840 ? -80 : 80) });
			}
			commit();
		};
	}
	remove.onclick = () => {
		if (items[selected] === 'text') return;
		record();
		items.splice(selected, 1);
		selected = items.indexOf('text');
		status.textContent = '';
		commit();
	};
	upload.onclick = () => file.click();
	file.onchange = async () => {
		const source = file.files[0];
		file.value = '';
		if (!source) return;
		const token = ++request;
		upload.disabled = true;
		status.textContent = 'جارٍ تجهيز الصورة…';
		let bitmap;
		try {
			if (!['image/jpeg','image/png','image/webp'].includes(source.type) || source.size > 8388608) throw Error();
			bitmap = await createImageBitmap(source);
			if (token !== request) return;
			const side = Math.min(bitmap.width, bitmap.height);
			const tile = document.createElement('canvas');
			tile.width = tile.height = 600;
			const ctx = tile.getContext('2d');
			ctx.fillStyle = '#fff';
			ctx.fillRect(0,0,600,600);
			ctx.beginPath();
			ctx.arc(300,300,300,0,Math.PI * 2);
			ctx.clip();
			ctx.drawImage(bitmap, (bitmap.width-side)/2, (bitmap.height-side)/2, side, side, 0,0,600,600);
			for (const quality of [.9,.78,.6,.42,.26]) {
				const data = tile.toDataURL('image/jpeg', quality).split(',')[1];
				if (data && data.length <= 131072) return add('photo', data);
			}
			throw Error();
		} catch {
			if (token === request) status.textContent = 'تعذّر تجهيز الصورة. اختر JPG أو PNG أو WebP حتى ٨ ميغابايت.';
		} finally {
			bitmap?.close();
			if (token === request) upload.disabled = false;
		}
	};
	return {
		busy: () => upload.disabled,
		sync() {
			request++;
			upload.disabled = false;
			status.textContent = '';
			try {
				items = JSON.parse(stack.value || '["text"]');
				if (!Array.isArray(items) || items.length > 9 || !items.includes('text') ||
					items.some(item => item !== 'text' && !Object.hasOwn(labels,item.kind)) || hasPhoto() !== Boolean(photo.value)) throw Error();
			} catch {
				items = ['text'];
				stack.value = photo.value = '';
				status.textContent = 'تعذّرت استعادة العناصر. راجع التصميم.';
			}
			selected = items.length - 1;
			rebuild();
		}
	};
};
