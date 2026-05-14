
<div class="page-heading header-text article-page">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="<?= site_url('') ?>">Discover Kotagede</a> / Travel Journal</span>
          <h3>Travel Journal</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="section properties">
    <div class="container">
      
      <div class="container">
        <div class="section-heading text-center mb-4">
          <h6>| Latest Stories</h6>
          <h2>Stories from the Heritage Trail</h2>
        </div>
    
        <div class="articles">

          <?php foreach ($artikel as $index => $a): ?>
    
          <div class="card">
            <img src="<?= $a->gambar_artikel ?>" class="card-img-top" alt="<?= $a->judul_artikel ?>">
            <div class="card-content">
              <div class="card-title"><?= $a->judul_artikel ?></div>
              <div class="card-meta"><?= date('d M Y', strtotime($a->tanggal_dibuat)) ?> · By <?= $a->penulis_artikel ?></div>
              <div class="card-text"><?= character_limiter(strip_tags($a->isi_artikel), 0, 120) . '...' ?></div>
              <a href="<?= site_url('artikel/' . $a->slug_artikel) ?>">Read more →</a>
            </div>
          </div>

          <?php endforeach; ?>

        </div>
        <!-- Pagination -->
        <div id="pagination"></div>
      </div>
      
    </div>
  </div>