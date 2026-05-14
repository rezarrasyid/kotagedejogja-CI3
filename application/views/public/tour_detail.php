

<div class="page-heading header-text detail-property">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<span class="breadcrumb">
					<a href="<?= site_url('') ?>">Discover Kotagede</a> / <a href="<?= site_url('tour') ?>">Our Journeys</a> / <?= $paket->nama_paket ?>
				</span>
				<h3><?= $paket->nama_paket ?></h3>
			</div>
		</div>
	</div>
</div>

<div class="single-property section">
	<div class="container">
		<div class="row">
			<div class="col-lg-8" data-aos="fade-up">
				<div class="main-image">
					<img src="<?= $paket->gambar_thumbnail ?>" alt="<?= $paket->nama_paket ?>">
				</div>
				<div class="main-content">
					<span class="category">Tour Package</span>
					<h4><?= $paket->nama_paket ?></h4>
					<p><?= $paket->deskripsi ?></p>
				</div> 
				<!-- ======================= GALLERY PAKET ======================= -->
				<?php if (!empty($galeri_paket)): ?>
					<div class="section gallery-masonry mt-5" data-aos="fade-up" data-aos-delay="100">
						<div class="container">

							<!-- Judul Galeri -->
							<div class="section-heading text-center mb-4" data-aos="fade-down" data-aos-delay="200">
								<h6>Gallery</h6>
								<h2><?= $paket->nama_paket ?> Documentation</h2>
							</div>

							<!-- Masonry Gallery -->
							<div class="masonry-grid">
								<?php $delay = 300; ?>
								<?php foreach ($galeri_paket as $item): ?>
									<div class="masonry-item" data-aos="zoom-in" data-aos-delay="<?= $delay ?>">
										<img src="<?= $item->gambar ?>" alt="<?= $item->judul ?>">
									</div>
									<?php $delay += 50; ?>
								<?php endforeach; ?>
							</div>

						</div>
					</div>
				<?php endif; ?>
				<!-- ============================================================= -->
				<div class="accordion mt-4" id="accordionExample" data-aos="fade-up" data-aos-delay="100">
					<div class="accordion-item">
						<h2 class="accordion-header" id="headingOne">
							<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
								Inclusions
							</button>
						</h2>
						<div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
							<div class="accordion-body">
								<?= $paket->fasilitas ?>
							</div>
						</div>
					</div>
					<div class="accordion-item" data-aos="fade-up" data-aos-delay="200">
						<h2 class="accordion-header" id="headingTwo">
							<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
								Duration & Best Times
							</button>
						</h2>
						<div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
							<div class="accordion-body">
								<p><strong>Duration:</strong> <?= $paket->durasi ?></p>
								<p><strong>Best Times:</strong> <?= $paket->waktu_terbaik ?></p>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
				<div class="info-table">
					<h5 class="mb-3">Duration & Best Times</h5>
					<ul>
						<li>
							<p><i class="fa fa-clock" style="color: var(--accent-color);"></i> &nbsp; <?= $paket->durasi ?></p>
							<p><i class="fa fa-sun" style="color: var(--accent-color);"></i> &nbsp; <?= $paket->waktu_terbaik ?></p>
						</li>
					</ul>
					<h5 class="mb-3 mt-4">Inclusions</h5>
					<ul>
						<li>
							<?= $paket->fasilitas ?>
						</li>
					</ul>
					<h5 class="mb-3 mt-4">Price List</h5>
					<ul>
						<?php if (!empty($harga_paket)): foreach($harga_paket as $harga): ?>
							<li>
								<?php
								if ($harga->maksimal_orang == null || $harga->maksimal_orang == 0) {
									$label = $harga->minimal_orang . '+ people';
								} elseif ($harga->minimal_orang == $harga->maksimal_orang) {
									$label = $harga->minimal_orang . ' people';
								} else {
									$label = $harga->minimal_orang . '–' . $harga->maksimal_orang . ' people';
								}
								?>
								<?= $label ?>: <strong>Rp. <?= number_format($harga->harga_per_orang, 0, ',', '.') ?> / person</strong>
							</li>
						<?php endforeach; else: ?>
						<li>Price information coming soon.</li>
					<?php endif; ?>
				</ul>
				<div class="text-center mt-4">
					<a href="https://wa.me/6281903935525" class="btn-book">
						<i class="fab fa-whatsapp"></i> &nbsp; Book Now via WhatsApp
					</a>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
<div class="text-center mt-4 mb-5">
	<a href="<?= site_url('tour') ?>" class="btn-back">
		← Back to Our Journeys
	</a>
</div>