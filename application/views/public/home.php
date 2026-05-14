
<div class="cinematic-hero">
	<img src="<?= base_url('assets/public/'); ?>assets/images/makam.jpg" alt="Kotagede Heritage View" class="hero-bg">
	<div class="hero-overlay"></div>
	<div class="hero-content container text-center">
		<span class="hero-subtitle" data-aos="fade-down" data-aos-duration="1000">KOTAGEDE, YOGYAKARTA</span>
		<h1 class="hero-title" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="200">Discover the Soul of<br>Royal Mataram</h1>
		<p class="hero-description" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="400">Step back in time to the 16th century. Explore the living museum of Java's golden era through our authentic walking tours.</p>
		<div class="hero-actions" data-aos="zoom-in" data-aos-duration="1500" data-aos-delay="600">
			<a href="#heritage-about" class="btn-royal-primary">Begin the Journey</a>
		</div>
	</div>
</div>

<!-- ════════ HERITAGE ABOUT ════════ -->
<section id="heritage-about" class="heritage-about">
	<div class="container">
		<div class="row align-items-center gy-5">
			<div class="col-lg-6 order-2 order-lg-1" data-aos="fade-right" data-aos-duration="1200">
				<span class="about-badge">Heritage Story</span>
				<h2 class="about-title">A Living Museum of Javanese Civilization</h2>
				<p class="about-text">
					Kotagede is an ancient neighbourhood that once served as the capital of the Mataram Islam Kingdom in the 16th century. Built upon the concept of <em>Catur Gatra Tunggal</em> — integrating Mosque, Traditional Market, Palace, and the Royal Square.
				</p>
				<p class="about-text">
					From the royal era through colonialism to modern times, unique forms of architecture, culinary traditions, social life, and local wisdom have evolved into a living culture and heritage. Let us guide you through this extraordinary experience.
				</p>
				<div class="about-links">
					<a href="<?= base_url('assets/brosur/Katalog Lawangpethuk.pdf')?>" download class="btn-heritage btn-heritage-primary">
						<i class="fas fa-file-download"></i> Download Brochure
					</a>
					<a href="<?= site_url('tour') ?>" class="btn-heritage btn-heritage-outline">
						Explore Journeys →
					</a>
				</div>
				<div class="social-links-about" data-aos="fade-up" data-aos-delay="300">
					<a href="https://www.instagram.com/lawangpethuk/" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
					<a href="https://youtube.com/@lawangpethukkotagede5584?si=TVdiQlo3u_INXZqj" target="_blank" title="YouTube"><i class="fab fa-youtube"></i></a>
					<a href="https://www.airbnb.com/l/9tzVn26x" target="_blank" title="Airbnb"><i class="fa-brands fa-airbnb"></i></a>
				</div>
			</div>
			<div class="col-lg-6 order-1 order-lg-2" data-aos="zoom-in-left" data-aos-duration="1200" data-aos-delay="200">
				<div class="about-image-wrapper">
					<img src="<?= base_url('assets/public/'); ?>assets/images/kotagede.jpg" alt="Kotagede Heritage Architecture">
					<div class="about-image-accent"></div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ════════ HERITAGE STATS ════════ -->
<section class="heritage-stats">
	<div class="container">
		<div class="row">
			<div class="col-lg-4 col-md-4" data-aos="fade-up" data-aos-delay="100">
				<div class="stat-item">
					<span class="stat-icon"><i class="fa fa-compass"></i></span>
					<h2 class="stat-number timer count-title count-number" data-to="10" data-speed="1000"></h2>
					<p class="stat-label">Years of Experience</p>
				</div>
			</div>
			<div class="col-lg-4 col-md-4" data-aos="fade-up" data-aos-delay="200">
				<div class="stat-item">
					<span class="stat-icon"><i class="fa fa-users"></i></span>
					<h2 class="stat-number timer count-title count-number" data-to="1500" data-speed="1000"></h2>
					<p class="stat-label">Happy Travelers</p>
				</div>
			</div>
			<div class="col-lg-4 col-md-4" data-aos="fade-up" data-aos-delay="300">
				<div class="stat-item">
					<span class="stat-icon"><i class="fa fa-trophy"></i></span>
					<h2 class="stat-number timer count-title count-number" data-to="24" data-speed="1000"></h2>
					<p class="stat-label">Awards Won</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ════════ VIDEO SECTION ════════ -->
<div class="video section">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 offset-lg-3">
				<div class="section-heading text-center">
					<h6>| Video View</h6>
					<h2>Where History, Culture, and Silver Shine</h2>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="video-content">
	<div class="container">
		<div class="row">
			<div class="col-lg-10 offset-lg-1">
				<div class="video-frame" data-aos="zoom-in" data-aos-duration="1200">
					<img src="<?= base_url('assets/public/'); ?>assets/images/video.png" alt="Kotagede area">
					<a href="https://youtu.be/QCZ6wpa3nXs?si=qY-NavDS1VkzBo88" target="_blank"><i class="fa fa-play"></i></a>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- ════════ GALLERY ════════ -->
