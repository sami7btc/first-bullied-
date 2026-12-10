(() => {
	function canvasBlob(canvas) {
		return new Promise((resolve, reject) => {
			canvas.toBlob((blob) => blob ? resolve(blob) : reject(new Error('PNG encoding failed.')), 'image/png');
		});
	}

	function saveFile(blob, name) {
		const url = URL.createObjectURL(blob);
		const link = document.createElement('a');
		link.href = url;
		link.download = name;
		document.body.appendChild(link);
		link.click();
		link.remove();
		setTimeout(() => URL.revokeObjectURL(url), 60000);
	}

	for (const card of document.querySelectorAll('[data-wajhat-delivery]')) {
		const fields = JSON.parse(card.dataset.wajhatDelivery);
		const buttons = card.querySelectorAll('[data-download]');
		const status = card.querySelector('[data-download-status]');

		for (const button of buttons) {
			button.addEventListener('click', async () => {
				for (const action of buttons) action.disabled = true;
				status.textContent = 'جاري تجهيز البطاقة…';
				try {
					const renderer = card.dataset.designVersion === '2' ? window.wajhatRenderWeddingNoorV2 : window.wajhatRenderWeddingNoorV1;
					const canvas = await renderer(fields);
					const fileName = 'wajhat-card-' + card.dataset.item;
					if ('pdf' === button.dataset.download) {
						const pdf = new window.jspdf.jsPDF({ unit: 'mm', format: [100, 140], compress: true });
						pdf.addImage(canvas.toDataURL('image/png'), 'PNG', 0, 0, 100, 140, undefined, 'FAST');
						saveFile(pdf.output('blob'), fileName + '.pdf');
					} else {
						saveFile(await canvasBlob(canvas), fileName + '.png');
					}
					status.textContent = 'الملف جاهز للتنزيل.';
				} catch {
					status.textContent = 'تعذّر تجهيز الملف. جرّب التنزيل مرة ثانية.';
				} finally {
					for (const action of buttons) action.disabled = false;
				}
			});
		}
	}
})();
