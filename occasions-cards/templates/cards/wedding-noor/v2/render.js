(() => {
	const width = 1200;
	const height = 1680;
	const palettes = {
		ivory: { paper: '#f6ecdf', ink: '#392925', line: '#996b53' },
		rose: { paper: '#f4dfe2', ink: '#512636', line: '#945766' },
		pearl: { paper: '#fffdfa', ink: '#522035', line: '#b09169' },
		sand: { paper: '#f2e6d1', ink: '#402820', line: '#936440' },
		olive: { paper: '#e8eadf', ink: '#313d32', line: '#6d7b5c' }
	};
	const fonts = { naskh: '"Wajhat Naskh v1"', tajawal: '"Wajhat Tajawal"', amiri: '"Wajhat Amiri"', ruqaa: '"Wajhat Ruqaa"' };
	const sizes = { normal: 1, large: 1.14 };
	const requestedFonts = new Map();

	// Only new balanced cards use these rules. Never reflow an existing order.
	const segmenter = typeof Intl.Segmenter === 'function' ? new Intl.Segmenter('ar') : null;
	function balance(ctx, lines, maxWidth) {
		if (lines.length !== 2 || !lines[0] || !lines[1]) return lines;
		const words = lines.join(' ').split(' ');
		let best = lines;
		let score = Infinity;
		for (let index = 1; index < words.length; index++) {
			const pair = [words.slice(0, index).join(' '), words.slice(index).join(' ')];
			const widths = pair.map(line => ctx.measureText(line).width);
			if (Math.max(...widths) > maxWidth) continue;
			const penalty = Math.abs(widths[0] - widths[1]) + (words[index - 1] === 'و' ? maxWidth : 0);
			if (penalty < score) { best = pair; score = penalty; }
		}
		return best;
	}
	function wrap(ctx, value, maxWidth, maxLines, smart) {
		const paragraphs = value.split('\n').map((line) => line.trim()).filter(Boolean);
		if (paragraphs.length > maxLines) paragraphs.push(paragraphs.splice(maxLines - 1).join(' '));

		return paragraphs.flatMap((paragraph) => {
			const lines = [];
			let splitWord = false;
			let line = '';
			for (const word of paragraph.split(/\s+/)) {
				const combined = line ? line + ' ' + word : word;
				if (ctx.measureText(combined).width <= maxWidth) {
					line = combined;
					continue;
				}
				if (line) lines.push(line);
				line = '';
				if (smart && ctx.measureText(word).width <= maxWidth) {
					line = word;
					continue;
				}
				splitWord = true;
				const characters = smart && segmenter ? Array.from(segmenter.segment(word), part => part.segment) : word;
				for (const character of characters) {
					if (line && ctx.measureText(line + character).width > maxWidth) {
						lines.push(line);
						line = '';
					}
					line += character;
				}
			}
			lines.push(line);
			return smart && !splitWord && lines.length <= maxLines ? balance(ctx, lines, maxWidth) : lines;
		});
	}

	const inks = { wine: '#792544', green: '#344d36', brown: '#724328', black: '#191719' };
	const clamp = (n, low, high) => Math.max(low, Math.min(high, n));

	function drawText(ctx, family, value, y, targetSize, maxWidth, maxLines, maxHeight, style, top, bottom, smart, inset) {
		targetSize *= (style.size || 100) / 100;
		let size = targetSize;
		let lines = [];
		let spacing;
		for (; size >= 14; size -= 2) {
			ctx.font = size + 'px ' + family;
			lines = wrap(ctx, value, maxWidth, maxLines, smart);
			spacing = size * ((style.spacing || 133) / 100);
			if (lines.length <= maxLines && lines.length * spacing <= maxHeight) break;
		}
		if (size < 14) throw new RangeError('Card copy exceeds the layout.');
		const half = Math.max(...lines.map(line => ctx.measureText(line).width), 0) / 2;
		const radius = lines.length * spacing / 2;
		const alignment = style.align || 'center';
		const base = alignment === 'center' ? 600 : alignment === 'right' ? 1060 - half : 140 + half;
		const x = clamp(base + (style.x || 0), inset + half, width - inset - half);
		const cy = clamp(y + (style.y || 0), top + radius, bottom - radius);
		ctx.textAlign = alignment;
		const anchor = alignment === 'center' ? x : alignment === 'right' ? x + half : x - half;
		lines.forEach((line, index) => {
			ctx.fillText(line, anchor, cy + (index - (lines.length - 1) / 2) * spacing);
		});
		return { x, cy, half, radius, reduced: size < targetSize * .72, adjusted: x !== base + (style.x || 0) || cy !== y + (style.y || 0) || size < targetSize };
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

	let lastPortrait;
	async function drawLayers(ctx, layers, photo) {
		for (const item of layers) {
			const color = /^#[0-9a-f]{6}$/i.test(item.ink) ? item.ink : inks[item.ink] || ({ gold: '#ae8246', white: '#fff' })[item.ink];
			ctx.save();
			ctx.translate(item.x, item.y);
			ctx.scale(item.size / 100, item.size / 100);
			ctx.rotate(item.angle * Math.PI / 180);
			ctx.fillStyle = ctx.strokeStyle = color;
			ctx.lineWidth = 2;
			ctx.lineCap = 'round';
			ctx.beginPath();
			switch (item.kind) {
				case 'caption': {
					const label = String(item.label || '').trim();
					if (!label || /[<>]/.test(label)) throw new RangeError('Empty caption');
					const family = fonts[item.font] || fonts.naskh;
					await loadFont(family);
					ctx.direction = 'rtl';
					ctx.textAlign = 'center';
					ctx.textBaseline = 'middle';
					ctx.font = '100px ' + family;
					const factor = Math.min(.36, 90 / Math.max(1, ctx.measureText(label).width));
					ctx.scale(factor, factor);
					ctx.fillText(label, 0, 0);
					break;
				}
				case 'photo': {
					if (!photo || photo.length > 131072) throw Error('Missing photo');
					if (lastPortrait?.photo !== photo) {
						const img = new Image();
						img.src = 'data:image/jpeg;base64,' + photo;
						lastPortrait = { photo, ready: img.decode().then(() => img) };
					}
					const img = await lastPortrait.ready;
					ctx.arc(0, 0, 49, 0, 2 * Math.PI);
					ctx.stroke();
					ctx.clip();
					ctx.drawImage(img, -49, -49, 98, 98);
					break;
				}
				case 'heart':
					ctx.fill(new Path2D('M0 40 C-6 31 -46 10 -45 -13 C-44 -36 -17 -43 0 -22 C17 -43 44 -36 45 -13 C46 10 6 31 0 40Z'));
					break;
				case 'spark':
					ctx.fill(new Path2D('M0 -49 Q5 -5 43 0 Q5 5 0 49 Q-5 5 -43 0 Q-5 -5 0 -49Z'));
					break;
				case 'leaf':
					ctx.stroke(new Path2D('M-29 36 Q-8 -3 26 -32'));
					ctx.fill(new Path2D('M-20 21 Q-43 12 -24 -19 Q-13 2 -20 21 M-20 21 Q3 4 28 15 Q9 30 -20 21 M0 -5 Q-16 -20 0 -39 Q8 -27 0 -5 M0 -5 Q22 -22 40 -9 Q23 1 0 -5 M12 -18 Q13 -38 31 -35 Q31 -21 12 -18'));
					break;
				case 'bloom':
					for (let i = 0; i < 8; i++) {
						ctx.rotate(Math.PI / 4);
						ctx.stroke(new Path2D('M0 -6 C-29 -57 29 -57 0 -6Z'));
					}
					ctx.beginPath();
					ctx.arc(0, 0, 5, 0, 2 * Math.PI);
					ctx.fill();
					break;
				default: throw Error('Unknown layer');
			}
			ctx.restore();
		}
	}

	// Versioned IDs are stored with orders. Never use a submitted URL as an asset path.
	const artRoot = new URL('art/', document.currentScript.src);
	const papers = new Map([
		['peony',    [380, 1280, 510, 520]],
		['orchid',   [395, 1290, 530, 510]],
		['laurel',   [365, 1310, 800, 820]],
		['diploma',  [340, 1310, 750, 740]],
		['balloon',  [320, 1310, 560, 640]],
		['fawn',     [390, 1290, 840, 580]],
		['crescent', [350, 1290, 510, 840]],
		['lantern',  [335, 1310, 650, 840]]
	]);
	const vectors = new Set(["iris","jasmine","silk","olive","pearls","vows","honor","summit","orbit","ivy","cloud","bloom","dream","moon","oasis","dawn","lattice","stars","confetti","feast","grace","forum"]);
	for (const id of vectors) papers.set(id, [365, 1290, 840, 840]);
	const artwork = new Map();
	function stationery(id) {
		if (!artwork.has(id)) {
			const image = new Image();
			if (artRoot.protocol !== 'file:') image.crossOrigin = 'anonymous';
			const loaded = new Promise((resolve, reject) => {
				image.onload = () => resolve(image);
				image.onerror = () => reject(new Error('Unable to load stationery'));
				image.src = new URL(id + (vectors.has(id) ? '.svg' : '.webp'), artRoot).href;
			});
			artwork.set(id, loaded.catch(error => {
				artwork.delete(id);
				throw error;
			}));
		}
		return artwork.get(id);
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

	function drawFrame(ctx, frame) {
		ctx.save();
		ctx.lineWidth = 3;
		ctx.fillStyle = ctx.strokeStyle;
		if (frame === 'arch') {
			const arch = new Path2D('M55 1625V320 C55 -20 1145 -20 1145 320V1625Z');
			ctx.stroke(arch);
			ctx.lineWidth = 1.5;
			ctx.stroke(new Path2D('M70 1610V320 C70 0 1130 0 1130 320V1610Z'));
		} else if (frame === 'sprig') {
			for (let i = 0; i < 2; i++) {
				ctx.stroke(new Path2D('M55 365 Q38 82 370 54 M90 206 Q112 100 210 55'));
				for (const [x,y,a] of [[56,310,-.36],[60,268,.74],[75,220,-.22],[118,155,1.65],[160,110,.38],[220,85,1.97],[290,65,1.35]]) {
					ctx.save();
					ctx.translate(x, y);
					ctx.rotate(a);
					ctx.fill(new Path2D('M0 0Q-26 -31 0 -68Q22 -26 0 0Z'));
					ctx.restore();
				}
				ctx.translate(width, height);
				ctx.rotate(Math.PI);
			}
		} else {
			ctx.stroke(new Path2D('M500 128H700 M500 1552H700'));
		}
		ctx.restore();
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

	window.wajhatRenderCard = window.wajhatRenderWeddingNoorV2 = async (fields, { preview = false, fullSize = false, miniature = false } = {}) => {
		const palette = palettes[fields.palette] || palettes.ivory;
		const tint = fields.tint === '1' && ({
			ivory:'#fff3df', rose:'#f7cdd6', olive:'#ccdabc', pearl:'#f9fbff', sand:'#eac99e'
		})[fields.palette];
		const family = fonts[fields.font] || fonts.naskh;
		const scale = sizes[fields.text_size] || sizes.normal;
		const layout = JSON.parse(fields.layout || '{}');
		const families = new Set([family]);
		for (const style of Object.values(layout)) families.add(fonts[style.font] || family);
		await Promise.all([...families].map(loadFont));

		const canvas = document.createElement('canvas');
		canvas.width = preview && miniature ? 120 : preview && !fullSize ? width / 2 : width;
		canvas.height = preview && miniature ? 168 : preview && !fullSize ? height / 2 : height;
		const ctx = canvas.getContext('2d');
		ctx.scale(canvas.width / width, canvas.height / height);
		ctx.fillStyle = tint || palette.paper;
		ctx.fillRect(0, 0, width, height);
		ctx.strokeStyle = palette.line;
		const design = fields._template || {};
		const bounds = papers.get(fields.paper);
		if (bounds) {
			ctx.drawImage(await stationery(fields.paper), 0, 0, width, height);
		} else if (design.background) {
			const image = await background(design.background);
			const ratio = Math.max(width / image.naturalWidth, height / image.naturalHeight);
			const w = image.naturalWidth * ratio, h = image.naturalHeight * ratio;
			ctx.drawImage(image, (width - w) / 2, (height - h) / 2, w, h);
		}
		// Tint the printed paper, never the text, uploaded photos or decorations.
		if (tint && (bounds || design.background)) {
			ctx.save();
			ctx.globalCompositeOperation = 'multiply';
			ctx.fillStyle = tint;
			ctx.fillRect(0, 0, width, height);
			ctx.restore();
		}
		if (fields.frame === 'arch' || fields.frame === 'sprig' || fields.frame === 'minimal') {
			drawFrame(ctx, fields.frame);
		} else if (!bounds) motif(ctx, design.motif);
		ctx.fillStyle = palette.ink;
		ctx.textAlign = 'center';
		ctx.textBaseline = 'middle';
		ctx.direction = 'rtl';
		canvas.regions = {};
		function line(key, text, y, size, maxWidth, lines, maxHeight, top, bottom) {
			let inset = 100;
			if (bounds) {
				const [heading, place, headingWidth, placeWidth] = bounds;
				[y, top, bottom, maxWidth] = {
					title: [heading, heading - 100, 490, headingWidth],
					names: [625, 500, 755, 900],
					message: [890, 765, 1020, 900],
					date: [1110, 1030, 1195, 830],
					venue: [place, 1205, place + 90, placeWidth]
				}[key];
				maxHeight = Math.min(maxHeight, bottom - top);
				inset = (width - maxWidth) / 2;
			}
			const style = layout[key] || {};
			ctx.fillStyle = /^#[0-9a-f]{6}$/i.test(style.ink) ? style.ink : inks[style.ink] || palette.ink;
			canvas.regions[key] = drawText(ctx, fonts[style.font] || family, text, y, size * scale, maxWidth, lines, maxHeight, style, top, bottom, fields.fit === 'balanced', inset);
		}
		const layers = JSON.parse(fields.layers || '["text"]');
		const text = layers.indexOf('text');
		if (text < 0 || layers.length > 9) throw Error('Invalid layers');
		await drawLayers(ctx, layers.slice(0, text), fields.photo);
		line('title', fields.title || design.title || 'دعوة زفاف', 300, 68, 920, 2, 185, 165, 440);
		line('names', fields.names || design.names || 'لينا وراشد', 610, 122, 950, 2, 280, 450, 785);
		line('message', fields.message || design.message || 'بحضوركم تكتمل فرحتنا', 946, 63, 920, 4, 285, 795, 1110);
		line('date', dateLine(fields.date || '', fields.time || ''), 1222, 60, 920, 2, 165, 1120, 1320);
		line('venue', fields.venue || 'مكان المناسبة', 1435, 60, 920, 2, 170, 1330, 1525);
		await drawLayers(ctx, layers.slice(text + 1), fields.photo);
		if (preview) {
			ctx.save();
			ctx.textAlign = 'left';
			ctx.fillStyle = palette.ink;
			ctx.font = '30px ' + family;
			if (bounds) {
				ctx.fillStyle = '#fffc';
				ctx.fillRect(510, 1530, 180, 60);
				ctx.fillStyle = palette.ink;
				ctx.textAlign = 'center';
			}
			ctx.fillText('معاينة', bounds ? 600 : 96, bounds ? 1560 : 108);
			ctx.restore();
		}
		return canvas;
	};
})();
