<?php
/**
 * Template Halaman Utama (Homepage) - Modern Mobile-First Redesign
 * Tema 1 - Webskul
 */
?>

<!-- 1. HERO CAROUSEL SECTION -->
<?php $sliders = get_image_sliders(); if ($sliders->getNumRows() > 0) { ?>
    <section class="hero-slider-section">
        <div id="modernHeroCarousel" class="carousel slide carousel-fade" data-ride="carousel" data-interval="6500">
            <!-- Carousel Indicators -->
            <ol class="carousel-indicators hero-indicators">
                <?php $idx = 0; foreach($sliders->getResult() as $row) { ?>
                    <li data-target="#modernHeroCarousel" data-slide-to="<?=$idx?>" <?=$idx == 0 ? 'class="active"' : ''?>></li>
                <?php $idx++; } ?>
            </ol>

            <!-- Carousel Slides -->
            <div class="carousel-inner">
                <?php $idx = 0; foreach($sliders->getResult() as $row) { ?>
                    <div class="carousel-item hero-carousel-item <?=$idx == 0 ? 'active' : ''?>">
                        <div class="hero-slide-backdrop" style="background-image: url('<?=base_url('media_library/image_sliders/'.$row->image);?>');"></div>
                        <div class="hero-overlay-gradient"></div>
                        
                        <div class="hero-content-wrapper">
                            <div class="container">
                                <div class="row align-items-center min-vh-hero">
                                    <div class="col-lg-9 col-md-11 text-left">
                                        <!-- Eyebrow Badge -->
                                        <div class="hero-badge-pill mb-3 d-inline-flex align-items-center">
                                            <span class="pulse-dot mr-2"></span>
                                            <span>Portal Resmi Sekolah Berkualitas</span>
                                        </div>

                                        <!-- Hero Title -->
                                        <h2 class="hero-main-title font-weight-bold text-white mb-3">
                                            <?=__session('school_profile')['school_name']?>
                                        </h2>

                                        <!-- Hero Subtitle / Caption -->
                                        <p class="hero-main-caption text-light-80 mb-4">
                                            <?=$row->caption ? $row->caption : 'Mewujudkan generasi berakhlak mulia, cerdas, kompetitif, dan berwawasan global dalam era transformasi digital.';?>
                                        </p>

                                        <!-- CTA Action Buttons -->
                                        <div class="hero-cta-group d-flex flex-wrap align-items-center gap-3">
                                            <?php if (__session('admission')['admission_status'] == 'open') { ?>
                                                <a href="<?=site_url('formulir-penerimaan-peserta-didik-baru')?>" class="btn btn-primary-gradient btn-lg-modern">
                                                    <i class="fa fa-user-plus mr-2"></i> Daftar PPDB <?=__session('admission_year')?>
                                                </a>
                                            <?php } ?>
                                            <a href="#about-section" class="btn btn-glass-secondary btn-lg-modern">
                                                <i class="fa fa-compass mr-2"></i> Jelajahi Profil
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php $idx++; } ?>
            </div>

            <!-- Slide Nav Buttons -->
            <a class="carousel-control-prev hero-control-btn" href="#modernHeroCarousel" role="button" data-slide="prev" aria-label="Sebelumnya">
                <span class="control-arrow-box"><i class="fa fa-angle-left"></i></span>
            </a>
            <a class="carousel-control-next hero-control-btn" href="#modernHeroCarousel" role="button" data-slide="next" aria-label="Berikutnya">
                <span class="control-arrow-box"><i class="fa fa-angle-right"></i></span>
            </a>
        </div>
    </section>
<?php } ?>

