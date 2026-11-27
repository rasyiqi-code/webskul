<aside class="col-lg-4 col-md-5 col-12 site-sidebar">
	<div class="sidebar-sticky-wrapper">
		<!-- 1. Sambutan Kepala Sekolah Card -->
		<?php if ( ! in_array(_segment(1), ['sambutan-kepala-sekolah', 'sambutan-rektor', 'sambutan-ketua', 'sambutan-direktur'])) { ?>
			<div class="sidebar-widget-card mb-4 bg-white rounded-xl shadow-sm-custom border overflow-hidden">
				<div class="widget-headmaster-header p-4 text-center bg-surface-subtle border-bottom">
					<div class="headmaster-avatar-box position-relative d-inline-block mb-3">
						<img src="<?=base_url('media_library/images/').__session('school_profile')['headmaster_photo'];?>" 
						     class="headmaster-avatar rounded-circle shadow-sm" 
						     width="84" height="84"
						     alt="<?=__session('school_profile')['headmaster']?>">
					</div>
					<h6 class="font-weight-bold text-dark mb-1"><?=__session('school_profile')['headmaster']?></h6>
					<span class="badge badge-accent-pill small">Kepala Sekolah</span>
				</div>
				<div class="p-3 text-center">
					<p class="text-muted small mb-3"><?=word_limiter(strip_tags(get_opening_speech()), 20);?></p>
					<a href="<?=site_url(opening_speech_route());?>" class="btn btn-outline-primary-custom btn-sm btn-block py-2">
						Baca Sambutan Lengkap <i class="fa fa-arrow-right ml-1"></i>
					</a>
				</div>
			</div>
		<?php } ?>

		<!-- 2. Paling Populer (Trending Posts) -->
		<?php $query = get_most_commented(5); if ($query->getNumRows() > 0) { ?>
			<div class="sidebar-widget-card mb-4 bg-white rounded-xl shadow-sm-custom border p-4">
				<h6 class="sidebar-widget-title font-weight-bold mb-3 d-flex align-items-center">
					<i class="fa fa-bolt text-warning mr-2"></i> Paling Banyak Dibaca
				</h6>
				<div class="trending-posts-list">
					<?php $rank = 1; foreach($query->getResult() as $row) { ?>
						<div class="trending-item d-flex align-items-start mb-3 pb-3 border-bottom-subtle">
							<span class="trending-rank mr-3"><?=$rank?></span>
							<div class="trending-info flex-grow-1">
								<h6 class="trending-title font-weight-semibold mb-1 line-clamp-2">
									<a href="<?=site_url('read/'.$row->id.'/'.$row->post_slug)?>" class="text-dark hover-primary text-decoration-none">
										<?=$row->post_title?>
									</a>
								</h6>
								<div class="trending-meta text-muted small">
									<span><i class="fa fa-calendar-o mr-1"></i> <?=date('d M Y', strtotime($row->created_at))?></span>
									<span class="ml-2"><i class="fa fa-eye mr-1"></i> <?=$row->post_counter?>x</span>
								</div>
							</div>
						</div>
					<?php $rank++; } ?>
				</div>
			</div>
		<?php } ?>

		<!-- 3. Tautan Terkait / Pintasan -->
		<?php $links = get_links(); if ($links->getNumRows() > 0) { ?>
			<div class="sidebar-widget-card mb-4 bg-white rounded-xl shadow-sm-custom border p-4">
				<h6 class="sidebar-widget-title font-weight-bold mb-3 d-flex align-items-center">
					<i class="fa fa-external-link text-primary mr-2"></i> Tautan Penting
				</h6>
				<div class="quick-links-group">
					<?php foreach($links->getResult() as $row) { ?>
						<a href="<?=$row->link_url?>" class="quick-link-item d-flex justify-content-between align-items-center p-2 rounded-lg mb-1 text-decoration-none" target="<?=$row->link_target?>">
							<span class="text-dark small"><i class="fa fa-angle-right text-primary mr-2"></i> <?=$row->link_title?></span>
							<i class="fa fa-share text-muted small"></i>
						</a>
					<?php } ?>
				</div>
			</div>
		<?php } ?>

		<!-- 4. Arsip Tulisan -->
		<?php $query = get_archives(date('Y')); if ($query->getNumRows() > 0) { ?>
			<div class="sidebar-widget-card mb-4 bg-white rounded-xl shadow-sm-custom border p-4">
				<h6 class="sidebar-widget-title font-weight-bold mb-3 d-flex align-items-center">
					<i class="fa fa-archive text-primary mr-2"></i> Arsip Berita <?=date('Y')?>
				</h6>
				<div class="archives-pills-list d-flex flex-wrap gap-2">
					<?php foreach($query->getResult() as $row) { ?>
						<a href="<?=site_url('arsip/'.date('Y').'/'.$row->code)?>" class="archive-badge-pill text-decoration-none">
							<?=bulan($row->code)?> <span class="badge-count"><?=$row->count?></span>
						</a>
					<?php } ?>
				</div>
			</div>
		<?php } ?>

		<!-- 5. Jajak Pendapat Sidebar (Jika ada) -->
		<?php $query = get_active_question(); if ($query) { ?>
			<div class="sidebar-widget-card mb-4 bg-white rounded-xl shadow-sm-custom border p-4">
				<h6 class="sidebar-widget-title font-weight-bold mb-3 d-flex align-items-center">
					<i class="fa fa-bar-chart text-accent mr-2"></i> Jajak Pendapat
				</h6>
				<p class="font-weight-semibold text-dark small mb-3"><?=$query->question?></p>
				<form id="sidebar-poll-form" class="mb-3">
					<?php $options = get_answers($query->id); foreach($options->getResult() as $option) { ?>
						<label class="d-flex align-items-center p-2 rounded-lg bg-surface-subtle mb-2 cursor-pointer small">
							<input type="radio" name="answer_id" id="sb_answer_id_<?=$option->id?>" value="<?=$option->id?>" class="mr-2">
							<span class="text-dark"><?=$option->answer?></span>
						</label>
					<?php } ?>
				</form>
				<div class="d-flex justify-content-between align-items-center pt-2 border-top">
					<button type="button" onclick="vote(); return false;" class="btn btn-primary-gradient btn-sm px-3">
						<i class="fa fa-paper-plane mr-1"></i> Kirim
					</button>
					<a href="<?=site_url('hasil-jajak-pendapat')?>" class="btn btn-link btn-sm text-muted">
						Lihat Hasil
					</a>
				</div>
			</div>
		<?php } ?>

		<!-- 6. Banner Informasi -->
		<?php $query = get_banners(); if ($query->getNumRows() > 0) { ?>
			<div class="sidebar-widget-card mb-4">
				<h6 class="sidebar-widget-title font-weight-bold mb-3 d-flex align-items-center">
					<i class="fa fa-bullhorn text-primary mr-2"></i> Informasi Penting
				</h6>
				<div class="banner-list">
					<?php foreach($query->getResult() as $row) { ?>
						<div class="banner-item rounded-xl overflow-hidden shadow-sm-custom mb-3 border">
							<a href="<?=$row->link_url?>" title="<?=$row->link_title?>" target="_blank">
								<img src="<?=base_url('media_library/banners/'.$row->link_image)?>" class="img-fluid w-100" alt="<?=$row->link_title?>" loading="lazy">
							</a>
						</div>
					<?php } ?>
				</div>
			</div>
		<?php } ?>
	</div>
</aside>
