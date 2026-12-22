window.wajhatLayout = (studio, record, openTab) => {
	const find = selector => studio.querySelector(selector);
	const input = find('[data-card-layout]');
	const tools = find('[data-layout-tools]');
	const copy = find('[data-layout-copy]');
	const picker = find('[data-layout-field]');
	const hint = find('[data-studio-hint]');
	const modes = [...studio.querySelectorAll('[data-mode]')];
	const buttons = [...studio.querySelectorAll('[data-focus-field]')];
	const properties = [...tools.querySelectorAll('[data-property]')];
	const details = find('[data-studio-panel="details"]');
	const labels = [...details.querySelectorAll('[data-card-field]')].map(field => field.closest('label'));
	const art = find('.wajhat-studio__art');
	let layout = {};
	let advanced = false;
	let drag;
	let regions;
	picker.value = 'names';

	function openTool(name) {
		studio.dataset.toolActive = name;
		for (const tab of studio.querySelectorAll('[data-tool]')) {
			tab.setAttribute('aria-pressed', String(tab.dataset.tool === name));
		}
		for (const pane of tools.querySelectorAll('[data-pane]')) pane.hidden = pane.dataset.pane !== name;
		find('[data-layer-status]').textContent = '';
		if (regions) position(regions);
	}
	for (const tab of studio.querySelectorAll('[data-tool]')) tab.onclick = () => openTool(tab.dataset.tool);
	openTool('text');

	const colour = find('[data-text-ink]');
	colour.oninput = () => {
		const style = layout[picker.value] ||= {};
		style.ink = colour.value;
		save();
	};
	colour.onchange = record;
	function refresh() {
		const style = layout[picker.value] || {};
		const custom = /^#[0-9a-f]{6}$/i.test(style.ink);
		colour.value = custom ? style.ink : ({black:'#191719',brown:'#724328',wine:'#792544',green:'#344d36'})[style.ink] || '#392925';
		for (const control of properties) {
			const prop = control.dataset.property;
			control.value = prop === 'ink' && custom ? 'custom' : style[prop] ?? (control.type === 'range' ? control.defaultValue : control.options[0].value);
			if (control.type === 'range') {
				control.closest('label').querySelector('output').value = control.value + (['size','spacing'].includes(prop) ? '%' : '');
			}
		}
		for (const button of buttons) {
			button.classList.toggle('is-selected', advanced && button.dataset.focusField === picker.value);
		}
		if (regions) position(regions);
	}

	function sync() {
		try {
			const parsed = JSON.parse(input.value || '{}');
			if (!parsed || typeof parsed !== 'object' || Array.isArray(parsed)) throw new Error();
			for (const [key, style] of Object.entries(parsed)) {
				if (!buttons.some(button => button.dataset.focusField === key) || !style || typeof style !== 'object') throw new Error();
				for (const [name, value] of Object.entries(style)) {
					const field = properties.find(control => control.dataset.property === name);
					if (!field) throw new Error();
					if (name === 'ink' && /^#[0-9a-f]{6}$/i.test(value)) continue;
					if (field.type === 'range') {
						if (!Number.isInteger(value) || value < Number(field.min) || value > Number(field.max)) throw new Error();
					} else if (![...field.options].some(option => option.value === value)) throw new Error();
				}
			}
			layout = parsed;
		} catch {
			input.value = '';
			layout = {};
		}
		refresh();
	}

	function position(boxes) {
		regions = boxes;
		for (const button of buttons) {
			const box = boxes[button.dataset.focusField];
			const width = Math.min(1120, Math.max(280, box.half * 2 + 60));
			const height = Math.max(150, box.radius * 2 + 12);
			button.style.width = width / 12 + '%';
			button.style.height = height / 16.8 + '%';
			button.style.left = Math.max(0, Math.min(1200 - width, box.x - width / 2)) / 12 + '%';
			button.style.top = (box.cy - height / 2) / 16.8 + '%';
		}
		hint.textContent = advanced ? 'اختر النص واسحبه داخل مساحته' : 'اضغط على النص لتعدّله';
		if (advanced && studio.dataset.toolActive !== 'text') {
			hint.textContent = 'اسحب العنصر لتحريكه أو اضغط عليه لتعديله';
		} else if (advanced && boxes[picker.value].adjusted) hint.textContent = 'ضُبط الحجم أو الموضع ليتّسع النص داخل مساحته';
	}

	function showFields() {
		details.prepend(...labels);
		if (advanced) {
			for (const label of labels) {
				const name = label.querySelector('[data-card-field]').dataset.cardField;
				if (name === picker.value || (picker.value === 'date' && name === 'time')) copy.append(label);
			}
		}
		refresh();
	}

	function mode(enabled) {
		advanced = enabled;
		studio.classList.toggle('is-advanced', enabled);
		for (const button of modes) button.setAttribute('aria-pressed', String(enabled === (button.dataset.mode === 'advanced')));
		find('.wajhat-studio__tabs').hidden = enabled;
		tools.hidden = !enabled;
		openTab(enabled ? '' : 'details');
		showFields();
	}

	function select(name) {
		if (!advanced) return false;
		openTool('text');
		if (picker.value !== name) {
			picker.value = name;
			showFields();
		}
		return true;
	}

	function save() {
		input.value = Object.keys(layout).length ? JSON.stringify(layout) : '';
		input.dispatchEvent(new Event('input', { bubbles: true }));
		refresh();
	}

	for (const button of modes) button.addEventListener('click', () => mode(button.dataset.mode === 'advanced'));
	picker.addEventListener('change', showFields);
	for (const control of properties) {
		control.addEventListener('input', () => {
			const style = layout[picker.value] ||= {};
			style[control.dataset.property] = control.type === 'range' ? Number(control.value) : control.value;
			if (control.dataset.property === 'align') style.x = 0;
			save();
		});
		control.addEventListener('change', record);
	}
	for (const step of tools.querySelectorAll('[data-size-step]')) {
		step.onclick = () => {
			record();
			const size = find('[data-property="size"]');
			size.value = Number(size.value) + Number(step.dataset.sizeStep);
			size.dispatchEvent(new Event('input', { bubbles: true }));
			record();
		};
	}
	find('[data-center-text]').onclick = () => {
		record();
		layout[picker.value] = { ...layout[picker.value], x: 0, align: 'center' };
		save();
		record();
	};
	find('[data-layout-reset]').addEventListener('click', () => {
		record();
		const initial = JSON.parse(JSON.parse(studio.dataset.blueprint || '{}').layout || '{}')[picker.value];
		if (initial) layout[picker.value] = initial;
		else delete layout[picker.value];
		save();
		record();
	});
	for (const button of buttons) {
		button.addEventListener('pointerdown', event => {
			if (!advanced || !event.isPrimary || event.button !== 0) return;
			select(button.dataset.focusField);
			record();
			const style = layout[picker.value] || {};
			drag = { id: event.pointerId, left: event.clientX, top: event.clientY, x: style.x || 0, y: style.y || 0 };
			button.setPointerCapture(event.pointerId);
		});
		button.addEventListener('pointermove', event => {
			if (drag?.id !== event.pointerId || !button.hasPointerCapture(event.pointerId)) return;
			const dx = event.clientX - drag.left;
			const dy = event.clientY - drag.top;
			if (!drag.moved && Math.hypot(dx, dy) < 3) return;
			drag.moved = true;
			const style = layout[picker.value] ||= {};
			style.x = Math.max(-400, Math.min(400, Math.round(drag.x + dx * 1200 / art.clientWidth)));
			const centered = Math.abs(style.x) * art.clientWidth / 1200 < 5 && (!style.align || style.align === 'center');
			art.classList.toggle('wj-snap', centered);
			if (centered) style.x = 0;
			style.y = Math.max(-120, Math.min(120, Math.round(drag.y + dy * 1680 / art.clientHeight)));
			save();
		});
		button.addEventListener('lostpointercapture', event => {
			if (drag?.id !== event.pointerId) return;
			art.classList.remove('wj-snap');
			drag = null;
			record();
		});
	}
	return { sync, position, select, openTool, quick: () => mode(false) };
};
