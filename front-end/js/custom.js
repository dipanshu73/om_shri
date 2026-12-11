$(document).ready(function(){

	// Hero slider
	$(".home-slider").owlCarousel({
		loop: true,
		nav: false,
		dots: true,
		autoplay: true,
		autoplayTimeout: 5000,
		navText: ['', ''],
		items: 1,
	});

	// Testimonials slider
	$(".testimonials-slider").owlCarousel({
		loop: true,
		nav: true,
		dots: true,
		margin: 16,
		autoplay: true,
		autoplayTimeout: 5000,
		navText: ['<i class="bi bi-chevron-left"></i>', '<i class="bi bi-chevron-right"></i>'],
		items: 3,
		responsive: {
			0: { items: 1 },
			768: { items: 2 },
			1200: { items: 3 }
		}
	});

	// Sticky header on scroll
	$(window).on("scroll", function () {
		if ($(window).scrollTop() > 60) {
			$("header.site-header").addClass("is-sticky");
			$(".back-to-top").addClass("show");
		} else {
			$("header.site-header").removeClass("is-sticky");
			$(".back-to-top").removeClass("show");
		}
	});

	// Enquiry form -> send details to WhatsApp (no backend on this site yet)
	$("#enquiryForm").on("submit", function (e) {
		e.preventDefault();
		var form = $(this);
		var name    = form.find("[name='name']").val()    || "-";
		var mobile  = form.find("[name='mobile']").val()  || "-";
		var email   = form.find("[name='email']").val()   || "-";
		var city    = form.find("[name='city']").val()    || "-";
		var pickUp  = form.find("[name='pick_up']").val() || "-";
		var drop    = form.find("[name='drop']").val()    || "-";
		var message = form.find("[name='message']").val() || "-";

		var text = "New Enquiry - Om Shree Travels%0A" +
			"Name: " + encodeURIComponent(name) + "%0A" +
			"Mobile: " + encodeURIComponent(mobile) + "%0A" +
			"Email: " + encodeURIComponent(email) + "%0A" +
			"City: " + encodeURIComponent(city) + "%0A" +
			"Pick Up: " + encodeURIComponent(pickUp) + "%0A" +
			"Drop: " + encodeURIComponent(drop) + "%0A" +
			"Message: " + encodeURIComponent(message);

		window.open("https://wa.me/917409583946?text=" + text, "_blank");
		form.trigger("reset");
	});
});

// Mobile menu toggle
$(document).on("click", ".toggle-menu", function () {
	$(this).toggleClass("open-menu");
	$("header ul.menu").slideToggle();
});

// Close mobile menu when a link is clicked
$(document).on("click", "header ul.menu a", function () {
	if ($(window).width() <= 768) {
		$("header ul.menu").slideUp();
		$(".toggle-menu").removeClass("open-menu");
	}
});
