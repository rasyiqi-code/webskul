<script type="text/javascript">
var page = 1;
var total_page = "<?=$total_page;?>";
$(document).ready(function() {
	if (parseInt(total_page) == page || parseInt(total_page) == 0) {
		$('.more-comments').remove();
	}
});
function get_post_comments() {
	page++;
	var data = {
		page_number: page,
		comment_post_id: '<?=_segment(2)?>'
	};
	if ( page <= parseInt(total_page) ) {
		$.post( _BASE_URL + 'public/post_comments/get_post_comments', data, function( response ) {
			var res = _H.StrToObject( response );
			var rows = res.comments;
			var str = '';
			for (var z in rows) {
				var row = rows[ z ];
				str += '<div class="comment-item bg-white rounded-xl border p-4 mb-3 shadow-sm-custom post-comments">';
				str += '<div class="d-flex justify-content-between align-items-center mb-2">';
				str += '<div class="d-flex align-items-center">';
				str += '<div class="comment-avatar mr-3"><i class="fa fa-user-circle fa-2x text-primary"></i></div>';
				str += '<strong class="text-dark">' + row.comment_author + '</strong>';
				str += '</div>';
				str += '<small class="text-muted"><i class="fa fa-clock-o mr-1"></i>' + row.created_at.substr(8, 2) + '/' + row.created_at.substr(5, 2) + '/' + row.created_at.substr(0, 4) + ' ' + row.created_at.substr(11, 5) + '</small>';
				str += '</div>';
				str += '<div class="comment-body text-muted small pl-4 ml-2 border-left">';
				str += row.comment_content;
				str += '</div>';
				str += '</div>';
			}
			var elementId = $(".post-comments:last");
			$( str ).insertAfter( elementId );
			if ( page == parseInt(total_page) ) $('.more-comments').remove();
		});
	}
}

function copyPostLink() {
	navigator.clipboard.writeText(window.location.href).then(function() {
		toastr.success('Tautan artikel berhasil disalin ke clipboard!', 'Tersalin');
	});
}
</script>

