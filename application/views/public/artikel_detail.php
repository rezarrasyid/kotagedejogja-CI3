<div class="article-wrapper" style="margin-top: 100px;">
  <img src="<?= $artikel->gambar_artikel ?>" alt="<?= $artikel->judul_artikel ?>" class="article-image" />
  <h1 class="article-title"><?= $artikel->judul_artikel ?></h1>
  <div class="article-meta"><?= date('d M Y', strtotime($artikel->tanggal_dibuat)) ?> · By <?= $artikel->penulis_artikel ?></div>

  <div class="article-content">
    <div class="text">
    <p><?= strip_tags($artikel->isi_artikel, '<p><b><strong><i><ul><li><br>') ?></p>
    </div>
  </div>

  <div class="back-button">
    <a href="<?= site_url('artikel') ?>">← Back to Journal</a>
  </div>
</div>