<!-- 2. QUICK STATS BENTO STRIP (HERO HIGHLIGHTS) -->
<section class="stats-bento-section">
    <div class="container">
        <div class="stats-bento-card shadow-lg-custom">
            <div class="row no-gutters">
                <div class="col-lg-3 col-6 bento-stat-item border-right-sm">
                    <div class="stat-content-box d-flex align-items-center">
                        <div class="stat-icon-chip bg-blue-subtle text-primary mr-3">
                            <i class="fa fa-users"></i>
                        </div>
                        <div>
                            <div class="stat-number font-weight-bold">1,200+</div>
                            <div class="stat-label text-muted small">Peserta Didik Aktif</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6 bento-stat-item border-right-lg">
                    <div class="stat-content-box d-flex align-items-center">
                        <div class="stat-icon-chip bg-amber-subtle text-warning mr-3">
                            <i class="fa fa-certificate"></i>
                        </div>
                        <div>
                            <div class="stat-number font-weight-bold">Akreditasi A</div>
                            <div class="stat-label text-muted small">Predikat Unggul</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6 bento-stat-item border-right-sm">
                    <div class="stat-content-box d-flex align-items-center">
                        <div class="stat-icon-chip bg-emerald-subtle text-success mr-3">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                        <div>
                            <div class="stat-number font-weight-bold">80+ Guru</div>
                            <div class="stat-label text-muted small">Pendidik Profesional</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6 bento-stat-item">
                    <div class="stat-content-box d-flex align-items-center">
                        <div class="stat-icon-chip bg-purple-subtle text-accent mr-3">
                            <i class="fa fa-trophy"></i>
                        </div>
                        <div>
                            <div class="stat-number font-weight-bold">25+ Ekskul</div>
                            <div class="stat-label text-muted small">Pengembangan Minat</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. QUOTE / TICKER BAR (JIKA ADA) -->
<?php $quotes = get_quotes(); if ($quotes->getNumRows() > 0) { ?>
    <section class="modern-ticker-section py-2 bg-white border-bottom">
        <div class="container">
            <div class="ticker-box-inner d-flex align-items-center">
                <span class="ticker-label-badge mr-3">
                    <i class="fa fa-quote-left mr-1"></i> Mutiara Kata
                </span>
                <div class="ticker-text-slider flex-grow-1 overflow-hidden">
                    <ul id="quoteTicker" class="list-unstyled m-0 p-0">
                        <?php $qIdx = 0; foreach($quotes->getResult() as $row) { ?>
                            <li class="ticker-slide-item <?=$qIdx == 0 ? 'active' : ''?>">
                                "<?=$row->quote?>" — <strong class="text-primary"><?=$row->quote_by?></strong>
                            </li>
                        <?php $qIdx++; } ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <script>
    $(document).ready(function() {
        let items = $('#quoteTicker .ticker-slide-item');
        if (items.length > 1) {
            let current = 0;
            setInterval(function() {
                $(items[current]).removeClass('active');
                current = (current + 1) % items.length;
                $(items[current]).addClass('active');
            }, 5500);
        }
    });
    </script>
<?php } ?>

<!-- 4. KEUNGGULAN UTAMA SEKOLAH -->
<section id="features-section" class="py-5 bg-surface-subtle">
    <div class="container py-lg-4">
        <div class="section-header-modern text-center mb-5">
            <span class="section-tag-pill">Pusat Keunggulan</span>
            <h2 class="section-title font-weight-bold mt-2">Mengapa Memilih <?=__session('school_profile')['school_name']?>?</h2>
            <p class="section-subtitle text-muted mx-auto">Kami berdedikasi menciptakan lingkungan pendidikan holistik yang memadukan keunggulan akademik, integritas moral, dan kesiapan masa depan.</p>
        </div>

        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card-modern h-100 p-4 bg-white rounded-xl shadow-sm-custom border transition-all">
                    <div class="feature-icon-box bg-blue-subtle text-primary mb-3">
                        <i class="fa fa-book"></i>
                    </div>
                    <h4 class="feature-card-title font-weight-bold mb-2">Kurikulum Terintegrasi</h4>
                    <p class="feature-card-desc text-muted mb-0">
                        Kurikulum adaptif berstandar nasional dan global yang memadukan teori terapan, pembentukan karakter, serta kompetensi digital terdepan.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card-modern h-100 p-4 bg-white rounded-xl shadow-sm-custom border transition-all">
                    <div class="feature-icon-box bg-purple-subtle text-accent mb-3">
                        <i class="fa fa-laptop"></i>
                    </div>
                    <h4 class="feature-card-title font-weight-bold mb-2">Fasilitas & Lab Modern</h4>
                    <p class="feature-card-desc text-muted mb-0">
                        Didukung laboratorium komputer mutakhir, perpustakaan digital terintegrasi, ruang kelas multimedia, dan sarana olahraga representatif.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-12 mb-4">
                <div class="feature-card-modern h-100 p-4 bg-white rounded-xl shadow-sm-custom border transition-all">
                    <div class="feature-icon-box bg-emerald-subtle text-success mb-3">
                        <i class="fa fa-star"></i>
                    </div>
                    <h4 class="feature-card-title font-weight-bold mb-2">Prestasi & Pembinaan Bakat</h4>
                    <p class="feature-card-desc text-muted mb-0">
                        Program ekstrakurikuler komprehensif untuk mengasah potensi kepemimpinan, seni, olahraga, dan sains hingga tingkat nasional.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. SAMBUTAN KEPALA SEKOLAH (ABOUT SECTION) -->
