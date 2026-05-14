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
					<h4 class="fw-semibold mb-8">Manajemen Testimoni Lawang Pethuk</h4>
					<nav aria-label="breadcrumb">
						<ol class="breadcrumb">
							<li class="breadcrumb-item">
								<a class="text-muted text-decoration-none" href="<?= site_url('admin'); ?>">Home</a>
							</li>
							<li class="breadcrumb-item" aria-current="page">Testimoni</li>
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
			<a href="javascript:;" class="btn btn-info btn-testimoni-add mb-3 <?= $jumlah_testimoni > 9 ? 'disabled' : '' ?>">
				Tambah Testimoni
			</a>
			<div class="table-responsive">
				<!-- Data Table -->
				<table id="testimoniTable" class="table table-striped table-bordered nowrap" style="width:100%">
					<thead>
						<tr>
							<th>Nama Testimoni</th>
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
		var table_testimoni = $("#testimoniTable"); 
		table_testimoni.DataTable({
			"ajax": "<?=base_url('admin/testimoni/testimoni_daftar');?>"
		});
		let pesan_loading = "<p class='text-center'><em>Loading Bro Sabaar....</em></p>";
		$(document).on("click", ".btn-delete", function() {
			var id_testimoni = $(this).data("id");
			var url = "<?= base_url('admin/testimoni/testimoni_delete_post'); ?>";

			bootbox.confirm({
				title: "Peringatan",
				centerVertical: true,
				message: "Apakah Anda yakin ingin menghapus data testimoni ini?",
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
						$.post(url, {id_testimoni: id_testimoni}, function(res) {
							if(res.status == "sukses") {
								toastr.success(res.pesan);
								table_testimoni.DataTable().ajax.reload();
							} else {
								toastr.warning(res.pesan);
							}
						});
					}
				}
			});
		});
			// Konfigurasi tombol edit testimoni
		$(document).on("click", ".btn-testimoni-detail", function(){
					// eksekusi kode
			let frame = $("#modal_frame");
						// MODIFIKASI TITLE
			frame.find(".modal-title").html("Detail testimoni");
						// MODIFIKASI BODY
			frame.find(".modal-body").html(pesan_loading);
			frame.modal("show");
			let id_testimoni = $(this).data("id");
					// console.log(id_testimoni);
			$.get("<?= base_url('admin/testimoni/testimoni_edit/') ?>"+id_testimoni, function(res){
						// console.log(res);
				frame.find(".modal-body").html(res);
			});
		});
			// Konfigurasi tombol tambah testimoni
		$(document).on("click", ".btn-testimoni-add", function() {
			let frame = $("#modal_frame");
								// Mengubah judul modal
			frame.find(".modal-title").html("Form Tambah testimoni");
								// Menampilkan pesan loading
			frame.find(".modal-dinamis").html(pesan_loading);
								// Menampilkan modal
			frame.modal("show");
			$.get("<?= base_url('admin/testimoni/testimoni_add') ?>", function(res) {
				frame.find(".modal_dinamis").html(res);
			});
		});

	});

</script>
</body>
</html>
