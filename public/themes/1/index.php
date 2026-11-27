<!DOCTYPE html>
<html lang="id">
<head>
	<title><?=isset($page_title) ? $page_title . ' | ' : ''?><?=__session('school_profile')['school_name']?></title>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="keywords" content="<?=__session('general')['meta_keywords'];?>"/>
	<meta name="description" content="<?=__session('general')['meta_description'];?>"/>
	<meta name="subject" content="Situs Pendidikan">
	<meta name="copyright" content="<?=__session('school_profile')['school_name']?>">
	<meta name="language" content="Indonesia">
	<meta name="robots" content="index,follow" />
	<meta name="author" content="Webskul">
	<meta name="category" content="Admission, Education">
	<meta name="coverage" content="Worldwide">
	<meta name="distribution" content="Global">
	<meta name="rating" content="General">
	<meta itemprop="name" content="<?=__session('school_profile')['school_name'];?>" />
	<meta itemprop="description" content="<?=__session('general')['meta_description'];?>" />
	<meta itemprop="image" content="<?=base_url('media_library/images/'. __session('school_profile')['logo']);?>" />
	<meta name="csrf-token" content="<?=__session('csrf_token')?>">
	<?php if (isset($post_type) && $post_type == 'post' && isset($query)) { ?>
		<meta property="og:url" content="<?=current_url()?>" />
		<meta property="og:type" content="article" />
		<meta property="og:title" content="<?=$query->post_title?>" />
		<meta property="og:description" content="<?=word_limiter(strip_tags($query->post_content), 30)?>" />
		<meta property="og:image" content="<?=base_url('media_library/posts/large/'.$query->post_image)?>" />
	<?php } ?>
	<link rel="icon" href="<?=base_url('media_library/images/'.__session('general')['favicon']);?>">
	<link rel="alternate" type="application/rss+xml" title="<?=__session('school_profile')['school_name'];?> Feed" href="<?=base_url('feed')?>" />
	
	<!-- Google Fonts: Plus Jakarta Sans (Headings) & Inter (Body) -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	
	<?=link_tag('assets/plugins/bootstrap-4/bootstrap.min.css')?>
	<?=link_tag('assets/css/font-awesome.min.css')?>
	<?=link_tag('assets/plugins/toastr/toastr.css')?>
	<?=link_tag('assets/plugins/datetimepicker/datetimepicker.css');?>
	<?=link_tag('assets/plugins/magnific-popup/magnific-popup.css')?>
	<?=link_tag('assets/css/loading.css')?>
	<?=link_tag('themes/1/style.css?v='.time())?>
	
	<script type="text/javascript">
	const _BASE_URL = '<?=base_url();?>';
	const _CURRENT_URL = '<?=current_url();?>';
	const _RECAPTCHA_SITE_KEY = '<?=__session('general')['recaptcha_site_key'];?>';
	const _RECAPTCHA_STATUS = '<?=__captchaActivated() ? 'true': 'false';?>'=='true';
	</script>
	<script src="<?=base_url('assets/js/frontend.min.js')?>"></script>
	<?php if (__captchaActivated()) { ?>
		<style>.grecaptcha-badge{visibility: hidden}</style>
		<script src="https://www.google.com/recaptcha/api.js?render=<?=__session('general')['recaptcha_site_key']; ?>"></script>
		<script type="text/javascript">
			$( document ).ready( function() {
				if ($( 'input[name="g-recaptcha-response"]' ).length) {
					renderRecaptcha();
				}
			});
		</script>
	<?php } ?>
