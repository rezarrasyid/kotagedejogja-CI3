<!DOCTYPE html>
<html lang="en">

<head>

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="<?= $description ?? 'Explore Jogja with authentic Kotagede experiences and heritage tours.' ?>">
	<meta name="keywords" content="Lawang Pethuk, Kotagede, Jogja Tour, Silver Craft, Walking Tour, Culture, Heritage">
	<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

	<link rel="icon" type="image" href="<?= base_url('assets/public/'); ?>assets/images/logo.png">
	<title>Lawang Pethuk Kotagede Jogja — Heritage Tourism</title>

	<!-- Bootstrap core CSS -->
	<link href="<?= base_url('assets/public/'); ?>vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

	<!-- Additional CSS Files -->
	<link rel="stylesheet" href="<?= base_url('assets/public/'); ?>assets/css/fontawesome.css">
	<link rel="stylesheet" href="<?= base_url('assets/public/'); ?>assets/css/templatemo-villa-agency.css">
	<link rel="stylesheet" href="<?= base_url('assets/public/'); ?>assets/css/owl.css">
	<link rel="stylesheet" href="<?= base_url('assets/public/'); ?>assets/css/animate.css">
	<link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

	<style>
/* ============================================================
   KOTAGEDE JOGJA — Premium Heritage Theme
   ============================================================ */

:root {
  --primary-color: #D4422E; /* Vibrant Mataram Red-Orange */
  --secondary-color: #1a1a1a; /* Pure Charcoal */
  --accent-color: #D4AF37; /* Royal Gold */
  --bg-color: #FFFFFF; /* Clean White */
  --bg-surface: #fcfcfc; /* Off-white Surface */
  --bg-dark: #111111;
  --text-primary: #222222;
  --text-muted: #666666;
  --text-light: #ffffff;
  --text-heading: 'Playfair Display', serif;
  --text-body: 'Inter', sans-serif;
  --radius-sm: 8px;
  --radius-md: 12px;
  --radius-lg: 20px;
  --radius-pill: 50px;
  --shadow-sm: 0 2px 10px rgba(0,0,0,0.05);
  --shadow-md: 0 10px 30px rgba(0,0,0,0.08);
  --shadow-lg: 0 20px 50px rgba(0,0,0,0.12);
  --transition: all 0.4s cubic-bezier(.4,0,.2,1);
}

body {
  font-family: var(--text-body) !important;
  background-color: var(--bg-color) !important;
  color: var(--text-primary);
  overflow-x: hidden;
}

h1, h2, h3, h4, h5, h6, .card-title, .page-heading h3 {
  font-family: var(--text-heading) !important;
  color: var(--secondary-color);
  font-weight: 700 !important;
}

/* ─── Navbar ─── */
.header-area .main-nav .nav li a {
  font-family: var(--text-body) !important;
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 1px;
}
.header-area .main-nav .nav li a.active,
.header-area .main-nav .nav li a:hover {
  color: var(--primary-color) !important;
}

/* ─── Cinematic Hero ─── */
.cinematic-hero {
  position: relative;
  height: 95vh;
  min-height: 700px;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  background: #000;
}
.hero-bg {
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  object-fit: cover;
  z-index: 1;
  opacity: 0.65;
}
.hero-overlay {
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: linear-gradient(to bottom, 
    rgba(0,0,0,0.2) 0%, 
    rgba(0,0,0,0.4) 50%, 
    rgba(0,0,0,0.8) 100%);
  z-index: 2;
}
.hero-content {
  position: relative;
  z-index: 3;
  color: white;
  max-width: 900px;
}
.hero-subtitle {
  font-family: var(--text-body);
  font-size: 0.9rem;
  letter-spacing: 6px;
  text-transform: uppercase;
  color: var(--accent-color);
  margin-bottom: 25px;
  display: block;
  font-weight: 600;
}
.hero-title {
  font-size: clamp(3rem, 10vw, 5.5rem) !important;
  font-weight: 800;
  line-height: 1.1;
  margin-bottom: 35px;
  color: white !important;
  text-shadow: 0 10px 30px rgba(0,0,0,0.3);
}
.hero-description {
  font-size: 1.25rem;
  margin: 0 auto 50px;
  opacity: 0.9;
  line-height: 1.8;
  color: rgba(255,255,255,0.9);
}
.btn-royal-primary {
  display: inline-block;
  padding: 18px 50px;
  background-color: var(--primary-color);
  color: white !important;
  font-family: var(--text-body);
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 2px;
  border-radius: var(--radius-pill);
  text-decoration: none;
  transition: var(--transition);
  border: none;
}
.btn-royal-primary:hover {
  background-color: white;
  color: var(--secondary-color) !important;
  transform: translateY(-5px);
  box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}
