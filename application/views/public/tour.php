<div class="page-heading header-text experience-page">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="<?= site_url('') ?>">Discover Kotagede</a> / Our Journeys</span>
          <h3>Our Journeys</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="section properties">
    <div class="container">
      
       <div class="row properties-box">
          <?php foreach ($paket as $index => $p): ?>
            <div class="col-lg-4 col-md-6 align-self-center mb-30 properties-items" style="animation-delay: <?= ($index + 1) * 0.2 ?>s;">
              <a href="<?= site_url('tour/' . $p->slug_paket) ?>" class="glass-card">
                <img src="<?= $p->gambar_thumbnail ?>" alt="<?= $p->nama_paket ?>" class="glass-card-img">
                <div class="glass-overlay">
                  <h4 class="glass-title"><?= $p->nama_paket ?></h4>
                  <div class="glass-meta">
                    <span><i class="fa fa-clock"></i> <?= $p->durasi ?></span>
                    <span><i class="fa fa-sun"></i> <?= $p->waktu_terbaik ?></span>
                  </div>
                  <div class="glass-action">
                    <span class="btn-glass">View Itinerary &nbsp; <i class="fa fa-arrow-right"></i></span>
                  </div>
                </div>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      
    </div>
  </div>