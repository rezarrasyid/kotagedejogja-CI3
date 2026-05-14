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
					<h4 class="fw-semibold mb-8">Manajemen Data User</h4>
					<nav aria-label="breadcrumb">
						<ol class="breadcrumb">
							<li class="breadcrumb-item">
								<a class="text-muted text-decoration-none" href="<?= site_url('admin'); ?>">Home</a>
							</li>
							<li class="breadcrumb-item" aria-current="page">User</li>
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
			<div class="row">
				<!-- <div class="col-md-12 mb-">
					<div class="d-grid gap-2 d-md-flex justify-content-md-end">
						<a href="<?=base_url('admin/pengaturan/user_add/');?>" class="btn btn-primary me-md-2 mb-2 justify-content-md-end">Tambah User</a>
					</div>
				</div> -->
				<div class="col-md-12">
					<?php $list_user = $this->model_pengaturan->list_user();?>

					<table id="userTable" class="table table-striped table-bordered">
						<thead class="thead-dark">
							<tr>
								<th>Nama User</th>
								<th>Status User</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($list_user as $key): ?>
								<tr>
									<td><?= $key->first_name; ?></td>
									<td><?= $key->description; ?></td>
									<!-- Tombol Edit & Delete -->
									<td width="200px">
										<a href="<?= base_url('admin/pengaturan/user_edit/'.$key->id); ?>" class="btn btn-warning btn-sm">Edit</a>
										<?php if ($key->group_id == 1) { ?>
											<a href="" class="btn btn-danger btn-sm m-1" onclick="return confirm('Anda tidak dapat menghapus user Admin!');">Delete</a>
										<?php } elseif ($key->group_id != 1) {?>
											<a href="<?= base_url('admin/pengaturan/user_delete/'.$key->id); ?>" class="btn btn-danger btn-sm m-1 disabled" aria-disabled="true" onclick="return confirm('Yakin ingin menghapus user ini?');">Delete</a>
										<?php } ?>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<?php $this->load->view('admin/_partials/footer'); ?>
</div>
<?php $this->load->view('admin/_partials/script'); ?>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
	$(document).ready(function() {
				// Inisialisasi DataTables
		$('#userTable').DataTable({
					"paging": true,  // Mengaktifkan paging
					"ordering": true, // Mengaktifkan ordering (urutkan)
					"searching": true // Mengaktifkan fitur search
				});
	});
</script>  
</body>
</html>