<div class="section best-deal" data-aos="fade-up" data-aos-delay="100">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<div class="section-heading text-center mb-4" data-aos="fade-down" data-aos-delay="200">
					<h6>Gallery</h6>
					<h2>Uncover the Beauty of Tradition & Culture</h2>
				</div>

				<section class="section gallery-masonry" data-aos="fade-up" data-aos-delay="300">
					<div class="masonry-grid">
						<?php $delay = 400; ?>
						<?php foreach ($galeri as $item): ?>
							<div class="masonry-item" data-aos="zoom-in" data-aos-delay="<?= $delay ?>">
								<img src="<?= $item->gambar ?>" alt="<?= $item->judul ?>" />
							</div>
							<?php $delay += 50; ?>
						<?php endforeach; ?>
					</div>
				</section>
			</div>
		</div>
	</div>
</div>

<!-- ════════ OUR JOURNEYS ════════ -->
<div class="properties section" data-aos="fade-up" data-aos-delay="100">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 offset-lg-3">
				<div class="section-heading text-center" data-aos="fade-down" data-aos-delay="200">
					<h6>| Our Journeys</h6>
					<h2>Curated Experiences Await You</h2>
				</div>
			</div>
		</div>

		<div class="row">
			<?php if (!empty($paket_terbaru)) : ?>
				<?php foreach ($paket_terbaru as $index => $paket) : ?>
					<div class="col-lg-4 col-md-6" data-aos="zoom-in-up" data-aos-delay="<?= 300 + ($index * 100) ?>">
						<a href="<?= site_url('tour/' . $paket->slug_paket) ?>" class="glass-card">
							<img src="<?= $paket->gambar_thumbnail ?>" alt="<?= $paket->nama_paket ?>" class="glass-card-img">
							<div class="glass-overlay">
								<h4 class="glass-title"><?= $paket->nama_paket ?></h4>
								<div class="glass-meta">
									<span><i class="fa fa-tag"></i> Rp. <?= number_format($paket->harga_per_orang, 0, ',', '.') ?> / pax</span>
								</div>
								<div class="glass-action">
									<span class="btn-glass">View Itinerary &nbsp; <i class="fa fa-arrow-right"></i></span>
								</div>
							</div>
						</a>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</div>

<!-- ════════ TESTIMONIALS ════════ -->
<div class="section best-deal" data-aos="fade-up" data-aos-delay="100">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<div class="section-heading text-center mb-4" data-aos="fade-down" data-aos-delay="200">
					<h6>Testimonials</h6>
					<h2>What Travelers Are Saying About Us</h2>
				</div>

				<div class="slider-container" data-aos="zoom-in-up" data-aos-delay="300">
					<div class="slider-track" id="sliderTrack">
						<?php $delay = 400; ?>
						<?php foreach ($testimoni as $item): ?>
							<div class="slide" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
								<img src="<?= $item->gambar ?>" alt="<?= $item->nama ?>" onclick="openLightbox(this.src)">
							</div>
							<?php $delay += 50; ?>
						<?php endforeach; ?>
					</div>
				</div>

				<!-- Lightbox -->
				<div id="lightbox" onclick="closeLightbox()" style="display:none;">
					<img id="lightbox-img" src="" alt="">
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	const track = document.getElementById('sliderTrack');
	const slides = document.querySelectorAll('.slide');
	const totalSlides = slides.length;
	let index = 0;
	let perView = window.innerWidth <= 768 ? 1 : 3;

	window.addEventListener("resize", () => {
		perView = window.innerWidth <= 768 ? 1 : 3;
	});

	function slideNext() {
		index++;
		if (index > totalSlides - perView) {
			index = 0;
		}
		const moveX = index * (100 / perView);
		track.style.transform = `translateX(-${moveX}%)`;
	}

	setInterval(slideNext, 4000);

	function openLightbox(src) {
		document.getElementById("lightbox-img").src = src;
		document.getElementById("lightbox").style.display = "flex";
	}

	function closeLightbox() {
		document.getElementById("lightbox").style.display = "none";
	}
</script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- ════════ LOCATION ════════ -->
<section id="our-location" class="heritage-location">
	<div class="container">
		<div class="section-heading text-center mb-5" data-aos="fade-down">
			<h6>| Our Location</h6>
			<h2>Visit Lawang Pethuk HQ</h2>
		</div>
		<div class="location-wrapper" data-aos="fade-up" data-aos-delay="200">
			<!-- MAP -->
			<div class="location-map">
				<iframe
				src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.742545399952!2d110.39552737413406!3d-7.819377977965995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a584a70d3be2f%3A0xb1bfb3ef17df6e2e!2sJl.%20Alun-Alun%2C%20Purbayan%2C%20Kec.%20Kotagede%2C%20Kota%20Yogyakarta%2C%20Daerah%20Istimewa%20Yogyakarta%2055173!5e0!3m2!1sen!2sid!4v1712911624484!5m2!1sen!2sid"
				width="100%" height="100%" allowfullscreen="" loading="lazy"
				referrerpolicy="no-referrer-when-downgrade">
				</iframe>
			</div>
			<!-- TEXT -->
			<div class="location-info">
				<h6>Heritage District</h6>
				<h2>Lawang Pethuk HQ</h2>
				<p>
					<i class="fa-solid fa-location-dot location-icon"></i>
					Jl. Alun-Alun RT.37/RW.09, Purbayan,<br>
					Kotagede, Yogyakarta 55173
				</p>
				<div>
					<a href="https://maps.app.goo.gl/ERM5M3ecUTre5iyq7" target="_blank" class="btn-location">
						<i class="fa fa-map-marker-alt"></i> &nbsp; Open in Google Maps
					</a>
				</div>
			</div>
		</div>
	</div>
</section>