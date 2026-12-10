(() => {
	const stateKey = (design) => 'wajhat-card:' + design + '-2';
	const legacyKey = (design) => 'wajhat-card:' + design + '-1';
	window.wajhatStudioDraft = {
		load(design) {
			try {
				const value = localStorage.getItem(stateKey(design)) ?? localStorage.getItem(legacyKey(design));
				const parsed = value ? JSON.parse(value) : null;
				return parsed && typeof parsed === 'object' && !Array.isArray(parsed) ? parsed : {};
			} catch {
				return {};
			}
		},
		save(design, draft) {
			try {
				localStorage.setItem(stateKey(design), JSON.stringify(draft));
				localStorage.removeItem(legacyKey(design));
				return true;
			} catch {
				return false;
			}
		},
		clear(design) {
			try {
				localStorage.removeItem(stateKey(design));
				localStorage.removeItem(legacyKey(design));
				return true;
			} catch {
				return false;
			}
		}
	};
})();
