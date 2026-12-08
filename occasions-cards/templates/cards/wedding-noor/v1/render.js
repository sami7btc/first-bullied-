(() => {
	const width = 1200;
	const height = 1680;
	const textWidth = 960;
	const family = '"Wajhat Naskh v1"';

	function splitLines(ctx, value, maxLines) {
		const paragraphs = value.split('\n').map((line) => line.trim()).filter(Boolean);
		if (paragraphs.length > maxLines) {
			paragraphs.push(paragraphs.splice(maxLines - 1).join(' '));
		}
		return paragraphs.flatMap((paragraph) => {
			const lines = [];
			let line = '';
			for (const word of paragraph.split(/\s+/)) {
				const candidate = line ? line + ' ' + word : word;
				if (ctx.measureText(candidate).width <= textWidth) {
					line = candidate;
					continue;
				}

				if (line) lines.push(line);
				line = '';
				for (const character of word) {
					if (line && ctx.measureText(line + character).width > textWidth) {
						lines.push(line);
						line = '';
					}
					line += character;
				}
			}
			return [...lines, line];
		});
	}

	function drawText(ctx, value, center, maxSize, maxLines) {
		let size = maxSize;
		let lines;
		do {
			ctx.font = size + 'px ' + family;
			lines = splitLines(ctx, value, maxLines);
			if (lines.length <= maxLines && lines.every((line) => ctx.measureText(line).width <= textWidth)) {
				break;
			}
			size -= 2;
		} while (size >= 20);

		if (size < 20) {
			throw new Error('Card text cannot fit the available space.');
		}
		const spacing = size * 1.38;
		lines.forEach((line, index) => {
			ctx.fillText(line, width / 2, center + (index - (lines.length - 1) / 2) * spacing);
		});
	}

	window.wajhatRenderWeddingNoorV1 = async (fields) => {
		const faces = await document.fonts.load('64px ' + family, 'دعوة زفاف');
		if (faces.length === 0) {
			throw new Error('The bundled card font could not be loaded.');
		}

		const canvas = document.createElement('canvas');
		canvas.width = width;
		canvas.height = height;

		const ctx = canvas.getContext('2d');
		ctx.fillStyle = '#f4e9da';
		ctx.fillRect(0, 0, width, height);
		ctx.strokeStyle = '#a58065';
		ctx.lineWidth = 4;
		ctx.strokeRect(50, 50, width - 100, height - 100);
		ctx.lineWidth = 2;
		ctx.strokeRect(66, 66, width - 132, height - 132);
		ctx.fillStyle = '#392925';
		ctx.textAlign = 'center';
		ctx.textBaseline = 'middle';
		ctx.direction = 'rtl';
		drawText(ctx, 'دعوة زفاف', 340, 64, 1);
		drawText(ctx, fields.names, 650, 116, 2);
		drawText(ctx, fields.message || 'بحضوركم تكتمل فرحتنا', 940, 58, 4);
		ctx.direction = 'ltr';
		drawText(ctx, fields.date, 1200, 58, 1);
		ctx.direction = 'rtl';
		drawText(ctx, fields.venue, 1340, 62, 2);
		return canvas;
	};
})();
