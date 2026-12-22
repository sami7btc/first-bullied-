window.wjDirect = (studio, record) => {
	const art = studio.querySelector('.wajhat-studio__art');
	const find = selector => studio.querySelector(selector);
	const clamp = (x,min,max) => Math.max(min,Math.min(max,x));
	const change = field => field.dispatchEvent(new Event('input',{bubbles:true}));
	const ui = document.createElement('div');
	ui.className = 'wj-direct';
	ui.innerHTML = '<i data-axis="x" hidden></i><i data-axis="y" hidden></i><button type="button" data-grip="size" aria-label="اسحب لتغيير الحجم" title="تغيير الحجم" hidden>⤢</button><button type="button" data-grip="angle" aria-label="اسحب للتدوير" title="تدوير" hidden>↻</button><output hidden></output>';
	art.append(ui);
	const grips = [...ui.querySelectorAll('[data-grip]')];
	const output = ui.querySelector('output');
	const guides = [...ui.querySelectorAll('i')];
	let editing, gesture, moved, moving = false;
	const center = r => [r.left + r.width/2,r.top + r.height/2];
	function selected() {
		if (!studio.classList.contains('is-advanced')) return null;
		if (studio.dataset.toolActive === 'text') return art.querySelector('.is-selected[data-focus-field]');
		if (studio.dataset.toolActive === 'layers') return art.querySelector('.wj-handle[aria-pressed=true]');
		return null;
	}
	function control(key) {
		return find('[data-' + (studio.dataset.toolActive === 'text' ? 'property' : 'prop') + '="' + key + '"]');
	}
	function place() {
		const target = selected();
		const a = art.getBoundingClientRect();
		if (editing && a.width) {
			const r = editing.target.getBoundingClientRect();
			const h = editing.box.offsetHeight;
			editing.box.style.top = clamp(center(r)[1]-a.top-h/2,0,Math.max(0,a.height-h))+'px';
		}
		if (gesture) return;
		for (const button of grips) button.hidden = !target || !!editing || !a.width;
		if (!target || editing || !a.width) return;
		const r = target.getBoundingClientRect();
		const [x,y] = center(r);
		const offset = Math.max(24,r.width/2);
		grips.forEach((button,i)=>{
			button.style.left = clamp(x-a.left+(i ? -offset : offset),12,a.width-12)+'px';
			button.style.top = clamp(y-a.top+(i ? -1 : 1)*Math.max(19,r.height/2),12,a.height-12)+'px';
		});
	}
	let raf;
	function refresh() {
		cancelAnimationFrame(raf);
		raf = requestAnimationFrame(place);
	}
	new ResizeObserver(refresh).observe(art);
	new MutationObserver(refresh).observe(studio,{subtree:true,attributes:true,attributeFilter:['data-tool-active','class','aria-pressed']});
	function edit(target, field) {
		if (editing) editing.field.blur();
		record();
		const original = field.value;
		const box = document.createElement('div');
		box.className = 'wj-inline';
		const input = document.createElement(field.tagName === 'TEXTAREA' ? 'textarea' : 'input');
		if (input.tagName === 'INPUT') input.type = 'text';
		else input.rows = 3;
		input.value = original;
		if (field.maxLength >= 0) input.maxLength = field.maxLength;
		input.placeholder = field.placeholder;
		input.setAttribute('aria-label',target.getAttribute('aria-label') || 'تحرير النص');
		const ok = document.createElement('button');
		ok.type = 'button';
		ok.textContent = '✓';
		ok.setAttribute('aria-label','إنهاء الكتابة');
		box.append(input,ok);
		ui.append(box);
		editing = {box,target,field:input};
		place();
		input.oninput = () => {field.value = input.value; change(field);};
		input.onkeydown = event => {
			if (event.isComposing) return;
			if (event.key === 'Escape' || (event.key === 'Enter' && (input.tagName === 'INPUT' || event.ctrlKey))) {
				event.preventDefault();
				event.stopPropagation();
				if (event.key === 'Escape') { field.value = original; change(field); }
				input.blur();
			}
		};
		input.onblur = () => {
			box.remove();
			editing = null;
			record();
			refresh();
		};
		ok.onpointerdown = e => e.preventDefault();
		ok.onclick = () => input.blur();
		input.focus({preventScroll:true});
		input.select();
	}
	function clear() { moving = false; for (const guide of guides) guide.hidden = true; }
	function snap(node,x,y,free=false,base) {
		const a = art.getBoundingClientRect();
		const points = [[600,840]];
		if (base) points.push([base.base,base.originY]);
		for (const other of art.querySelectorAll('[data-focus-field],.wj-handle')) {
			if (other === node || !other.offsetWidth) continue;
			const [cx,cy] = center(other.getBoundingClientRect());
			points.push([(cx-a.left)*1200/a.width,(cy-a.top)*1680/a.height]);
		}
		return [x,y].map((v,i)=>{
			const guide = guides[i];
			guide.hidden = true;
			if (free) return v;
			const nearest = points.reduce((best,p)=>Math.abs(p[i]-v)<Math.abs(best-v)?p[i]:best,points[0][i]);
			if (Math.abs(nearest-v) > Math.min(28,5*1200/a.width)) return v;
			if (base && Math.abs(nearest-(i ? base.originY : base.base)) > (i ? 120 : 400)) return v;
			guide.style[i ? 'top':'left'] = nearest/(i ? 16.8 : 12)+'%';
			guide.hidden = false;
			return Math.round(nearest);
		});
	}
	for (const button of grips) {
		const key = button.dataset.grip;
		button.onpointerdown = event => {
			if (gesture || !event.isPrimary || event.button !== 0 || !selected()) return;
			event.preventDefault();
			record();
			const [x,y] = center(selected().getBoundingClientRect());
			const field = control(key);
			const dx = event.clientX-x, dy = event.clientY-y;
			gesture = {id:event.pointerId,x,y,field,value:Number(field.value),distance:Math.max(6,Math.hypot(dx,dy)),start:Math.atan2(dy,dx)};
			button.setPointerCapture(event.pointerId);
		};
		button.onpointermove = event => {
			if (gesture?.id !== event.pointerId || !button.hasPointerCapture(event.pointerId)) return;
			const {field,x,y,value,distance,start} = gesture;
			const dx = event.clientX-x, dy = event.clientY-y;
			let next = value*Math.hypot(dx,dy)/distance;
			if (key === 'angle') {
				next = ((value + (Math.atan2(dy,dx)-start)*180/Math.PI + 900)%360)-180;
				const step = Math.round(next/45)*45;
				if (!event.altKey && Math.abs(next-step)<4) next = step;
			}
			field.value = Math.round(next);
			change(field);
			output.textContent = field.value + (key==='angle' ? '°' : field.dataset.property ? '%' : ' px');
			output.hidden = false;
			button.style.left = clamp(event.clientX-art.getBoundingClientRect().left,12,art.clientWidth-12)+'px';
			button.style.top = clamp(event.clientY-art.getBoundingClientRect().top,12,art.clientHeight-12)+'px';
		};
		button.onlostpointercapture = () => {
			gesture = null;
			output.hidden = true;
			record();
			refresh();
		};
		button.onkeydown = event => {
			const dir = {ArrowUp:1,ArrowRight:1,ArrowDown:-1,ArrowLeft:-1}[event.key];
			if (!dir) return;
			event.preventDefault();
			const field = control(key);
			field.value = Number(field.value)+dir*(event.shiftKey?10:1);
			change(field);
			record();
		};
	}
	return { edit,refresh,clear,snap, start:()=>{moved=null;},move:node=>{moving=true; moved=node;}, busy:()=>!!(moving || gesture || editing),
		dragged(node,event) {return event.detail && moved===node;} };
};
