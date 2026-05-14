<!doctype html>
<html lang="en">

<head>
	<?php $this->load->view('admin/_partials/head'); ?>
	<style>
		/* Custom file upload button */
		.file-upload-container {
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
		.file-upload-container:hover {
			cursor: pointer;
			background: #3949AB;
		}

		/* Styling for image preview */
		#img-preview {
			width: 100%; /* Adjust this value to control image width */
			max-width: 300px; /* Limit the width */
			height: 300px; /* Fixed height */
			object-fit: cover; /* Ensure the image covers the container while maintaining aspect ratio */
			border: 2px solid #ddd;
			border-radius: 8px;
			margin-top: 15px;
		}
	</style>
</head>

<body>
	<?php $this->load->view('admin/_partials/side_nav'); ?>
	<div class="container-fluid">
		<div class="card">
			<div class="card-body">
				<h4 class="card-title mb-3">Form Edit User</h4>
				<!-- Form untuk mengedit pengguna -->
				<form action="<?= base_url('admin/pengaturan/user_editsave') ?>" method="post">
					<div class="row">
						<div class="col-md-4">
							<!-- Hidden input untuk menyimpan ID pengguna yang diedit -->
							<input type="hidden" name="user_id" value="<?= $user->id ?>">
							<!-- Input hidden untuk thumbnail gambar -->
							<input type="hidden" id="img-source" name="image_thumb" class="form-control" value="<?= $user->image_thumb ?>" readonly>
							<!-- Preview gambar yang sedang digunakan oleh pengguna -->
							<img id="img-preview" src="<?= $user->image_thumb ?>" class="img-fluid rounded mx-auto d-block" alt="preview">
							<div class="text-center">
								<label class="file-upload-container" for="file-upload">
									<input id="file-upload" type="file" style="display:none;">
									Select an Image
								</label>
							</div>
						</div>
						<div class="col-md-8">
							<div class="form-group">
								<label for="first_name">First Name</label>
								<!-- Isi field dengan data pengguna yang sudah ada -->
								<input type="text" class="form-control mb-2" id="first_name" name="first_name" value="<?= $user->first_name ?>" required>
							</div>
							<div class="form-group">
								<label for="username">Username</label>
								<input type="text" class="form-control mb-2" id="username" name="username" value="<?= $user->username ?>" required>
							</div>
							<div class="form-group">
								<label for="email">Email</label>
								<input type="email" class="form-control mb-2" id="email" name="email" value="<?= $user->email ?>" required>
							</div>
							<div class="form-group">
								<label for="password">Password</label>
								<input type="password" class="form-control mb-2" id="password" name="password">
								<!-- Tambahkan catatan agar password bisa dikosongkan jika tidak ingin diubah -->
								<small class="text-muted">Kosongkan jika tidak ingin mengubah password.</small>
							</div>
							<div class="form-group">
								<label for="status_user">Status user</label>
								<select name="status_user" id="status_user" class="form-control mb-3">
									<?php foreach ($list_group as $key): ?>
										<option value="<?= $key->id;?>" <?=($key->id == $user->group_id)?'selected':'';?>><?= $key->description;?></option>
									<?php endforeach;?>
								</select>
							</div>
							<button type="submit" class="btn btn-primary">Simpan</button>
						</div>
					</div>
				</form>
			</div>
		</div>

		<?php $this->load->view('admin/_partials/footer'); ?>
	</div>
	<?php $this->load->view('admin/_partials/script'); ?>
	<script type="text/javascript">
		$(document).ready(function() {
			/* START UPLOAD TO IMG-HOST */
			var IMGHOST_URL = "<?= base_url(); ?>admin/pengaturan/user_upload";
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