@media (max-width: 768px) {
  .hero-title { font-size: 2.8rem; }
  .hero-description { font-size: 1rem; }
}

/* ─── Heritage About ─── */
.heritage-about {
  padding: 120px 0;
  background: var(--bg-color);
  position: relative;
}
.about-badge {
  display: inline-block;
  font-family: var(--text-body);
  font-size: 0.85rem;
  letter-spacing: 4px;
  text-transform: uppercase;
  color: var(--primary-color);
  font-weight: 700;
  margin-bottom: 20px;
  position: relative;
  padding-left: 50px;
}
.about-badge::before {
  content: '';
  position: absolute;
  left: 0;
  top: 50%;
  transform: translateY(-50%);
  width: 40px;
  height: 2px;
  background: var(--primary-color);
}
.about-title {
  font-family: var(--text-heading) !important;
  font-size: 3.2rem;
  color: var(--secondary-color) !important;
  line-height: 1.2;
  margin-bottom: 30px;
  font-weight: 800 !important;
}
.about-text {
  font-size: 1.1rem;
  line-height: 1.9;
  color: var(--text-muted);
  margin-bottom: 20px;
}
.about-image-wrapper {
  position: relative;
  border-radius: var(--radius-lg);
  overflow: visible;
}
.about-image-wrapper img {
  width: 100%;
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-lg);
  transition: var(--transition);
  position: relative;
  z-index: 2;
}
.about-image-accent {
  position: absolute;
  top: -20px;
  right: -20px;
  width: 100%;
  height: 100%;
  border: 3px solid var(--accent-color);
  border-radius: var(--radius-lg);
  z-index: 1;
  opacity: 0.4;
}
.about-links {
  display: flex;
  gap: 15px;
  flex-wrap: wrap;
  margin-top: 35px;
}
.btn-heritage {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 15px 35px;
  border-radius: var(--radius-pill);
  font-family: var(--text-body);
  font-weight: 700;
  font-size: 0.95rem;
  text-decoration: none;
  transition: var(--transition);
}
.btn-heritage-primary {
  background: var(--primary-color);
  color: white !important;
}
.btn-heritage-primary:hover {
  background: var(--secondary-color);
  transform: translateY(-3px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}
.btn-heritage-outline {
  background: transparent;
  color: var(--secondary-color) !important;
  border: 2px solid var(--secondary-color);
}
.btn-heritage-outline:hover {
  background: var(--secondary-color);
  color: white !important;
  transform: translateY(-3px);
}
.social-links-about {
  display: flex;
  gap: 10px;
  margin-top: 20px;
}
.social-links-about a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 42px;
  height: 42px;
  border-radius: 50%;
  background: var(--secondary-color);
  color: white !important;
  font-size: 1rem;
  text-decoration: none;
  transition: var(--transition);
}
.social-links-about a:hover {
  background: var(--primary-color);
  transform: translateY(-3px);
}
@media (max-width: 768px) {
  .about-title { font-size: 2rem; }
  .heritage-about { padding: 60px 0; }
}

/* ─── Heritage Stats ─── */
.heritage-stats {
  padding: 100px 0;
  background: var(--secondary-color);
  position: relative;
  overflow: hidden;
}
.heritage-stats::before {
  content: '';
  position: absolute;
  bottom: -50px; left: -50px;
  width: 250px; height: 250px;
  background: radial-gradient(circle, rgba(212,175,55,0.1) 0%, transparent 70%);
}
.stat-item {
  text-align: center;
  padding: 20px;
}
.stat-icon {
  font-size: 2.2rem;
  color: var(--accent-color);
  margin-bottom: 20px;
  display: block;
}
.stat-number {
  font-family: var(--text-heading) !important;
  font-size: 4.2rem;
  font-weight: 800;
  color: white !important;
  line-height: 1;
  margin-bottom: 12px;
}
.stat-label {
  font-family: var(--text-body);
  font-size: 0.95rem;
  color: rgba(255,255,255,0.7);
  text-transform: uppercase;
  letter-spacing: 3px;
  font-weight: 600;
}

