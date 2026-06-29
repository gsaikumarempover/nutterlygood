(function () {
	'use strict';

	if (!document.body.classList.contains('home')) {
		return;
	}

	var sections = [
		'.elementor-element-47bd4b6',
		'.elementor-element-064fe67',
		'.elementor-element-76f78af',
		'.elementor-element-0f361fa',
		'.elementor-element-93632c8',
		'.elementor-element-ca3823c'
	];

	function markRevealTargets() {
		sections.forEach(function (sel) {
			document.querySelectorAll(sel).forEach(function (el) {
				el.classList.add('ng-farmley-home-reveal');
			});
		});
	}

	function initReveal() {
		if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			document.querySelectorAll('.ng-farmley-home-reveal').forEach(function (el) {
				el.classList.add('is-visible');
			});
			return;
		}

		if (!('IntersectionObserver' in window)) {
			document.querySelectorAll('.ng-farmley-home-reveal').forEach(function (el) {
				el.classList.add('is-visible');
			});
			return;
		}

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						observer.unobserve(entry.target);
					}
				});
			},
			{ rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
		);

		document.querySelectorAll('.ng-farmley-home-reveal').forEach(function (el) {
			observer.observe(el);
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			markRevealTargets();
			initReveal();
		});
	} else {
		markRevealTargets();
		initReveal();
	}
})();
