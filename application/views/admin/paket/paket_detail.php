<!doctype html>
<html lang="en">

<head>
	<?php $this->load->view('admin/_partials/head'); ?>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
</head>

<body>
	<?php $this->load->view('admin/_partials/side_nav'); ?>
	<div class="container-fluid">

		<div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4"
		data-aos-anchor-placement="top-bottom">
		<div class="card-body px-4 py-3">
			<div class="row align-items-center">
				<div class="col-9">
					<h4 class="fw-semibold mb-8">Detail Paket</h4>
					<nav aria-label="breadcrumb">
						<ol class="breadcrumb">
							<li class="breadcrumb-item">
								<a class="text-muted text-decoration-none" href="<?= site_url('admin'); ?>">Home</a>
							</li>
							<li class="breadcrumb-item" aria-current="page">Detail Paket</li>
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

	<div class="card overflow-hidden">
		<div class="position-relative">
			<a href="javascript:void(0)">
				<img src="<?= $paket->gambar_thumbnail ?>" class="card-img-top rounded-0 object-fit-cover" alt="modernize-img" height="440">
			</a>
			<span class="badge text-bg-light mb-9 me-9 position-absolute bottom-0 end-0">
				<?= $paket->status == '1' ? 'Aktif' : 'Nonaktif'; ?>
			</span>
		</div>
		<div class="card-body p-4">
			<div class="d-flex align-items-center gap-4">
				<div class="d-flex align-items-center gap-2">
					<a href="<?= site_url('admin/paket/paket_edit/'. $paket->id_paket) ?>" class="btn btn-primary m-1">Edit Paket</a>
				</div>
				<div class="d-flex align-items-center fs-2 ms-auto">
					<a href="<?= site_url('admin/paket') ?>" class="btn btn-danger m-1">Kembali</a>
				</div>
			</div>
			<h2 class="fs-9 fw-semibold my-4"><?= $paket->nama_paket ?></h2>
			<div class="d-flex align-items-center gap-4">
				<div class="d-flex align-items-center gap-2">
					<i class="ti ti-clock text-dark fs-5"></i><?= $paket->durasi ?>
				</div>
				<div class="d-flex align-items-center gap-2">
					<i class="ti ti-point text-dark"></i>Best time to do: <?= $paket->waktu_terbaik ?>
				</div>
				<div class="d-flex align-items-center fs-2 ms-auto">
					<i class="ti ti-point text-dark"></i><?= $paket->tanggal_dibuat ?>
				</div>
			</div>
		</div>
		<div class="card-body border-top p-4">
			<h3 class="fw-semibold">Description:</h3>
			<?= $paket->deskripsi ?>
			<div class="border-top mt-7 pt-7">
				<h3 class="fw-semibold">Incluison:</h3>
				<?= $paket->fasilitas ?>
			</div>
		</div>
		<div class="card-body border-top p-4">
			<h3 class="fw-semibold mb-2">Tabel Harga Paket:</h3>
			<a href="javascript:;" class="btn btn-info btn-paket-addHarga mb-3" data-id="<?= $paket->id_paket ?>">
				Tambah Harga
			</a>
			<div class="table-responsive">
				<!-- Data Table -->
				<table id="pakethargaTable" class="table table-striped table-bordered nowrap" style="width:100%">
					<thead>
						<tr>
							<th>Minimal Orang</th>
							<th>Maksimal Orang</th>
							<th>Harga / Orang</th>
							<th>Keterangan</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>

					</tbody>
				</table>
			</div>
		</div>
		<div class="card-body border-top p-4">
			<h3 class="fw-semibold mb-2">Tabel Galeri Paket <?= $paket->nama_paket ?></h3>
			<a href="javascript:;" class="btn btn-info btn-paket-addGaleri mb-3" data-id="<?= $paket->id_paket ?>">
				Tambah Gambar
			</a>
			<div class="table-responsive">
				<!-- Data Table -->
				<table id="galeripaketTable" class="table table-striped table-bordered nowrap" style="width:100%">
					<thead>
						<tr>
							<th>Judul Galeri</th>
							<th>Tanggal Upload</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>

					</tbody>
				</table>
			</div>
		</div>
	</div>

	<div id="modal_frame" class="modal" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">

				<div class="modal-header">
					<h5 class="modal-title">Modal title</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>

				<div class="modal-body">
					<p>Modal body text goes here.</p>
				</div>

				<!-- Optional Footer -->
					<!--
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
						<button type="button" class="btn btn-primary">Save changes</button>
					</div>
				-->

			</div>
		</div>
	</div>