/* ─── Section Headings ─── */
.section-heading h6 {
  color: var(--accent-color) !important;
  font-family: var(--text-body) !important;
  font-weight: 600;
  letter-spacing: 2px;
  font-size: 0.85rem;
}
.section-heading h2 {
  font-family: var(--text-heading) !important;
  color: var(--secondary-color) !important;
}

/* ─── Masonry Gallery Fix ─── */
.masonry-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}
.masonry-item {
  border-radius: var(--radius-md);
  overflow: hidden;
  box-shadow: var(--shadow-md);
  transition: var(--transition);
}
.masonry-item:hover {
  transform: scale(1.03);
  box-shadow: var(--shadow-lg);
}
.masonry-item img {
  width: 100% !important;
  height: 100% !important;
  object-fit: cover !important;
  display: block;
}
@media (max-width: 992px) {
  .masonry-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 576px) {
  .masonry-grid { grid-template-columns: 1fr; }
}

/* ─── Glassmorphism Tour Cards ─── */
.glass-card {
  position: relative;
  border-radius: 16px;
  overflow: hidden;
  height: 400px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  transition: transform 0.4s ease;
  cursor: pointer;
  display: block;
}
.glass-card:hover {
  transform: translateY(-10px);
}
.glass-card-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.6s ease;
}
.glass-card:hover .glass-card-img {
  transform: scale(1.08);
}
.glass-overlay {
  position: absolute;
  bottom: 0; left: 0; width: 100%;
  padding: 25px;
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border-top: 1px solid rgba(255,255,255,0.3);
  color: white;
  transition: all 0.4s ease;
}
.glass-title {
  font-family: var(--text-heading) !important;
  font-size: 1.5rem;
  margin-bottom: 8px;
  color: white !important;
  text-shadow: 0 2px 4px rgba(0,0,0,0.5);
}
.glass-meta {
  font-size: 0.9rem;
  opacity: 0.9;
  display: flex;
  justify-content: space-between;
  align-items: center;
  text-shadow: 0 1px 3px rgba(0,0,0,0.5);
}
.glass-action {
  margin-top: 15px;
  max-height: 0;
  opacity: 0;
  overflow: hidden;
  transition: all 0.4s ease;
}
.glass-card:hover .glass-action {
  max-height: 50px;
  opacity: 1;
  margin-top: 20px;
}
.btn-glass {
  display: block;
  text-align: center;
  background: white;
  color: var(--primary-color);
  padding: 10px;
  border-radius: 30px;
  font-weight: 600;
  text-decoration: none;
  font-size: 0.9rem;
  transition: 0.3s;
}
.btn-glass:hover {
  background: var(--primary-color);
  color: white;
}

/* ─── Testimonials Slider ─── */
.slider-container {
  overflow: hidden;
  width: 100%;
  margin: auto;
  border-radius: 12px;
}
.slider-track {
  display: flex;
  transition: transform 0.8s ease-in-out;
}
.slide {
  min-width: calc(100% / 3);
  padding: 10px;
  box-sizing: border-box;
}
.slide img {
  width: 100%;
  height: auto;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  cursor: pointer;
}
@media (max-width: 768px) {
  .slide { min-width: 100%; }
}
#lightbox {
  display: none;
  position: fixed;
  z-index: 999;
  top: 0; left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.8);
  justify-content: center;
  align-items: center;
}
#lightbox img {
  max-width: 90%;
  max-height: 90%;
  border-radius: 10px;
}