<!-- ARTICLE CONTENT -->
<div class="col-lg-8 col-md-7 col-12 mb-4 mb-md-0">
	<!-- Main Article Card -->
	<article class="article-detail-card bg-white rounded-xl shadow-sm-custom border overflow-hidden mb-4">
		<?php if ($post_type == 'post' && !empty($query->post_image) && file_exists('./media_library/posts/large/'.$query->post_image)) { ?>
			<div class="article-hero-media position-relative">
				<img src="<?=base_url('media_library/posts/large/'.$query->post_image)?>" class="img-fluid w-100 article-hero-img" alt="<?=$query->post_title?>" loading="lazy">
			</div>
		<?php } ?>
		
		<div class="article-detail-body p-4 p-lg-5">
			<!-- Meta Pills -->
			<div class="article-meta-row d-flex flex-wrap align-items-center text-muted small mb-3">
				<span class="meta-pill mr-3 mb-2">
					<i class="fa fa-calendar-check-o text-primary mr-1"></i> <?=indo_date(date('Y-m-d', strtotime($query->created_at)))?>
				</span>
				<span class="meta-pill mr-3 mb-2">
					<i class="fa fa-user-circle-o text-primary mr-1"></i> Penulis: <strong class="text-dark"><?=$post_author?></strong>
				</span>
				<span class="meta-pill mb-2">
					<i class="fa fa-eye text-primary mr-1"></i> Dilihat <strong><?=$post_counter?></strong> kali
				</span>
			</div>

			<!-- Main Article Title -->
			<h1 class="article-main-title font-weight-bold text-dark mb-4">
				<?=$query->post_title?>
			</h1>

			<!-- Rich Content -->
			<div class="article-rich-content text-justify mb-5">
				<?=$query->post_content?>
			</div>

			<!-- Share & Action Bar -->
			<div class="article-share-bar p-3 rounded-lg bg-surface-subtle d-flex flex-column flex-sm-row justify-content-between align-items-center border">
				<span class="font-weight-semibold text-dark small mb-2 mb-sm-0">
					<i class="fa fa-share-alt mr-2 text-primary"></i> Bagikan Informasi Ini:
				</span>
				<div class="share-buttons-group d-flex gap-2">
					<a href="https://api.whatsapp.com/send?text=<?=urlencode($query->post_title.' - '.current_url())?>" target="_blank" class="btn-share-icon btn-share-wa" title="Bagikan ke WhatsApp">
						<i class="fa fa-whatsapp"></i>
					</a>
					<a href="https://www.facebook.com/sharer/sharer.php?u=<?=current_url()?>" target="_blank" class="btn-share-icon btn-share-fb" title="Bagikan ke Facebook">
						<i class="fa fa-facebook"></i>
					</a>
					<a href="https://twitter.com/intent/tweet?url=<?=current_url()?>&text=<?=urlencode($query->post_title)?>" target="_blank" class="btn-share-icon btn-share-tw" title="Bagikan ke Twitter/X">
						<i class="fa fa-twitter"></i>
					</a>
					<button type="button" onclick="copyPostLink();" class="btn-share-icon btn-share-copy" title="Salin Tautan">
						<i class="fa fa-link"></i>
					</button>
				</div>
			</div>
		</div>
	</article>

	<!-- Comments List -->
	<?php if ($post_comments->getNumRows() > 0) { ?>
		<section class="article-comments-section mb-4">
			<h5 class="section-subheading-modern mb-3 font-weight-bold">
				<i class="fa fa-comments text-primary mr-2"></i> Tanggapan Pengunjung (<?=$post_comments->getNumRows()?>)
			</h5>
			
			<div class="comments-list">
				<?php foreach($post_comments->getResult() as $row) { ?>
					<div class="comment-item bg-white rounded-xl border p-4 mb-3 shadow-sm-custom post-comments">
						<div class="d-flex justify-content-between align-items-center mb-2">
							<div class="d-flex align-items-center">
								<div class="comment-avatar mr-2"><i class="fa fa-user-circle text-primary" style="font-size: 28px;"></i></div>
								<strong class="text-dark"><?=$row->comment_author?></strong>
							</div>
							<small class="text-muted"><i class="fa fa-clock-o mr-1"></i><?=date('d/m/Y H:i', strtotime($row->created_at))?></small>
						</div>
						<div class="comment-body text-muted small pl-4 ml-2 border-left">
							<?=strip_tags($row->comment_content)?>
						</div>
					</div>
					
					<?php if (! empty($row->comment_reply)) { ?>
						<div class="comment-reply-item bg-surface-subtle rounded-xl border p-4 mb-3 ml-4 ml-md-5 shadow-sm-custom">
							<div class="d-flex justify-content-between align-items-center mb-2">
								<div class="d-flex align-items-center">
									<i class="fa fa-shield text-accent mr-2" style="font-size: 20px;"></i>
									<strong class="text-dark">Administrator Sekolah</strong>
									<span class="badge badge-accent-pill ml-2">Resmi</span>
								</div>
							</div>
							<div class="comment-body text-muted small pl-4 ml-2 border-left">
								<?=strip_tags($row->comment_reply)?>
							</div>
						</div>
					<?php } ?>
				<?php } ?>
			</div>

			<div class="text-center my-3 more-comments">
				<button type="button" onclick="get_post_comments()" class="btn btn-outline-primary-custom btn-sm px-4">
					<i class="fa fa-refresh mr-1"></i> Tampilkan Komentar Lainnya
				</button>
			</div>
		</section>
	<?php } ?>

	<!-- Form Komentar -->
	<?php if (
		(
			($query->comment_status ?? $query->post_comment_status ?? 'open') == 'open' &&
			filter_var(__session((string) 'comment_registration'), FILTER_VALIDATE_BOOLEAN) &&
			session('active')
		) ||
		(
			($query->comment_status ?? $query->post_comment_status ?? 'open') == 'open' &&
			__session('discussion')['comment_registration'] == 'false'
		)
	) { ?>
		<section class="comment-form-section bg-white rounded-xl shadow-sm-custom border p-4 p-md-5 mb-4">
			<h5 class="font-weight-bold text-dark mb-2">
				<i class="fa fa-pencil-square-o text-primary mr-2"></i> Tinggalkan Komentar
			</h5>
			<p class="small text-muted mb-4">Alamat email Anda aman dan tidak akan dipublikasikan. Ruas wajib ditandai <span class="text-danger">*</span></p>
			
			<form id="commentForm">
				<div class="form-group row">
					<label for="comment_author" class="col-sm-3 col-form-label font-weight-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
					<div class="col-sm-9">
						<input type="text" class="form-control rounded-lg" id="comment_author" name="comment_author" placeholder="Ketik nama Anda..." required>
					</div>
				</div>
				<div class="form-group row">
					<label for="comment_email" class="col-sm-3 col-form-label font-weight-semibold small">Alamat Email <span class="text-danger">*</span></label>
					<div class="col-sm-9">
						<input type="email" class="form-control rounded-lg" id="comment_email" name="comment_email" placeholder="nama@email.com" required>
					</div>
				</div>
				<div class="form-group row">
					<label for="comment_url" class="col-sm-3 col-form-label font-weight-semibold small">Website / URL</label>
					<div class="col-sm-9">
						<input type="url" class="form-control rounded-lg" id="comment_url" name="comment_url" placeholder="https://...">
					</div>
				</div>
				<div class="form-group row">
					<label for="comment_content" class="col-sm-3 col-form-label font-weight-semibold small">Pesan Komentar <span class="text-danger">*</span></label>
					<div class="col-sm-9">
						<textarea name="comment_content" class="form-control rounded-lg" id="comment_content" rows="4" placeholder="Tuliskan pendapat atau pertanyaan Anda..." required></textarea>
					</div>
				</div>
				<?php if (NULL !== __session('general')['recaptcha_status'] && __session('general')['recaptcha_status'] == 'enable') { ?>
					<input type="hidden" class="g-recaptcha-response" name="g-recaptcha-response">
				<?php } ?>
				<div class="form-group row mb-0">
					<div class="offset-sm-3 col-sm-9">
						<input type="hidden" name="comment_post_id" id="comment_post_id" value="<?=_segment(2)?>">
						<button type="button" onclick="post_comments(); return false;" class="btn btn-primary-gradient px-4 py-2 font-weight-semibold">
							<i class="fa fa-paper-plane mr-2"></i> Kirim Komentar
						</button>
					</div>
				</div>
			</form>
		</section>
	<?php } ?>

	<!-- Related Posts / Pages -->
	<?php 
	$relatedQuery = $post_type == 'post' ? get_related_posts($query->post_categories, _toInteger(_segment(2))) : get_another_pages(_toInteger(_segment(2)), 4); 
	if ($relatedQuery && $relatedQuery->getNumRows() > 0) { 
	?>
		<section class="related-posts-section mb-4">
			<h5 class="section-subheading-modern mb-3 font-weight-bold">
				<i class="fa fa-bookmark text-primary mr-2"></i> <?=$post_type == 'post' ? 'Tulisan Terkait':'Halaman Lainnya'?>
			</h5>
			<div class="row">
				<?php foreach($relatedQuery->getResult() as $row) { ?>
					<div class="col-md-6 mb-3">
						<div class="card-related h-100 bg-white rounded-xl border p-4 shadow-sm-custom d-flex flex-column transition-all">
							<h6 class="font-weight-bold mb-2 line-clamp-2">
								<a href="<?=site_url('read/'.$row->id.'/'.$row->post_slug)?>" class="text-dark hover-primary text-decoration-none">
									<?=$row->post_title?>
								</a>
							</h6>
							<p class="text-muted small mb-3 flex-grow-1 line-clamp-2">
								<?=substr(strip_tags($row->post_content), 0, 100)?>...
							</p>
							<div class="d-flex justify-content-between align-items-center text-muted small pt-2 border-top">
								<span><i class="fa fa-calendar-o mr-1"></i> <?=date('d/m/Y', strtotime($row->created_at))?></span>
								<a href="<?=site_url('read/'.$row->id.'/'.$row->post_slug)?>" class="text-primary font-weight-semibold">
									Baca <i class="fa fa-arrow-right ml-1"></i>
								</a>
							</div>
						</div>
					</div>
				<?php } ?>
			</div>
		</section>
	<?php } ?>

</div>
<?php echo $this->include('themes/1/sidebar')?>
