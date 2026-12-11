<?php
$pageTitle       = "Contact Us | Om Shree Travels - Haridwar Taxi & Chardham Yatra Booking";
$pageDescription = "Get in touch with Om Shree Travels for taxi, tempo traveller and Chardham Yatra bookings in Haridwar. Call, WhatsApp or send us an enquiry.";
$pageKeywords    = "contact Om Shree Travels, Haridwar taxi booking number, Chardham Yatra enquiry";
$canonical       = "contact.php";
$activeMenu      = "contact";
include('header.php');
?>

<div class="main">

	<section class="page-banner" style="background-image:url('front-end/images/banner/banner4.jpg');">
		<div class="container">
			<h1>Contact Us</h1>
			<div class="breadcrumb"><a href="index.php">Home</a> <i class="bi bi-chevron-right"></i> Contact Us</div>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="row">
				<div class="col-md-4 mob-mb-20">
					<div class="map-box">
						<div class="icon"><i class="bi bi-geo-alt-fill"></i></div>
						<div class="info">
							<p>Pahari Bazaar, Ghas Mandi Road, Khanna Building, Near Chauhan Bakery, Kankhal, Haridwar (UK) - 249408</p>
						</div>
					</div>
				</div>
				<div class="col-md-4 mob-mb-20">
					<div class="map-box">
						<div class="icon"><i class="bi bi-telephone-inbound-fill"></i></div>
						<div class="info">
							<p><a href="tel:7409583946">7409583946</a></p>
							<p class="pt-2"><a href="tel:7217083946">7217083946</a></p>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="map-box">
						<div class="icon"><i class="bi bi-envelope-open-fill"></i></div>
						<div class="info">
							<p><a href="mailto:omshreetravels@gmail.com">omshreetravels@gmail.com</a></p>
							<p class="pt-2">Open Daily: 6:00 AM - 10:00 PM</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="section contact-form-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-7 mob-mb-20">
					<div class="section-title text-left">Send Us An <span>Enquiry</span></div>
					<p>Fill in your travel details and our team will call you back with the best price and itinerary.</p>
					<form id="enquiryForm" class="enquiry-form">
						<div class="row">
							<div class="col-md-6 form-group mb-3">
								<label>Name</label>
								<input class="form-control" type="text" name="name" placeholder="Enter Name" required>
							</div>
							<div class="col-md-6 form-group mb-3">
								<label>Mobile</label>
								<input class="form-control" type="tel" name="mobile" placeholder="Enter your Mobile" required>
							</div>
							<div class="col-md-6 form-group mb-3">
								<label>Email</label>
								<input class="form-control" type="email" name="email" placeholder="Enter your Email" required>
							</div>
							<div class="col-md-6 form-group mb-3">
								<label>City</label>
								<input class="form-control" type="text" name="city" placeholder="Your City" required>
							</div>
							<div class="col-md-6 form-group mb-3">
								<label>Pick Up</label>
								<input class="form-control" type="text" name="pick_up" placeholder="Pick up location" required>
							</div>
							<div class="col-md-6 form-group mb-3">
								<label>Drop</label>
								<input class="form-control" type="text" name="drop" placeholder="Drop location" required>
							</div>
							<div class="col-md-12 form-group mb-3">
								<label>Message</label>
								<textarea class="form-control" name="message" rows="4" placeholder="Tell us about your trip (dates, group size, package etc.)"></textarea>
							</div>
							<div class="col-md-12">
								<button type="submit" class="theme-btn wid blue">Submit Enquiry</button>
							</div>
						</div>
					</form>
				</div>
				<div class="col-lg-5">
					<div class="map-embed">
						<iframe
							src="https://www.google.com/maps?q=Kankhal,%20Haridwar,%20Uttarakhand&output=embed"
							width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
							referrerpolicy="no-referrer-when-downgrade" title="Om Shree Travels location map">
						</iframe>
					</div>
					<a href="https://wa.me/917409583946" target="_blank" rel="noopener" class="theme-btn whatsapp wid mt-3">
						<i class="bi bi-whatsapp"></i> Chat on WhatsApp
					</a>
				</div>
			</div>
		</div>
	</section>

</div>

<?php include('footer.php'); ?>