/* ─── Location Section ─── */
.heritage-location {
  padding: 80px 0;
  background: var(--bg-color);
}
.location-wrapper {
  display: flex;
  flex-wrap: wrap;
  background: white;
  border-radius: 24px;
  overflow: hidden;
  box-shadow: var(--shadow-lg);
}
.location-map {
  flex: 1 1 60%;
  min-height: 400px;
  position: relative;
}
.location-map iframe {
  border: 0;
  width: 100%;
  height: 100%;
}
.location-info {
  flex: 1 1 40%;
  padding: 45px;
  background: white;
  display: flex;
  flex-direction: column;
  justify-content: center;
}
.location-info h6 {
  color: var(--accent-color) !important;
  font-size: 0.85rem;
  font-family: var(--text-body) !important;
  letter-spacing: 3px;
  text-transform: uppercase;
  font-weight: 600;
  margin-bottom: 12px;
}
.location-info h2 {
  font-size: 2.2rem;
  font-weight: 800;
  color: var(--secondary-color) !important;
  margin-bottom: 20px;
}
.location-info p {
  font-size: 1rem;
  color: #555;
  line-height: 1.7;
  margin-bottom: 24px;
}
.btn-location {
  display: inline-block;
  padding: 12px 30px;
  background-color: var(--primary-color);
  color: white !important;
  font-weight: 600;
  border-radius: var(--radius-pill);
  text-decoration: none;
  transition: var(--transition);
  font-size: 0.9rem;
}
.btn-location:hover {
  background-color: var(--secondary-color);
  color: white !important;
  transform: translateY(-2px);
}
@media (max-width: 768px) {
  .location-wrapper { flex-direction: column; }
  .location-map { min-height: 300px; }
  .location-info { padding: 30px; }
}

/* ─── WhatsApp Fix ─── */
.wa-container {
  position: fixed;
  bottom: 30px;
  right: 30px;
  z-index: 99999 !important;
}
.wa-wrapper {
  background: #25D366;
  padding: 15px 30px;
  border-radius: var(--radius-pill);
  box-shadow: 0 10px 25px rgba(37, 211, 102, 0.4);
  color: #fff;
  font-weight: 700;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 12px;
  transition: var(--transition);
}
.wa-wrapper:hover {
  transform: scale(1.05) translateY(-5px);
}
.wa-dropdown {
  position: absolute;
  bottom: 80px;
  right: 0;
  background: #fff;
  border-radius: var(--radius-md);
  box-shadow: var(--shadow-lg);
  padding: 15px;
  width: 220px;
  display: none;
  flex-direction: column;
  gap: 10px;
}
.wa-container.active .wa-dropdown {
  display: flex;
}
.wa-option {
  padding: 12px;
  background: #f5f5f5;
  border-radius: var(--radius-sm);
  color: var(--secondary-color);
  font-weight: 600;
  text-decoration: none;
  transition: 0.3s;
}
.wa-option:hover {
  background: #25D366;
  color: #fff;
}

/* ─── Items / Properties (tour) ─── */
.item img {
  width: 100%;
  aspect-ratio: 16/9;
  object-fit: cover;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

/* ─── Article Cards ─── */
.gallery-item img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  border-radius: 10px;
  transition: transform .3s ease;
}
.gallery-item img:hover {
  transform: scale(1.05);
}
.articles {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 25px;
}
.card {
  background-color: white;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  transition: 0.3s;
  opacity: 0;
  transform: translateY(40px);
  transition: opacity 0.6s ease-out, transform 0.6s ease-out;
  will-change: opacity, transform;
}
.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 16px rgba(0,0,0,0.15);
}
.card.visible {
  opacity: 1;
  transform: translateY(0);
}
.card.visible:nth-child(1) { transition-delay: 0s; }
.card.visible:nth-child(2) { transition-delay: 0.1s; }
.card.visible:nth-child(3) { transition-delay: 0.2s; }
.card.visible:nth-child(4) { transition-delay: 0.3s; }
.card.visible:nth-child(5) { transition-delay: 0.4s; }
.card.visible:nth-child(6) { transition-delay: 0.5s; }
.card.visible:nth-child(7) { transition-delay: 0.6s; }
.card.visible:nth-child(8) { transition-delay: 0.7s; }
.card.visible:nth-child(9) { transition-delay: 0.8s; }

.card img.card-img-top {
  width: 100%;
  height: 180px;
  object-fit: cover;
}
.card-content {
  padding: 20px;
}
.card-title {
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 10px;
  color: var(--secondary-color) !important;
}
.card-meta {
  font-size: 13px;
  color: #777;
  margin-bottom: 12px;
}
.card-text {
  font-size: 14px;
  color: #444;
  margin-bottom: 15px;
}
.card a {
  text-decoration: none;
  color: var(--primary-color);
  font-weight: bold;
}
.card a:hover {
  text-decoration: underline;
}

#pagination {
  text-align: center;
  margin-top: 30px;
}
#pagination button {
  margin: 0 5px;
  padding: 8px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-family: var(--text-body);
  font-weight: 600;
}
#pagination button.active {
  background-color: var(--primary-color);
  color: white;
}
#pagination button:not(.active) {
  background-color: #ddd;
  color: #333;
}

