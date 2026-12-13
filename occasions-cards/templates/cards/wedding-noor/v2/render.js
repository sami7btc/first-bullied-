(() => {
	const width = 1200;
	const height = 1680;
	const palettes = {
		ivory: { paper: '#f6ecdf', ink: '#392925', line: '#996b53' },
		rose: { paper: '#f4dfe2', ink: '#512636', line: '#945766' },
		olive: { paper: '#e8eadf', ink: '#313d32', line: '#6d7b5c' }
	};
	const fonts = { naskh: '"Wajhat Naskh v1"', tajawal: '"Wajhat Tajawal"' };
	const sizes = { normal: 1, large: 1.14 };
	const requestedFonts = new Map();

	function wrap(ctx, value, maxWidth, maxLines) {
		const paragraphs = value.split('\n').map((line) => line.trim()).filter(Boolean);
		if (paragraphs.length > maxLines) paragraphs.push(paragraphs.splice(maxLines - 1).join(' '));

		return paragraphs.flatMap((paragraph) => {
			const lines = [];
			let line = '';
			for (const word of paragraph.split(/\s+/)) {
				const combined = line ? line + ' ' + word : word;
				if (ctx.measureText(combined).width <= maxWidth) {
					line = combined;
					continue;
				}
				if (line) lines.push(line);
				line = '';
				for (const character of word) {
					if (line && ctx.measureText(line + character).width > maxWidth) {
						lines.push(line);
						line = '';
					}
					line += character;
				}
			}
			return [...lines, line];
		});
	}

	const inks = { wine: '#792544', green: '#344d36', brown: '#724328', black: '#191719' };
	const clamp = (n, low, high) => Math.max(low, Math.min(high, n));

	function drawText(ctx, family, value, y, targetSize, maxWidth, maxLines, maxHeight, style, top, bottom) {
		targetSize *= (style.size || 100) / 100;
		let size = targetSize;
		let lines = [];
		let spacing;
		for (; size >= 14; size -= 2) {
			ctx.font = size + 'px ' + family;
			lines = wrap(ctx, value, maxWidth, maxLines);
			spacing = size * ((style.spacing || 133) / 100);
			if (lines.length <= maxLines && lines.length * spacing <= maxHeight) break;
		}
		if (size < 14) throw new Error('Card copy exceeds the layout.');
		const half = Math.max(...lines.map(line => ctx.measureText(line).width), 0) / 2;
		const radius = lines.length * spacing / 2;
		const alignment = style.align || 'center';
		const base = alignment === 'center' ? 600 : alignment === 'right' ? 1060 - half : 140 + half;
		const x = clamp(base + (style.x || 0), 100 + half, 1100 - half);
		const cy = clamp(y + (style.y || 0), top + radius, bottom - radius);
		ctx.textAlign = alignment;
		const anchor = alignment === 'center' ? x : alignment === 'right' ? x + half : x - half;
		lines.forEach((line, index) => {
			ctx.fillText(line, anchor, cy + (index - (lines.length - 1) / 2) * spacing);
		});
		return { x, cy, half, radius, adjusted: x !== base + (style.x || 0) || cy !== y + (style.y || 0) || size < targetSize };
	}

	function dateLine(date, time) {
		if (!/^\d{4}-\d{2}-\d{2}$/.test(date)) return 'تاريخ المناسبة';
		const event = new Date(date + 'T' + (/^\d{2}:\d{2}$/.test(time) ? time : '12:00') + ':00Z');
		if (!Number.isFinite(event.getTime())) return 'تاريخ المناسبة';
		const day = new Intl.DateTimeFormat('ar-SA-u-ca-gregory', {
			day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC'
		}).format(event);
		return time ? day + '  ·  ' + new Intl.DateTimeFormat('ar-SA', {
			hour: 'numeric', minute: '2-digit', timeZone: 'UTC'
		}).format(event) : day;
	}

	function ornaments(ctx) {
		ctx.lineWidth = 4;
		ctx.strokeRect(50, 50, width - 100, height - 100);
		ctx.lineWidth = 2;
		ctx.strokeRect(66, 66, width - 132, height - 132);
		for (const edge of [128, height - 128]) {
			ctx.save();
			ctx.translate(width / 2, edge);
			ctx.beginPath();
			ctx.moveTo(-128, 0);
			ctx.lineTo(-24, 0);
			ctx.moveTo(24, 0);
			ctx.lineTo(128, 0);
			ctx.moveTo(0, -14);
			ctx.lineTo(14, 0);
			ctx.lineTo(0, 14);
			ctx.lineTo(-14, 0);
			ctx.closePath();
			ctx.stroke();
			ctx.restore();
		}
	}

	async function loadFont(family) {
		const fontKey = '60px ' + family;
		if (!requestedFonts.has(fontKey)) {
			const request = document.fonts.load(fontKey, 'دعوة زفاف').then((faces) => {
				if (!faces.length) throw new Error('Card font could not be loaded.');
			}).catch((error) => {
				requestedFonts.delete(fontKey);
				throw error;
			});
			requestedFonts.set(fontKey, request);
		}
		await requestedFonts.get(fontKey);
	}

	let lastImage;
	function background(url) {
		if (!lastImage || lastImage.url !== url) {
			const image = new Image();
			image.crossOrigin = 'anonymous';
			image.src = url;
			lastImage = { url, ready: image.decode().then(() => image) };
		}
		return lastImage.ready;
	}

	function motif(ctx, kind) {
		if (!kind || kind === 'classic') return ornaments(ctx);
		if (kind === 'plain') return;
		ctx.save();
		ctx.lineWidth = 3;
		ctx.strokeRect(48, 48, width - 96, height - 96);
		ctx.strokeRect(60, 60, width - 120, height - 120);
		ctx.translate(width / 2, 134);
		ctx.fillStyle = ctx.strokeStyle;
		const star = new Path2D('M0 -38 Q3 -3 28 0 Q3 3 0 38 Q-3 3 -28 0 Q-3 -3 0 -38Z');
		if (kind === 'moon') {
			ctx.fill(new Path2D('M12 -47 A48 48 0 1 0 46 20 A43 43 0 0 1 12 -47Z'));
			ctx.translate(33, -17);
			ctx.scale(.52, .52);
			ctx.fill(star);
		} else if (kind === 'cap') {
			ctx.fill(new Path2D('M-84 -12 L0 -45 L84 -12 L0 21Z M-48 10 L0 29 L48 10 V33 Q0 60 -48 33Z'));
			ctx.stroke(new Path2D('M75 -10 V35'));
		} else {
			ctx.fill(star);
			ctx.scale(.55, .55);
			ctx.translate(110, 30);
			ctx.fill(star);
			ctx.translate(-220, 0);
			ctx.fill(star);
		}
		ctx.restore();
	}

	window.wajhatRenderCard = window.wajhatRenderWeddingNoorV2 = async (fields, { preview = false } = {}) => {
		const palette = palettes[fields.palette] || palettes.ivory;
		const family = fonts[fields.font] || fonts.naskh;
		const scale = sizes[fields.text_size] || sizes.normal;
		const layout = JSON.parse(fields.layout || '{}');
		const families = new Set([family]);
		for (const style of Object.values(layout)) families.add(fonts[style.font] || family);
		await Promise.all([...families].map(loadFont));

		const canvas = document.createElement('canvas');
		canvas.width = preview ? width / 2 : width;
		canvas.height = preview ? height / 2 : height;
		const ctx = canvas.getContext('2d');
		ctx.scale(canvas.width / width, canvas.height / height);
		ctx.fillStyle = palette.paper;
		ctx.fillRect(0, 0, width, height);
		ctx.strokeStyle = palette.line;
		const design = fields._template || {};
		if (design.background) {
			const image = await background(design.background);
			const ratio = Math.max(width / image.naturalWidth, height / image.naturalHeight);
			const w = image.naturalWidth * ratio, h = image.naturalHeight * ratio;
			ctx.drawImage(image, (width - w) / 2, (height - h) / 2, w, h);
		}
		motif(ctx, design.motif);
		ctx.fillStyle = palette.ink;
		ctx.textAlign = 'center';
		ctx.textBaseline = 'middle';
		ctx.direction = 'rtl';
		canvas.regions = {};
		function line(key, text, y, size, maxWidth, lines, maxHeight, top, bottom) {
			const style = layout[key] || {};
			ctx.fillStyle = inks[style.ink] || palette.ink;
			canvas.regions[key] = drawText(ctx, fonts[style.font] || family, text, y, size * scale, maxWidth, lines, maxHeight, style, top, bottom);
		}
		line('title', fields.title || design.title || 'دعوة زفاف', 300, 68, 920, 2, 185, 165, 440);
		line('names', fields.names || design.names || 'لينا وراشد', 610, 122, 950, 2, 280, 450, 785);
		line('message', fields.message || design.message || 'بحضوركم تكتمل فرحتنا', 946, 63, 920, 4, 285, 795, 1110);
		line('date', dateLine(fields.date || '', fields.time || ''), 1222, 60, 920, 2, 165, 1120, 1320);
		line('venue', fields.venue || 'مكان المناسبة', 1435, 60, 920, 2, 170, 1330, 1525);
		if (preview) {
			ctx.save();
			ctx.textAlign = 'left';
			ctx.fillStyle = palette.ink;
			ctx.font = '30px ' + family;
			ctx.fillText('معاينة', 96, 108);
			ctx.restore();
		}
		return canvas;
	};
})();
