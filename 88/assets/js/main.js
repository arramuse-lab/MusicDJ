/**
 * MusicDJ EPK — Zero-jQuery Deferred Front-End Interaction & Accessibility Controller.
 *
 * Guarantees:
 * 1. Mutual exclusivity between mobile navigation drawer and header search popover.
 * 2. Programmatic focus entry on open.
 * 3. Escape key dismissal with focus return to trigger button.
 * 4. Mobile nav Tab / Shift+Tab focus trap while open.
 * 5. Click-outside dismissal without stealing focus from clicked target.
 * 6. Progressive-enhancement discography filter and 1-click booking email copy.
 */
(function () {
	'use strict';

	var menuToggle = document.getElementById('mdj-menu-toggle');
	var primaryNav = document.getElementById('mdj-primary-nav');
	var searchToggle = document.getElementById('mdj-search-toggle');
	var searchPopover = document.getElementById('mdj-search-popover');

	function getFocusable(container) {
		if (!container) {
			return [];
		}
		var list = container.querySelectorAll(
			'a[href], button:not([disabled]), input:not([disabled]), textarea:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'
		);
		return Array.prototype.slice.call(list).filter(function (el) {
			return el.offsetParent !== null;
		});
	}

	function closeSearch(restoreFocus) {
		if (!searchToggle || !searchPopover || searchPopover.hidden) {
			return;
		}
		searchPopover.hidden = true;
		searchToggle.setAttribute('aria-expanded', 'false');
		if (restoreFocus) {
			searchToggle.focus();
		}
	}

	function closeMenu(restoreFocus) {
		if (!menuToggle || !primaryNav || !primaryNav.classList.contains('is-open')) {
			return;
		}
		primaryNav.classList.remove('is-open');
		menuToggle.setAttribute('aria-expanded', 'false');
		if (restoreFocus) {
			menuToggle.focus();
		}
	}

	if (searchToggle && searchPopover) {
		searchToggle.addEventListener('click', function () {
			var willOpen = searchPopover.hidden;
			if (willOpen) {
				closeMenu(false);
				searchPopover.hidden = false;
				searchToggle.setAttribute('aria-expanded', 'true');
				var input = searchPopover.querySelector('input[type="search"]');
				if (input) {
					input.focus();
				}
			} else {
				closeSearch(false);
			}
		});
	}

	if (menuToggle && primaryNav) {
		menuToggle.addEventListener('click', function () {
			var willOpen = !primaryNav.classList.contains('is-open');
			if (willOpen) {
				closeSearch(false);
				primaryNav.classList.add('is-open');
				menuToggle.setAttribute('aria-expanded', 'true');
				var links = getFocusable(primaryNav);
				if (links.length) {
					links[0].focus();
				}
			} else {
				closeMenu(false);
			}
		});

		// Close mobile drawer smoothly when choosing an in-page anchor link.
		primaryNav.addEventListener('click', function (event) {
			var target = event.target.closest('a[href]');
			if (target && primaryNav.classList.contains('is-open')) {
				var href = target.getAttribute('href') || '';
				if (href.indexOf('#') !== -1) {
					closeMenu(false);
				}
			}
		});
	}

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			if (searchPopover && !searchPopover.hidden) {
				closeSearch(true);
			} else if (primaryNav && primaryNav.classList.contains('is-open')) {
				closeMenu(true);
			}
			return;
		}

		if (event.key === 'Tab' && primaryNav && primaryNav.classList.contains('is-open') && menuToggle) {
			var items = getFocusable(primaryNav);
			if (!items.length) {
				return;
			}
			var first = items[0];
			var last = items[items.length - 1];

			if (!event.shiftKey && document.activeElement === last) {
				event.preventDefault();
				menuToggle.focus();
			} else if (event.shiftKey && document.activeElement === first) {
				event.preventDefault();
				menuToggle.focus();
			} else if (!event.shiftKey && document.activeElement === menuToggle) {
				event.preventDefault();
				first.focus();
			} else if (event.shiftKey && document.activeElement === menuToggle) {
				event.preventDefault();
				last.focus();
			}
		}
	});

	document.addEventListener('click', function (event) {
		if (searchPopover && !searchPopover.hidden && searchToggle) {
			if (!searchPopover.contains(event.target) && !searchToggle.contains(event.target)) {
				closeSearch(false);
			}
		}
		if (primaryNav && primaryNav.classList.contains('is-open') && menuToggle) {
			if (!primaryNav.contains(event.target) && !menuToggle.contains(event.target)) {
				closeMenu(false);
			}
		}
	});

	// Discography filter tabs.
	var filterButtons = document.querySelectorAll('[data-mdj-filter]');
	var releaseRows = document.querySelectorAll('#mdj-release-ledger .mdj-release-row');

	if (filterButtons.length && releaseRows.length) {
		Array.prototype.forEach.call(filterButtons, function (btn) {
			btn.addEventListener('click', function () {
				var filter = btn.getAttribute('data-mdj-filter') || 'all';

				Array.prototype.forEach.call(filterButtons, function (other) {
					var active = other === btn;
					other.classList.toggle('is-active', active);
					other.setAttribute('aria-selected', active ? 'true' : 'false');
				});

				var visibleIndex = 0;
				Array.prototype.forEach.call(releaseRows, function (row) {
					var cat = row.getAttribute('data-mdj-category') || 'single';
					var show = filter === 'all' || cat === filter;
					row.hidden = !show;
					if (show) {
						visibleIndex += 1;
						var numEl = row.querySelector('.mdj-release-num');
						if (numEl) {
							numEl.textContent = (visibleIndex < 10 ? '0' : '') + String(visibleIndex);
						}
					}
				});
			});
		});
	}

	// One-click booking email copy.
	var copyButtons = document.querySelectorAll('[data-mdj-copy]');
	var l10n = window.musicdjEpkL10n || {
		copied: 'Email copied to clipboard',
		copyFailed: 'Copy failed',
		copyLabel: 'Copy',
		copiedBtn: 'Copied'
	};

	Array.prototype.forEach.call(copyButtons, function (btn) {
		btn.addEventListener('click', function () {
			var text = btn.getAttribute('data-mdj-copy') || '';
			var labelEl = btn.querySelector('.mdj-copy-label');
			var row = btn.closest('.mdj-contact-row');
			var statusEl = row ? row.querySelector('.mdj-copy-status') : null;

			function markDone(ok) {
				if (ok) {
					btn.classList.add('is-copied');
					if (labelEl) {
						labelEl.textContent = l10n.copiedBtn;
					}
					if (statusEl) {
						statusEl.textContent = l10n.copied;
					}
					window.setTimeout(function () {
						btn.classList.remove('is-copied');
						if (labelEl) {
							labelEl.textContent = l10n.copyLabel;
						}
					}, 2200);
				} else if (statusEl) {
					statusEl.textContent = l10n.copyFailed;
				}
			}

			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(text).then(
					function () {
						markDone(true);
					},
					function () {
						markDone(false);
					}
				);
			} else {
				try {
					var ta = document.createElement('textarea');
					ta.value = text;
					ta.setAttribute('readonly', '');
					ta.style.position = 'fixed';
					ta.style.opacity = '0';
					document.body.appendChild(ta);
					ta.select();
					var ok = document.execCommand('copy');
					document.body.removeChild(ta);
					markDone(ok);
				} catch (err) {
					markDone(false);
				}
			}
		});
	});
})();