/* ─── Tour Items Animation ─── */
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}
.properties-items {
  opacity: 0;
  animation: fadeInUp 1s ease-out forwards;
  transform: translateY(30px);
}
.properties-items:nth-child(1) { animation-delay: 0.2s; }
.properties-items:nth-child(2) { animation-delay: 0.4s; }
.properties-items:nth-child(3) { animation-delay: 0.6s; }
.properties-items:nth-child(4) { animation-delay: 0.8s; }
.properties-items:nth-child(5) { animation-delay: 1s; }
.properties-items:nth-child(6) { animation-delay: 1.2s; }
.properties-items:nth-child(7) { animation-delay: 1.4s; }
.properties-items img {
  opacity: 0;
  animation: fadeInUp 1.5s ease-out forwards;
  animation-delay: 0.5s;
}
.page-heading {
  opacity: 0;
  transform: translateY(30px);
  animation: fadeInUp 1s ease-out forwards;
  transition: opacity 1s ease-out, transform 1s ease-out;
}
.page-heading .breadcrumb,
.page-heading h3 {
  opacity: 0;
  animation: fadeInUp 1s ease-out forwards;
  animation-delay: 0.3s;
}

/* ─── Buttons ─── */
.btn-back {
  display: inline-block;
  background-color: var(--secondary-color);
  color: #fff !important;
  padding: 10px 25px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: background-color 0.3s ease, transform 0.2s ease;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}
.btn-back:hover {
  background-color: var(--primary-color);
  transform: translateY(-2px);
  color: #fff !important;
}

/* ─── Article Detail ─── */
.article-wrapper {
  max-width: 1000px;
  margin: 70px auto;
  padding: 40px;
  background: #ffffff;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
  transition: all 0.3s ease-in-out;
}
.article-wrapper:hover {
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
}
.article-image {
  width: 100%;
  height: 280px;
  border-radius: 12px;
  margin-bottom: 30px;
  object-fit: cover;
  object-position: center;
}
.article-title {
  font-family: var(--text-heading) !important;
  font-size: 2.5rem;
  color: var(--secondary-color) !important;
  margin-bottom: 10px;
}
.article-meta {
  font-size: 0.95rem;
  color: #666;
  margin-bottom: 30px;
}
.article-content {
  display: flex;
  gap: 30px;
  align-items: flex-start;
  flex-wrap: wrap;
}
.article-content .side-image {
  flex: 1;
  min-width: 250px;
}
.article-content .side-image img {
  width: 100%;
  border-radius: 12px;
  object-fit: cover;
}
.article-content .text {
  flex: 2;
  min-width: 250px;
  overflow: hidden;
  word-wrap: break-word;
  max-width: 100%;
}
.article-content p {
  line-height: 1.9;
  margin-bottom: 20px;
  font-size: 1.05rem;
}
.article-content p::first-letter {
  font-size: 140%;
  font-weight: bold;
  color: var(--accent-color);
}
.back-button {
  margin-top: 35px;
  padding-top: 25px;
  border-top: 1px solid #eee;
}
.back-button a {
  text-decoration: none;
  color: var(--primary-color);
  font-weight: 600;
  transition: var(--transition);
}
.back-button a:hover {
  color: var(--secondary-color);
}
@media (max-width: 768px) {
  .article-wrapper { padding: 20px; }
  .article-title { font-size: 1.8rem; }
  .article-content { flex-direction: column; }
  .article-content .side-image { margin-bottom: 20px; }
}

/* ─── Tour Detail Info Table ─── */
.info-table {
  background: white;
  border-radius: var(--radius-lg);
  padding: 30px;
  box-shadow: var(--shadow-md);
}
.info-table h5 {
  font-family: var(--text-heading) !important;
  color: var(--secondary-color) !important;
}
.btn-book {
  display: block;
  text-align: center;
  background: var(--primary-color);
  color: white !important;
  padding: 14px 28px;
  border-radius: var(--radius-pill);
  font-weight: 700;
  text-decoration: none;
  font-size: 1rem;
  transition: var(--transition);
  box-shadow: 0 4px 15px rgba(173,75,51,0.3);
}
.btn-book:hover {
  background: var(--secondary-color);
  color: white !important;
  transform: translateY(-2px);
}
.accordion-button:not(.collapsed) {
  background-color: var(--secondary-color);
  color: white;
}