<section id="about-section" class="py-5 bg-white position-relative overflow-hidden">
    <div class="container py-lg-4">
        <div class="row align-items-center">
            <!-- Left: Headmaster Photo Card -->
            <div class="col-lg-5 text-center mb-4 mb-lg-0">
                <div class="headmaster-photo-card position-relative d-inline-block">
                    <div class="photo-glow-backdrop"></div>
                    <img src="<?=base_url('media_library/images/').__session('school_profile')['headmaster_photo'];?>" 
                         class="headmaster-img rounded-xl shadow-lg-custom" 
                         alt="<?=__session('school_profile')['headmaster']?>">
                    
                    <div class="headmaster-badge-box text-left">
                        <h6 class="headmaster-name font-weight-bold text-white mb-0"><?=__session('school_profile')['headmaster']?></h6>
                        <small class="headmaster-role text-accent">Kepala Sekolah</small>
                    </div>
                </div>
            </div>

            <!-- Right: Speech Excerpt -->
            <div class="col-lg-7 pl-lg-5">
                <div class="about-speech-content">
                    <span class="section-tag-pill">Prakata Pimpinan</span>
                    <h2 class="section-title font-weight-bold mt-2 mb-3">Sambutan Kepala Sekolah</h2>
                    <div class="speech-quote-icon mb-3 text-primary opacity-20">
                        <i class="fa fa-quote-left fa-2x"></i>
                    </div>
                    <div class="speech-text-lead text-muted mb-4">
                        <?=word_limiter(strip_tags(get_opening_speech()), 110);?>
                    </div>
                    <div class="speech-actions">
                        <a href="<?=site_url(opening_speech_route());?>" class="btn btn-primary-gradient px-4 py-2 font-weight-semibold">
                            Baca Sambutan Selengkapnya <i class="fa fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. KABAR & INFORMASI TERKINI (NEWS GRID) -->
<?php $latestPosts = get_latest_posts(3); if ($latestPosts->getNumRows() > 0) { ?>
    <section class="py-5 bg-surface-subtle">
        <div class="container py-lg-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
                <div>
                    <span class="section-tag-pill">Kabar Sekolah</span>
                    <h2 class="section-title font-weight-bold mt-2 mb-0">Tulisan & Informasi Terkini</h2>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="<?=site_url('kategori/berita')?>" class="btn btn-outline-primary-custom d-none d-md-inline-flex align-items-center">
                        Lihat Semua Berita <i class="fa fa-chevron-right ml-2"></i>
                    </a>
                </div>
            </div>

            <div class="row">
                <?php foreach($latestPosts->getResult() as $row) { ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <article class="news-card-modern h-100 bg-white rounded-xl shadow-sm-custom border overflow-hidden d-flex flex-column transition-all">
                            <!-- Image Frame -->
                            <div class="news-img-frame position-relative overflow-hidden">
                                <img src="<?=base_url('media_library/posts/medium/'.$row->post_image)?>" 
                                     class="news-thumbnail w-100" 
                                     alt="<?=$row->post_title?>"
                                     loading="lazy">
                                <div class="news-date-badge">
                                    <span class="date-day"><?=date('d', strtotime($row->created_at))?></span>
                                    <span class="date-month"><?=bulan(date('m', strtotime($row->created_at)))?></span>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="news-card-body p-4 d-flex flex-column flex-grow-1">
                                <div class="news-meta-row d-flex align-items-center text-muted small mb-2">
                                    <span class="mr-3"><i class="fa fa-user-circle-o text-primary mr-1"></i> <?=$row->post_author?></span>
                                    <span><i class="fa fa-eye text-primary mr-1"></i> <?=$row->post_counter?> tayang</span>
                                </div>

                                <h5 class="news-card-title font-weight-bold mb-3">
                                    <a href="<?=site_url('read/'.$row->id.'/'.$row->post_slug)?>" class="news-title-link">
                                        <?=word_limiter($row->post_title, 9)?>
                                    </a>
                                </h5>

                                <p class="news-card-excerpt text-muted small flex-grow-1 mb-4">
                                    <?=substr(strip_tags($row->post_content), 0, 115)?>...
                                </p>

                                <div class="news-card-footer pt-3 border-top">
                                    <a href="<?=site_url('read/'.$row->id.'/'.$row->post_slug)?>" class="read-more-link font-weight-semibold">
                                        Selengkapnya <i class="fa fa-long-arrow-right ml-1"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php } ?>
            </div>

            <!-- Mobile View All Button -->
            <div class="text-center mt-3 d-md-none">
                <a href="<?=site_url('kategori/berita')?>" class="btn btn-outline-primary-custom btn-block py-2">
                    Lihat Semua Berita <i class="fa fa-chevron-right ml-1"></i>
                </a>
            </div>
        </div>
    </section>
<?php } ?>

