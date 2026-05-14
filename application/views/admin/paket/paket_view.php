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
						<h4 class="fw-semibold mb-8">Manajemen Paket Lawang Pethuk</h4>
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb">
								<li class="breadcrumb-item">
									<a class="text-muted text-decoration-none" href="<?= site_url('admin'); ?>">Home</a>
								</li>
								<li class="breadcrumb-item" aria-current="page">Paket</li>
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
				<a href="<?= site_url('admin/paket/paket_add') ?>" class="btn btn-primary mb-3">Tambah Paket</a>
				<div class="table-responsive">
					<!-- Data Table -->
					<table id="paketTable" class="table table-striped table-bordered nowrap" style="width:100%">
						<thead>
							<tr>
								<th>Nama Paket</th>
								<th>Durasi Paket</th>
								<th>Status Paket</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody>

						</tbody>
					</table>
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
		var table_paket = $("#paketTable"); 
		table_paket.DataTable({
			"ajax": "<?=base_url('admin/paket/paket_daftar');?>"
		});
		let pesan_loading = "<p class='text-center'><em>Loading Bro Sabaar....</em></p>";
		$(document).on("click", ".btn-delete", function() {
			var id_paket = $(this).data("id");
			var url = "<?= base_url('admin/paket/paket_delete_post'); ?>";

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
						$.post(url, {id_paket: id_paket}, function(res) {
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
	});

</script>
</body>
</html>
