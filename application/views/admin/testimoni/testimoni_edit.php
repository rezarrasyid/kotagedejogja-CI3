<div class="container">
	<form method="post" id="form-testimoni-edit" action="<?= site_url('admin/testimoni/testimoni_editsave') ?>" enctype="multipart/form-data">
		<input type="hidden" name="id_testimoni" value="<?= $testimoni->id_testimoni ?>">

		<div class="mb-3">
			<label>Judul</label>
			<input type="text" name="judul" class="form-control" required value="<?= $testimoni->nama ?>">
		</div>

		<div class="mb-3">
			<input type="hidden" id="img-source" name="image_testimoni" class="form-control" value="<?= $testimoni->gambar ?>" readonly>
			<img id="img-preview" src="<?= $testimoni->gambar ?>" class="rounded mx-auto d-block" alt="preview" style="max-height: 250px; object-fit: cover;">
			<div class="text-center mt-2">
				<label class="file-upload-container" for="file-upload">
					<input id="file-upload" type="file" style="display:none;">
					Ganti Gambar
				</label>
			</div>
		</div>

		<button type="submit" class="btn btn-primary mb-3">Simpan Perubahan</button>
	</form>
</div>

<script>
	$(document).ready(function () {
		let IMGHOST_URL = "<?= base_url(); ?>admin/testimoni/testimoni_upload";
		let imgPreview = $("#img-preview");
		let imgSource = $("#img-source");
		let fileUpload = $("#file-upload");
		let load = "https://img.salaf.online/stock/junk_loading.gif";
		let junk = "https://img.salaf.online/stock/junk_image.jpg";

		fileUpload.on("change", function (event) {
			imgPreview.attr("src", load);
			let file = event.target.files[0];
			let formData = new FormData();
			formData.append("img_file", file);

			$.ajax({
				url: IMGHOST_URL,
				type: "POST",
				data: formData,
				processData: false,
				contentType: false,
				success: function (res) {
					if (res.status === 'sukses') {
						imgPreview.attr("src", res.link_url);
						imgSource.val(res.link_url);
					} else {
						alert("Gagal upload gambar.");
						imgPreview.attr("src", junk);
					}
				},
				error: function () {
					alert("Terjadi kesalahan saat upload.");
					imgPreview.attr("src", junk);
				}
			});
		});

		$('#form-testimoni-edit').on('submit', function (e) {
			e.preventDefault();
			let formData = $(this).serialize();

			$.ajax({
				url: '<?= site_url("admin/testimoni/testimoni_editsave") ?>',
				type: 'POST',
				data: formData,
				success: function (response) {
					toastr.success('Testimoni berhasil diperbarui!');
					$('#modal_frame').modal('hide');
					$('#testimoniTable').DataTable().ajax.reload();
				},
				error: function () {
					toastr.error('Terjadi kesalahan saat menyimpan data.');
				}
			});
		});
	});
</script>
