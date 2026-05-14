<!doctype html>
<html lang="en">

<head>
	<?php $this->load->view('admin/_partials/head'); ?>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
	<style>
		#img-preview {
			max-width: 300px;
			height: auto;
			display: block;
			margin: 10px auto;
			border-radius: 8px;
			box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
			object-fit: cover;
		}
		.file-upload-container {
			width: 300px;
			height: 50px;
			overflow: hidden;
			background: #3F51B5;
			user-select: none;
			text-align: center;
			color: white;
			line-height: 50px;
			font-weight: 300;
			font-size: 16px;
		}
		.file-upload-container:hover {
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
				<h4 class="card-title mb-3">Form Edit Paket</h4>
				<form method="post" action="<?= site_url('admin/paket/paket_editsave') ?>">
					<input type="hidden" name="id_paket" value="<?= $paket->id_paket ?>">
					<input type="hidden" id="img-source" name="image_thumb" class="form-control" value="<?= $paket->gambar_thumbnail ?>" readonly>
					<img id="img-preview" src="<?= $paket->gambar_thumbnail ?>" class="rounded mx-auto d-block" alt="preview">
					<div class="text-center">
						<label class="file-upload-container" for="file-upload">
							<input id="file-upload" type="file" style="display:none;">
							Select an Image
						</label>
					</div>

					<label>Nama Paket</label>
					<input type="text" name="nama_paket" class="form-control mb-2" value="<?= $paket->nama_paket ?>" required>

					<label>Durasi Paket</label>
					<input type="text" name="durasi_paket" class="form-control mb-2" value="<?= $paket->durasi ?>" required>

					<label>Waktu Terbaik / Best Time to do</label>
					<input type="text" name="waktu_terbaik" class="form-control mb-2" value="<?= $paket->waktu_terbaik ?>" required>

					<label>Status Paket</label>
					<select class="form-select mb-2" name="status" required>
						<option value="1" <?= $paket->status == 1 ? 'selected' : '' ?>>Aktif</option>
						<option value="2" <?= $paket->status == 2 ? 'selected' : '' ?>>Nonaktif</option>
					</select>

					<label>Fasilitas Paket / Inclusion</label>
					<textarea id="summernote1" class="form-control mb-2" name="fasilitas"><?= $paket->fasilitas ?></textarea>

					<label>Deskripsi Paket</label>
					<textarea id="summernote2" class="form-control mb-2" name="deskripsi_paket"><?= $paket->deskripsi ?></textarea>

					<button type="submit" class="btn btn-primary">Simpan Perubahan</button>
					<a href="<?= site_url('admin/paket/paket_detail/'. $paket->id_paket) ?>" class="btn bg-danger-subtle text-danger m-2">Batal</a>
				</form>
			</div>
		</div>
	</div>

	<?php $this->load->view('admin/_partials/footer'); ?>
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
			let IMGHOST_URL = "<?= base_url(); ?>admin/paket/thumbnail_upload";
			let imgPreview = $("#img-preview");
			let imgSource = $("#img-source");
			let fileUpload = $("#file-upload");
			let load = "https://img.salaf.online/stock/junk_loading.gif";
			let junk = "https://img.salaf.online/stock/junk_image.jpg";

			fileUpload.on("change", function(event) {
				imgPreview.attr("src", load);
				var file = event.target.files[0];
				var formData = new FormData();
				formData.append("img_file", file);

				$.ajax({
					url: IMGHOST_URL,
					type: "POST",
					data: formData,
					processData: false,
					contentType: false,
					success: function(res) {
						if (res.status == 'sukses') {
							let jadi = res.link_url;
							imgPreview.attr("src", jadi);
							imgSource.val(jadi);
						} else {
							alert("Maaf, gambar gagal diupload.");
							imgPreview.attr("src", junk);
							console.log(res);
						}
					},
					error: function(err) {
						alert("Terjadi kesalahan saat upload gambar.");
						imgPreview.attr("src", junk);
						console.log(err);
					}
				});
			});
		});
	</script>
</body>
</html>
