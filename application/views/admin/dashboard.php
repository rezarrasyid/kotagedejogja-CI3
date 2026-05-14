<!doctype html>
<html lang="en">

<head>
	<?php $this->load->view('admin/_partials/head'); ?>
</head>

<body>
	<?php $this->load->view('admin/_partials/side_nav'); ?>
	<div class="container-fluid">
		<div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4" data-aos-anchor-placement="top-bottom">
			<div class="card-body px-4 py-3">
				<div class="row align-items-center">
					<div class="col-9">
						<h4 class="fw-semibold mb-8">Dashboard Admin Web Lawang Pethuk</h4>
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb">
								<li class="breadcrumb-item">
									<a class="text-muted text-decoration-none" href="<?= site_url('admin'); ?>">Home</a>
								</li>
								<li class="breadcrumb-item" aria-current="page">Dashboard</li>
							</ol>
						</nav>
					</div>
					<div class="col-3">
						<div class="text-center mb-n5">
							<img src="<?= base_url('assets/img'); ?>/ChatBc.png" alt="modernize-img" class="img-fluid mb-n4" />
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Summary Cards -->
		<div class="row">
			<div class="col-md-3">
				<div class="card shadow-sm">
					<div class="card-body">
						<h6 class="text-muted">Total Artikel</h6>
						<h3><?= $total_artikel ?></h3>
					</div>
				</div>
			</div>
			<div class="col-md-3">
				<div class="card shadow-sm">
					<div class="card-body">
						<h6 class="text-muted">Total Paket Tour</h6>
						<h3><?= $total_paket ?></h3>
					</div>
				</div>
			</div>
			
			<!-- Card Total Chat WhatsApp -->
			<div class="col-md-3">
			<div class="card shadow-sm">
				<div class="card-body">
					<h6 class="text-muted">Total Chat WhatsApp</h6>
					<h3>
						<?php
						// Path CSV sesuai CodeIgniter
						$logFile = FCPATH . 'wa_clicks_log.csv';
						$total_chat = 0;
						if (file_exists($logFile)) {
							$rows = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
							$total_chat = max(count($rows) - 1, 0); // dikurangi header
						}
						echo $total_chat;
						?>
					</h3>
					<button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#waLogModal">
							Lihat Bukti
						</button>
				</div>
			</div>
			</div>
		</div>
		
		<!-- Modal: Log WhatsApp -->
        <div class="modal fade" id="waLogModal" tabindex="-1" aria-labelledby="waLogModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="waLogModalLabel">Log Chat WhatsApp</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <?php
                $logFile = FCPATH . 'wa_clicks_log.csv';
                if (file_exists($logFile)) {
                    $rows = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                    echo '<table class="table table-striped table-sm">';
                    echo '<thead><tr><th>No</th><th>Tanggal & Waktu</th><th>IP</th><th>Halaman Asal</th><th>WA</th></tr></thead><tbody>';
                    $i = 1;
                    foreach ($rows as $index => $line) {
                        if ($index === 0) continue; // skip header
                        $cols = array_map('trim', explode(';', $line)); // sesuai CSV log_wa_click.php
                        echo '<tr>';
                        echo '<td>' . $i++ . '</td>';
                        echo '<td>' . htmlspecialchars($cols[0] ?? '') . '</td>';
                        echo '<td>' . htmlspecialchars($cols[1] ?? '') . '</td>';
                        echo '<td>' . htmlspecialchars($cols[2] ?? '') . '</td>';
                        echo '<td>' . htmlspecialchars($cols[3] ?? '') . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table>';
                } else {
                    echo '<p class="text-muted">Belum ada data log WhatsApp.</p>';
                }
                ?>
              </div>
              <div class="modal-footer">
                <a href="<?= base_url('wa_clicks_log.csv'); ?>" class="btn btn-primary" download>Download CSV</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
              </div>
            </div>
          </div>
        </div>

		<!-- Artikel Terbaru -->
		<div class="card mt-4">
			<div class="card-header">
				<h5 class="mb-0">Artikel Terbaru</h5>
			</div>
			<div class="card-body">
				<table class="table">
					<thead>
						<tr>
							<th>Judul</th>
							<th>Tanggal</th>
							<th>Status</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($artikel_terbaru as $a): ?>
						<tr>
							<td><?= $a->judul_artikel ?></td>
							<td><?= date('d M Y', strtotime($a->tanggal_dibuat)) ?></td>
							<td>
								<span class="badge <?= $a->status == 1 ? 'bg-success' : 'bg-secondary' ?>">
									<?= $a->status == 1 ? 'Aktif' : 'Nonaktif' ?>
								</span>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<?php $this->load->view('admin/_partials/footer'); ?>
	<?php $this->load->view('admin/_partials/script'); ?>
</body>

</html>
