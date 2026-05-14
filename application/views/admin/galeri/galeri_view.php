<!doctype html>
<html lang="en">

<head>
	<?php $this->load->view('admin/_partials/head'); ?>
</head>

<body>
	<?php $this->load->view('admin/_partials/side_nav'); ?>
	<div class="container-fluid">
		<div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4"
		data-aos-anchor-placement="top-bottom">
		<div class="card-body px-4 py-3">
			<div class="row align-items-center">
				<div class="col-9">
					<h4 class="fw-semibold mb-8">Manajemen Galeri Lawang Pethuk</h4>
					<nav aria-label="breadcrumb">
						<ol class="breadcrumb">
							<li class="breadcrumb-item">
								<a class="text-muted text-decoration-none" href="<?= site_url('admin'); ?>">Home</a>
							</li>
							<li class="breadcrumb-item" aria-current="page">Galeri</li>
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


	<div class="card">
		<div class="card-body">
			<a href="javascript:;" class="btn btn-info btn-galeri-add mb-3 <?= $jumlah_galeri > 9 ? 'disabled' : '' ?>">
				Tambah Galeri
			</a>
			<div class="table-responsive">
				<!-- Data Table -->
				<table id="galeriTable" class="table table-striped table-bordered nowrap" style="width:100%">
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

				<div class="modal_dinamis">
					<div class="modal-body">
						<p>Modal body text goes here.</p>
					</div>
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

</div>
<?php $this->load->view('admin/_partials/footer'); ?>
<?php $this->load->view('admin/_partials/script'); ?>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
	$(document).ready(function() {
		var table_galeri = $("#galeriTable"); 
		table_galeri.DataTable({
			"ajax": "<?=base_url('admin/galeri/galeri_daftar');?>"
		});
		let pesan_loading = "<p class='text-center'><em>Loading Bro Sabaar....</em></p>";
		$(document).on("click", ".btn-delete", function() {
			var id_galeri = $(this).data("id");
			var url = "<?= base_url('admin/galeri/galeri_delete_post'); ?>";

			bootbox.confirm({
				title: "Peringatan",
				centerVertical: true,
				message: "Apakah Anda yakin ingin menghapus data galeri ini?",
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
						$.post(url, {id_galeri: id_galeri}, function(res) {
							if(res.status == "sukses") {
								toastr.success(res.pesan);
								table_galeri.DataTable().ajax.reload();
							} else {
								toastr.warning(res.pesan);
							}
						});
					}
				}
			});
		});
			// Konfigurasi tombol edit galeri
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
			$.get("<?= base_url('admin/galeri/galeri_edit/') ?>"+id_galeri, function(res){
						// console.log(res);
				frame.find(".modal-body").html(res);
			});
		});
			// Konfigurasi tombol tambah galeri
		$(document).on("click", ".btn-galeri-add", function() {
			let frame = $("#modal_frame");
								// Mengubah judul modal
			frame.find(".modal-title").html("Form Tambah galeri");
								// Menampilkan pesan loading
			frame.find(".modal-dinamis").html(pesan_loading);
								// Menampilkan modal
			frame.modal("show");
			$.get("<?= base_url('admin/galeri/galeri_add') ?>", function(res) {
				frame.find(".modal_dinamis").html(res);
			});
		});

	});

</script>
</body>
</html>
