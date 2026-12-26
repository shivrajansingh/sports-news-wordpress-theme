(function ($) {
	'use strict';

	$(function () {
		var $carousel = $('.owl-carousel-category');

		if (!$carousel.length || typeof $.fn.owlCarousel !== 'function') {
			return;
		}

		$carousel.owlCarousel({
			loop: true,
			margin: 10,
			responsiveClass: true,
			dots: false,
			nav: false,
			autoplay: true,
			items: 2,
			autoplayTimeout: 2000,
			autoplayHoverPause: true,
			responsive: {
				0: {
					items: 1,
					nav: false
				},
				600: {
					items: 2,
					nav: false
				},
				1000: {
					items: 2,
					nav: false,
					loop: false,
					margin: 20
				}
			}
		});
	});
})(jQuery);
