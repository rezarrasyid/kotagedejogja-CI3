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
						<h4 class="fw-semibold mb-8">Manajemen Artikel Lawang Pethuk</h4>
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb">
								<li class="breadcrumb-item">
									<a class="text-muted text-decoration-none" href="<?= site_url('admin'); ?>">Home</a>
								</li>
								<li class="breadcrumb-item" aria-current="page">Artikel</li>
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
				<a href="<?= site_url('admin/artikel/artikel_add') ?>" class="btn btn-primary mb-3">Tambah Artikel</a>
				<div class="table-responsive">
					<!-- Data Table -->
					<table id="artikelTable" class="table table-striped table-bordered nowrap" style="width:100%">
						<thead>
							<tr>
								<th>Judul Artikel</th>
								<th>Penulis Artikel</th>
								<th>Tanggal Post</th>
								<th>Status Artikel</th>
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
		var table_artikel = $("#artikelTable"); 
		table_artikel.DataTable({
			"ajax": "<?=base_url('admin/artikel/artikel_daftar');?>"
		});
		let pesan_loading = "<p class='text-center'><em>Loading Bro Sabaar....</em></p>";
		$(document).on("click", ".btn-delete", function() {
			var id_artikel = $(this).data("id");
			var url = "<?= base_url('admin/artikel/artikel_delete_post'); ?>";

			bootbox.confirm({
				title: "Peringatan",
				centerVertical: true,
				message: "Apakah Anda yakin ingin menghapus data artikel ini?",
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
						$.post(url, {id_artikel: id_artikel}, function(res) {
							if(res.status == "sukses") {
								toastr.success(res.pesan);
								table_artikel.DataTable().ajax.reload();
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