/* ─── Premium Footer ─── */
.premium-footer {
  background: var(--bg-dark);
  color: rgba(255,255,255,0.7);
  padding: 70px 0 0;
  position: relative;
}
.premium-footer::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 4px;
  background: linear-gradient(90deg, var(--primary-color), var(--accent-color), var(--secondary-color));
}
.footer-brand h4 {
  font-family: var(--text-heading) !important;
  color: white !important;
  font-size: 1.6rem;
  margin-bottom: 15px;
}
.footer-brand p {
  font-size: 0.92rem;
  line-height: 1.7;
  color: rgba(255,255,255,0.6);
}
.footer-heading {
  font-family: var(--text-heading) !important;
  font-size: 1.1rem;
  color: var(--accent-color) !important;
  margin-bottom: 20px;
  position: relative;
  padding-bottom: 10px;
}
.footer-heading::after {
  content: '';
  position: absolute;
  bottom: 0; left: 0;
  width: 30px;
  height: 2px;
  background: var(--primary-color);
}
.footer-links {
  list-style: none;
  padding: 0;
  margin: 0;
}
.footer-links li {
  margin-bottom: 10px;
}
.footer-links a {
  color: rgba(255,255,255,0.6);
  text-decoration: none;
  font-size: 0.9rem;
  transition: var(--transition);
}
.footer-links a:hover {
  color: var(--accent-color);
  padding-left: 5px;
}
.footer-contact li {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  margin-bottom: 15px;
  font-size: 0.9rem;
}
.footer-contact i {
  color: var(--accent-color);
  margin-top: 3px;
}
.footer-social {
  display: flex;
  gap: 10px;
  margin-top: 20px;
}
.footer-social a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: rgba(255,255,255,0.08);
  color: rgba(255,255,255,0.7) !important;
  font-size: 1rem;
  text-decoration: none;
  transition: var(--transition);
}
.footer-social a:hover {
  background: var(--primary-color);
  color: white !important;
  transform: translateY(-3px);
}
.footer-bottom {
  margin-top: 50px;
  padding: 20px 0;
  border-top: 1px solid rgba(255,255,255,0.08);
  text-align: center;
  font-size: 0.85rem;
  color: rgba(255,255,255,0.4);
}
.footer-bottom a {
  color: var(--accent-color);
  text-decoration: none;
}
@media (max-width: 768px) {
  .premium-footer { padding: 50px 0 0; }
}
	</style>

	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-EZXZHDFR7C"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', 'G-EZXZHDFR7C');
	</script>
</head>

<body>

	<div class="sub-header">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 col-md-8">
					<ul class="info">
						<li><a href="https://kotagedejogja.com/"></a><i class="fa fa-envelope"></i> lawangpethuk@gmail.com</li>
						<li><i class="fa fa-map"></i> Lawang Pethuk</li>
					</ul>
				</div>
				<div class="col-lg-4 col-md-4">
					<ul class="social-links">
						<li><a href="https://www.instagram.com/lawangpethuk/"><i class="fab fa-instagram"></i></a></li>
						<li><a href="https://www.airbnb.com/l/9tzVn26x" target="_blank"><i class="fa-brands fa-airbnb"></i></a></li>
						<li><a href="https://youtube.com/@lawangpethukkotagede5584?si=TVdiQlo3u_INXZqj"><i class="fa-brands fa-youtube"></i></a></li>
					</ul>
				</div>
			</div>
		</div>
	</div>

	<!-- ***** Header Area Start ***** -->
	<header class="header-area header-sticky">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<nav class="main-nav">
						<a href="<?= site_url('') ?>" class="logo">
							<img src="<?= base_url('assets/public/'); ?>assets/images/logo lawang pethuk FIX.png" alt="Lawang Pethuk Logo" width="0" height="70" style="margin-top: 7px;">
						</a>
						<ul class="nav">
							<li><a href="<?= site_url('') ?>" class="<?= is_active('') ?>">Discover Kotagede</a></li>
							<li><a href="<?= site_url('tour') ?>" class="<?= is_active('tour') ?>">Our Journeys</a></li>
							<li><a href="<?= site_url('artikel') ?>" class="<?= is_active('artikel') ?>">Travel Journal</a></li>
							<li></li>
						</ul>
						<a class='menu-trigger'>
							<span>Menu</span>
						</a>
					</nav>
				</div>
			</div>
		</div>
	</header>
	<!-- ***** Header Area End ***** -->