<!doctype html>
<html lang="en">

<head>
	<?php $this->load->view('admin/_partials/head'); ?>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
	<style>
		/* BIAR AGAK BAGUS*/
		#img-preview {
			max-width: 300px;
			height: auto;
			display: block;
			margin: 10px auto;
			border-radius: 8px;
			box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
			object-fit: cover;
		}
		.file-upload-container
		{
			width: 300px;
			height: 50px;
			overflow: hidden;
			background: #3F51B5;
			user-select: none;
			transition: all 150ms cubic-bezier(0.23, 1, 0.32, 1) 0ms;
			text-align: center;
			color: white;
			line-height: 50px;
			font-weight: 300;
			font-size: 16px;
		}
		.file-upload-container:hover
		{
			cursor: pointer;
			background: #3949AB;
		}
	</style>
</head>

<body>
	<?php $this->load->view('admin/_partials/side_nav'); ?>
	<div class="container-fluid">

		<div class="card">
			<div class="card-body">
				<h4 class="card-title mb-3	">Form Tambah Paket</h4>
				<!-- application/views/admin/paket_form.php -->
				<form method="post" action="<?= site_url('admin/paket/paket_addsave') ?>">
					<input type="hidden" id="img-source" name="image_thumb" class="form-control" value="<?= base_url('assets/img/junk_landscape.png') ?>" readonly>
					<img id="img-preview" src="<?= base_url('assets/img/junk_landscape.png') ?>" class="rounded mx-auto d-block" alt="preview">
					<div class="text-center">
						<label class="file-upload-container" for="file-upload">
							<input id="file-upload" type="file" style="display:none;">
							Select an Image
						</label>
					</div>

					<label>Nama Paket</label>
					<input type="text" name="nama_paket" class="form-control mb-2" required>

					<label>Durasi Paket</label>
					<input type="text" name="durasi_paket" class="form-control mb-2" required>

					<label>Waktu Terbaik / Best Time to do</label>
					<input type="text" name="waktu_terbaik" class="form-control mb-2" required>

					<label>Status Paket</label>
					<select class="form-select mb-2" name="status" aria-label="Default select example" required>
						<option value="1" selected>Aktif</option>
						<option value="2">Nonaktif</option>
					</select>

					<label>Fasilitas Paket / Inclusion</label>
					<textarea id="summernote1" class="form-control mb-2" name="fasilitas" id="editor"></textarea>

					<label>Deskripsi Paket</label>
					<textarea id="summernote2" class="form-control mb-2" name="deskripsi_paket" id="editor"></textarea>

					<button type="submit" class="btn btn-primary">Simpan</button>
					<a href="<?= site_url('admin/paket') ?>" class="btn bg-danger-subtle text-danger m-2">Batal</a>
				</form>

			</div>
		</div>

	</div>

	<?php $this->load->view('admin/_partials/footer'); ?>
	<script src="<?= base_url('assets/admin/src'); ?>/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
	<script src="<?= base_url('assets/admin/src'); ?>/assets/js/sidebarmenu.js"></script>
	<script src="<?= base_url('assets/admin/src'); ?>/assets/js/app.min.js"></script>
	<script src="<?= base_url('assets/admin/src'); ?>/assets/libs/apexcharts/dist/apexcharts.min.js"></script>
	<script src="<?= base_url('assets/admin/src'); ?>/assets/libs/simplebar/dist/simplebar.js"></script>
	<script src="<?= base_url('assets/admin/src'); ?>/assets/js/dashboard.js"></script>
	<script>
		$('#summernote1').summernote({
			height: 300,
			callbacks: {
				onImageUpload: function(files) {
					for (let i = 0; i < files.length; i++) {
						uploadImage(files[i]);
					}
				}
			}
		});

		$('#summernote2').summernote({
			height: 300,
			callbacks: {
				onImageUpload: function(files) {
					for (let i = 0; i < files.length; i++) {
						uploadImage(files[i]);
					}
				}
			}
		});

		function uploadImage(file) {
			let data = new FormData();
			data.append("file", file);

			$.ajax({
				url: "<?= site_url('admin/paket/upload_image') ?>",
				cache: false,
				contentType: false,
				processData: false,
				data: data,
				type: "POST",
				success: function(url) {
					$('#summernote1').summernote('insertImage', url);
					$('#summernote2').summernote('insertImage', url);
				},
				error: function(data) {
					alert("Upload gambar gagal.");
				}
			});
		}

		$(document).ready(function() {
			/* START UPLOAD TO IMG-HOST */
			var IMGHOST_URL = "<?= base_url(); ?>admin/paket/thumbnail_upload";
			var imgPreview = $("#img-preview");
			var imgSource = $("#img-source");
			var fileUpload = $("#file-upload");
			var load = "https://img.salaf.online/stock/junk_loading.gif";
			var junk = "https://img.salaf.online/stock/junk_image.jpg";

			// Ketika file dipilih
			fileUpload.on("change", function(event) {
				imgPreview.attr("src", load); // Set gambar loading saat upload
				var file = event.target.files[0]; // Ambil file yang dipilih

				var formData = new FormData();
				formData.append("img_file", file); // Tambahkan file ke FormData

				// Gunakan jQuery AJAX untuk upload gambar
				$.ajax({
					url: IMGHOST_URL,
					type: "POST",
					data: formData,
					processData: false,  // Jangan proses data
					contentType: false,  // Jangan set konten tipe
					success: function(res) {
						// Jika sukses
						if (res.status == 'sukses') {
							var jadi = res.link_url;
							imgPreview.attr("src", jadi); // Set gambar yang diupload sebagai preview
							imgSource.val(jadi); // Simpan URL gambar ke hidden input
						} else {
							alert("Maaf, gambar gagal diupload. Silahkan ulang/pilih gambar yang lain.");
							imgPreview.attr("src", junk); // Kembalikan ke gambar default jika gagal
							console.log(res);
						}
					},
					error: function(err) {
						// Jika ada error saat upload
						alert("Terjadi kesalahan saat upload gambar.");
						imgPreview.attr("src", junk); // Kembalikan ke gambar default jika gagal
						console.log(err);
					}
				});
			});
			/* END OF UPLOAD TO IMG-HOST */
		});

	</script>
</body>
</html>
