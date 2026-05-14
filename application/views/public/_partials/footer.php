<!-- ════════ PREMIUM FOOTER ════════ -->
<footer class="premium-footer">
    <div class="container">
      <div class="row gy-4">
        
        <!-- Brand Column -->
        <div class="col-lg-4 col-md-6 footer-brand" data-aos="fade-up" data-aos-delay="100">
          <h4>Lawang Pethuk</h4>
          <p>Your gateway to the authentic heritage of Kotagede — the first capital of the Mataram Islamic Kingdom. We craft unforgettable walking tours through living history.</p>
          <div class="footer-social">
            <a href="https://www.instagram.com/lawangpethuk/" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="https://youtube.com/@lawangpethukkotagede5584?si=TVdiQlo3u_INXZqj" target="_blank" title="YouTube"><i class="fab fa-youtube"></i></a>
            <a href="https://www.airbnb.com/l/9tzVn26x" target="_blank" title="Airbnb"><i class="fa-brands fa-airbnb"></i></a>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="col-lg-2 col-md-6 footer-col" data-aos="fade-up" data-aos-delay="200">
          <h5 class="footer-heading">Quick Links</h5>
          <ul class="footer-links">
            <li><a href="<?= site_url('') ?>">Discover Kotagede</a></li>
            <li><a href="<?= site_url('tour') ?>">Our Journeys</a></li>
            <li><a href="<?= site_url('artikel') ?>">Travel Journal</a></li>
          </ul>
        </div>

        <!-- Experiences -->
        <div class="col-lg-3 col-md-6 footer-col" data-aos="fade-up" data-aos-delay="300">
          <h5 class="footer-heading">Experiences</h5>
          <ul class="footer-links">
            <li><a href="<?= site_url('tour') ?>">Walking Tours</a></li>
            <li><a href="<?= site_url('tour') ?>">Silver Craft Workshop</a></li>
            <li><a href="<?= site_url('tour') ?>">Heritage Night Tour</a></li>
            <li><a href="<?= site_url('tour') ?>">Culinary Journey</a></li>
          </ul>
        </div>

        <!-- Contact -->
        <div class="col-lg-3 col-md-6 footer-col" data-aos="fade-up" data-aos-delay="400">
          <h5 class="footer-heading">Contact Us</h5>
          <ul class="footer-links footer-contact">
            <li>
              <i class="fa fa-map-marker-alt"></i>
              <span>Jl. Alun-Alun RT.37/RW.09, Purbayan, Kotagede, Yogyakarta 55173</span>
            </li>
            <li>
              <i class="fa fa-envelope"></i>
              <span>lawangpethuk@gmail.com</span>
            </li>
            <li>
              <i class="fab fa-whatsapp"></i>
              <span>+62 819-0393-5525</span>
            </li>
          </ul>
        </div>

      </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
      <div class="container">
        <p>© 2025 Lawang Pethuk Kotagede. All rights reserved. Crafted by <a href="https://templatemo.com" target="_blank">RevoTech</a></p>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="<?= base_url('assets/public/'); ?>vendor/jquery/jquery.min.js"></script>
  <script src="<?= base_url('assets/public/'); ?>vendor/bootstrap/js/bootstrap.min.js"></script>
  <script src="<?= base_url('assets/public/'); ?>assets/js/isotope.min.js"></script>
  <script src="<?= base_url('assets/public/'); ?>assets/js/owl-carousel.js"></script>
  <script src="<?= base_url('assets/public/'); ?>assets/js/counter.js"></script>
  <script src="<?= base_url('assets/public/'); ?>assets/js/custom.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    function toggleWA() {
      document.getElementById('waBox').classList.toggle('active');
    }
  </script>
  <script>
    AOS.init({
      duration: 1200,
      once: true,
    });
  </script>
<script>
    const cards = document.querySelectorAll('.card');
    const cardsPerPage = 6;
    let currentPage = 1;
  
    function showPage(page) {
      const start = (page - 1) * cardsPerPage;
      const end = start + cardsPerPage;
  
      cards.forEach((card, index) => {
        card.style.display = index >= start && index < end ? 'block' : 'none';
      });
  
      // Highlight tombol
      const buttons = document.querySelectorAll('#pagination button');
      buttons.forEach(btn => btn.classList.remove('active'));
      if (buttons[page - 1]) {
        buttons[page - 1].classList.add('active');
      }
    }
  
    function setupPagination() {
      const totalPages = Math.ceil(cards.length / cardsPerPage);
      const pagination = document.getElementById('pagination');
      if (!pagination) return;
      pagination.innerHTML = '';
  
      for (let i = 1; i <= totalPages; i++) {
        const btn = document.createElement('button');
        btn.textContent = i;
        btn.addEventListener('click', () => {
          currentPage = i;
          showPage(currentPage);
        });
        if (i === currentPage) btn.classList.add('active');
        pagination.appendChild(btn);
      }
    }
  
    // Inisialisasi
    setupPagination();
    showPage(currentPage);
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const cards = document.querySelectorAll('.card');
  
      const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.1
      });
  
      cards.forEach(card => {
        observer.observe(card);
      });
    });
  </script>

<!-- Premium Whatsapp Widget -->
<div class="wa-container" id="waBox">
  <div class="wa-wrapper" onclick="toggleWA()">
    <i class="fab fa-whatsapp wa-icon"></i>
    <span class="wa-text">Chat with Local Guide</span>
  </div>
  <div class="wa-dropdown">
    <a href="<?= site_url('log_wa_click.php?wa=EN&page=Website') ?>" target="_blank" class="wa-option">🇬🇧 English</a>
    <a href="<?= site_url('log_wa_click.php?wa=ID&page=Website') ?>" target="_blank" class="wa-option">🇮🇩 Indonesia</a>
  </div>
</div>

</body>
</html>