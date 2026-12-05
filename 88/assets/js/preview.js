(function () {
	'use strict';

	var PRESETS = {
		'obsidian-vinyl': {
			dark: true, borderless: false, glow: true, radius: '6px', radiusSm: '4px', blur: '12px',
			bg: '#0a0a0c', headerBg: 'rgba(10,10,12,0.84)', surfaceSolid: '#141418', surface: 'rgba(20,20,24,0.88)',
			accent: '#d91e2a', accentRgb: '217,30,42', accentHover: '#b91620', accentText: '#ff646e',
			heading: '#f5f3ee', text: '#c9c6be', muted: '#9b978f',
			border: 'rgba(245,243,238,0.11)', borderStrong: 'rgba(245,243,238,0.22)',
			inputBg: 'rgba(245,243,238,0.05)', hoverBg: 'rgba(245,243,238,0.055)',
			shadow: '0 18px 48px rgba(0,0,0,0.42)'
		},
		'gallery-white': {
			dark: false, borderless: false, glow: false, radius: '6px', radiusSm: '4px', blur: '0px',
			bg: '#f6f5f1', headerBg: 'rgba(246,245,241,0.9)', surfaceSolid: '#ffffff', surface: 'rgba(255,255,255,1)',
			accent: '#c81924', accentRgb: '200,25,36', accentHover: '#a5131c', accentText: '#c81924',
			heading: '#101014', text: '#32323a', muted: '#5a5a66',
			border: 'rgba(16,16,20,0.11)', borderStrong: 'rgba(16,16,20,0.24)',
			inputBg: 'rgba(16,16,20,0.04)', hoverBg: 'rgba(16,16,20,0.035)',
			shadow: '0 14px 36px rgba(16,16,20,0.07)'
		},
		'liquid-glass': {
			dark: true, borderless: true, glow: true, radius: '8px', radiusSm: '6px', blur: '18px',
			bg: '#0c0d12', headerBg: 'rgba(12,13,18,0.78)', surfaceSolid: '#1b1c24', surface: 'rgba(27,28,36,0.24)',
			accent: '#d91e2a', accentRgb: '217,30,42', accentHover: '#b91620', accentText: '#ff646e',
			heading: '#f8f7f4', text: '#d1cec6', muted: '#a09c94',
			border: 'rgba(245,243,238,0.1)', borderStrong: 'rgba(245,243,238,0.22)',
			inputBg: 'rgba(245,243,238,0.06)', hoverBg: 'rgba(245,243,238,0.07)',
			shadow: '0 18px 48px rgba(0,0,0,0.45)'
		},
		'monochrome-press': {
			dark: true, borderless: false, glow: false, radius: '0px', radiusSm: '0px', blur: '0px',
			bg: '#0b0b0d', headerBg: 'rgba(11,11,13,0.92)', surfaceSolid: '#131317', surface: 'rgba(19,19,23,1)',
			accent: '#d91e2a', accentRgb: '217,30,42', accentHover: '#b91620', accentText: '#ff646e',
			heading: '#f5f3ee', text: '#c7c5be', muted: '#99968e',
			border: 'rgba(245,243,238,0.14)', borderStrong: 'rgba(245,243,238,0.28)',
			inputBg: 'rgba(245,243,238,0.05)', hoverBg: 'rgba(245,243,238,0.055)',
			shadow: 'none'
		}
	};

	document.querySelectorAll('.mdj-dock-btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var p = PRESETS[btn.getAttribute('data-preset')];
			if (!p) return;
			document.querySelectorAll('.mdj-dock-btn').forEach(function (b) {
				b.classList.toggle('is-active', b === btn);
			});
			var r = document.documentElement.style;
			r.setProperty('--mdj-bg', p.bg);
			r.setProperty('--mdj-header-bg', p.headerBg);
			r.setProperty('--mdj-surface-solid', p.surfaceSolid);
			r.setProperty('--mdj-surface', p.surface);
			r.setProperty('--mdj-accent', p.accent);
			r.setProperty('--mdj-accent-rgb', p.accentRgb);
			r.setProperty('--mdj-accent-hover', p.accentHover);
			r.setProperty('--mdj-accent-text', p.accentText);
			r.setProperty('--mdj-heading', p.heading);
			r.setProperty('--mdj-text', p.text);
			r.setProperty('--mdj-muted', p.muted);
			r.setProperty('--mdj-border', p.border);
			r.setProperty('--mdj-border-strong', p.borderStrong);
			r.setProperty('--mdj-input-bg', p.inputBg);
			r.setProperty('--mdj-hover-bg', p.hoverBg);
			r.setProperty('--mdj-shadow', p.shadow);
			r.setProperty('--mdj-blur', p.blur);
			r.setProperty('--mdj-radius', p.radius);
			r.setProperty('--mdj-radius-sm', p.radiusSm);
			document.body.classList.toggle('mdj-scheme-dark', p.dark);
			document.body.classList.toggle('mdj-scheme-light', !p.dark);
			document.body.classList.toggle('mdj-borderless', p.borderless);
			document.body.classList.toggle('mdj-ambient-glow', p.glow);
		});
	});
})();
