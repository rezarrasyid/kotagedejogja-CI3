<?php $user = $this->ion_auth->user()->row();?>
<!--  Body Wrapper -->
<div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
data-sidebar-position="fixed" data-header-position="fixed">
<!-- Sidebar Start -->
<aside class="left-sidebar"><br>
	<!-- Sidebar scroll-->
	<div>
		<div class="brand-logo d-flex align-items-center justify-content-between">
			<div class="text-nowrap logo-img">
				<img src="<?= base_url('assets/img/logo.png'); ?>" width="180" height="65" alt="logoToko" />
			</div>
			<div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
				<i class="ti ti-x fs-8"></i>
			</div>
		</div>

		<!-- Sidebar navigation-->
		<nav class="sidebar-nav scroll-sidebar" data-simplebar="init">
			<ul id="sidebarnav">
				<li class="nav-small-cap">
					<i class="ti ti-dots nav-small-cap-icon fs-4"></i>
					<span class="hide-menu">Menu</span>
				</li>
				<li class="sidebar-item">
					<a class="sidebar-link" href="<?= site_url('admin/dashboard'); ?>" aria-expanded="false">
						<span>
							<i class="ti ti-layout-dashboard"></i>
						</span>
						<span class="hide-menu">Dashboard</span>
					</a>
				</li>
				<li class="sidebar-item">
					<a class="sidebar-link" href="<?= site_url('admin/artikel'); ?>" aria-expanded="false">
						<span>
							<i class="ti ti-news"></i>
						</span>
						<span class="hide-menu">Artikel</span>
					</a>
				</li>
				<li class="sidebar-item">
					<a class="sidebar-link" href="<?= site_url('admin/paket'); ?>" aria-expanded="false">
						<span>
							<i class="ti ti-packages"></i>
						</span>
						<span class="hide-menu">Paket</span>
					</a>
				</li>
				<li class="sidebar-item">
					<a class="sidebar-link" href="<?= site_url('admin/galeri'); ?>" aria-expanded="false">
						<span>
							<i class="ti ti-library-photo"></i>
						</span>
						<span class="hide-menu">Galeri</span>
					</a>
				</li>
				<li class="sidebar-item">
					<a class="sidebar-link" href="<?= site_url('admin/testimoni'); ?>" aria-expanded="false">
						<span>
							<i class="ti ti-messages"></i>
						</span>
						<span class="hide-menu">Testimonials</span>
					</a>
				</li>
				<li class="sidebar-item">
					<a class="sidebar-link" href="<?= site_url('admin/pengaturan'); ?>" aria-expanded="false">
						<span>
							<i class="ti ti-users"></i>
						</span>
						<span class="hide-menu">User</span>
					</a>
				</li>
			</nav>
			<!-- End Sidebar navigation -->

		</div>
		<!-- End Sidebar scroll-->
	</aside>
	<!--  Sidebar End -->
	<!--  Main wrapper -->
	<div class="body-wrapper">
		<!--  Header Start -->
		<header class="app-header">
			<nav class="navbar navbar-expand-lg navbar-light">
				<ul class="navbar-nav">
					<li class="nav-item d-block d-xl-none">
						<a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
							<i class="ti ti-menu-2"></i>
						</a>
					</li>
					<li class="nav-item">

					</li>
				</ul>
				<div class="navbar-collapse justify-content-end px-0" id="navbarNav">
					<ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
						<li class="nav-item dropdown">
							<a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
							aria-expanded="false">
							<img src="<?= $user->image_thumb ?>" alt="" width="35" height="35" class="rounded-circle">
						</a>
						<div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
							<div class="message-body">
								<div class="container-fluid mb-3">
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
		</nav>
	</header>
	<!--  Header End -->