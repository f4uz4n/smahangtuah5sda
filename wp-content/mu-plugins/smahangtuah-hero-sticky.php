<?php
/**
 * Plugin Name: SMA Hang Tuah Hero Sticky
 * Description: Hero sticky under navbar + navbar orange line only when scrolled.
 */

function smahatma_tanggal_id($timestamp = null) {
	$bulan = array('Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
	$timestamp = $timestamp ?: get_post_time('U', true);
	$month = (int) wp_date('n', $timestamp);
	return wp_date('j', $timestamp) . ' ' . $bulan[$month - 1] . ' ' . wp_date('Y', $timestamp);
}

function smahatma_category_posts_html($slug, $empty_html) {
	$term = get_category_by_slug($slug);
	if (!$term) {
		return $empty_html;
	}
	$q = new WP_Query(array(
		'cat' => (int) $term->term_id,
		'posts_per_page' => 12,
		'post_status' => 'publish',
		'ignore_sticky_posts' => true,
	));
	if (!$q->have_posts()) {
		return $empty_html;
	}
	$html = '<div class="arsip-list">';
	while ($q->have_posts()) {
		$q->the_post();
		$raw = get_the_excerpt();
		if ($raw === '') {
			$raw = wp_strip_all_tags(get_the_content());
		}
		$image = get_the_post_thumbnail_url(get_the_ID(), 'large');
		$html .= '<article class="arsip-item' . ($image ? '' : ' arsip-item--text') . '"><a href="' . esc_url(get_permalink()) . '">';
		if ($image) {
			$html .= '<img src="' . esc_url($image) . '" alt="' . esc_attr(get_the_title()) . '">';
		}
		$html .= '<span class="arsip-item__body"><time datetime="' . esc_attr(get_the_date('c')) . '">' . esc_html(smahatma_tanggal_id()) . '</time><h3>' . esc_html(get_the_title()) . '</h3><p>' . esc_html(wp_trim_words($raw, 28, '…')) . '</p></span></a></article>';
	}
	$html .= '</div>';
	wp_reset_postdata();
	return $html;
}

function smahatma_info_sekolah_shortcode() {
	return smahatma_category_posts_html('info-sekolah', '<div class="arsip-kosong"><p>Belum ada pengumuman yang dipublikasikan.</p><p>Tulisan baru akan muncul di sini setelah dipublikasikan pada kategori Info Sekolah.</p></div>');
}
add_shortcode('smahatma_info_sekolah', 'smahatma_info_sekolah_shortcode');

function smahatma_berita_arsip_shortcode() {
	return smahatma_category_posts_html('berita', '<div class="arsip-kosong"><p>Belum ada berita yang dipublikasikan.</p><p>Tulisan baru akan muncul di sini setelah dipublikasikan pada kategori Berita.</p></div>');
}
add_shortcode('smahatma_berita_arsip', 'smahatma_berita_arsip_shortcode');

add_filter('get_the_date', function ($the_date, $format, $post) {
	if (!is_page(52)) {
		return $the_date;
	}
	return smahatma_tanggal_id(get_post_time('U', true, $post));
}, 20, 3);

add_action('template_redirect', function () {
	if (is_page('program-unggulan')) {
		wp_safe_redirect(home_url('/program-unggulan-2/'), 301);
		exit;
	}
});

function smahatma_berita_items($limit = 5) {
	$q = new WP_Query(array(
		'category_name' => 'berita',
		'posts_per_page' => $limit,
		'post_status' => 'publish',
		'ignore_sticky_posts' => true,
	));
	$bulan = array('Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
	$items = array();
	while ($q->have_posts()) {
		$q->the_post();
		$month = (int) get_the_date('n');
		$raw = get_the_excerpt();
		if ($raw === '') {
			$raw = wp_strip_all_tags(get_the_content());
		}
		$items[] = array(
			'title' => get_the_title(),
			'url' => get_permalink(),
			'date' => get_the_date('j') . ' ' . $bulan[$month - 1] . ' ' . get_the_date('Y'),
			'image' => get_the_post_thumbnail_url(get_the_ID(), 'large') ?: '',
			'excerpt' => wp_trim_words($raw, 28, '…'),
			'author' => get_the_author(),
		);
	}
	wp_reset_postdata();
	return $items;
}

function smahatma_galeri_caption($title) {
	$title = trim(wp_strip_all_tags($title));
	if ($title === '' || !preg_match('/\s/u', $title)) {
		return '';
	}
	if (smahatma_galeri_is_filename($title)) {
		return '';
	}
	return $title;
}

function smahatma_galeri_is_filename($title) {
	$title = trim(wp_strip_all_tags($title));
	if ($title === '') {
		return true;
	}
	if (preg_match('/^(img|dsc|whatsapp|screenshot|image|photo)[_\-\s\d]/i', $title)) {
		return true;
	}
	if (!preg_match('/\p{L}{3,}/u', $title)) {
		return true;
	}
	return false;
}

function smahatma_galeri_items($limit = 5) {
	$q = new WP_Query(array(
		'category_name' => 'gallery',
		'posts_per_page' => $limit,
		'post_status' => 'publish',
		'ignore_sticky_posts' => true,
	));
	$items = array();
	while ($q->have_posts()) {
		$q->the_post();
		$image = get_the_post_thumbnail_url(get_the_ID(), 'large');
		if (!$image) {
			continue;
		}
		$items[] = array(
			'title' => get_the_title(),
			'caption' => smahatma_galeri_caption(get_the_title()),
			'url' => get_permalink(),
			'image' => $image,
		);
	}
	wp_reset_postdata();
	return $items;
}

function smahatma_prestasi_items($limit = 4) {
	$bulan = array('Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
	$q = new WP_Query(array(
		'category_name' => 'prestasi',
		'posts_per_page' => $limit,
		'post_status' => 'publish',
		'ignore_sticky_posts' => true,
	));
	$items = array();
	while ($q->have_posts()) {
		$q->the_post();
		$month = (int) get_the_date('n');
		$items[] = array(
			'title' => get_the_title(),
			'url' => get_permalink(),
			'date' => get_the_date('j') . ' ' . $bulan[$month - 1] . ' ' . get_the_date('Y'),
			'image' => get_the_post_thumbnail_url(get_the_ID(), 'medium_large') ?: '',
		);
	}
	wp_reset_postdata();
	return $items;
}

function smahatma_testimoni_badge($name, $meta) {
	if (preg_match('/(19|20)\d{2}/', $meta . ' ' . $name, $found)) {
		return substr($found[0], -2);
	}
	$parts = preg_split('/\s+/u', trim($name));
	$badge = '';
	foreach (array_slice($parts, 0, 2) as $part) {
		$badge .= mb_strtoupper(mb_substr($part, 0, 1));
	}
	return $badge !== '' ? $badge : 'AL';
}

function smahatma_testimoni_items() {
	$defaults = array(
		array(
			'quote' => 'Disiplin dan rasa tanggung jawab yang saya dapat di SMA Hang Tuah 5 masih saya bawa sampai sekarang, baik saat kuliah maupun saat bekerja bersama tim.',
			'name' => 'Farhan Aditya',
			'meta' => 'Angkatan 2018',
			'photo' => content_url('uploads/2026/11/alumni-farhan.jpg'),
			'badge' => 'FA',
		),
		array(
			'quote' => 'Kebersamaan taruna dan pembinaan karakter membuat saya lebih siap memimpin, berbicara di depan umum, dan bekerja sama dalam organisasi.',
			'name' => 'Nadia Putri',
			'meta' => 'Angkatan 2020',
			'photo' => content_url('uploads/2026/11/alumni-nadia.jpg'),
			'badge' => 'NP',
		),
		array(
			'quote' => 'Guru yang peduli dan program pembinaan di sekolah ini membantu saya menemukan arah, menjaga semangat belajar, dan percaya diri setelah lulus.',
			'name' => 'Rizky Pratama',
			'meta' => 'Angkatan 2022',
			'photo' => content_url('uploads/2026/11/alumni-rizky.jpg'),
			'badge' => 'RP',
		),
	);
	$q = new WP_Query(array(
		'category_name' => 'testimoni',
		'posts_per_page' => 3,
		'post_status' => 'publish',
		'ignore_sticky_posts' => true,
	));
	if (!$q->have_posts()) {
		wp_reset_postdata();
		return $defaults;
	}
	$items = array();
	while ($q->have_posts()) {
		$q->the_post();
		$quote = get_the_excerpt();
		if ($quote === '') {
			$quote = wp_trim_words(wp_strip_all_tags(get_the_content()), 36, '…');
		}
		$meta = trim((string) get_post_meta(get_the_ID(), 'angkatan', true));
		if ($meta === '') {
			$tags = get_the_tags();
			$meta = ($tags && !is_wp_error($tags)) ? $tags[0]->name : 'Alumni';
		}
		$name = get_the_title();
		$items[] = array(
			'quote' => $quote,
			'name' => $name,
			'meta' => $meta,
			'photo' => get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: '',
			'badge' => smahatma_testimoni_badge($name, $meta),
		);
	}
	wp_reset_postdata();
	return $items;
}

add_action('init', function () {
	if (!term_exists('testimoni', 'category')) {
		wp_insert_term('Testimoni', 'category', array('slug' => 'testimoni'));
	}
});

add_filter('get_the_archive_title', function ($title) {
	if (is_category('prestasi')) {
		return 'Prestasi';
	}
	if (is_category('gallery')) {
		return 'Galeri';
	}
	return $title;
});

add_filter('get_the_archive_description', function ($description) {
	if (is_category('prestasi') && trim(wp_strip_all_tags((string) $description)) === '') {
		return 'Kumpulan prestasi taruna SMA Hang Tuah 5 Sidoarjo.';
	}
	if (is_category('gallery') && trim(wp_strip_all_tags((string) $description)) === '') {
		return 'Dokumentasi kegiatan taruna SMA Hang Tuah 5 Sidoarjo.';
	}
	return $description;
});

function smahatma_is_detail_page() {
	if (!is_singular()) {
		return false;
	}
	$slug = get_post_field('post_name', get_queried_object_id());
	$slugs = array(
		'selamat-datang-sma-hang-tuah-5',
		'laboratorium-kepemimpinan',
		'study-club',
		'program-kesamaptaan',
		'bimbingan-belajar-perguruan-tinggi-kedinasan-tni-polri',
	);
	return in_array($slug, $slugs, true);
}

add_filter('body_class', function ($classes) {
	if (smahatma_is_detail_page()) {
		$classes[] = 'smahatma-detail';
	}
	if (is_singular('post') && in_category('berita')) {
		$classes[] = 'smahatma-berita';
	}
	return $classes;
});

function smahatma_berita_date_label() {
	$bulan = array('Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
	$month = (int) get_the_date('n');
	return get_the_date('j') . ' ' . $bulan[$month - 1] . ' ' . get_the_date('Y');
}

function smahatma_berita_terkait_html() {
	$q = new WP_Query(array(
		'category_name' => 'berita',
		'posts_per_page' => 6,
		'post__not_in' => array(get_the_ID()),
		'post_status' => 'publish',
		'ignore_sticky_posts' => true,
	));
	if (!$q->have_posts()) {
		wp_reset_postdata();
		return '';
	}
	ob_start();
	?>
	<section class="berita-terkait" aria-label="Berita terkait">
		<h2>Berita Terkait</h2>
		<div class="berita-terkait__grid">
			<?php while ($q->have_posts()) : $q->the_post(); ?>
				<a class="berita-terkait__card" href="<?php echo esc_url(get_permalink()); ?>">
					<?php if (has_post_thumbnail()) : ?>
						<?php echo get_the_post_thumbnail(get_the_ID(), 'medium_large', array('alt' => '')); ?>
					<?php endif; ?>
					<span class="berita-terkait__body">
						<span class="berita-terkait__date"><?php echo esc_html(smahatma_berita_date_label()); ?></span>
						<span class="berita-terkait__title"><?php echo esc_html(get_the_title()); ?></span>
					</span>
				</a>
			<?php endwhile; ?>
		</div>
	</section>
	<?php
	wp_reset_postdata();
	return ob_get_clean();
}

add_filter('the_content', function ($content) {
	if (!is_singular('post') || !in_the_loop() || !is_main_query() || !has_category('berita', get_the_ID())) {
		return $content;
	}
	$image = get_the_post_thumbnail(get_the_ID(), 'large', array('class' => 'berita-single__photo'));
	$media = $image ? '<figure class="berita-single__media">' . $image . '</figure>' : '';
	$meta = '<p class="berita-single__meta"><time datetime="' . esc_attr(get_the_date('c')) . '">' . esc_html(smahatma_berita_date_label()) . '</time><span>Oleh ' . esc_html(get_the_author()) . '</span></p>';
	return $meta . $media . $content . smahatma_berita_terkait_html();
}, 8);

function smahatma_is_berita_single() {
	return is_singular('post') && in_category('berita');
}

add_filter('comment_form_default_fields', function ($fields) {
	if (!smahatma_is_berita_single()) {
		return $fields;
	}
	$commenter = wp_get_current_commenter();
	$req = (bool) get_option('require_name_email');
	$required = $req ? ' required' : '';
	$star = $req ? ' <span class="required" aria-hidden="true">*</span>' : '';
	$fields['author'] = '<p class="comment-form-author"><label for="author">Nama' . $star . '</label><input id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . '" maxlength="245" autocomplete="name" placeholder="Nama lengkap"' . $required . '></p>';
	$fields['email'] = '<p class="comment-form-email"><label for="email">Email' . $star . '</label><input id="email" name="email" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" maxlength="100" aria-describedby="email-notes" autocomplete="email" placeholder="nama@email.com"' . $required . '></p>';
	$fields['url'] = '<p class="comment-form-url"><label for="url">Situs web</label><input id="url" name="url" type="url" value="' . esc_attr($commenter['comment_author_url']) . '" maxlength="200" autocomplete="url" placeholder="https:// (opsional)"></p>';
	if (isset($fields['cookies'])) {
		$fields['cookies'] = '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"><label for="wp-comment-cookies-consent">Simpan nama dan email saya di browser ini untuk komentar berikutnya.</label></p>';
	}
	return $fields;
});

add_filter('comment_form_defaults', function ($defaults) {
	if (!smahatma_is_berita_single()) {
		return $defaults;
	}
	$defaults['title_reply'] = 'Tinggalkan Komentar';
	$defaults['title_reply_to'] = 'Balas %s';
	$defaults['cancel_reply_link'] = 'Batalkan balasan';
	$defaults['label_submit'] = 'Kirim Komentar';
	$defaults['comment_notes_before'] = '<p class="comment-notes"><span id="email-notes">Alamat email tidak akan dipublikasikan.</span> Ruas bertanda <span class="required" aria-hidden="true">*</span>&nbsp;wajib diisi.</p>';
	$defaults['comment_field'] = '<p class="comment-form-comment"><label for="comment">Komentar <span class="required" aria-hidden="true">*</span></label><textarea id="comment" name="comment" cols="45" rows="6" maxlength="65525" required placeholder="Tulis komentar Anda di sini"></textarea></p>';
	$defaults['must_log_in'] = '<p class="must-log-in">Anda harus <a href="' . esc_url(wp_login_url(get_permalink())) . '">masuk</a> untuk mengirim komentar.</p>';
	$user = wp_get_current_user();
	if ($user->exists()) {
		$defaults['logged_in_as'] = '<p class="logged-in-as">Masuk sebagai ' . esc_html($user->display_name) . '. <a href="' . esc_url(get_edit_user_link()) . '">Ubah profil</a>. <a href="' . esc_url(wp_logout_url(get_permalink())) . '">Keluar?</a></p>';
	}
	return $defaults;
});

function smahatma_spmb_form_url() {
	return 'https://docs.google.com/forms/d/e/1FAIpQLSeZ6JAvkMA8aUhcrsbj-11hC2X_ka-misiggikyAwrxr6--3Q/viewform';
}

add_action('get_footer', function () {
	$form = smahatma_spmb_form_url();
	$photo = content_url('uploads/2026/11/taruna-group-full.jpg');
	?>
	<section class="spmb-banner" aria-label="Daftar Taruna">
		<img class="spmb-banner__bg" src="<?php echo esc_url($photo); ?>?v=5" alt="Tiga taruna SMA Hang Tuah 5 Sidoarjo" width="1280" height="720">
		<div class="spmb-banner__inner">
			<div class="spmb-banner__copy">
				<p class="spmb-banner__kicker">SMA Hang Tuah 5 Sidoarjo</p>
				<p class="spmb-banner__title">Daftar Taruna</p>
				<p class="spmb-banner__slogan">Bergabunglah bersama kami. Jadilah taruna berkarakter, berprestasi, dan berwawasan bahari.</p>
				<a class="spmb-banner__cta" href="<?php echo esc_url($form); ?>" target="_blank" rel="noopener noreferrer">Daftar Sekarang</a>
			</div>
		</div>
	</section>
	<div class="spmb-popup" id="spmb-popup" hidden>
		<div class="spmb-popup__backdrop" data-spmb-close></div>
		<div class="spmb-popup__dialog" role="dialog" aria-modal="true" aria-labelledby="spmb-popup-title">
			<button class="spmb-popup__close" type="button" data-spmb-close aria-label="Tutup">×</button>
			<img class="spmb-popup__photo" src="<?php echo esc_url($photo); ?>?v=5" alt="Taruna SMA Hang Tuah 5 Sidoarjo">
			<div class="spmb-popup__body">
				<p class="spmb-popup__kicker">SPMB</p>
				<h2 id="spmb-popup-title">Penerimaan Taruna SMA Hang Tuah 5</h2>
				<p>Daftarkan putra-putri Anda menjadi taruna SMA Hang Tuah 5 Sidoarjo. Isi formulir SPMB untuk memulai pendaftaran.</p>
				<a class="spmb-popup__cta" href="<?php echo esc_url($form); ?>" target="_blank" rel="noopener noreferrer">Daftar Sekarang</a>
			</div>
		</div>
	</div>
	<?php
}, 5);

add_action('wp_footer', function () {
	$berita = is_front_page() ? smahatma_berita_items(5) : array();
	$berita_feature = $berita ? $berita[0] : null;
	$berita_slides = array_slice($berita, 0, 4);
	if ($berita_feature) :
		?>
		<section class="berita-box" aria-label="Berita terbaru" hidden>
			<a class="berita-feature" href="<?php echo esc_url($berita_feature['url']); ?>">
				<?php if ($berita_feature['image']) : ?>
					<img src="<?php echo esc_url($berita_feature['image']); ?>" alt="<?php echo esc_attr($berita_feature['title']); ?>">
				<?php endif; ?>
				<span class="berita-feature__body">
					<span class="berita-feature__meta">
						<span class="berita-feature__date"><?php echo esc_html($berita_feature['date']); ?></span>
						<span class="berita-feature__author">Oleh <?php echo esc_html($berita_feature['author']); ?></span>
					</span>
					<span class="berita-feature__title"><?php echo esc_html($berita_feature['title']); ?></span>
					<span class="berita-feature__excerpt"><?php echo esc_html($berita_feature['excerpt']); ?></span>
					<span class="berita-feature__more">Baca selengkapnya</span>
				</span>
			</a>
			<div class="berita-slider">
				<div class="berita-slider__viewport">
					<div class="berita-slider__track">
						<?php foreach ($berita_slides as $slide) : ?>
							<a class="berita-row" href="<?php echo esc_url($slide['url']); ?>">
								<span class="berita-row__thumb">
									<?php if ($slide['image']) : ?>
										<img src="<?php echo esc_url($slide['image']); ?>" alt="">
									<?php endif; ?>
								</span>
								<span class="berita-row__body">
									<span class="berita-row__date"><?php echo esc_html($slide['date']); ?></span>
									<span class="berita-row__title"><?php echo esc_html($slide['title']); ?></span>
									<span class="berita-row__excerpt"><?php echo esc_html($slide['excerpt']); ?></span>
									<span class="berita-row__author">Oleh <?php echo esc_html($slide['author']); ?></span>
								</span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	endif;
	$galeri = is_front_page() ? smahatma_galeri_items(5) : array();
	if ($galeri) :
		?>
		<div class="galeri-mosaic" hidden>
			<?php foreach ($galeri as $foto) : ?>
				<a class="galeri-card" href="<?php echo esc_url($foto['url']); ?>">
					<img src="<?php echo esc_url($foto['image']); ?>" alt="<?php echo esc_attr($foto['caption'] !== '' ? $foto['caption'] : 'Galeri SMA Hang Tuah 5 Sidoarjo'); ?>">
					<?php if ($foto['caption'] !== '') : ?>
						<span class="galeri-card__cap"><?php echo esc_html($foto['caption']); ?></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
	endif;
	$testimoni = is_front_page() ? smahatma_testimoni_items() : array();
	if ($testimoni) :
		?>
		<section class="testimoni" id="testimoni-alumni" aria-label="Testimoni alumni" hidden>
			<div class="testimoni__head">
				<h2 class="testimoni__title">Testimoni Alumni</h2>
				<p class="testimoni__lead">Pengalaman taruna setelah lulus dari SMA Hang Tuah 5 Sidoarjo.</p>
			</div>
			<div class="testimoni__slider">
				<div class="testimoni__viewport">
					<div class="testimoni__track">
				<?php foreach ($testimoni as $item) : ?>
					<article class="testimoni-card">
						<span class="testimoni-card__mark" aria-hidden="true">“</span>
						<p class="testimoni-card__quote"><?php echo esc_html($item['quote']); ?></p>
						<div class="testimoni-card__person">
							<?php if (!empty($item['photo'])) : ?>
								<img class="testimoni-card__photo" src="<?php echo esc_url($item['photo']); ?>" alt="<?php echo esc_attr($item['name']); ?>" width="64" height="64">
							<?php else : ?>
								<span class="testimoni-card__badge"><?php echo esc_html($item['badge']); ?></span>
							<?php endif; ?>
							<span>
								<strong class="testimoni-card__name"><?php echo esc_html($item['name']); ?></strong>
								<span class="testimoni-card__meta"><?php echo esc_html($item['meta']); ?></span>
							</span>
						</div>
					</article>
				<?php endforeach; ?>
					</div>
				</div>
				<div class="testimoni__controls">
					<button type="button" class="testimoni__arrow" data-dir="-1" aria-label="Testimoni sebelumnya">‹</button>
					<div class="testimoni__dots">
						<?php foreach ($testimoni as $i => $item) : ?>
							<button type="button" class="testimoni__dot<?php echo $i === 0 ? ' is-active' : ''; ?>" data-index="<?php echo (int) $i; ?>" aria-label="<?php echo esc_attr($item['name']); ?>"></button>
						<?php endforeach; ?>
					</div>
					<button type="button" class="testimoni__arrow" data-dir="1" aria-label="Testimoni berikutnya">›</button>
				</div>
			</div>
		</section>
		<?php
	endif;
	$prestasi = is_front_page() ? smahatma_prestasi_items(4) : array();
	if ($prestasi) :
		?>
		<div class="prestasi-grid" hidden>
			<?php foreach ($prestasi as $item) : ?>
				<a class="prestasi-card" href="<?php echo esc_url($item['url']); ?>">
					<span class="prestasi-card__media">
						<?php if ($item['image']) : ?>
							<img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($item['title']); ?>">
						<?php endif; ?>
					</span>
					<span class="prestasi-card__body">
						<span class="prestasi-card__date"><?php echo esc_html($item['date']); ?></span>
						<span class="prestasi-card__title"><?php echo esc_html($item['title']); ?></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
	endif;
	?>
	<style id="smahatma-site-ui-css">
		/* Di atas halaman: navbar transparan */
		.header-navbar,
		.header-navbar.elementor-sticky,
		.header-navbar.elementor-sticky--active,
		.header-navbar.elementor-sticky--effects,
		.elementor-77 .elementor-element.elementor-element-5a73bc3.header-navbar,
		.elementor-77 .elementor-element.elementor-element-5a73bc3.header-navbar.elementor-sticky--active,
		.elementor-77 .elementor-element.elementor-element-5a73bc3.header-navbar.elementor-sticky--effects{
			background: linear-gradient(
				180deg,
				rgba(8,49,120,.78) 0%,
				rgba(8,49,120,.38) 58%,
				rgba(8,49,120,0) 100%
			) !important;
			background-color: transparent !important;
			box-shadow: none !important;
		}
		/* Garis navbar: default TIDAK tampil */
		.header-navbar,
		.header-navbar.elementor-sticky,
		.header-navbar.elementor-sticky--active,
		.header-navbar.elementor-sticky--effects,
		.elementor-77 .elementor-element.elementor-element-5a73bc3.header-navbar,
		.elementor-77 .elementor-element.elementor-element-5a73bc3.header-navbar.elementor-sticky--active,
		.elementor-77 .elementor-element.elementor-element-5a73bc3.header-navbar.elementor-sticky--effects{
			border-bottom-width: 0 !important;
			border-bottom-style: none !important;
			border-bottom-color: transparent !important;
		}
		/* Saat scroll: warna solid + garis oranye */
		.header-navbar.is-scrolled,
		.header-navbar.elementor-sticky.is-scrolled,
		.header-navbar.elementor-sticky--active.is-scrolled,
		.header-navbar.elementor-sticky--effects.is-scrolled,
		.elementor-77 .elementor-element.elementor-element-5a73bc3.header-navbar.is-scrolled,
		.elementor-77 .elementor-element.elementor-element-5a73bc3.header-navbar.elementor-sticky--active.is-scrolled,
		.elementor-77 .elementor-element.elementor-element-5a73bc3.header-navbar.elementor-sticky--effects.is-scrolled{
			background: #0A3D91 !important;
			background-color: #0A3D91 !important;
			background-image: none !important;
			box-shadow: 0 8px 25px rgba(0,0,0,.15) !important;
			border-bottom: 3px solid #F59E0B !important;
		}
		/* Halaman menu: solid sejak awal, garis oranye tetap ada */
		body:not(.home) .header-navbar,
		body:not(.home) .header-navbar.elementor-sticky,
		body:not(.home) .header-navbar.elementor-sticky--active,
		body:not(.home) .header-navbar.elementor-sticky--effects,
		body:not(.home) .elementor-77 .elementor-element.elementor-element-5a73bc3.header-navbar,
		body:not(.home) .elementor-77 .elementor-element.elementor-element-5a73bc3.header-navbar.elementor-sticky--active,
		body:not(.home) .elementor-77 .elementor-element.elementor-element-5a73bc3.header-navbar.elementor-sticky--effects{
			background: #0A3D91 !important;
			background-color: #0A3D91 !important;
			background-image: none !important;
			box-shadow: 0 8px 25px rgba(0,0,0,.15) !important;
			border-bottom: 3px solid #F59E0B !important;
		}
		/* Spacer sticky: jangan tampilkan garis */
		.header-navbar.elementor-sticky__spacer,
		.header-navbar.elementor-sticky__spacer.is-scrolled{
			border-bottom: 0 !important;
			box-shadow: none !important;
		}
		/* Tidak ada garis inline di teks brand */
		.header-navbar .elementor-heading-title,
		.header-navbar .elementor-heading-title span,
		.logo-area .elementor-heading-title{
			text-decoration: none !important;
			border-bottom: 0 !important;
			box-shadow: none !important;
		}
		.header-navbar .elementor-heading-title::before,
		.header-navbar .elementor-heading-title::after,
		.logo-area .elementor-heading-title::before,
		.logo-area .elementor-heading-title::after{
			content: none !important;
			display: none !important;
			border: 0 !important;
			background: none !important;
			height: 0 !important;
			width: 0 !important;
		}

		/* Footer 4 kolom sejajar */
		.footer-4col-row > .e-con-inner{
			display: flex !important;
			flex-direction: row !important;
			flex-wrap: nowrap !important;
			align-items: flex-start !important;
			justify-content: space-between !important;
			gap: 24px !important;
			width: 100% !important;
		}
		.footer-4col-row > .e-con-inner > .e-con{
			flex: 1 1 0 !important;
			width: 25% !important;
			max-width: 25% !important;
			min-width: 0 !important;
		}
		@media (max-width: 1024px){
			.footer-4col-row > .e-con-inner{
				flex-wrap: wrap !important;
			}
			.footer-4col-row > .e-con-inner > .e-con{
				flex: 1 1 calc(50% - 12px) !important;
				width: calc(50% - 12px) !important;
				max-width: calc(50% - 12px) !important;
			}
		}
		@media (max-width: 767px){
			.footer-4col-row > .e-con-inner > .e-con{
				flex: 1 1 100% !important;
				width: 100% !important;
				max-width: 100% !important;
			}
		}

		<?php if (is_front_page()) : ?>
		.hero-sticky-content{width:100%;max-width:640px;z-index:5}
		.hero-sticky-content.is-fixed{
			position:fixed !important;
			left:max(24px, calc((100% - 1200px) / 2 + 80px));
			width:min(640px, calc(100% - 48px));
			z-index:900 !important;
			margin:0 !important;
			padding-top:0 !important;
		}
		@media (max-width:1024px){
			.hero-sticky-content.is-fixed{left:24px;width:calc(100% - 48px);max-width:520px}
		}
		@media (max-width:767px){
			.hero-sticky-content.is-fixed{left:16px;width:calc(100% - 32px);max-width:none}
		}
		.hero-sticky-content .elementor-heading-title{text-shadow:0 2px 18px rgba(0,0,0,.35)}
		.hero-sticky-placeholder{display:none;width:100%}
		.elementor-element.elementor-element-ddccf30{
			height:100vh !important;
			min-height:100vh !important;
			max-height:none !important;
		}
		@supports (height:100dvh){
			.elementor-element.elementor-element-ddccf30{
				height:100dvh !important;
				min-height:100dvh !important;
			}
		}
		.elementor-element-ddccf30 .elementor-background-video-container,
		.elementor-element-ddccf30 .elementor-background-video-hosted{
			height:100% !important;
			min-height:100% !important;
		}
		.elementor-element-ddccf30 .elementor-background-video-container video,
		.elementor-element-ddccf30 .elementor-background-video-hosted video{
			width:100% !important;
			height:100% !important;
			object-fit:cover !important;
		}
		<?php endif; ?>

		/* Section daftar taruna: foto menyatu dengan slogan, wajah utuh */
		.spmb-banner{
			position:relative;
			display:flex;
			align-items:center;
			width:100%;
			height:clamp(400px, 44vw, 500px);
			margin:0;
			padding:0;
			box-sizing:border-box;
			background:#031633;
			color:#fff;
			z-index:5;
			overflow:hidden;
		}
		.spmb-banner__bg{
			position:absolute;
			inset:0;
			width:100%;
			height:100%;
			max-width:none;
			object-fit:cover;
			object-position:center 10%;
		}
		.spmb-banner::after{
			content:"";
			position:absolute;
			inset:0;
			background:linear-gradient(90deg, #031633 0%, rgba(3,22,51,.94) 26%, rgba(8,40,110,.55) 48%, rgba(8,40,110,.05) 70%);
			pointer-events:none;
		}
		.spmb-banner__inner{
			position:relative;
			z-index:2;
			width:100%;
			max-width:1200px;
			margin:0 auto;
			padding:48px 40px;
			box-sizing:border-box;
		}
		.spmb-banner__copy{
			max-width:520px;
		}
		.spmb-banner__kicker{
			margin:0 0 10px;
			font-family:Poppins,sans-serif;
			font-size:13px;
			font-weight:700;
			letter-spacing:.18em;
			text-transform:uppercase;
			color:#F59E0B;
			line-height:1.2;
		}
		.spmb-banner__title{
			margin:0 0 10px;
			font-family:Poppins,sans-serif;
			font-size:46px;
			font-weight:800;
			line-height:1.02;
			color:#fff;
		}
		.spmb-banner__slogan{
			margin:0;
			font-family:Poppins,sans-serif;
			font-size:18px;
			font-weight:500;
			line-height:1.5;
			color:rgba(255,255,255,.94);
		}
		.spmb-banner__cta{
			display:inline-flex;
			align-items:center;
			justify-content:center;
			height:52px;
			margin-top:22px;
			padding:0 26px;
			border-radius:999px;
			background:#F59E0B;
			color:#0A2540 !important;
			font-family:Poppins,sans-serif;
			font-size:15px;
			font-weight:700;
			text-decoration:none !important;
			white-space:nowrap;
			box-shadow:0 8px 18px rgba(0,0,0,.18);
		}
		.spmb-banner__cta:hover{
			background:#ffb703;
			color:#0A2540 !important;
		}
		@media (max-width:860px){
			.spmb-banner{height:clamp(360px, 48vw, 440px)}
			.spmb-banner__bg{object-position:center 6%}
			.spmb-banner__title{font-size:36px}
			.spmb-banner__copy{max-width:420px}
			.spmb-banner::after{
				background:linear-gradient(90deg, #031633 0%, rgba(3,22,51,.92) 34%, rgba(8,40,110,.35) 62%, rgba(8,40,110,0) 100%);
			}
		}
		@media (max-width:767px){
			.spmb-banner{
				display:block;
				height:auto;
				min-height:0;
			}
			.spmb-banner__bg{
				position:relative;
				inset:auto;
				display:block;
				width:100%;
				height:auto;
				aspect-ratio:16/9;
				object-fit:cover;
				object-position:center 22%;
			}
			.spmb-banner::after{display:none}
			.spmb-banner__inner{
				margin-top:-40px;
				padding:28px 18px 24px;
				background:linear-gradient(180deg, rgba(3,22,51,0) 0%, #031633 40px);
			}
			.spmb-banner__copy{max-width:none}
			.spmb-banner__title{font-size:32px}
			.spmb-banner__slogan{font-size:15px}
			.spmb-banner__cta{width:100%}
		}
		.spmb-popup{
			position:fixed;
			inset:0;
			z-index:100010;
			display:flex;
			align-items:center;
			justify-content:center;
			padding:20px;
			box-sizing:border-box;
		}
		.spmb-popup[hidden]{display:none}
		.spmb-popup__backdrop{
			position:absolute;
			inset:0;
			background:rgba(3,16,40,.62);
		}
		.spmb-popup__dialog{
			position:relative;
			z-index:1;
			width:min(480px, 100%);
			overflow:hidden;
			border-radius:22px;
			background:#fff;
			box-shadow:0 24px 60px rgba(3,16,40,.35);
		}
		.spmb-popup__photo{
			display:block;
			width:100%;
			height:190px;
			object-fit:cover;
			object-position:center 18%;
		}
		.spmb-popup__close{
			position:absolute;
			top:12px;
			right:12px;
			width:36px;
			height:36px;
			border:0;
			border-radius:50%;
			background:rgba(3,22,51,.72);
			color:#fff;
			font-size:24px;
			line-height:1;
			cursor:pointer;
		}
		.spmb-popup__body{padding:22px 22px 24px}
		.spmb-popup__kicker{
			margin:0 0 6px;
			font-family:Poppins,sans-serif;
			font-size:13px;
			font-weight:700;
			letter-spacing:.16em;
			color:#C9890B;
		}
		.spmb-popup__body h2{
			margin:0 0 8px;
			font-family:Poppins,sans-serif;
			font-size:26px;
			font-weight:800;
			line-height:1.25;
			color:#0A2540;
		}
		.spmb-popup__body p{
			margin:0;
			font-family:Poppins,sans-serif;
			font-size:15px;
			line-height:1.6;
			color:#24344d;
		}
		.spmb-popup__cta{
			display:flex;
			align-items:center;
			justify-content:center;
			height:48px;
			margin-top:16px;
			border-radius:999px;
			background:#F59E0B;
			color:#0A2540 !important;
			font-family:Poppins,sans-serif;
			font-size:15px;
			font-weight:700;
			text-decoration:none !important;
		}
		.spmb-popup__cta:hover{background:#ffb703; color:#0A2540 !important}
		@media (max-width:700px){
			.spmb-popup{padding:16px}
			.spmb-popup__photo{height:160px; object-position:center 22%}
			.spmb-popup__body{padding:18px 16px 20px}
			.spmb-popup__body h2{font-size:22px}
		}

		/* Tidak ada geser kiri-kanan */
		html, body{
			overflow-x:hidden !important;
			max-width:100%;
		}
		.elementor-background-video-container,
		.elementor-background-video-embed,
		.swiper,
		.elementor-main-swiper,
		.e-loop-container{
			max-width:100%;
			overflow:hidden;
		}
		/* Tampilan mobile seluruh halaman */
		video{max-width:100%}
		.elementor-widget-image img,
		.elementor-widget-theme-post-featured-image img,
		.elementor-widget-image-carousel img{max-width:100%; height:auto}
		@media (max-width:767px){
			html, body{overflow-x:clip}
			.header-navbar,
			.header-navbar.elementor-sticky--active,
			.header-navbar.elementor-sticky--effects{
				min-height:72px !important;
				padding-left:10px !important;
				padding-right:10px !important;
			}
			.header-navbar .elementor-heading-title{font-size:13px !important; line-height:1.05 !important}
			.logo-area img, .header-navbar img{max-height:54px !important; width:auto !important}
			.hero-sticky-content,
			.hero-sticky-content.is-fixed{
				left:16px !important;
				width:calc(100% - 32px) !important;
				max-width:none !important;
			}
			.hero-sticky-content .elementor-heading-title{
				font-size:clamp(28px, 8.2vw, 36px) !important;
				line-height:1.15 !important;
			}
			.hero-sticky-content .elementor-button{width:100%}
			.e-con, .elementor-section, .elementor-container{max-width:100%}
			.elementor-widget-video iframe,
			.elementor-custom-embed iframe{max-width:100%}
			.footer-4col-row{padding-left:16px !important; padding-right:16px !important}
			.footer-4col-row .elementor-heading-title{font-size:18px !important}
		}

		/* Berita terbaru: kotak, kiri sorotan, kanan slider */
		.elementor-element-fffa756{
			padding-bottom:0 !important;
		}
		.elementor-element-3c4e567{
			box-sizing:border-box !important;
			width:calc(100% + 20px) !important;
			max-width:none !important;
			margin-left:-10px !important;
			margin-right:-10px !important;
			margin-bottom:0 !important;
			padding-left:0 !important;
			padding-right:0 !important;
			padding-bottom:0 !important;
			background:#fff !important;
		}
		.elementor-element-001292b .elementor-heading-title{
			font-family:Poppins,sans-serif !important;
			font-size:34px !important;
			font-weight:800 !important;
			letter-spacing:-.02em !important;
			color:#0A2540 !important;
		}
		.elementor-element-962fa45{margin-top:-6px !important; margin-bottom:8px !important}
		.elementor-element-962fa45 .elementor-divider__element{display:none !important}
		.elementor-element-962fa45 .elementor-divider-separator{
			display:block !important;
			width:56px !important;
			border-top:3px solid #F59E0B !important;
			margin:0 auto !important;
		}
		.elementor-element-4ec5f46{display:none !important}
		.berita-box{
			display:grid;
			grid-template-columns:minmax(0,1.35fr) minmax(260px,1fr);
			gap:14px;
			width:min(1140px, calc(100% - 32px));
			margin:8px auto 4px;
			padding:14px;
			background:#fff;
			border:1px solid #E6ECF5;
			border-radius:24px;
			box-shadow:0 16px 40px rgba(10,37,64,.1) !important;
			box-sizing:border-box;
		}
		.berita-feature{
			position:relative;
			display:block;
			height:100%;
			min-height:0;
			border-radius:18px;
			overflow:hidden;
			background:#0A2540;
			box-shadow:0 12px 28px rgba(10,37,64,.16) !important;
			text-decoration:none !important;
		}
		.berita-feature img{
			position:absolute;
			inset:0;
			width:100%;
			height:100%;
			object-fit:cover;
			object-position:center 18%;
		}
		.berita-feature__body{
			position:absolute;
			left:0; right:0; bottom:0;
			z-index:1;
			display:flex;
			flex-direction:column;
			gap:6px;
			padding:48px 18px 16px;
			background:linear-gradient(180deg, rgba(3,22,51,0) 0%, rgba(3,22,51,.9) 55%);
		}
		.berita-feature__meta{
			display:flex;
			flex-wrap:wrap;
			gap:8px 14px;
			align-items:center;
		}
		.berita-feature__date,
		.berita-row__date{
			font-family:Poppins,sans-serif;
			font-size:12px;
			font-weight:700;
			letter-spacing:.04em;
			text-transform:uppercase;
			color:#F59E0B;
		}
		.berita-feature__author{
			font-family:Poppins,sans-serif;
			font-size:12px;
			font-weight:600;
			color:rgba(255,255,255,.86);
		}
		.berita-feature__title{
			font-family:Poppins,sans-serif;
			font-size:22px;
			font-weight:800;
			line-height:1.2;
			color:#fff;
		}
		.berita-feature__excerpt{
			font-family:Poppins,sans-serif;
			font-size:14px;
			font-weight:500;
			line-height:1.5;
			color:rgba(255,255,255,.9);
			display:-webkit-box;
			-webkit-line-clamp:2;
			-webkit-box-orient:vertical;
			overflow:hidden;
		}
		.berita-feature__more{
			font-family:Poppins,sans-serif;
			font-size:13px;
			font-weight:700;
			color:#fff;
		}
		.berita-slider{min-width:0}
		.berita-slider__viewport{
			height:auto;
			overflow:hidden;
			padding:6px 6px 10px;
			margin:-6px -6px -10px;
			box-sizing:content-box;
		}
		.berita-slider__track{
			display:flex;
			flex-direction:column;
			gap:8px;
		}
		.berita-row{
			display:grid;
			grid-template-columns:120px minmax(0,1fr);
			gap:10px;
			align-items:center;
			min-height:0;
			flex:0 0 auto;
			padding:8px;
			border-radius:16px;
			background:#fff;
			box-shadow:0 8px 20px rgba(10,37,64,.12) !important;
			box-sizing:border-box;
			text-decoration:none !important;
		}
		.berita-row__thumb{
			display:block;
			width:120px;
			aspect-ratio:4 / 3;
			height:auto;
			min-height:0;
			border-radius:12px;
			overflow:hidden;
			background:#12315f;
		}
		.berita-row__thumb img{
			width:100%;
			height:100%;
			object-fit:cover;
			object-position:center 20%;
			display:block;
		}
		.berita-row__body{display:flex; flex-direction:column; gap:3px; min-width:0}
		.berita-row__title{
			font-family:Poppins,sans-serif;
			font-size:15px;
			font-weight:700;
			line-height:1.35;
			color:#0A2540;
			display:-webkit-box;
			-webkit-line-clamp:2;
			-webkit-box-orient:vertical;
			overflow:hidden;
		}
		.berita-row__excerpt{
			font-family:Poppins,sans-serif;
			font-size:13px;
			font-weight:500;
			line-height:1.45;
			color:#5C6B82;
			display:-webkit-box;
			-webkit-line-clamp:1;
			-webkit-box-orient:vertical;
			overflow:hidden;
		}
		.berita-row__author{
			font-family:Poppins,sans-serif;
			font-size:12px;
			font-weight:600;
			color:#0A3D91;
		}
		.berita-row:hover{box-shadow:0 12px 24px rgba(10,37,64,.18) !important}
		.elementor-element-bfa893e{margin-top:22px !important}
		.elementor-element-bfa893e .elementor-button{
			background:#0A3D91 !important;
			color:#fff !important;
			fill:#fff !important;
			border:0 !important;
			border-radius:999px !important;
			padding:13px 22px !important;
			font-family:Poppins,sans-serif !important;
			font-size:14px !important;
			font-weight:700 !important;
		}
		.elementor-element-bfa893e .elementor-button:hover{
			background:#F59E0B !important;
			color:#0A2540 !important;
			fill:#0A2540 !important;
		}
		.elementor-element-0208fc9{padding-top:28px !important; padding-bottom:6px !important}
		.elementor-element-459872c .elementor-heading-title{
			font-family:Poppins,sans-serif !important;
			font-size:34px !important;
			font-weight:800 !important;
			letter-spacing:-.02em !important;
			text-transform:none !important;
			color:#0A2540 !important;
		}
		.elementor-element-459872c .elementor-heading-title::after{
			content:"";
			display:block;
			width:56px;
			height:3px;
			margin:10px auto 0;
			border-radius:999px;
			background:#F59E0B;
		}
		.elementor-element-1613377,
		.elementor-element-743025e{display:none !important}
		.galeri-mosaic{
			display:grid;
			grid-template-columns:1.4fr 1fr 1fr;
			grid-template-rows:168px 168px;
			gap:12px;
			width:min(1140px, calc(100% - 8px));
			margin:6px auto 16px;
		}
		.galeri-card{
			position:relative;
			display:block;
			min-width:0;
			min-height:0;
			border-radius:18px;
			overflow:hidden;
			background:#12315f;
			box-shadow:0 12px 28px rgba(10,37,64,.14) !important;
			text-decoration:none !important;
		}
		.galeri-card:first-child{grid-row:1 / span 2}
		.galeri-card img{
			width:100%;
			height:100%;
			object-fit:cover;
			object-position:center;
			display:block;
			transform:scale(1.02);
			transition:transform .5s ease;
		}
		.galeri-card:hover img{transform:scale(1.08)}
		.galeri-card__cap{
			position:absolute;
			left:0;
			right:0;
			bottom:0;
			padding:36px 14px 12px;
			background:linear-gradient(180deg, rgba(3,22,51,0), rgba(3,22,51,.84));
			color:#fff;
			font-family:Poppins,sans-serif;
			font-size:14px;
			font-weight:700;
			line-height:1.3;
		}
		.elementor-element-772e7bb{margin-top:4px !important}
		.elementor-element-772e7bb .elementor-button{
			background:#0A3D91 !important;
			color:#fff !important;
			fill:#fff !important;
			border:0 !important;
			border-radius:999px !important;
			padding:13px 22px !important;
			font-family:Poppins,sans-serif !important;
			font-size:14px !important;
			font-weight:700 !important;
		}
		.elementor-element-772e7bb .elementor-button:hover{
			background:#F59E0B !important;
			color:#0A2540 !important;
			fill:#0A2540 !important;
		}
		.elementor-element-bbc0463{padding-top:12px !important; padding-bottom:8px !important}
		.elementor-element-6ace00d .elementor-heading-title{
			font-family:Poppins,sans-serif !important;
			font-size:34px !important;
			font-weight:800 !important;
			letter-spacing:-.02em !important;
			text-transform:none !important;
			color:#0A2540 !important;
		}
		.elementor-element-6ace00d .elementor-heading-title::after{
			content:"";
			display:block;
			width:56px;
			height:3px;
			margin:10px auto 0;
			border-radius:999px;
			background:#F59E0B;
		}
		.elementor-element-a0d1d47,
		.elementor-element-bfa6f88{display:none !important}
		.prestasi-grid{
			display:grid;
			grid-template-columns:repeat(4, minmax(0,1fr));
			gap:14px;
			width:min(1140px, calc(100% - 8px));
			margin:6px auto 16px;
		}
		.prestasi-card{
			display:flex;
			flex-direction:column;
			min-width:0;
			border-radius:18px;
			overflow:hidden;
			background:#fff;
			box-shadow:0 12px 28px rgba(10,37,64,.12) !important;
			text-decoration:none !important;
		}
		.prestasi-card:hover{box-shadow:0 16px 32px rgba(10,37,64,.18) !important}
		.prestasi-card__media{
			display:block;
			aspect-ratio:4 / 3;
			overflow:hidden;
			background:#12315f;
		}
		.prestasi-card__media img{
			width:100%;
			height:100%;
			object-fit:cover;
			object-position:center;
			display:block;
			transition:transform .45s ease;
		}
		.prestasi-card:hover img{transform:scale(1.06)}
		.prestasi-card__body{
			display:flex;
			flex-direction:column;
			gap:6px;
			padding:12px 14px 14px;
		}
		.prestasi-card__date{
			font-family:Poppins,sans-serif;
			font-size:12px;
			font-weight:700;
			letter-spacing:.04em;
			text-transform:uppercase;
			color:#F59E0B;
		}
		.prestasi-card__title{
			font-family:Poppins,sans-serif;
			font-size:15px;
			font-weight:700;
			line-height:1.35;
			color:#0A2540;
			display:-webkit-box;
			-webkit-line-clamp:2;
			-webkit-box-orient:vertical;
			overflow:hidden;
			min-height:2.7em;
		}
		.elementor-element-a45e712{margin-top:4px !important}
		.elementor-element-a45e712 .elementor-button{
			background:#0A3D91 !important;
			color:#fff !important;
			fill:#fff !important;
			border:0 !important;
			border-radius:999px !important;
			padding:13px 22px !important;
			font-family:Poppins,sans-serif !important;
			font-size:14px !important;
			font-weight:700 !important;
		}
		.elementor-element-a45e712 .elementor-button:hover{
			background:#F59E0B !important;
			color:#0A2540 !important;
			fill:#0A2540 !important;
		}
		.testimoni{
			box-sizing:border-box;
			width:calc(100% + 20px);
			margin:18px -10px 0;
			padding:42px 16px 36px;
			background:#0A2540;
			color:#fff;
		}
		.testimoni__head{
			max-width:680px;
			margin:0 auto 22px;
			text-align:center;
		}
		.testimoni__title{
			margin:0;
			font-family:Poppins,sans-serif;
			font-size:34px;
			font-weight:800;
			letter-spacing:-.02em;
			line-height:1.15;
			color:#fff;
		}
		.testimoni__title::after{
			content:"";
			display:block;
			width:56px;
			height:3px;
			margin:10px auto 0;
			border-radius:999px;
			background:#F59E0B;
		}
		.testimoni__lead{
			margin:12px 0 0;
			font-family:Poppins,sans-serif;
			font-size:15px;
			font-weight:500;
			line-height:1.6;
			color:rgba(255,255,255,.82);
		}
		.testimoni__slider{
			width:min(1140px, 100%);
			margin:0 auto;
		}
		.testimoni__viewport{
			overflow:hidden;
			container-type:inline-size;
		}
		.testimoni__track{
			display:flex;
			gap:14px;
			align-items:stretch;
			transition:transform .5s ease;
		}
		.testimoni-card{
			display:flex;
			flex-direction:column;
			gap:14px;
			flex:0 0 calc((100cqi - 28px) / 3);
			width:calc((100cqi - 28px) / 3);
			box-sizing:border-box;
			margin:0;
			padding:22px 18px 16px;
			border-radius:20px;
			background:#fff;
			box-shadow:0 14px 32px rgba(0,0,0,.18);
		}
		.testimoni__controls{
			display:flex;
			align-items:center;
			justify-content:center;
			gap:14px;
			margin-top:16px;
		}
		.testimoni__arrow{
			width:40px;
			height:40px;
			border:0;
			border-radius:50%;
			background:#F59E0B;
			color:#0A2540;
			font-size:26px;
			line-height:1;
			cursor:pointer;
		}
		.testimoni__dots{display:flex; gap:8px; align-items:center}
		.testimoni__dot{
			width:8px;
			height:8px;
			padding:0;
			border:0;
			border-radius:999px;
			background:rgba(255,255,255,.4);
			cursor:pointer;
		}
		.testimoni__dot.is-active{width:22px; background:#F59E0B}
		.testimoni-card__mark{
			font-family:Georgia, "Times New Roman", serif;
			font-size:46px;
			line-height:.7;
			color:#F59E0B;
		}
		.testimoni-card__quote{
			margin:0;
			flex:1;
			font-family:Poppins,sans-serif;
			font-size:15px;
			font-weight:500;
			line-height:1.6;
			color:#24344d;
		}
		.testimoni-card__person{
			display:flex;
			align-items:center;
			gap:12px;
		}
		.testimoni-card__photo,
		.testimoni-card__badge{
			display:block;
			flex:0 0 auto;
			width:64px !important;
			height:64px !important;
			max-width:64px;
			border-radius:50% !important;
			object-fit:cover;
			object-position:center 18%;
			background:#0A3D91;
		}
		.testimoni-card__badge{
			display:grid;
			place-items:center;
			color:#fff;
			font-family:Poppins,sans-serif;
			font-size:13px;
			font-weight:700;
		}
		.testimoni-card__name{
			display:block;
			font-family:Poppins,sans-serif;
			font-size:14px;
			font-weight:700;
			color:#0A2540;
		}
			.testimoni-card__meta{
			display:block;
			margin-top:2px;
			font-family:Poppins,sans-serif;
			font-size:12px;
			font-weight:500;
			color:#5C6B82;
		}
		.smahatma-detail{background:#F4F7FB}
		.smahatma-detail .elementor[data-elementor-type="wp-post"] > .e-con:first-child,
		.smahatma-detail .elementor[data-elementor-type="wp-page"] > .e-con:first-child{
			background:#0A3D91 !important;
			min-height:0 !important;
			height:auto !important;
			padding:48px 20px 72px !important;
		}
		.smahatma-detail .elementor[data-elementor-type="wp-post"] > .e-con:first-child .elementor-heading-title,
		.smahatma-detail .elementor[data-elementor-type="wp-page"] > .e-con:first-child .elementor-heading-title{
			color:#fff !important;
			font-family:Poppins,sans-serif !important;
			font-size:clamp(30px, 4vw, 42px) !important;
			font-weight:800 !important;
			text-align:center !important;
		}
		.smahatma-detail .elementor[data-elementor-type="wp-post"] > .e-con:first-child .elementor-widget-text-editor,
		.smahatma-detail .elementor[data-elementor-type="wp-page"] > .e-con:first-child .elementor-widget-text-editor,
		.smahatma-detail .elementor[data-elementor-type="wp-post"] > .e-con:first-child p,
		.smahatma-detail .elementor[data-elementor-type="wp-page"] > .e-con:first-child p{
			color:rgba(255,255,255,.88) !important;
			text-align:center;
		}
		.smahatma-detail .elementor[data-elementor-type="wp-post"] > .e-con:first-child .elementor-divider-separator,
		.smahatma-detail .elementor[data-elementor-type="wp-page"] > .e-con:first-child .elementor-divider-separator{
			border-top:3px solid #F59E0B !important;
			width:56px !important;
			margin:8px auto 0 !important;
		}
		.smahatma-detail .elementor[data-elementor-type="wp-post"] > .e-con:nth-child(2),
		.smahatma-detail .elementor[data-elementor-type="wp-page"] > .e-con:nth-child(2){
			width:min(880px, calc(100% - 32px)) !important;
			max-width:none !important;
			margin:-40px auto 48px !important;
			padding:22px !important;
			background:#fff !important;
			border-radius:24px !important;
			box-shadow:0 16px 40px rgba(10,37,64,.1) !important;
			position:relative;
			z-index:2;
			box-sizing:border-box !important;
		}
		.smahatma-detail .elementor[data-elementor-type="wp-post"] .elementor-widget-image img,
		.smahatma-detail .elementor[data-elementor-type="wp-page"] .elementor-widget-image img{
			width:100% !important;
			height:280px !important;
			object-fit:cover !important;
			border-radius:16px;
		}
		.smahatma-detail .elementor[data-elementor-type="wp-post"] .elementor-widget-text-editor,
		.smahatma-detail .elementor[data-elementor-type="wp-page"] .elementor-widget-text-editor{
			font-family:Poppins,sans-serif;
			color:#24344d;
			font-size:16px;
			line-height:1.7;
		}
		.smahatma-detail .elementor[data-elementor-type="wp-post"] .elementor-widget-text-editor ul,
		.smahatma-detail .elementor[data-elementor-type="wp-post"] .elementor-widget-text-editor ol,
		.smahatma-detail .elementor[data-elementor-type="wp-page"] .elementor-widget-text-editor ul,
		.smahatma-detail .elementor[data-elementor-type="wp-page"] .elementor-widget-text-editor ol{
			display:grid;
			gap:8px;
			margin:14px 0 0;
			padding:0;
			list-style:none;
		}
		.smahatma-detail .elementor[data-elementor-type="wp-post"] .elementor-widget-text-editor li,
		.smahatma-detail .elementor[data-elementor-type="wp-page"] .elementor-widget-text-editor li{
			margin:0;
			padding:12px 14px;
			border-radius:12px;
			background:#F4F7FB;
			font-weight:600;
			list-style:none !important;
		}
		.smahatma-detail .elementor[data-elementor-type="wp-post"] .elementor-widget-text-editor li::marker,
		.smahatma-detail .elementor[data-elementor-type="wp-page"] .elementor-widget-text-editor li::marker{
			content:none;
		}
		.smahatma-detail .elementor[data-elementor-type="wp-post"] .elementor-widget-button,
		.smahatma-detail .elementor[data-elementor-type="wp-page"] .elementor-widget-button{margin-top:8px}
		.smahatma-detail .elementor[data-elementor-type="wp-post"] .elementor-button,
		.smahatma-detail .elementor[data-elementor-type="wp-page"] .elementor-button{
			background:#0A3D91 !important;
			color:#fff !important;
			fill:#fff !important;
			border:0 !important;
			border-radius:999px !important;
			font-family:Poppins,sans-serif !important;
			font-weight:700 !important;
		}
		.smahatma-detail .elementor[data-elementor-type="wp-post"] .elementor-button:hover,
		.smahatma-detail .elementor[data-elementor-type="wp-page"] .elementor-button:hover{
			background:#F59E0B !important;
			color:#0A2540 !important;
			fill:#0A2540 !important;
		}
		@media (max-width:900px){
			.berita-box{grid-template-columns:1fr; width:calc(100% - 24px); padding:12px}
			.berita-feature{height:auto; min-height:0; aspect-ratio:16 / 9}
			.berita-feature__title{font-size:20px}
			.berita-feature__excerpt{-webkit-line-clamp:2}
			.berita-slider__viewport{height:auto}
			.elementor-element-001292b .elementor-heading-title{font-size:28px !important}
			.elementor-element-459872c .elementor-heading-title{font-size:28px !important}
			.galeri-mosaic{
				grid-template-columns:1fr 1fr;
				grid-template-rows:none;
				width:calc(100% - 8px);
			}
			.galeri-card{aspect-ratio:1}
			.galeri-card:first-child{grid-column:1 / -1; grid-row:auto; aspect-ratio:16 / 10}
			.elementor-element-6ace00d .elementor-heading-title{font-size:28px !important}
			.prestasi-grid{grid-template-columns:1fr 1fr}
			.prestasi-card__title{min-height:0}
			.testimoni{width:calc(100% + 20px); padding:32px 14px 28px}
			.testimoni__title{font-size:28px}
			.testimoni-card{flex-basis:100cqi; width:100cqi}
			body.category-prestasi .page-content{grid-template-columns:1fr}
			body.category-prestasi .page-content article.post > a{height:240px}
		}

		body.category-prestasi,
		body.category-gallery{background:#F4F7FB}
		body.category-prestasi #content.site-main,
		body.category-gallery #content.site-main{
			width:100% !important;
			max-width:none !important;
			margin:0 !important;
			padding:0 0 56px !important;
		}
		body.category-prestasi .page-header,
		body.category-gallery .page-header{
			background:#0A3D91;
			margin:0;
			padding:48px 20px 72px;
			text-align:center;
		}
		body.category-gallery .page-header{
			padding-bottom:36px;
		}
		body.category-prestasi .page-header .entry-title,
		body.category-gallery .page-header .entry-title{
			margin:0;
			color:#fff !important;
			font-family:Poppins,sans-serif;
			font-size:clamp(30px, 4vw, 42px);
			font-weight:800;
			line-height:1.2;
		}
		body.category-prestasi .page-header .entry-title::after,
		body.category-gallery .page-header .entry-title::after{
			content:"";
			display:block;
			width:56px;
			height:3px;
			margin:14px auto 0;
			border-radius:999px;
			background:#F59E0B;
		}
		body.category-prestasi .archive-description,
		body.category-gallery .archive-description{
			max-width:640px;
			margin:12px auto 0;
			color:rgba(255,255,255,.86);
			font-family:Poppins,sans-serif;
			font-size:15px;
			font-weight:500;
			line-height:1.6;
		}
		body.category-prestasi .page-content{
			display:grid;
			grid-template-columns:repeat(auto-fill, minmax(240px, 1fr));
			gap:18px;
			width:min(1140px, calc(100% - 32px));
			margin:-36px auto 0;
			position:relative;
			z-index:2;
		}
		body.category-prestasi .page-content article.post{
			display:flex;
			flex-direction:column;
			margin:0;
			overflow:hidden;
			border-radius:20px;
			background:#fff;
			box-shadow:0 14px 32px rgba(10,37,64,.1);
		}
		body.category-prestasi .page-content article.post:hover{
			box-shadow:0 18px 36px rgba(10,37,64,.16);
		}
		body.category-prestasi .page-content article.post > a{
			order:-1;
			display:flex;
			align-items:center;
			justify-content:center;
			height:280px;
			padding:14px;
			background:#F4F7FB;
			text-decoration:none !important;
		}
		body.category-prestasi .page-content article.post img{
			width:auto !important;
			max-width:100% !important;
			height:100% !important;
			object-fit:contain;
			border-radius:12px;
		}
		body.category-prestasi .prestasi-arsip__date{
			display:block;
			margin:14px 16px 0;
			color:#C9890B;
			font-family:Poppins,sans-serif;
			font-size:12px;
			font-weight:700;
			letter-spacing:.04em;
			text-transform:uppercase;
		}
		body.category-prestasi .page-content h2.entry-title{
			margin:6px 0 0;
			padding:0 16px 18px;
			font-family:Poppins,sans-serif;
			font-size:16px;
			font-weight:700;
			line-height:1.4;
		}
		body.category-prestasi .page-content h2.entry-title a{
			color:#0A2540 !important;
			text-decoration:none !important;
		}
		body.category-prestasi .page-content h2.entry-title a:hover{color:#0A3D91 !important}
		body.category-prestasi .page-content article.post > p{display:none}
		body.category-gallery .page-content{
			display:grid;
			grid-template-columns:repeat(4, minmax(0, 1fr));
			gap:16px;
			width:min(1140px, calc(100% - 32px));
			margin:28px auto 0;
			position:relative;
			z-index:2;
		}
		body.category-gallery .page-content article.post{
			display:flex;
			flex-direction:column;
			margin:0;
			overflow:hidden;
			border-radius:16px;
			background:#fff;
			box-shadow:0 10px 24px rgba(10,37,64,.1);
			cursor:pointer;
		}
		body.category-gallery .page-content article.post:hover{
			box-shadow:0 16px 32px rgba(10,37,64,.16);
		}
		body.category-gallery .page-content article.post > a{
			order:-1;
			position:relative;
			display:block;
			aspect-ratio:4 / 3;
			overflow:hidden;
			background:#E8EEF6;
			text-decoration:none !important;
		}
		body.category-gallery .page-content article.post img{
			width:100% !important;
			height:100% !important;
			object-fit:cover;
			object-position:center;
			display:block;
		}
		body.category-gallery .page-content h2.entry-title{
			margin:0;
			padding:12px 14px 14px;
			background:#fff;
			font-family:Poppins,sans-serif;
			font-size:14px;
			font-weight:700;
			line-height:1.35;
			min-height:58px;
		}
		body.category-gallery .page-content h2.entry-title a,
		body.category-gallery .page-content h2.entry-title a:hover{
			color:#0A2540 !important;
			text-decoration:none !important;
		}
		body.category-gallery .page-content article.post > p,
		body.category-gallery .page-content h2.is-filename{display:none}
		.galeri-modal{
			position:fixed;
			inset:0;
			z-index:100000;
			display:flex;
			align-items:center;
			justify-content:center;
			padding:28px 72px;
			background:rgba(3,16,36,.88);
			box-sizing:border-box;
		}
		.galeri-modal[hidden]{display:none !important}
		.galeri-modal__figure{
			display:flex;
			flex-direction:column;
			align-items:center;
			gap:12px;
			max-width:min(980px, 100%);
			margin:0;
		}
		.galeri-modal__figure img{
			max-width:100%;
			max-height:calc(100vh - 180px);
			width:auto;
			height:auto;
			object-fit:contain;
			border-radius:12px;
			background:#0A2540;
		}
		.galeri-modal__cap{
			margin:0;
			padding:6px 14px;
			border-radius:999px;
			background:rgba(10,37,64,.72);
			color:#fff;
			font-family:Poppins,sans-serif;
			font-size:16px;
			font-weight:700;
			text-align:center;
		}
		.galeri-modal__close,
		.galeri-modal__nav{
			position:absolute;
			border:0;
			border-radius:50%;
			background:#F59E0B;
			color:#0A2540;
			font-weight:700;
			cursor:pointer;
			line-height:1;
		}
		.galeri-modal__close{
			top:18px;
			right:18px;
			width:42px;
			height:42px;
			font-size:28px;
		}
		.galeri-modal__nav{
			top:50%;
			width:44px;
			height:44px;
			margin-top:-22px;
			font-size:30px;
		}
		.galeri-modal__nav--prev{left:16px}
		.galeri-modal__nav--next{right:16px}
		@media (max-width:900px){
			body.category-gallery .page-content{grid-template-columns:1fr 1fr; gap:12px}
			body.category-gallery .page-content h2.entry-title{min-height:0; font-size:13px}
			.galeri-modal{padding:64px 16px 24px}
			.galeri-modal__nav--prev{left:8px}
			.galeri-modal__nav--next{right:8px}
		}
		body.smahatma-berita{background:#F4F7FB}
		body.smahatma-berita #content.site-main{
			width:100% !important;
			max-width:none !important;
			margin:0 !important;
			padding:0 0 48px !important;
		}
		body.smahatma-berita .page-header{
			background:#0A3D91;
			margin:0;
			padding:48px 20px 36px;
			text-align:center;
		}
		body.smahatma-berita .page-header .entry-title{
			max-width:860px;
			margin:0 auto;
			color:#fff !important;
			font-family:Poppins,sans-serif;
			font-size:clamp(28px, 4vw, 40px);
			font-weight:800;
			line-height:1.25;
		}
		body.smahatma-berita .page-header .entry-title::after{
			content:"";
			display:block;
			width:56px;
			height:3px;
			margin:14px auto 0;
			border-radius:999px;
			background:#F59E0B;
		}
		body.smahatma-berita .page-content,
		body.smahatma-berita .comments-area{
			width:min(860px, calc(100% - 32px));
			margin:28px auto 0;
			padding:22px;
			background:#fff;
			border-radius:24px;
			box-shadow:0 16px 40px rgba(10,37,64,.08);
			box-sizing:border-box;
		}
		body.smahatma-berita .comments-area{margin-top:16px}
		body.smahatma-berita .berita-single__meta{
			display:flex;
			flex-wrap:wrap;
			gap:8px 16px;
			margin:0 0 14px;
			font-family:Poppins,sans-serif;
			font-size:13px;
			font-weight:700;
			color:#C9890B;
		}
		body.smahatma-berita .berita-single__meta span{
			color:#5C6B82;
			font-weight:600;
		}
		body.smahatma-berita .berita-single__media{
			display:flex;
			align-items:center;
			justify-content:center;
			margin:0 0 18px;
			border-radius:16px;
			background:#F4F7FB;
			overflow:hidden;
		}
		body.smahatma-berita .berita-single__photo{
			width:auto !important;
			max-width:100%;
			height:auto;
			max-height:520px;
			object-fit:contain;
			display:block;
		}
		body.smahatma-berita .page-content p,
		body.smahatma-berita .page-content li{
			font-family:Poppins,sans-serif;
			font-size:16px;
			line-height:1.75;
			color:#24344d;
		}
		body.smahatma-berita .berita-terkait{
			margin-top:28px;
			padding-top:20px;
			border-top:1px solid #E6ECF5;
		}
		body.smahatma-berita .berita-terkait h2{
			margin:0 0 14px;
			font-family:Poppins,sans-serif;
			font-size:22px;
			font-weight:800;
			color:#0A2540;
		}
		body.smahatma-berita .berita-terkait__grid{
			display:grid;
			grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
			gap:12px;
		}
		body.smahatma-berita .berita-terkait__card{
			display:flex;
			flex-direction:column;
			overflow:hidden;
			border-radius:14px;
			background:#F4F7FB;
			text-decoration:none !important;
			color:#0A2540 !important;
		}
		body.smahatma-berita .berita-terkait__card img{
			width:100%;
			height:140px;
			object-fit:cover;
			display:block;
		}
		body.smahatma-berita .berita-terkait__body{
			display:flex;
			flex-direction:column;
			gap:6px;
			padding:12px 12px 14px;
		}
		body.smahatma-berita .berita-terkait__date{
			color:#C9890B;
			font-family:Poppins,sans-serif;
			font-size:12px;
			font-weight:700;
		}
		body.smahatma-berita .berita-terkait__title{
			font-family:Poppins,sans-serif;
			font-size:15px;
			font-weight:700;
			line-height:1.4;
		}
		body.smahatma-berita .comment-reply-title{
			margin:0 0 8px;
			font-family:Poppins,sans-serif;
			font-size:22px;
			font-weight:800;
			line-height:1.3;
			color:#0A2540;
		}
		body.smahatma-berita .comment-reply-title::after{
			content:"";
			display:block;
			width:48px;
			height:3px;
			margin-top:10px;
			border-radius:999px;
			background:#F59E0B;
		}
		body.smahatma-berita .comment-reply-title small,
		body.smahatma-berita .comment-reply-title #cancel-comment-reply-link{
			display:inline-block;
			margin-top:8px;
			font-size:13px;
			font-weight:600;
		}
		body.smahatma-berita .comment-notes,
		body.smahatma-berita .logged-in-as,
		body.smahatma-berita .must-log-in{
			margin:0 0 16px;
			font-family:Poppins,sans-serif;
			font-size:13px;
			line-height:1.6;
			color:#5C6B82;
		}
		body.smahatma-berita .comment-form{
			display:grid;
			grid-template-columns:1fr 1fr;
			gap:14px;
		}
		body.smahatma-berita .comment-form p{margin:0}
		body.smahatma-berita .comment-form-comment,
		body.smahatma-berita .comment-form-url,
		body.smahatma-berita .comment-form-cookies-consent,
		body.smahatma-berita .form-submit{
			grid-column:1 / -1;
		}
		body.smahatma-berita .comment-form label{
			display:block;
			margin:0 0 6px;
			font-family:Poppins,sans-serif;
			font-size:13px;
			font-weight:700;
			color:#0A2540;
		}
		body.smahatma-berita .comment-form .required{color:#C2410C}
		body.smahatma-berita .comment-form input[type="text"],
		body.smahatma-berita .comment-form input[type="email"],
		body.smahatma-berita .comment-form input[type="url"],
		body.smahatma-berita .comment-form textarea{
			width:100%;
			box-sizing:border-box;
			margin:0;
			padding:12px 14px;
			border:1px solid #E1E8F2;
			border-radius:12px;
			background:#F4F7FB;
			font-family:Poppins,sans-serif;
			font-size:15px;
			line-height:1.5;
			color:#0A2540;
			outline:none;
			box-shadow:none;
		}
		body.smahatma-berita .comment-form textarea{
			min-height:140px;
			resize:vertical;
		}
		body.smahatma-berita .comment-form input:focus,
		body.smahatma-berita .comment-form textarea:focus{
			border-color:#0A3D91;
			background:#fff;
			box-shadow:0 0 0 3px rgba(10,61,145,.12);
		}
		body.smahatma-berita .comment-form-cookies-consent{
			display:flex;
			align-items:flex-start;
			gap:10px;
		}
		body.smahatma-berita .comment-form-cookies-consent input{
			width:16px;
			height:16px;
			margin:2px 0 0;
			accent-color:#0A3D91;
			flex:0 0 auto;
		}
		body.smahatma-berita .comment-form-cookies-consent label{
			margin:0;
			font-weight:500;
			line-height:1.5;
			color:#5C6B82;
		}
		body.smahatma-berita .form-submit .submit{
			appearance:none;
			border:0;
			border-radius:999px;
			padding:12px 22px;
			background:#0A3D91;
			color:#fff;
			font-family:Poppins,sans-serif;
			font-size:14px;
			font-weight:700;
			line-height:1;
			cursor:pointer;
		}
		body.smahatma-berita .form-submit .submit:hover{background:#082f70}
		@media (max-width:700px){
			body.smahatma-berita .berita-single__photo{max-height:420px}
			body.smahatma-berita .page-content,
			body.smahatma-berita .comments-area{padding:16px}
			body.smahatma-berita .comment-form{grid-template-columns:1fr}
		}
		body.page-id-628 .ekskul-card{overflow:hidden}
		body.page-id-628 .elementor-widget-image-carousel .swiper,
		body.page-id-628 .elementor-widget-image-carousel .swiper-slide,
		body.page-id-628 .elementor-widget-image-carousel .swiper-slide-inner{
			height:200px;
		}
		body.page-id-628 .elementor-widget-image-carousel a{
			display:block;
			cursor:zoom-in;
		}
		body.page-id-628 .elementor-slideshow__title{display:none}
		body.page-id-628 .elementor-widget-image-carousel img{
			width:100%;
			height:200px;
			object-fit:cover;
			object-position:center;
			display:block;
		}
		body.page-id-628 .ekskul-card .elementor-widget-heading,
		body.page-id-628 .ekskul-card .elementor-widget-text-editor{
			padding-left:16px;
			padding-right:16px;
		}
		body.page-id-628 .ekskul-card .elementor-widget-text-editor{padding-bottom:16px}
		body.page-id-634 .program-card{height:100%}
		body.page-id-634 .program-card .elementor-widget-image img{
			width:100%;
			height:auto;
			display:block;
			border-radius:16px;
		}
		body.page-id-634 .program-pills{
			display:flex;
			flex-wrap:wrap;
			gap:8px;
			margin:0;
		}
		body.page-id-634 .program-pills span{
			display:inline-flex;
			align-items:center;
			padding:6px 10px;
			border-radius:999px;
			background:#F4F7FB;
			color:#0A3D91;
			font-size:12px;
			font-weight:600;
			line-height:1.35;
		}
		body.page-id-1210 .arsip-kosong,
		body.page-id-109 .arsip-kosong{
			background:#F4F7FB;
			border-radius:16px;
			padding:16px 18px;
			color:#24344d;
			font-family:Poppins,sans-serif;
		}
		body.page-id-1210 .arsip-kosong p,
		body.page-id-109 .arsip-kosong p{margin:0 0 8px}
		body.page-id-1210 .arsip-kosong p:last-child,
		body.page-id-109 .arsip-kosong p:last-child{margin:0}
		body.page-id-1210 .arsip-list,
		body.page-id-109 .arsip-list{display:grid;gap:14px}
		body.page-id-1210 .arsip-item a,
		body.page-id-109 .arsip-item a{
			display:grid;
			grid-template-columns:220px 1fr;
			gap:16px;
			align-items:center;
			background:#fff;
			border:1px solid #E1E8F2;
			border-radius:16px;
			overflow:hidden;
			text-decoration:none;
			color:#24344d;
			font-family:Poppins,sans-serif;
		}
		body.page-id-1210 .arsip-item img,
		body.page-id-109 .arsip-item img{
			width:100%;
			height:150px;
			object-fit:cover;
			display:block;
		}
		body.page-id-1210 .arsip-item__body,
		body.page-id-109 .arsip-item__body{padding:14px 16px 14px 0}
		body.page-id-1210 .arsip-item--text a,
		body.page-id-109 .arsip-item--text a{grid-template-columns:1fr}
		body.page-id-1210 .arsip-item--text .arsip-item__body,
		body.page-id-109 .arsip-item--text .arsip-item__body{padding:14px 16px}
		body.page-id-1210 .arsip-item time,
		body.page-id-109 .arsip-item time{color:#5C6B82;font-size:13px}
		body.page-id-1210 .arsip-item h3,
		body.page-id-109 .arsip-item h3{
			margin:4px 0 6px;
			color:#0A2540;
			font-size:18px;
			line-height:1.35;
		}
		body.page-id-1210 .arsip-item p,
		body.page-id-109 .arsip-item p{margin:0;color:#5C6B82;font-size:14px;line-height:1.6}
		@media (max-width:700px){
			body.page-id-1210 .arsip-item a,
			body.page-id-109 .arsip-item a{grid-template-columns:1fr}
			body.page-id-1210 .arsip-item__body,
			body.page-id-109 .arsip-item__body{padding:0 14px 14px}
		}
		body.page-id-52 .elementor-post__avatar{display:none}

		</style>
	<script>
	(function(){
		function ready(fn){
			if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
			else fn();
		}

		ready(function(){
			var spmbUrl = <?php echo wp_json_encode(smahatma_spmb_form_url()); ?>;
			Array.prototype.forEach.call(document.querySelectorAll('a'), function(link){
				var label = (link.textContent || '').replace(/\s+/g, ' ').trim();
				if (label === 'Daftar Sekarang' || label === 'Daftar Sekarang →') {
					link.href = spmbUrl;
					link.target = '_blank';
					link.rel = 'noopener noreferrer';
				}
			});

			var popup = document.getElementById('spmb-popup');
			var isHome = <?php echo wp_json_encode(is_front_page()); ?>;
			function openPopup(){
				if (!popup) return;
				popup.hidden = false;
				document.body.style.overflow = 'hidden';
				var closeBtn = popup.querySelector('.spmb-popup__close');
				if (closeBtn) closeBtn.focus();
			}
			function closePopup(){
				if (!popup || popup.hidden) return;
				popup.hidden = true;
				document.body.style.overflow = '';
			}
			if (popup) {
				popup.addEventListener('click', function(event){
					if (event.target.closest('[data-spmb-close]')) closePopup();
				});
				document.addEventListener('keydown', function(event){
					if (event.key === 'Escape') closePopup();
				});
				if (isHome) {
					window.setTimeout(openPopup, 700);
				}
			}

			function navTargets(){
				return Array.prototype.slice.call(document.querySelectorAll('.header-navbar')).filter(function(el){
					return !el.classList.contains('elementor-sticky__spacer');
				});
			}

			function syncNavLine(){
				var scrolled = (window.pageYOffset || document.documentElement.scrollTop || 0) > 40;
				var solid = !isHome || scrolled;
				var transparent = 'linear-gradient(180deg, rgba(8,49,120,.78) 0%, rgba(8,49,120,.38) 58%, rgba(8,49,120,0) 100%)';
				navTargets().forEach(function(nav){
					nav.classList.toggle('is-scrolled', solid);
					if(solid){
						nav.style.setProperty('background', '#0A3D91', 'important');
						nav.style.setProperty('background-color', '#0A3D91', 'important');
						nav.style.setProperty('background-image', 'none', 'important');
						nav.style.setProperty('box-shadow', '0 8px 25px rgba(0,0,0,.15)', 'important');
						nav.style.setProperty('border-bottom-width', '3px', 'important');
						nav.style.setProperty('border-bottom-style', 'solid', 'important');
						nav.style.setProperty('border-bottom-color', '#F59E0B', 'important');
					} else {
						nav.style.setProperty('background', transparent, 'important');
						nav.style.setProperty('background-color', 'transparent', 'important');
						nav.style.setProperty('background-image', transparent, 'important');
						nav.style.setProperty('box-shadow', 'none', 'important');
						nav.style.setProperty('border-bottom', '0', 'important');
					}
				});
			}
			window.addEventListener('scroll', syncNavLine, {passive:true});
			window.addEventListener('resize', syncNavLine);
			syncNavLine();
			// Elementor sticky clone muncul belakangan
			setTimeout(syncNavLine, 300);
			setTimeout(syncNavLine, 1000);

			var newsBox = document.querySelector('.berita-box');
			var newsInner = document.querySelector('.elementor-element-3c4e567 .e-con-inner');
			var newsSlot = document.querySelector('.elementor-element-bfa893e');
			if(newsBox && newsInner){
				if(newsSlot) newsInner.insertBefore(newsBox, newsSlot);
				else newsInner.appendChild(newsBox);
				newsBox.removeAttribute('hidden');
			}
			var slider = document.querySelector('.berita-slider');
			if(slider && newsBox){
				var track = slider.querySelector('.berita-slider__track');
				var viewport = slider.querySelector('.berita-slider__viewport');
				var originals = Array.prototype.slice.call(track.children);
				var total = originals.length;
				var gap = 8;
				var timer = null;
				if(total > 1){
					originals.forEach(function(row){
						var clone = row.cloneNode(true);
						clone.setAttribute('aria-hidden', 'true');
						clone.setAttribute('tabindex', '-1');
						track.appendChild(clone);
					});
				}
				function rowStep(){
					var row = track.querySelector('.berita-row');
					return row ? row.offsetHeight + gap : 0;
				}
				function fitViewport(){
					var step = rowStep();
					if(!step) return;
					var cap = window.innerWidth <= 900 ? 2 : 4;
					var visible = Math.min(cap, total);
					viewport.style.height = (step * visible - gap) + 'px';
				}
				function advance(){
					if(total < 2) return;
					var step = rowStep();
					if(!step) return;
					track.style.transition = 'transform .55s ease';
					track.style.transform = 'translateY(' + (-step) + 'px)';
				}
				track.addEventListener('transitionend', function(){
					track.appendChild(track.children[0]);
					track.style.transition = 'none';
					track.style.transform = 'translateY(0)';
				});
				function play(){
					if(timer) clearInterval(timer);
					if(total > 1) timer = setInterval(advance, 3800);
				}
				function pause(){
					if(timer) clearInterval(timer);
					timer = null;
				}
				fitViewport();
				window.addEventListener('resize', fitViewport);
				newsBox.addEventListener('mouseenter', pause);
				newsBox.addEventListener('mouseleave', play);
				play();
			}
			var galeriBox = document.querySelector('.galeri-mosaic');
			var galeriInner = document.querySelector('.elementor-element-0208fc9 .e-con-inner');
			var galeriSlot = document.querySelector('.elementor-element-772e7bb');
			if(galeriBox && galeriInner){
				if(galeriSlot) galeriInner.insertBefore(galeriBox, galeriSlot);
				else galeriInner.appendChild(galeriBox);
				galeriBox.removeAttribute('hidden');
			}
			var testi = document.querySelector('.testimoni');
			var newsSec = document.querySelector('.elementor-element-3c4e567');
			if(testi && newsSec && newsSec.parentNode){
				newsSec.parentNode.insertBefore(testi, newsSec);
				testi.removeAttribute('hidden');
			}
			var tTrack = document.querySelector('.testimoni__track');
			var tViewport = document.querySelector('.testimoni__viewport');
			if(tTrack && tViewport){
				var tOriginal = Array.prototype.slice.call(tTrack.children);
				var tTotal = tOriginal.length;
				var tIndex = 0;
				var tTimer = null;
				tOriginal.forEach(function(card){
					var clone = card.cloneNode(true);
					clone.classList.add('is-clone');
					clone.setAttribute('aria-hidden', 'true');
					tTrack.appendChild(clone);
				});
				function tStep(){
					var card = tTrack.children[0];
					var gap = parseFloat(getComputedStyle(tTrack).columnGap) || 0;
					return card ? card.getBoundingClientRect().width + gap : 0;
				}
				function tGo(next, animate){
					tTrack.style.transition = animate === false ? 'none' : 'transform .5s ease';
					tIndex = next;
					tTrack.style.transform = 'translateX(' + (-tStep() * tIndex) + 'px)';
					var active = ((tIndex % tTotal) + tTotal) % tTotal;
					document.querySelectorAll('.testimoni__dot').forEach(function(dot, i){
						dot.classList.toggle('is-active', i === active);
					});
					if(animate === false) tTrack.getBoundingClientRect();
				}
				function tAdvance(dir){
					if(tTotal < 2) return;
					if(dir > 0){
						if(tIndex >= tTotal) tGo(0, false);
						tGo(tIndex + 1, true);
					}else if(tIndex <= 0){
						tGo(tTotal, false);
						requestAnimationFrame(function(){ tGo(tTotal - 1, true); });
					}else{
						tGo(tIndex - 1, true);
					}
				}
				function tPlay(){
					if(tTimer) clearInterval(tTimer);
					if(tTotal > 1) tTimer = setInterval(function(){ tAdvance(1); }, 4200);
				}
				tTrack.addEventListener('transitionend', function(event){
					if(event.propertyName !== 'transform') return;
					if(tIndex >= tTotal) tGo(0, false);
				});
				document.querySelectorAll('.testimoni__arrow').forEach(function(btn){
					btn.addEventListener('click', function(){
						tAdvance(parseInt(btn.getAttribute('data-dir'), 10));
						tPlay();
					});
				});
				document.querySelectorAll('.testimoni__dot').forEach(function(dot){
					dot.addEventListener('click', function(){
						tGo(parseInt(dot.getAttribute('data-index'), 10), true);
						tPlay();
					});
				});
				if(testi){
					testi.addEventListener('mouseenter', function(){ if(tTimer) clearInterval(tTimer); });
					testi.addEventListener('mouseleave', tPlay);
				}
				window.addEventListener('resize', function(){ tGo(((tIndex % tTotal) + tTotal) % tTotal, false); });
				tGo(0, false);
				tPlay();
			}
			var galeriTitle = document.querySelector('.elementor-element-459872c .elementor-heading-title');
			if(galeriTitle) galeriTitle.textContent = 'Galeri Terbaru';
			var prestasiBox = document.querySelector('.prestasi-grid');
			var prestasiInner = document.querySelector('.elementor-element-bbc0463 .e-con-inner');
			var prestasiSlot = document.querySelector('.elementor-element-a45e712');
			if(prestasiBox && prestasiInner){
				if(prestasiSlot) prestasiInner.insertBefore(prestasiBox, prestasiSlot);
				else prestasiInner.appendChild(prestasiBox);
				prestasiBox.removeAttribute('hidden');
			}
			var prestasiTitle = document.querySelector('.elementor-element-6ace00d .elementor-heading-title');
			if(prestasiTitle) prestasiTitle.textContent = 'Prestasi Terbaru';
			var prestasiBtn = document.querySelector('.elementor-element-a45e712 .elementor-button');
			if(prestasiBtn){
				prestasiBtn.setAttribute('href', <?php echo wp_json_encode(get_permalink(52)); ?>);
			}
			var galeriBtn = document.querySelector('.elementor-element-772e7bb .elementor-button');
			if(galeriBtn){
				galeriBtn.setAttribute('href', <?php
					$galeri_term = get_category_by_slug('gallery');
					echo wp_json_encode($galeri_term ? get_category_link($galeri_term) : home_url('/'));
				?>);
			}
			var newsTitle = document.querySelector('.elementor-element-001292b .elementor-heading-title');
			if(newsTitle) newsTitle.textContent = 'Berita Terbaru';
			var newsBtn = document.querySelector('.elementor-element-bfa893e .elementor-button');
			if(newsBtn){
				newsBtn.setAttribute('href', <?php echo wp_json_encode(home_url('/berita/')); ?>);
				var newsLabel = newsBtn.querySelector('.elementor-button-text');
				if(newsLabel) newsLabel.textContent = 'Lihat Semua Berita';
			}

			<?php if (is_category('prestasi')) :
				$prestasi_dates = array();
				foreach (smahatma_prestasi_items(24) as $prestasi_item) {
					$prestasi_dates[untrailingslashit($prestasi_item['url'])] = $prestasi_item['date'];
				}
			?>
			var prestasiDates = <?php echo wp_json_encode($prestasi_dates); ?>;
			document.querySelectorAll('body.category-prestasi .page-content article.post').forEach(function(article){
				var link = article.querySelector('h2 a');
				if(!link) return;
				var key = link.href.replace(/\/+$/, '');
				if(!prestasiDates[key]) return;
				var date = document.createElement('span');
				date.className = 'prestasi-arsip__date';
				date.textContent = prestasiDates[key];
				var title = article.querySelector('h2.entry-title');
				if(title) article.insertBefore(date, title);
			});
			<?php endif; ?>

			<?php if (is_category('gallery')) :
				$galeri_filename = array();
				foreach (smahatma_galeri_items(60) as $galeri_item) {
					if (smahatma_galeri_is_filename($galeri_item['title'])) {
						$galeri_filename[] = untrailingslashit($galeri_item['url']);
					}
				}
			?>
			var galeriFilename = <?php echo wp_json_encode($galeri_filename); ?>;
			var galeriItems = [];
			document.querySelectorAll('body.category-gallery .page-content article.post').forEach(function(article){
				var link = article.querySelector('h2 a');
				var img = article.querySelector('img');
				if(!img) return;
				var key = link ? link.href.replace(/\/+$/, '') : '';
				var title = article.querySelector('h2.entry-title');
				if(title && galeriFilename.indexOf(key) !== -1) title.classList.add('is-filename');
				var best = img.currentSrc || img.src;
				var bestW = 0;
				(img.getAttribute('srcset') || '').split(',').forEach(function(part){
					var bits = part.trim().split(/\s+/);
					var size = parseInt(bits[1], 10) || 0;
					if(bits[0] && size >= bestW){
						bestW = size;
						best = bits[0];
					}
				});
				var caption = (title && !title.classList.contains('is-filename') && link) ? link.textContent.trim() : '';
				var item = {src: best, caption: caption};
				galeriItems.push(item);
				article.addEventListener('click', function(event){
					event.preventDefault();
					galeriOpen(galeriItems.indexOf(item));
				});
			});
			var galeriIndex = 0;
			var galeriModal = document.createElement('div');
			galeriModal.className = 'galeri-modal';
			galeriModal.hidden = true;
			galeriModal.innerHTML = '<button type="button" class="galeri-modal__close" aria-label="Tutup">×</button><button type="button" class="galeri-modal__nav galeri-modal__nav--prev" aria-label="Foto sebelumnya">‹</button><figure class="galeri-modal__figure"><img alt=""><figcaption class="galeri-modal__cap"></figcaption></figure><button type="button" class="galeri-modal__nav galeri-modal__nav--next" aria-label="Foto berikutnya">›</button>';
			document.body.appendChild(galeriModal);
			var galeriImg = galeriModal.querySelector('img');
			var galeriCap = galeriModal.querySelector('.galeri-modal__cap');
			function galeriOpen(index){
				if(!galeriItems.length) return;
				galeriIndex = (index + galeriItems.length) % galeriItems.length;
				var item = galeriItems[galeriIndex];
				galeriImg.src = item.src;
				galeriImg.alt = item.caption || 'Foto galeri';
				galeriCap.textContent = item.caption;
				galeriCap.hidden = !item.caption;
				galeriModal.hidden = false;
				document.body.style.overflow = 'hidden';
			}
			function galeriClose(){
				galeriModal.hidden = true;
				document.body.style.overflow = '';
			}
			galeriModal.querySelector('.galeri-modal__close').addEventListener('click', galeriClose);
			galeriModal.querySelector('.galeri-modal__nav--prev').addEventListener('click', function(event){
				event.stopPropagation();
				galeriOpen(galeriIndex - 1);
			});
			galeriModal.querySelector('.galeri-modal__nav--next').addEventListener('click', function(event){
				event.stopPropagation();
				galeriOpen(galeriIndex + 1);
			});
			galeriModal.addEventListener('click', function(event){
				if(event.target === galeriModal) galeriClose();
			});
			document.addEventListener('keydown', function(event){
				if(galeriModal.hidden) return;
				if(event.key === 'Escape') galeriClose();
				if(event.key === 'ArrowRight') galeriOpen(galeriIndex + 1);
				if(event.key === 'ArrowLeft') galeriOpen(galeriIndex - 1);
			});
			<?php endif; ?>

			<?php if (is_front_page()) : ?>
			var hero = document.querySelector('.elementor-element-ddccf30');
			var box = document.querySelector('.hero-sticky-content');
			if(!hero || !box) return;

			var placeholder = document.createElement('div');
			placeholder.className = 'hero-sticky-placeholder';
			box.parentNode.insertBefore(placeholder, box);

			function activeNav(){
				var list = navTargets();
				return list[0] || document.querySelector('.header-navbar');
			}

			function navBottom(){
				var nav = activeNav();
				return nav ? Math.ceil(nav.getBoundingClientRect().bottom + 12) : 90;
			}

			function updateHero(){
				var nav = activeNav();
				if(!nav) return;
				var hr = hero.getBoundingClientRect();
				var topGap = navBottom();
				var naturalTop = placeholder.classList.contains('active')
					? placeholder.getBoundingClientRect().top
					: box.getBoundingClientRect().top;
				var shouldFix = naturalTop <= topGap && hr.bottom > (topGap + 100);

				if(shouldFix){
					if(!box.classList.contains('is-fixed')){
						placeholder.style.display = 'block';
						placeholder.style.height = box.offsetHeight + 'px';
						placeholder.classList.add('active');
						box.classList.add('is-fixed');
					}
					box.style.top = topGap + 'px';
					box.style.marginTop = '0px';
				} else {
					box.classList.remove('is-fixed');
					box.style.top = '';
					box.style.marginTop = '';
					placeholder.style.display = 'none';
					placeholder.style.height = '0px';
					placeholder.classList.remove('active');
				}
			}

			window.addEventListener('scroll', updateHero, {passive:true});
			window.addEventListener('resize', updateHero);
			updateHero();
			<?php endif; ?>
		});
	})();
	</script>
	<?php
}, 99);
