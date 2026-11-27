<script type="text/javascript">
	function strip_tags(input) {
		return input.replace(/(<([^>]+)>)/ig,"");
	}
	var page = 1;
	var total_page = "<?=$total_page;?>";
	$(document).ready(function() {
		if (parseInt(total_page) == page || parseInt(total_page) == 0) {
			$('div.more-posts').remove();
		}
	});

	function get_posts() {
		page++;
		var segment_1 = '<?=_segment(1)?>';
		var segment_2 = '<?=_segment(2)?>';
		var segment_3 = '<?=_segment(3)?>';
		var url = '';
		var data = {
			page_number: page
		};
		if (segment_1 == 'kategori') {
			data['category_slug'] = segment_2;
			url = _BASE_URL + 'public/post_categories/get_posts';
		} else if (segment_1 == 'tag') {
			data['tag'] = segment_2;
			url = _BASE_URL + 'public/post_tags/get_posts';
		} else if (segment_1 == 'arsip') {
			data['year'] = segment_2;
			data['month'] = segment_3;
			url = _BASE_URL + 'public/archives/get_posts';
		}
		if ( page <= parseInt(total_page) ) {
			_H.Loading( true );
			$.post( url, data, function( response ) {
				_H.Loading( false );
				var res = _H.StrToObject( response );
				var rows = res.rows;
				var str = '';
				for (var z in rows) {
					var row = rows[ z ];
					str += '<article class="card-archive-modern bg-white rounded-xl border shadow-sm-custom overflow-hidden mb-4 posts transition-all">';
					str += '<div class="row no-gutters align-items-center">';
					str += '<div class="col-md-5">';
					str += '<div class="archive-thumb-frame position-relative overflow-hidden">';
					str += '<img src="' + _BASE_URL + 'media_library/posts/medium/' + row.post_image + '" class="archive-thumb-img w-100" alt="' + row.post_title + '" loading="lazy">';
					str += '</div>';
					str += '</div>';
					str += '<div class="col-md-7">';
					str += '<div class="p-4">';
					str += '<div class="text-muted small mb-2 d-flex align-items-center">';
					str += '<span class="mr-3"><i class="fa fa-calendar-o mr-1 text-primary"></i> ' + row.created_at.substr(8, 2) + '/' + row.created_at.substr(5, 2) + '/' + row.created_at.substr(0, 4) + '</span>';
					str += '<span><i class="fa fa-eye mr-1 text-primary"></i> ' + row.post_counter + ' kali</span>';
					str += '</div>';
					str += '<h5 class="archive-item-title font-weight-bold mb-2"><a href="' + _BASE_URL + 'read/' + row.id + '/' + row.post_slug + '" class="text-dark hover-primary text-decoration-none">' + row.post_title + '</a></h5>';
					str += '<p class="text-muted small mb-3">' + strip_tags(row.post_content, '').substr(0, 130) + '...</p>';
					str += '<a href="' + _BASE_URL + 'read/' + row.id + '/' + row.post_slug + '" class="read-more-link font-weight-semibold">Baca Selengkapnya <i class="fa fa-long-arrow-right ml-1"></i></a>';
					str += '</div>';
					str += '</div>';
					str += '</div>';
					str += '</article>';
				}
				var elementId = $("article.posts:last");
				if (elementId.length) {
					$( str ).insertAfter( elementId );
				} else {
					$("div.posts-container").append(str);
				}
				if (page == parseInt(total_page)) $('div.more-posts').remove();
			});
		}
	}
</script>

<div class="col-lg-8 col-md-7 col-12 mb-4 mb-md-0">
	<div class="archive-header-box mb-4">
		<span class="section-tag-pill">Indeks Berita</span>
		<h2 class="archive-main-heading font-weight-bold text-dark mt-2"><?=strtoupper($page_title);?></h2>
		<div class="archive-divider-accent"></div>
	</div>

	<div class="posts-container">
		<?php if ($query && $query->getNumRows() > 0) { ?>
			<?php foreach($query->getResult() as $row) { ?>
				<article class="card-archive-modern bg-white rounded-xl border shadow-sm-custom overflow-hidden mb-4 posts transition-all">
					<div class="row no-gutters align-items-center">
						<div class="col-md-5">
							<div class="archive-thumb-frame position-relative overflow-hidden">
								<img src="<?=base_url('media_library/posts/medium/'.$row->post_image)?>" class="archive-thumb-img w-100" alt="<?=$row->post_title?>" loading="lazy">
								<div class="archive-date-tag">
									<span class="day font-weight-bold"><?=date('d', strtotime($row->created_at))?></span>
									<span class="month small"><?=bulan(date('m', strtotime($row->created_at)))?></span>
								</div>
							</div>
						</div>
						<div class="col-md-7">
							<div class="p-4">
								<div class="archive-meta-info text-muted small mb-2 d-flex align-items-center">
									<span class="mr-3"><i class="fa fa-user-circle-o mr-1 text-primary"></i> <?=$row->post_author?></span>
									<span><i class="fa fa-eye mr-1 text-primary"></i> <?=$row->post_counter?> kali</span>
								</div>
								<h5 class="archive-item-title font-weight-bold mb-2">
									<a href="<?=site_url('read/'.$row->id.'/'.$row->post_slug)?>" class="text-dark hover-primary text-decoration-none">
										<?=$row->post_title?>
									</a>
								</h5>
								<p class="text-muted small mb-3">
									<?=substr(strip_tags($row->post_content), 0, 130)?>...
								</p>
								<a href="<?=site_url('read/'.$row->id.'/'.$row->post_slug)?>" class="read-more-link font-weight-semibold">
									Baca Selengkapnya <i class="fa fa-long-arrow-right ml-1"></i>
								</a>
							</div>
						</div>
					</div>
				</article>
			<?php } ?>
		<?php } else { ?>
			<div class="empty-state-card bg-white rounded-xl border p-5 text-center shadow-sm-custom">
				<div class="empty-icon-circle mx-auto mb-3 bg-surface-subtle text-muted">
					<i class="fa fa-folder-open-o fa-2x"></i>
				</div>
				<h5 class="font-weight-bold text-dark mb-1">Belum Ada Tulisan</h5>
				<p class="text-muted small mb-3">Saat ini belum ada informasi yang diterbitkan pada kategori ini.</p>
				<a href="<?=base_url()?>" class="btn btn-outline-primary-custom btn-sm">Kembali ke Beranda</a>
			</div>
		<?php } ?>
	</div>

	<div class="text-center my-4 more-posts">
		<button type="button" onclick="get_posts()" class="btn btn-primary-gradient px-4 py-2 font-weight-semibold">
			<i class="fa fa-refresh mr-2"></i> Tampilkan Lebih Banyak
		</button>
	</div>
</div>
<?php echo $this->include('themes/1/sidebar')?>
