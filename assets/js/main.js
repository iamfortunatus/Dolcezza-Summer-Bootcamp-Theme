/**
 * Dolcezza Africa Accelerator — front-end interactions
 * Mobile navigation toggle and the application-submitted success modal.
 * No frameworks required.
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		var toggle = document.querySelector('.nav-toggle');
		var nav = document.getElementById('primary-menu');

		if (toggle && nav) {
			toggle.addEventListener('click', function () {
				var isOpen = nav.classList.toggle('is-open');
				toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
			});

			// Close the mobile menu when a nav link is tapped.
			nav.addEventListener('click', function (event) {
				if (event.target.tagName === 'A' && nav.classList.contains('is-open')) {
					nav.classList.remove('is-open');
					toggle.setAttribute('aria-expanded', 'false');
				}
			});
		}

		// --- Application success modal -------------------------------------
		var modal = document.getElementById('matalent-success-modal');
		if (modal) {
			var closeModal = function () {
				modal.remove();
				// Strip ?application=success from the URL so a page refresh
				// or browser "back" doesn't pop the modal up again.
				if (window.history && window.history.replaceState) {
					var url = new URL(window.location.href);
					url.searchParams.delete('application');
					var cleanUrl = url.pathname + (url.search ? url.search : '') + '#apply-form';
					window.history.replaceState({}, document.title, cleanUrl);
				}
			};

			var closeBtn = modal.querySelector('.matalent-modal-close');
			if (closeBtn) {
				closeBtn.addEventListener('click', closeModal);
				closeBtn.focus();
			}

			// Click on the dark overlay (outside the modal card) also closes it.
			modal.addEventListener('click', function (event) {
				if (event.target === modal) {
					closeModal();
				}
			});

			// Escape key closes it.
			document.addEventListener('keydown', function (event) {
				if (event.key === 'Escape' && document.body.contains(modal)) {
					closeModal();
				}
			});
		}
	});
})();
