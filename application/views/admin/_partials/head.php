<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sistem Manajemen Web Lawang Pethuk</title>
<link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="shortcut icon" type="image/png" href="<?= base_url('assets/public/assets/images/logo.png'); ?>" />
<link rel="stylesheet" href="<?= base_url('assets/admin/src'); ?>/assets/css/styles.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.css" />
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.min.css">
<script src="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
<style>
		/* Custom file upload button */
		.file-upload-container {
			width: 300px;
			height: 50px;
			overflow: hidden;
			background: #5D87FF;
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


