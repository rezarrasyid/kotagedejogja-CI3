<div class="container">
	<form id="form-paket-addHarga">
		<div class="form-group mb-2">
			<input type="hidden" value="<?= $paket->id_paket ?>" name="id_paket">
			<label for="judul">Minimal Orang</label>
			<input type="number" class="form-control text-capitalize" id="judul" name="minimal_orang"  required>
		</div>
		<div class="form-group mb-2">
			<label for="paket">Maksimal Orang</label>
			<input type="number" class="form-control" id="paket" name="maksimal_orang">
		</div>
		<div class="form-group mb-2">
			<label for="harga">Harga Per Orang</label>
			<input type="number" class="form-control" id="harga" name="harga" required>
		</div>
		<div class="form-group mb-2">
			<label for="keterangan">Keterangan Harga</label>
			<input type="text" class="form-control" id="keterangan" name="keterangan" required>
		</div>
		<div class="modal-footer mb-2">
			<button type="submit" class="btn btn-primary">Simpan</button>
			<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
		</div>
	</form>

	<script>
		// Submit form via AJAX
		$('#form-paket-addHarga').on('submit', function(e) {
			e.preventDefault(); // Prevent form from submitting normally

			// Serialize form data
			var formData = $(this).serialize();

			// AJAX request
			$.ajax({
				url: '<?= site_url("admin/paket/paket_addsaveHarga") ?>', // Change to your form action URL
				type: 'POST',
				data: formData,
				success: function(response) {
					// Jika berhasil
					toastr.success('Harga paket berhasil ditambahkan!', 'Sukses');

					$('#modal_frame').modal('hide');
					$('#pakethargaTable').DataTable().ajax.reload(); // Memperbarui DataTable
				},
				error: function(xhr, status, error) {
					// Jika terjadi error
					toastr.error('Terjadi kesalahan saat menambahkan harga paket.', 'Error');
				}
			});
		});

	</script>