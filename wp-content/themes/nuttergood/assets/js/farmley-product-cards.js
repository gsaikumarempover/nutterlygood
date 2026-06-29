/**
 * Farmley-style product cards — tap to preview hover image on touch devices.
 */
(function ($) {
	'use strict';

	function isTouchLike() {
		return window.matchMedia('(hover: none), (pointer: coarse)').matches;
	}

	function initFarmleyCardMedia() {
		if (!isTouchLike()) {
			return;
		}

		$(document).on('click', '.ng-farmley-product-cards .product .qodef-e-media-image > a', function (e) {
			var $product = $(this).closest('.product');
			var $media = $product.find('.ng-farmley-card-media--has-hover').first();

			if (!$media.length) {
				return;
			}

			if (!$product.hasClass('ng-farmley-card-media--active')) {
				e.preventDefault();
				$product.addClass('ng-farmley-card-media--active');
				$('.ng-farmley-product-cards .product.ng-farmley-card-media--active')
					.not($product)
					.removeClass('ng-farmley-card-media--active');
			}
		});

		$(document).on('click', function (e) {
			if (!$(e.target).closest('.ng-farmley-product-cards .product').length) {
				$('.ng-farmley-product-cards .product').removeClass('ng-farmley-card-media--active');
			}
		});
	}

	function applyCarouselGap(swiper, gap) {
		if (!swiper || !swiper.params) {
			return;
		}

		swiper.params.spaceBetween = gap;
		swiper.params.slidesPerGroup = 1;

		if (swiper.params.breakpoints) {
			Object.keys(swiper.params.breakpoints).forEach(function (key) {
				swiper.params.breakpoints[key].spaceBetween = gap;
			});
		}

		swiper.update();

		if (typeof swiper.updateSlides === 'function') {
			swiper.updateSlides();
		}

		if (typeof swiper.updateSize === 'function') {
			swiper.updateSize();
		}
	}

	function applyGapToHolder($holder, gap) {
		if (!$holder || !$holder.length) {
			return;
		}

		var swiper = $holder[0].swiper;

		if (swiper) {
			applyCarouselGap(swiper, gap);
		}
	}

	function bindCarouselPauseOnHover($holder) {
		if (!$holder || !$holder.length) {
			return;
		}

		var swiper = $holder[0].swiper;

		if (!swiper || !swiper.autoplay) {
			return;
		}

		var $target = $holder.closest('.qodef-product-slider-holder');

		if (!$target.length) {
			$target = $holder;
		}

		if ($target.data('ngCarouselPauseBound')) {
			return;
		}

		$target.data('ngCarouselPauseBound', true);

		$target.on('mouseenter.ngCarouselPause', function () {
			if (swiper.autoplay && swiper.autoplay.running) {
				swiper.autoplay.stop();
				$target.data('ngCarouselPausedByHover', true);
			}
		});

		$target.on('mouseleave.ngCarouselPause', function () {
			if (!$target.data('ngCarouselPausedByHover')) {
				return;
			}

			$target.removeData('ngCarouselPausedByHover');

			if ($holder.hasClass('qodef--cart-adding')) {
				return;
			}

			if (swiper.autoplay && !swiper.autoplay.running) {
				swiper.autoplay.start();
			}
		});
	}

	function initCarouselPauseOnHover() {
		$('.ng-farmley-product-cards .qodef-woo-product-list.qodef-swiper-container').each(function () {
			bindCarouselPauseOnHover($(this));
		});
	}

	function tightenProductCarousels() {
		$('.ng-farmley-product-cards .qodef-woo-product-list.qodef-swiper-container').each(function () {
			var $holder = $(this);
			var isHomeFresh = $holder.closest('.elementor-element-a463981').length > 0;
			// Fresh carousel gaps come from CSS slide padding; avoid doubling with spaceBetween.
			var gap = isHomeFresh ? 0 : 20;

			applyGapToHolder($holder, gap);
		});
	}

	function tightenProductCarouselsWithRetry(attempts) {
		tightenProductCarousels();

		if (attempts > 0) {
			window.setTimeout(function () {
				tightenProductCarouselsWithRetry(attempts - 1);
			}, 350);
		}
	}

	$(document).ready(function () {
		initFarmleyCardMedia();
		tightenProductCarouselsWithRetry(6);
		initCarouselPauseOnHover();
	});

	$(window).on('load', function () {
		tightenProductCarouselsWithRetry(4);
		initCarouselPauseOnHover();
	});
	$(document).on('greenpath_trigger_get_new_posts', function () {
		tightenProductCarouselsWithRetry(4);
		initCarouselPauseOnHover();
	});

	// Apply gaps after GreenPath initializes Swiper (fixes missing carousel spacing).
	$(document).on('greenpath_trigger_swiper_is_initialized', function (e, $holder) {
		if (!$holder || !$holder.length) {
			return;
		}

		if (!$holder.closest('.ng-farmley-product-cards').length) {
			return;
		}

		if (!$holder.hasClass('qodef-woo-product-list')) {
			return;
		}

		var isHomeFresh = $holder.closest('.elementor-element-a463981').length > 0;
		applyGapToHolder($holder, isHomeFresh ? 0 : 20);
		bindCarouselPauseOnHover($holder);
	});
})(jQuery);