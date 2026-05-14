<?php $user = $this->ion_auth->user()->row();
$check_toko = $this->model_toko->single_toko(); ?>
<nav class="navbar navbar-expand-lg navbar-light bg-white">
	<div class="container"> <!-- Mengubah dari container-fluid ke container -->
		<!-- Logo -->
		<a class="navbar-brand" href="<?= site_url('kasir/dashboard') ?>">
			<img src="<?= $check_toko->logo_toko ?>" width="150" alt="Logo">
		</a>
		
		<!-- Sidebar Toggler for Mobile -->
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>

		<!-- Navbar Links -->
		<div class="collapse navbar-collapse" id="navbarNav">
			<ul class="navbar-nav me-auto mb-2 mb-lg-0">
				<li class="nav-item">
					<strong><a class="nav-link <?= ($page == 'dashboard') ? 'active text-primary' : '' ?>" href="<?= site_url('kasir/dashboard') ?>">Dashboard</a></strong>
				</li>
				<li class="nav-item">
					<strong><a class="nav-link <?= ($page == 'transaksi') ? 'active text-primary  ' : '' ?>" href="<?= site_url('kasir/transaksi/transaksi_add') ?>">Kasir</a></strong>
				</li>
				<li class="nav-item">
					<strong><a class="nav-link <?= ($page == 'proses') ? 'active text-primary ' : '' ?>" href="<?= site_url('kasir/transaksi/transaksi_proses') ?>">Proses Laundry</a></strong>
				</li>
				<li class="nav-item">
					<strong><a class="nav-link <?= ($page == 'profil') ? 'active text-primary ' : '' ?>" href="<?= site_url('kasir/user/user_detail/'. $user->id) ?>">Profil</a></strong>
				</li>
			</ul>
			
			<!-- Profile & Logout -->
			<ul class="navbar-nav flex-row align-items-center justify-content-end">
				<li class="nav-item dropdown">
					<a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown" aria-expanded="false">
						<img src="<?= $user->image_thumb ?>" alt="Profile" width="35" height="35" class="rounded-circle">
					</a>
					<div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
						<div class="message-body">
							<div class="container mt-1">
								<img src="<?= $user->image_thumb ?>" alt="avatar" width="65" height="65" class="rounded-circle mb-2">
								<br>
								<h6 class="tx-semibold mg-b-5"><?= htmlentities($user->first_name) ?></h6>
								<p class="mg-b-25 tx-12 tx-color-03"><?= htmlentities($user->email) ?></p>
							</div>
							<a href="<?= site_url('auth/logout')?>" class="btn btn-outline-primary mx-3 mt-2 d-block" onclick="return confirm('Apakah Anda yakin ingin logout?')">Logout</a>
						</div>
					</div>
				</li>
			</ul>
		</div>
	</div>
</nav>