<!-- 7. DOKUMENTASI KEGIATAN & VIDEO -->
<?php 
$albums = get_albums(2); 
$videos = get_videos(2); 
$has_albums = ($albums->getNumRows() > 0);
$has_videos = ($videos->getNumRows() > 0);
?>
<section class="py-5 bg-white">
    <div class="container py-lg-4">
        <div class="section-header-modern text-center mb-5">
            <span class="section-tag-pill">Galeri & Media</span>
            <h2 class="section-title font-weight-bold mt-2">Dokumentasi Aktivitas Sekolah</h2>
            <p class="section-subtitle text-muted mx-auto">Momen berharga, pembelajaran kreatif, dan berbagai aktivitas kesiswaan terekam dalam foto serta video.</p>
        </div>

        <div class="row">
            <!-- Col 1: Photo Albums -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="media-column-header d-flex justify-content-between align-items-center mb-3">
                    <h4 class="font-weight-bold m-0"><i class="fa fa-camera text-primary mr-2"></i> Album Foto</h4>
                    <?php if ($has_albums) { ?>
                        <a href="<?=site_url('galeri-foto')?>" class="small font-weight-semibold text-primary">Semua Foto &rarr;</a>
                    <?php } ?>
                </div>

                <?php if ($has_albums) { ?>
                    <div class="row">
                        <?php foreach($albums->getResult() as $row) { ?>
                            <div class="col-sm-6 mb-3">
                                <div class="album-card-modern position-relative rounded-xl overflow-hidden shadow-sm-custom">
                                    <img src="<?=base_url('media_library/albums/'.$row->album_cover)?>" class="album-cover-img w-100" alt="<?=$row->album_title?>" loading="lazy">
                                    <div class="album-overlay-gradient p-3 d-flex flex-column justify-content-end">
                                        <h6 class="text-white font-weight-bold mb-1"><?=$row->album_title?></h6>
                                        <small class="text-light-80"><?=$row->album_description ?: 'Dokumentasi kegiatan'?></small>
                                        <button type="button" onclick="photo_preview(<?=$row->id?>)" class="btn-album-preview mt-2">
                                            <i class="fa fa-expand mr-1"></i> Buka Album
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <div class="p-4 rounded-xl bg-surface-subtle border text-center text-muted small">
                        <i class="fa fa-picture-o fa-2x mb-2 text-muted opacity-40"></i>
                        <p class="mb-0">Belum ada album foto kegiatan yang dipublikasikan.</p>
                    </div>
                <?php } ?>
            </div>

            <!-- Col 2: Videos -->
            <div class="col-lg-6">
                <div class="media-column-header d-flex justify-content-between align-items-center mb-3">
                    <h4 class="font-weight-bold m-0"><i class="fa fa-youtube-play text-danger mr-2"></i> Video Sekolah</h4>
                    <?php if ($has_videos) { ?>
                        <a href="<?=site_url('galeri-video')?>" class="small font-weight-semibold text-primary">Semua Video &rarr;</a>
                    <?php } ?>
                </div>

                <?php if ($has_videos) { ?>
                    <div class="row">
                        <?php foreach($videos->getResult() as $row) { ?>
                            <div class="col-sm-6 mb-3">
                                <div class="video-card-modern rounded-xl overflow-hidden shadow-sm-custom border">
                                    <div class="embed-responsive embed-responsive-16by9">
                                        <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/<?=$row->post_content?>" allowfullscreen loading="lazy"></iframe>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <div class="p-4 rounded-xl bg-surface-subtle border text-center text-muted small">
                        <i class="fa fa-film fa-2x mb-2 text-muted opacity-40"></i>
                        <p class="mb-0">Belum ada video kegiatan yang dipublikasikan.</p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<!-- 8. INTERAKSI PUBLIK: POLLING & NEWSLETTER -->
<?php $question = get_active_question(); ?>
<section class="py-5 cta-interaction-section text-white position-relative overflow-hidden">
    <div class="container py-lg-4 position-relative z-1">
        <?php if ($question) { ?>
            <div class="row align-items-center">
                <!-- Polling Box -->
                <div class="col-lg-6 mb-5 mb-lg-0 pr-lg-5 border-right-desk">
                    <div class="mb-4">
                        <span class="badge badge-accent-pill mb-2">Suara Komunitas</span>
                        <h3 class="font-weight-bold text-white mb-2">Jajak Pendapat Publik</h3>
                        <p class="text-light-80 small mb-0">Partisipasi Anda sangat berarti bagi kemajuan dan evaluasi layanan kami.</p>
                    </div>
                    <div class="polling-card-modern p-4 bg-white-glass rounded-xl border-glass">
                        <h6 class="font-weight-bold text-white mb-3">
                            <i class="fa fa-question-circle text-accent mr-2"></i> <?=$question->question?>
                        </h6>
                        <form id="poll-form" class="mb-3">
                            <?php $options = get_answers($question->id); foreach($options->getResult() as $option) { ?>
                                <label class="poll-option-radio d-flex align-items-center p-2 rounded-lg mb-2 cursor-pointer">
                                    <input type="radio" id="answer_id_<?=$option->id?>" name="answer_id" value="<?=$option->id?>" class="mr-3">
                                    <span class="text-white small"><?=$option->answer?></span>
                                </label>
                            <?php } ?>
                        </form>
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <button type="button" onclick="vote(); return false;" class="btn btn-accent-gold px-4 py-2 font-weight-bold rounded-pill">
                                <i class="fa fa-paper-plane mr-2"></i> Kirim Jawaban
                            </button>
                            <a href="<?=site_url('hasil-jajak-pendapat')?>" class="btn btn-link text-white small font-weight-semibold ml-2">
                                <i class="fa fa-bar-chart mr-1"></i> Lihat Hasil Polling
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Newsletter Box -->
                <div class="col-lg-6 pl-lg-5">
                    <div class="mb-4">
                        <span class="badge badge-accent-pill mb-2">Tetap Terhubung</span>
                        <h3 class="font-weight-bold text-white mb-2">Langganan Warta Sekolah</h3>
                        <p class="text-light-80 small mb-0">Dapatkan rilis pengumuman resmi, agenda sekolah, dan kabar prestasi langsung di email Anda.</p>
                    </div>
                    <div class="newsletter-form-container">
                        <div class="newsletter-input-box position-relative">
                            <input type="email" id="subscriber" onkeydown="if (event.keyCode == 13) { subscribe(); return false; }" class="form-control newsletter-input" placeholder="Ketik alamat email Anda..." required>
                            <button type="button" onclick="subscribe();" class="btn btn-newsletter-submit">
                                Daftar <i class="fa fa-paper-plane ml-1"></i>
                            </button>
                        </div>
                        <small class="text-light-70 d-block mt-2 font-italic">
                            <i class="fa fa-shield mr-1 text-accent"></i> Kami menjaga privasi data Anda. Bebas spam dan dapat dibatalkan kapan saja.
                        </small>
                    </div>
                </div>
            </div>
        <?php } else { ?>
            <!-- Single Centered Newsletter Box -->
            <div class="row justify-content-center text-center">
                <div class="col-lg-7 col-md-9">
                    <span class="badge badge-accent-pill mb-2">Warta Digital</span>
                    <h3 class="font-weight-bold text-white mb-3">Dapatkan Info & Pengumuman Sekolah</h3>
                    <p class="text-light-80 mb-4 px-lg-4">Daftarkan email Anda untuk menerima informasi terupdate mengenai agenda akademik, kegiatan kesiswaan, dan pengumuman resmi.</p>
                    <div class="newsletter-input-box position-relative max-w-500 mx-auto">
                        <input type="email" id="subscriber" onkeydown="if (event.keyCode == 13) { subscribe(); return false; }" class="form-control newsletter-input" placeholder="Masukkan alamat email Anda..." required>
                        <button type="button" onclick="subscribe();" class="btn btn-newsletter-submit">
                            Berlangganan <i class="fa fa-paper-plane ml-1"></i>
                        </button>
                    </div>
                    <small class="text-light-70 d-block mt-2 font-italic">
                        <i class="fa fa-shield mr-1 text-accent"></i> Kami menjamin privasi Anda dan bebas spam.
                    </small>
                </div>
            </div>
        <?php } ?>
    </div>
</section>
