window.wajhatLayers = (studio, record, openTool, direct) => {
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
	const caption = find('[data-caption]');
	const ink = find('[data-layer-ink]');
	const colours = { wine:'#792544', green:'#344d36', black:'#191719', gold:'#ae8246', white:'#ffffff' };
	const labels = { caption:'نص حر', photo: 'الصورة', bloom: 'زهرة', heart: 'قلب', spark: 'نجمة', leaf: 'غصن' };
	const tiles = find('.wj-add');
	for (const [kind, [label, path]] of Object.entries(window.wajhatOrnaments || {})) {
		labels[kind] = label;
		const tile = document.createElement('button');
		tile.type = 'button';
		tile.dataset.add = kind;
		tile.innerHTML = '<svg aria-hidden="true" width="40" height="40" viewBox="-50 -50 100 100" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"><path/></svg>';
		tile.querySelector('path').setAttribute('d', path);
		tile.append(label);
		tiles.append(tile);
	}
	let items = ['text'], selected = 0, handles = [], request = 0;
	const clamp = (value, min, max) => Math.max(min, Math.min(max, Math.round(value)));
	const hasPhoto = () => items.some(item => item.kind === 'photo');

	function refresh() {
		direct.refresh();
		const active = items[selected];
		find('[data-caption-tools]').hidden = active.kind !== 'caption';
		if (active.kind === 'caption' && caption.value !== active.label) caption.value = active.label;
		if (active !== 'text') ink.value = colours[active.ink] || active.ink;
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
				control.value = key === 'ink' && !colours[active.ink] ? 'custom' : active[key];
				if (control.type === 'range') control.closest('label').querySelector('output').value = active[key];
			}
		}
		handles.forEach((button, index) => {
			if (!button) return;
			const item = items[index];
			button.style.left = item.x / 12 + '%';
			button.style.top = item.y / 16.8 + '%';
			button.style.width = item.size / 12 + '%';
			button.style.transform = 'translate(-50%,-50%) rotate(' + (item.angle || 0) + 'deg)';
			button.style.height = (item.kind === 'caption' ? Math.max(100,item.size * .4) : item.size) / 16.8 + '%';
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
		node.onclick = event => {
			if (direct.dragged(node,event)) return;
			openTool('layers');
			selected = index;
			refresh();
			if (item.kind === 'caption') direct.edit(node,caption);
		};
		node.onpointerdown = event => {
			direct.start();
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
			if (!drag.moved && Math.hypot(event.clientX-drag.left,event.clientY-drag.top)<3) return;
			drag.moved = true;
			direct.move(node);
			item.x = drag.x + (event.clientX - drag.left) * 1200 / art.clientWidth;
			item.y = drag.y + (event.clientY - drag.top) * 1680 / art.clientHeight;
			[item.x,item.y] = direct.snap(node,item.x,item.y,event.altKey);
			save();
		};
		node.onlostpointercapture = () => { direct.clear(); drag = null; record(); };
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
		list.replaceChildren(...items.map((item, i) => new Option((i + 1) + ' · ' + (item === 'text' ? 'نصوص البطاقة' : item.label || labels[item.kind]), i)).reverse());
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
			if (kind === 'caption') {
				items.push({kind, x:600, y:Math.min(1370, 771 + 125 * (selected - 1)), size:360, angle:0, ink:'wine', label:'نص جديد', font:'naskh'});
			} else items.push({ kind, x: selected % 2 ? 944 : 256, y: 220 + Math.floor((selected - 1) / 2) * 400,
				size: kind === 'photo' ? 320 : 148, angle: 0, ink: 'gold' });
		}
		commit();
		if (kind === 'caption') {
			caption.focus();
			caption.select();
		}
	}

	caption.oninput = () => {
		if (items[selected].kind !== 'caption') return;
		items[selected].label = caption.value;
		const option = [...list.options].find(o => o.value === String(selected));
		if (option) option.textContent = (selected + 1) + ' · ' + caption.value;
		save();
	};
	caption.onchange = record;
	caption.onkeydown = e => { if (e.key === 'Enter') { e.preventDefault(); caption.blur(); } };
	ink.oninput = () => {
		if (items[selected] === 'text') return;
		items[selected].ink = ink.value;
		save();
	};
	ink.onchange = record;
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
				active.size = active.kind === 'caption' ? 360 : active.kind === 'photo' ? 320 : 148;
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
	function chooseCrop(image) {
		const box = document.createElement('dialog');
		box.className = 'wj-crop';
		box.dir = 'rtl';
		box.setAttribute('aria-label','ضبط الصورة');
		box.innerHTML = '<strong>اضبط صورتك</strong><canvas width="480" height="480" aria-label="معاينة القص"></canvas><small>اسحب الصورة داخل الدائرة أو استخدم الأسهم</small><label>التكبير<input type="range" min="100" max="350" value="100" dir="ltr"></label><div><button type="button" data-ok>إضافة الصورة</button><button type="button" data-back>إلغاء</button></div>';
		studio.append(box);
		const canvas = box.querySelector('canvas');
		const ctx = canvas.getContext('2d');
		const zoom = box.querySelector('input');
		canvas.tabIndex = 0;
		let x = image.width / 2, y = image.height / 2, side, drag;
		function paint() {
			side = Math.min(image.width, image.height) * 100 / zoom.value;
			x = Math.max(side / 2, Math.min(image.width - side / 2, x));
			y = Math.max(side / 2, Math.min(image.height - side / 2, y));
			ctx.fillStyle = 'white';
			ctx.fillRect(0,0,480,480);
			ctx.drawImage(image,x-side/2,y-side/2,side,side,0,0,480,480);
		}
		canvas.onpointerdown = e => {
			canvas.setPointerCapture(e.pointerId);
			drag = {x,y,left:e.clientX,top:e.clientY};
		};
		canvas.onpointermove = e => {
			if (!drag || !canvas.hasPointerCapture(e.pointerId)) return;
			x = drag.x - (e.clientX - drag.left)*side/canvas.clientWidth;
			y = drag.y - (e.clientY - drag.top)*side/canvas.clientHeight;
			paint();
		};
		canvas.onlostpointercapture = () => { drag = null; };
		canvas.onkeydown = e => {
			const move = {ArrowLeft:[1,0],ArrowRight:[-1,0],ArrowUp:[0,1],ArrowDown:[0,-1]}[e.key];
			if (!move) return;
			e.preventDefault();
			x += move[0]*side/30;
			y += move[1]*side/30;
			paint();
		};
		zoom.oninput = paint;
		box.querySelector('[data-ok]').onclick = () => box.close('save');
		box.querySelector('[data-back]').onclick = () => box.close();
		paint();
		box.showModal();
		return new Promise(resolve => {
			box.onclose = () => {
				box.remove();
				resolve(box.returnValue === 'save' ? {x:x-side/2,y:y-side/2,side} : null);
			};
		});
	}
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
			const crop = await chooseCrop(bitmap);
			if (!crop || token !== request) { status.textContent = ''; return; }
			const {x,y,side} = crop;
			const tile = document.createElement('canvas');
			tile.width = tile.height = 600;
			const ctx = tile.getContext('2d');
			ctx.fillStyle = '#fff';
			ctx.fillRect(0,0,600,600);
			ctx.beginPath();
			ctx.arc(300,300,300,0,Math.PI * 2);
			ctx.clip();
			ctx.drawImage(bitmap, x, y, side, side, 0,0,600,600);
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