</div>

<?php $this->load->view('admin/_partials/footer'); ?>
<?php $this->load->view('admin/_partials/script'); ?>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
	$(document).ready(function() {
		var table_paket = $("#pakethargaTable"); 
		var table_galeripaket = $("#galeripaketTable"); 
		table_paket.DataTable({
			"ajax": "<?=base_url('admin/paket/paket_daftarharga');?>"
		});
		table_galeripaket.DataTable({
			"ajax": "<?=base_url('admin/paket/paket_galeri_daftar');?>"
		});
		let pesan_loading = "<p class='text-center'><em>Loading Bro Sabaar....</em></p>";
		$(document).on("click", ".btn-delete", function() {
			var id_harga = $(this).data("id");
			var url = "<?= base_url('admin/paket/paketHarga_delete_post'); ?>";

			bootbox.confirm({
				title: "Peringatan",
				centerVertical: true,
				message: "Apakah Anda yakin ingin menghapus data paket ini?",
				buttons: {
					confirm: {
						label: "Ya",
						className: "btn-danger"
					},
					cancel: {
						label: "Batal",
						className: "btn-secondary"
					}
				},
				callback: function(result) {
					if(result) {
						$.post(url, {id_harga: id_harga}, function(res) {
							if(res.status == "sukses") {
								toastr.success(res.pesan);
								table_paket.DataTable().ajax.reload();
							} else {
								toastr.warning(res.pesan);
							}
						});
					}
				}
			});
		});
		$(document).on("click", ".btn-delete-galeri", function() {
			var id_galeripaket = $(this).data("id");
			var url = "<?= base_url('admin/paket/paket_galeri_delete_post'); ?>";

			bootbox.confirm({
				title: "Peringatan",
				centerVertical: true,
				message: "Apakah Anda yakin ingin menghapus galeri paket ini?",
				buttons: {
					confirm: {
						label: "Ya",
						className: "btn-danger"
					},
					cancel: {
						label: "Batal",
						className: "btn-secondary"
					}
				},
				callback: function(result) {
					if(result) {
						$.post(url, {id_galeripaket: id_galeripaket}, function(res) {
							if(res.status == "sukses") {
								toastr.success(res.pesan);
								table_galeripaket.DataTable().ajax.reload();
							} else {
								toastr.warning(res.pesan);
							}
						});
					}
				}
			});
		});
		$(document).on("click", ".btn-paket-addHarga", function(){
					// eksekusi kode
			let frame = $("#modal_frame");
						// MODIFIKASI TITLE
			frame.find(".modal-title").html("Tambah Harga Paket");
						// MODIFIKASI BODY
			frame.find(".modal-body").html(pesan_loading);
			frame.modal("show");
			let id_paket = $(this).data("id");
					// console.log(id_paket);
			$.get("<?= base_url('admin/paket/paket_addHarga/') ?>"+id_paket, function(res){
						// console.log(res);
				frame.find(".modal-body").html(res);
			});
		});
		$(document).on("click", ".btn-paket-addGaleri", function(){
					// eksekusi kode
			let frame = $("#modal_frame");
						// MODIFIKASI TITLE
			frame.find(".modal-title").html("Tambah Galeri Paket");
						// MODIFIKASI BODY
			frame.find(".modal-body").html(pesan_loading);
			frame.modal("show");
			let id_paket = $(this).data("id");
					// console.log(id_paket);
			$.get("<?= base_url('admin/paket/paket_galeri_add/') ?>"+id_paket, function(res){
				frame.find(".modal-body").html(res);
			});
		});
		$(document).on("click", ".btn-galeri-detail", function(){
					// eksekusi kode
			let frame = $("#modal_frame");
						// MODIFIKASI TITLE
			frame.find(".modal-title").html("Detail Galeri");
						// MODIFIKASI BODY
			frame.find(".modal-body").html(pesan_loading);
			frame.modal("show");
			let id_galeri = $(this).data("id");
					// console.log(id_galeri);
			$.get("<?= base_url('admin/paket/paket_galeri_edit/') ?>"+id_galeri, function(res){
						// console.log(res);
				frame.find(".modal-body").html(res);
			});
		});
	});
	
</script>
</body>
</html>
