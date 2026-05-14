<div class="container">
	<form method="post" id="form-galeri" action="<?= site_url('admin/paket/galeri_addsave') ?>" enctype="multipart/form-data">
		<div class="mb-3">
		    <input type="hidden" value="<?= $paket->id_paket ?>" name="id_paket">
			<label>Judul</label>
			<input type="text" name="judul" class="form-control" required>
		</div>
		<div class="mb-3">
			<input type="hidden" id="img-source" name="image_galeri" class="form-control" value="https://img.salaf.online/stock/junk_image.jpg" readonly>
			<img id="img-preview" src="https://img.salaf.online/stock/junk_image.jpg" class="rounded mx-auto d-block" alt="preview">
			<div class="text-center">
				<label class="file-upload-container" for="file-upload">
					<input id="file-upload" type="file" style="display:none;">
					Select an Image
				</label>
			</div>
		</div>
		<button type="submit" class="btn btn-primary mb-3">Simpan</button>
	</form>
</div>

<script>
	$(document).ready(function() {
			/* START UPLOAD TO IMG-HOST */
		var IMGHOST_URL = "<?= base_url(); ?>admin/paket/paket_galeri_upload";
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
		// Submit form via AJAX
	$('#form-galeri').on('submit', function(e) {
			e.preventDefault(); // Prevent form from submitting normally

			// Serialize form data
			var formData = $(this).serialize();

			// AJAX request
			$.ajax({
				url: '<?= site_url("admin/paket/galeri_addsave") ?>', // Change to your form action URL
				type: 'POST',
				data: formData,
				success: function(response) {
					// Jika berhasil
					toastr.success('Galeri berhasil ditambahkan!', 'Sukses');

					$('#modal_frame').modal('hide');
					$('#galeripaketTable').DataTable().ajax.reload(); // Memperbarui DataTable
				},
				error: function(xhr, status, error) {
					// Jika terjadi error
					toastr.error('Terjadi kesalahan saat menambahkan galeri.', 'Error');
				}
			});
		});

	</script>