<?php
/**
 * Shared site header.
 * Each page must set the following variables BEFORE including this file:
 * $pageTitle, $pageDescription, $pageKeywords, $canonical, $activeMenu
 */
if (!isset($pageTitle))       { $pageTitle = "Om Shree Travels | Haridwar Taxi, Tempo Traveller & Chardham Yatra Packages"; }
if (!isset($pageDescription)) { $pageDescription = "Om Shree Travels, Haridwar - trusted taxi, car & tempo traveller rental and Chardham Yatra tour packages. Clean vehicles, experienced drivers, best price guaranteed."; }
if (!isset($pageKeywords))    { $pageKeywords = "Om Shree Travels, Haridwar taxi service, Chardham Yatra package, Char Dham taxi booking, tempo traveller Haridwar, car rental Haridwar, Kedarnath Badrinath taxi"; }
if (!isset($canonical))       { $canonical = "index.php"; }
if (!isset($activeMenu))      { $activeMenu = ""; }

$siteUrl = "https://omshreetravels.co.in/";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $pageTitle; ?></title>
<meta name="description" content="<?php echo $pageDescription; ?>">
<meta name="keywords" content="<?php echo $pageKeywords; ?>">
<meta name="author" content="Om Shree Travels">
<meta name="robots" content="index, follow">
<link rel="canonical" href="<?php echo $siteUrl . $canonical; ?>">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="Om Shree Travels">
<meta property="og:title" content="<?php echo $pageTitle; ?>">
<meta property="og:description" content="<?php echo $pageDescription; ?>">
<meta property="og:image" content="<?php echo $siteUrl; ?>front-end/images/banner/banner1.jpg">
<meta property="og:url" content="<?php echo $siteUrl . $canonical; ?>">
<meta name="twitter:card" content="summary_large_image">

<link rel="icon" type="image/png" href="front-end/images/logo.png">

<!-- Fonts & third-party styles -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="front-end/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="front-end/plugins/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
<link href="front-end/plugins/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
<link href="front-end/plugins/owlcarousel/assets/owl.theme.default.min.css" rel="stylesheet">
<link href="front-end/plugins/lightbox/css/lightbox.min.css" rel="stylesheet">
<link href="front-end/css/custom.css" rel="stylesheet">

<!-- Local business structured data -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "TravelAgency",
  "name": "Om Shree Travels",
  "image": "<?php echo $siteUrl; ?>front-end/images/logo.png",
  "url": "<?php echo $siteUrl; ?>",
  "telephone": "+91-7409583946",
  "priceRange": "₹₹",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Pahari Bazaar, Ghas Mandi Road, Khanna Building, Near Chauhan Bakery, Kankhal",
    "addressLocality": "Haridwar",
    "addressRegion": "Uttarakhand",
    "postalCode": "249408",
    "addressCountry": "IN"
  },
  "areaServed": ["Haridwar", "Rishikesh", "Uttarakhand", "Chardham"],
  "sameAs": []
}
</script>
</head>
<body>

<div class="top-bar">
	<div class="container">
		<div class="top-bar-inner">
			<div class="top-bar-info">
				<a href="tel:7409583946"><i class="bi bi-telephone-fill"></i> 7409583946</a>
				<a href="mailto:omshreetravels@gmail.com" class="d-none d-md-inline-flex"><i class="bi bi-envelope-fill"></i> omshreetravels@gmail.com</a>
				<span class="d-none d-md-inline-flex"><i class="bi bi-geo-alt-fill"></i> Kankhal, Haridwar (UK)</span>
			</div>
			<div class="top-bar-social">
				<a href="https://wa.me/917409583946" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><i class="bi bi-whatsapp"></i></a>
				<a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
				<a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
			</div>
		</div>
	</div>
</div>

<header class="site-header">
	<div class="container">
		<div class="site-header-inner">
			<a href="index.php" class="logo">
				<img src="front-end/images/logo.png" alt="Om Shree Travels Logo">
			</a>

			<nav class="main-nav">
				<ul class="menu">
					<li><a href="index.php" class="<?php echo $activeMenu=='home' ? 'active' : ''; ?>">Home</a></li>
					<li><a href="about.php" class="<?php echo $activeMenu=='about' ? 'active' : ''; ?>">About Us</a></li>
					<li><a href="services.php" class="<?php echo $activeMenu=='services' ? 'active' : ''; ?>">Services</a></li>
					<li><a href="tour-packages.php" class="<?php echo $activeMenu=='packages' ? 'active' : ''; ?>">Tour Packages</a></li>
					<li><a href="gallery.php" class="<?php echo $activeMenu=='gallery' ? 'active' : ''; ?>">Gallery</a></li>
					<li><a href="contact.php" class="<?php echo $activeMenu=='contact' ? 'active' : ''; ?>">Contact Us</a></li>
				</ul>
			</nav>

			<div class="header-cta">
				<a href="tel:7409583946" class="theme-btn small">
					<i class="bi bi-telephone-fill"></i> Call For Now
				</a>
			</div>

			<div class="toggle-menu-cont">
				<span class="toggle-menu">
					<i></i><i></i><i></i>
				</span>
			</div>
		</div>
	</div>
</header>