</head>
<body class="site-body">
	<noscript>You need to enable JavaScript to run this App!</noscript>

	<!-- 1. TOP ANNOUNCEMENT / CONTACT BAR -->
	<div class="top-announcement-bar d-none d-lg-block">
		<div class="container d-flex justify-content-between align-items-center">
			<div class="top-info-left d-flex align-items-center">
				<span class="top-info-item mr-4">
					<i class="fa fa-phone text-primary-accent mr-1"></i> <?=__session('school_profile')['phone']?>
				</span>
				<span class="top-info-item mr-4">
					<i class="fa fa-envelope-o text-primary-accent mr-1"></i> <?=__session('school_profile')['email']?>
				</span>
				<span class="top-info-item d-none d-xl-inline">
					<i class="fa fa-map-marker text-primary-accent mr-1"></i> <?=__session('school_profile')['district']?>, <?=__session('school_profile')['village']?>
				</span>
			</div>
			<div class="top-info-right d-flex align-items-center">
				<?php if (__session('admission')['admission_status'] == 'open') { ?>
					<a href="<?=site_url('formulir-penerimaan-peserta-didik-baru')?>" class="top-badge-ppdb mr-3">
						<span class="pulse-dot"></span> PPDB <?=__session('admission_year')?> Telah Dibuka
					</a>
				<?php } ?>
				<a href="<?=site_url('feed')?>" class="top-action-link mr-3" title="RSS Feed"><i class="fa fa-rss"></i></a>
				<a href="<?=site_url('login')?>" class="top-action-btn" title="Masuk Portal Siswa/GTK">
					<i class="fa fa-lock mr-1"></i> Portal Masuk
				</a>
			</div>
		</div>
	</div>

	<!-- 2. STICKY MODERN NAVBAR -->
	<header class="site-navbar-sticky" id="mainHeader">
		<div class="container">
			<nav class="navbar-wrapper d-flex align-items-center justify-content-between">
				<!-- Brand Logo & Text -->
				<a class="site-brand d-flex align-items-center text-decoration-none" href="<?=base_url()?>">
					<div class="brand-logo-container">
						<img src="<?=base_url('media_library/images/' . __session('school_profile')['logo'])?>" width="44" height="44" alt="Logo" class="brand-logo-img">
					</div>
					<div class="brand-info-box ml-3">
						<h1 class="brand-title m-0"><?=__session('school_profile')['school_name']?></h1>
						<span class="brand-subtitle"><?=__session('school_profile')['tagline'] ?: 'Portal Resmi Sekolah'?></span>
					</div>
				</a>

				<!-- Desktop Navigation Menu -->
				<div class="desktop-nav-menu d-none d-lg-flex align-items-center">
					<ul class="nav-list d-flex align-items-center m-0 p-0 list-unstyled">
						<li class="nav-item">
							<a href="<?=base_url()?>" class="nav-link-modern <?=!_segment(1) ? 'active' : ''?>">
								<i class="fa fa-home nav-home-icon"></i> Beranda
							</a>
						</li>
						<?php
						$menus = get_menus();
						foreach ($menus as $menu) {
							$has_children = !empty($menu['children']);
							$url = $menu['menu_url'] == '#' ? 'javascript:void(0)' : base_url() . $menu['menu_url'];
							if ($menu['menu_type'] == 'links') $url = $menu['menu_url'];
							
							echo '<li class="nav-item ' . ($has_children ? 'has-dropdown' : '') . '">';
							echo '<a href="' . $url . '" target="' . $menu['menu_target'] . '" class="nav-link-modern">';
							echo htmlspecialchars(strtoupper($menu['menu_title']));
							if ($has_children) {
								echo ' <i class="fa fa-angle-down nav-chevron"></i>';
							}
							echo '</a>';
							
							if ($has_children) {
								echo '<div class="nav-dropdown-card"><ul class="dropdown-menu-list list-unstyled m-0 p-0">';
								foreach ($menu['children'] as $child) {
									$child_url = $child['menu_url'] == '#' ? 'javascript:void(0)' : base_url() . $child['menu_url'];
									if ($child['menu_type'] == 'links') $child_url = $child['menu_url'];
									echo '<li><a href="' . $child_url . '" target="' . $child['menu_target'] . '" class="dropdown-item-modern">';
									echo htmlspecialchars($child['menu_title']);
									echo '</a></li>';
								}
								echo '</ul></div>';
							}
							echo '</li>';
						}
						?>
					</ul>

					<!-- Action Buttons in Desktop Nav -->
					<div class="desktop-nav-actions ml-4 d-flex align-items-center">
						<button type="button" class="btn-search-trigger" onclick="openSearchModal();" title="Cari Informasi">
							<i class="fa fa-search"></i>
						</button>
						<?php if (__session('admission')['admission_status'] == 'open') { ?>
							<a href="<?=site_url('formulir-penerimaan-peserta-didik-baru')?>" class="btn-cta-ppdb ml-3">
								<i class="fa fa-user-plus mr-1"></i> PPDB Online
							</a>
						<?php } else { ?>
							<a href="<?=site_url('hubungi-kami')?>" class="btn-cta-contact ml-3">
								Hubungi Kami
							</a>
						<?php } ?>
					</div>
				</div>

				<!-- Mobile Controls (Search & Hamburger) -->
				<div class="mobile-nav-controls d-flex d-lg-none align-items-center">
					<button type="button" class="btn-search-trigger-mobile mr-2" onclick="openSearchModal();" aria-label="Cari">
						<i class="fa fa-search"></i>
					</button>
					<button class="hamburger-btn" type="button" id="hamburgerBtn" aria-label="Menu Navigasi" onclick="toggleMobileDrawer();">
						<span class="hamburger-bar"></span>
						<span class="hamburger-bar"></span>
						<span class="hamburger-bar"></span>
					</button>
				</div>
			</nav>
		</div>
	</header>

	<!-- 3. MOBILE OFFCANVAS NAVIGATION DRAWER -->
	<div class="mobile-drawer-backdrop" id="drawerBackdrop" onclick="closeMobileDrawer();"></div>
	<aside class="mobile-drawer-panel" id="mobileDrawer" aria-label="Navigasi Seluler">
		<!-- Drawer Header -->
		<div class="drawer-header d-flex align-items-center justify-content-between p-3 border-bottom">
			<div class="d-flex align-items-center">
				<img src="<?=base_url('media_library/images/' . __session('school_profile')['logo'])?>" width="36" height="36" alt="Logo" class="rounded-circle mr-2">
				<div>
					<h6 class="drawer-school-name m-0 font-weight-bold"><?=__session('school_profile')['school_name']?></h6>
					<small class="text-muted">Navigasi Utama</small>
				</div>
			</div>
			<button type="button" class="drawer-close-btn" onclick="closeMobileDrawer();" aria-label="Tutup Menu">
				&times;
			</button>
		</div>

		<!-- Drawer Search Input -->
		<div class="drawer-search-box p-3 border-bottom bg-light">
			<form action="<?=site_url('hasil-pencarian')?>" method="POST">
				<div class="drawer-input-group position-relative">
					<input type="text" name="keyword" class="form-control drawer-search-input" placeholder="Cari artikel, info, pengumuman..." required>
					<button type="submit" class="drawer-search-submit"><i class="fa fa-search"></i></button>
				</div>
			</form>
		</div>

		<!-- Drawer Navigation List -->
		<div class="drawer-nav-body p-3 overflow-auto">
			<ul class="drawer-menu-list list-unstyled m-0 p-0">
				<li class="drawer-item">
					<a href="<?=base_url()?>" class="drawer-link <?=!_segment(1) ? 'active' : ''?>">
						<i class="fa fa-home drawer-icon"></i> Beranda
					</a>
				</li>
				<?php
				$drawer_id = 0;
				foreach ($menus as $menu) {
					$drawer_id++;
					$has_children = !empty($menu['children']);
					$url = $menu['menu_url'] == '#' ? 'javascript:void(0)' : base_url() . $menu['menu_url'];
					if ($menu['menu_type'] == 'links') $url = $menu['menu_url'];
					
					echo '<li class="drawer-item ' . ($has_children ? 'has-drawer-submenu' : '') . '">';
					echo '<div class="drawer-link-row d-flex justify-content-between align-items-center">';
					echo '<a href="' . $url . '" target="' . $menu['menu_target'] . '" class="drawer-link flex-grow-1">';
					echo htmlspecialchars(strtoupper($menu['menu_title']));
					echo '</a>';
					if ($has_children) {
						echo '<button type="button" class="drawer-sub-toggle" onclick="toggleDrawerSubmenu(this);" aria-label="Buka Submenu">';
						echo '<i class="fa fa-chevron-down"></i>';
						echo '</button>';
					}
					echo '</div>';
					
					if ($has_children) {
						echo '<ul class="drawer-submenu-list list-unstyled pl-3 m-0" style="display:none;">';
						foreach ($menu['children'] as $child) {
							$child_url = $child['menu_url'] == '#' ? 'javascript:void(0)' : base_url() . $child['menu_url'];
							if ($child['menu_type'] == 'links') $child_url = $child['menu_url'];
							echo '<li><a href="' . $child_url . '" target="' . $child['menu_target'] . '" class="drawer-sub-link">';
							echo '<i class="fa fa-angle-right mr-2 text-primary"></i> ' . htmlspecialchars($child['menu_title']);
							echo '</a></li>';
						}
						echo '</ul>';
					}
					echo '</li>';
				}
				?>
			</ul>

			<!-- Drawer Quick Action CTA -->
			<div class="drawer-cta-wrapper mt-4 pt-3 border-top">
				<?php if (__session('admission')['admission_status'] == 'open') { ?>
					<a href="<?=site_url('formulir-penerimaan-peserta-didik-baru')?>" class="btn btn-primary-gradient btn-block py-2 mb-2">
						<i class="fa fa-user-plus mr-2"></i> Daftar PPDB Online
					</a>
				<?php } ?>
				<a href="<?=site_url('login')?>" class="btn btn-outline-primary-custom btn-block py-2">
					<i class="fa fa-lock mr-2"></i> Masuk Portal Sekolah
				</a>
			</div>

			<!-- Drawer Contacts & Social -->
			<div class="drawer-contacts-info mt-4 pt-3 border-top small text-muted">
				<p class="mb-2"><i class="fa fa-phone mr-2 text-primary"></i> <?=__session('school_profile')['phone']?></p>
				<p class="mb-3"><i class="fa fa-envelope-o mr-2 text-primary"></i> <?=__session('school_profile')['email']?></p>
				<div class="drawer-social-icons d-flex gap-2">
					<?php if (NULL !== __session('social_account')['facebook'] && __session('social_account')['facebook']) { ?>
						<a href="<?=__session('social_account')['facebook']?>" target="_blank" class="drawer-social-btn"><i class="fa fa-facebook"></i></a>
					<?php } ?>
					<?php if (NULL !== __session('social_account')['instagram'] && __session('social_account')['instagram']) { ?>
						<a href="<?=__session('social_account')['instagram']?>" target="_blank" class="drawer-social-btn"><i class="fa fa-instagram"></i></a>
					<?php } ?>
					<?php if (NULL !== __session('social_account')['youtube'] && __session('social_account')['youtube']) { ?>
						<a href="<?=__session('social_account')['youtube']?>" target="_blank" class="drawer-social-btn"><i class="fa fa-youtube-play"></i></a>
					<?php } ?>
				</div>
			</div>
		</div>
	</aside>

	<!-- 4. FLOATING MOBILE BOTTOM NAVIGATION DOCK (PWA FEEL) -->
	<nav class="mobile-bottom-dock d-flex d-lg-none" aria-label="Navigasi Bawah">
		<a href="<?=base_url()?>" class="bottom-dock-tab <?=!_segment(1) ? 'active' : ''?>">
			<i class="fa fa-home dock-icon"></i>
			<span class="dock-label">Beranda</span>
		</a>
		<a href="<?=site_url('kategori/berita')?>" class="bottom-dock-tab <?=_segment(1) == 'kategori' || _segment(1) == 'read' ? 'active' : ''?>">
			<i class="fa fa-newspaper-o dock-icon"></i>
			<span class="dock-label">Berita</span>
		</a>
		<?php if (__session('admission')['admission_status'] == 'open') { ?>
			<a href="<?=site_url('formulir-penerimaan-peserta-didik-baru')?>" class="bottom-dock-tab dock-highlight">
				<div class="dock-highlight-circle">
					<i class="fa fa-graduation-cap"></i>
				</div>
				<span class="dock-label">PPDB</span>
			</a>
		<?php } else { ?>
			<a href="<?=site_url('galeri-foto')?>" class="bottom-dock-tab <?=_segment(1) == 'galeri-foto' ? 'active' : ''?>">
				<i class="fa fa-camera dock-icon"></i>
				<span class="dock-label">Galeri</span>
			</a>
		<?php } ?>
		<a href="<?=site_url('hubungi-kami')?>" class="bottom-dock-tab <?=_segment(1) == 'hubungi-kami' ? 'active' : ''?>">
			<i class="fa fa-phone dock-icon"></i>
			<span class="dock-label">Kontak</span>
		</a>
		<button type="button" class="bottom-dock-tab dock-btn-trigger" onclick="toggleMobileDrawer();">
			<i class="fa fa-bars dock-icon"></i>
			<span class="dock-label">Menu</span>
		</button>
	</nav>

	<!-- 5. MAIN CONTENT WRAPPER -->
	<?php if (!_segment(1)) { ?>
		<main class="main-content-home">
			<?php echo $this->include($content)?>
		</main>
	<?php } else { ?>
		<main class="main-content-inner py-4 py-md-5">
			<div class="container">
				<!-- Inner Page Breadcrumb -->
				<nav class="breadcrumb-modern-wrapper mb-4" aria-label="breadcrumb">
					<ol class="breadcrumb-modern d-flex flex-wrap list-unstyled m-0">
						<li class="breadcrumb-item"><a href="<?=base_url()?>"><i class="fa fa-home"></i> Beranda</a></li>
						<li class="breadcrumb-item active" aria-current="page"><?=isset($page_title) ? $page_title : 'Halaman'?></li>
					</ol>
				</nav>
				
				<div class="row">
					<?php echo $this->include($content)?>
				</div>
			</div>
		</main>
	<?php } ?>

	<!-- 6. MODERN RICH FOOTER -->
	<footer class="site-footer-modern">
		<div class="footer-top-decor"></div>
		<div class="container pt-5 pb-4">
			<div class="row">
				<!-- Col 1: School Identity -->
				<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
					<div class="footer-brand-box mb-3 d-flex align-items-center">
						<img src="<?=base_url('media_library/images/' . __session('school_profile')['logo'])?>" width="48" height="48" class="footer-logo-img mr-3" alt="Logo Sekolah">
						<div>
							<h5 class="footer-school-name font-weight-bold text-white mb-0"><?=__session('school_profile')['school_name']?></h5>
							<small class="footer-school-level text-accent"><?=__session('school_profile')['tagline'] ?: 'Pusat Keunggulan Pendidikan'?></small>
						</div>
					</div>
					<p class="footer-desc text-light-50 small mb-4">
						Lembaga pendidikan formal yang berkomitmen mencetak generasi unggul berkarakter, berdaya saing global, berintegritas, dan bertakwa.
					</p>
					<div class="footer-social-pills d-flex align-items-center">
						<?php if (NULL !== __session('social_account')['facebook'] && __session('social_account')['facebook']) { ?>
							<a href="<?=__session('social_account')['facebook']?>" title="Facebook" class="social-pill" target="_blank"><i class="fa fa-facebook"></i></a>
						<?php } ?>
						<?php if (NULL !== __session('social_account')['instagram'] && __session('social_account')['instagram']) { ?>
							<a href="<?=__session('social_account')['instagram']?>" title="Instagram" class="social-pill" target="_blank"><i class="fa fa-instagram"></i></a>
						<?php } ?>
						<?php if (NULL !== __session('social_account')['youtube'] && __session('social_account')['youtube']) { ?>
							<a href="<?=__session('social_account')['youtube']?>" title="Youtube" class="social-pill" target="_blank"><i class="fa fa-youtube-play"></i></a>
						<?php } ?>
						<?php if (NULL !== __session('social_account')['twitter'] && __session('social_account')['twitter']) { ?>
							<a href="<?=__session('social_account')['twitter']?>" title="Twitter" class="social-pill" target="_blank"><i class="fa fa-twitter"></i></a>
						<?php } ?>
					</div>
				</div>

				<!-- Col 2: Quick Links -->
				<div class="col-lg-2 col-md-6 col-6 mb-4 mb-lg-0">
					<h6 class="footer-heading text-white font-weight-bold mb-3">Tautan Cepat</h6>
					<ul class="footer-links-list list-unstyled small">
						<li><a href="<?=base_url()?>">Beranda</a></li>
						<li><a href="<?=site_url(opening_speech_route());?>">Sambutan</a></li>
						<li><a href="<?=site_url('kategori/berita')?>">Kabar Berita</a></li>
						<li><a href="<?=site_url('galeri-foto')?>">Galeri Foto</a></li>
						<li><a href="<?=site_url('galeri-video')?>">Video Kegiatan</a></li>
						<li><a href="<?=site_url('hubungi-kami')?>">Hubungi Kami</a></li>
					</ul>
				</div>

				<!-- Col 3: Layanan & Info -->
				<div class="col-lg-3 col-md-6 col-6 mb-4 mb-lg-0">
					<h6 class="footer-heading text-white font-weight-bold mb-3">Layanan & Info</h6>
					<ul class="footer-links-list list-unstyled small">
						<?php if (__session('admission')['admission_status'] == 'open') { ?>
							<li><a href="<?=site_url('formulir-penerimaan-peserta-didik-baru')?>" class="text-accent font-weight-bold"><i class="fa fa-star mr-1"></i> PPDB Online</a></li>
							<li><a href="<?=site_url('hasil-seleksi-penerimaan-peserta-didik-baru')?>">Hasil Seleksi PPDB</a></li>
						<?php } ?>
						<li><a href="<?=site_url('direktori-guru-dan-tenaga-kependidikan')?>">Direktori Guru</a></li>
						<li><a href="<?=site_url('direktori-peserta-didik')?>">Direktori Siswa</a></li>
						<li><a href="<?=site_url('direktori-alumni')?>">Direktori Alumni</a></li>
						<li><a href="<?=site_url('login')?>">Portal Administrasi</a></li>
					</ul>
				</div>

				<!-- Col 4: Contact & Address -->
				<div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
					<h6 class="footer-heading text-white font-weight-bold mb-3">Kontak & Lokasi</h6>
					<ul class="footer-contact-info list-unstyled small text-light-50">
						<li class="mb-2 d-flex">
							<i class="fa fa-map-marker text-accent mr-2 mt-1"></i>
							<span><?=__session('school_profile')['street_address']?>, <?=__session('school_profile')['village']?>, <?=__session('school_profile')['sub_district']?>, <?=__session('school_profile')['district']?></span>
						</li>
						<li class="mb-2 d-flex align-items-center">
							<i class="fa fa-phone text-accent mr-2"></i>
							<span><?=__session('school_profile')['phone']?></span>
						</li>
						<li class="mb-2 d-flex align-items-center">
							<i class="fa fa-envelope-o text-accent mr-2"></i>
							<span><?=__session('school_profile')['email']?></span>
						</li>
						<li class="d-flex align-items-center">
							<i class="fa fa-clock-o text-accent mr-2"></i>
							<span>Senin - Jumat: 07.00 - 15.30 WIB</span>
						</li>
					</ul>
				</div>
			</div>

			<!-- Divider & Bottom Copyright -->
			<div class="footer-divider-modern my-4"></div>
			<div class="footer-bottom-row d-flex flex-column flex-md-row justify-content-between align-items-center text-muted small">
				<div class="copyright-info mb-2 mb-md-0">
					<?=copyright(2017, base_url(), __session('school_profile')['school_name'])?>
				</div>
				<div class="powered-info">
					Dikembangkan dengan standar modern &bull; <a href="http://webskul.web.id" target="_blank" class="text-accent hover-underline">Webskul Platform</a>
				</div>
			</div>
		</div>
	</footer>

	<!-- 7. SEARCH MODAL OVERLAY -->
	<div class="search-modal-backdrop" id="searchModal" onclick="closeSearchModalOnBackdrop(event);">
		<div class="search-modal-card">
			<div class="d-flex justify-content-between align-items-center mb-3">
				<h5 class="search-modal-title m-0 text-dark font-weight-bold">
					<i class="fa fa-search text-primary mr-2"></i> Cari di Situs Sekolah
				</h5>
				<button type="button" class="search-modal-close" onclick="closeSearchModal();">&times;</button>
			</div>
			<form action="<?=site_url('hasil-pencarian')?>" method="POST">
				<div class="search-modal-input-wrapper position-relative">
					<input type="text" id="siteSearchInput" name="keyword" class="form-control search-modal-input" placeholder="Ketik kata kunci pencarian..." autocomplete="off" required>
					<button type="submit" class="btn btn-primary-gradient search-modal-btn">Cari</button>
				</div>
			</form>
			<small class="text-muted mt-2 d-block">Tips: Tekan ESC untuk menutup pencarian</small>
		</div>
	</div>

	<!-- 8. RETURN TO TOP BUTTON -->
	<button type="button" id="returnToTop" class="return-to-top-btn" title="Kembali ke atas" onclick="window.scrollTo({top: 0, behavior: 'smooth'});">
		<i class="fa fa-chevron-up"></i>
	</button>

	<!-- 9. JAVASCRIPT LOGIC UNTUK MOBILE DRAWER & NAVBAR -->
	<script>
	function toggleMobileDrawer() {
		const drawer = document.getElementById('mobileDrawer');
		const backdrop = document.getElementById('drawerBackdrop');
		const hamburger = document.getElementById('hamburgerBtn');
		if (!drawer || !backdrop) return;
		
		const isOpen = drawer.classList.contains('open');
		if (isOpen) {
			closeMobileDrawer();
		} else {
			drawer.classList.add('open');
			backdrop.classList.add('open');
			if (hamburger) hamburger.classList.add('active');
			document.body.style.overflow = 'hidden';
		}
	}

	function closeMobileDrawer() {
		const drawer = document.getElementById('mobileDrawer');
		const backdrop = document.getElementById('drawerBackdrop');
		const hamburger = document.getElementById('hamburgerBtn');
		if (drawer) drawer.classList.remove('open');
		if (backdrop) backdrop.classList.remove('open');
		if (hamburger) hamburger.classList.remove('active');
		document.body.style.overflow = '';
	}

	function toggleDrawerSubmenu(btn) {
		const subList = btn.closest('.drawer-item').querySelector('.drawer-submenu-list');
		const icon = btn.querySelector('i');
		if (!subList) return;
		
		if (subList.style.display === 'none' || !subList.style.display) {
			$(subList).slideDown(200);
			if (icon) {
				icon.classList.remove('fa-chevron-down');
				icon.classList.add('fa-chevron-up');
			}
		} else {
			$(subList).slideUp(200);
			if (icon) {
				icon.classList.remove('fa-chevron-up');
				icon.classList.add('fa-chevron-down');
			}
		}
	}

	function openSearchModal() {
		const modal = document.getElementById('searchModal');
		if (!modal) return;
		modal.classList.add('open');
		document.body.style.overflow = 'hidden';
		setTimeout(function() {
			const input = document.getElementById('siteSearchInput');
			if (input) input.focus();
		}, 100);
	}

	function closeSearchModal() {
		const modal = document.getElementById('searchModal');
		if (!modal) return;
		modal.classList.remove('open');
		document.body.style.overflow = '';
	}

	function closeSearchModalOnBackdrop(e) {
		if (e.target.id === 'searchModal') {
			closeSearchModal();
		}
	}

	// Keyboard ESC listener
	document.addEventListener('keydown', function(e) {
		if (e.key === 'Escape') {
			closeSearchModal();
			closeMobileDrawer();
		}
	});

	// Sticky Header & Return To Top Scroll Effect
	window.addEventListener('scroll', function() {
		const header = document.getElementById('mainHeader');
		const returnBtn = document.getElementById('returnToTop');
		const scrollY = window.scrollY;
		
		if (header) {
			if (scrollY > 30) {
				header.classList.add('is-scrolled');
			} else {
				header.classList.remove('is-scrolled');
			}
		}
		
		if (returnBtn) {
			if (scrollY > 300) {
				returnBtn.classList.add('show');
			} else {
				returnBtn.classList.remove('show');
			}
		}
	});
	</script>
</body>
</html>
