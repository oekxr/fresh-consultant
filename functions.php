<?php
const FC_META = ['tanggal'=>'Tanggal','metode'=>'Metode (Online / Tatap Muka)','lokasi'=>'Lokasi','kategori'=>'Kategori','sertifikasi'=>'Sertifikasi (Ya / Tidak)','kurikulum'=>'Kurikulum (awali judul kelompok dengan #)','persyaratan'=>'Persyaratan (1 per baris)','fasilitas'=>'Fasilitas (1 per baris)','training'=>'Training Method (1 per baris)','jadwal'=>'Jadwal (tanggal|tempat|kota)'];

add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	register_nav_menus(['utama' => 'Menu Utama']);
});
add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style('fc-font', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Montserrat:wght@600;700&display=swap', [], null);
	wp_enqueue_style('fc', get_stylesheet_uri(), ['fc-font'], '1.1');
	wp_enqueue_script('fc', get_template_directory_uri() . '/assets/main.js', [], '1.1', true);
	wp_localize_script('fc', 'FC', ['ajax' => admin_url('admin-ajax.php'), 'nonce' => wp_create_nonce('fc')]);
});
function fc_types() {
	register_post_type('pelatihan', ['label'=>'Pelatihan','public'=>true,'menu_icon'=>'dashicons-welcome-learn-more','supports'=>['title','editor','thumbnail']]);
	register_post_type('pendaftaran', ['label'=>'Pendaftaran','public'=>false,'show_ui'=>true,'menu_icon'=>'dashicons-clipboard','supports'=>['title','editor']]);
}
add_action('init', 'fc_types');

add_action('add_meta_boxes', function () {
	add_meta_box('fc', 'Detail Pelatihan', function ($p) {
		wp_nonce_field('fc_meta', 'fc_meta');
		foreach (FC_META as $k => $label) {
			printf('<p><label><b>%s</b><br><textarea name="fc_%s" rows="%d" style="width:100%%">%s</textarea></label></p>', esc_html($label), $k, array_search($k, array_keys(FC_META)) > 4 ? 4 : 1, esc_textarea(get_post_meta($p->ID, $k, true)));
		}
	}, 'pelatihan');
});
add_action('save_post_pelatihan', function ($id) {
	if (!isset($_POST['fc_meta']) || !wp_verify_nonce($_POST['fc_meta'], 'fc_meta') || !current_user_can('edit_post', $id)) return;
	foreach (FC_META as $k => $l) update_post_meta($id, $k, sanitize_textarea_field(wp_unslash($_POST["fc_$k"] ?? '')));
});

function fc_img($f) { return esc_url(get_template_directory_uri() . "/assets/img/$f"); }
function fc_lines($k) { return array_filter(array_map('trim', explode("\n", (string) get_post_meta(get_the_ID(), $k, true)))); }
function fc_daftar() { $p = get_page_by_path('daftar'); return esc_url($p ? get_permalink($p) : home_url('/')); }
function fc_card() { $id = get_the_ID(); ?>
	<a class="card" href="<?php the_permalink(); ?>">
		<span class="tag"><?php echo esc_html(get_post_meta($id, 'metode', true)); ?></span>
		<img src="<?php echo has_post_thumbnail() ? esc_url(get_the_post_thumbnail_url($id, 'thumbnail')) : fc_img('training.jpg'); ?>" alt="">
		<div><h3><?php the_title(); ?></h3>
		<small><?php echo esc_html(get_post_meta($id, 'kategori', true) . ' | ' . get_post_meta($id, 'lokasi', true)); ?></small>
		<small><?php echo esc_html(get_post_meta($id, 'tanggal', true)); ?></small></div>
	</a>
<?php }
function fc_field($name, $label, $req = true, $type = 'text', $val = '', $ph = '') {
	printf('<div class="field"><label class="%s">%s<input type="%s" name="%s" value="%s" placeholder="%s" %s %s></label></div>', $req ? 'req' : '', esc_html($label), $type, $name, esc_attr($val), esc_attr($ph ?: 'Masukkan ' . strtolower($label)), $req ? 'required' : '', $type === 'number' ? 'min="1"' : '');
}

function fc_submit() {
	if (!check_ajax_referer('fc', 'nonce', false)) wp_send_json_error('Sesi kedaluwarsa, muat ulang halaman.', 403);
	if (!empty($_POST['website'])) wp_send_json_error('Pengiriman ditolak.', 400);
	$d = [];
	foreach (['judul','peserta','perusahaan','nama','email','hp','tanggal','pesan'] as $k) $d[$k] = sanitize_textarea_field(wp_unslash($_POST[$k] ?? ''));
	foreach (['perusahaan','nama','email','hp'] as $k) if ($d[$k] === '') wp_send_json_error('Lengkapi semua kolom wajib.', 400);
	if (!is_email($d['email'])) wp_send_json_error('Format email tidak valid.', 400);
	if (!preg_match('/^\+?[0-9 \-]{9,16}$/', $d['hp'])) wp_send_json_error('Nomor HP tidak valid.', 400);
	$body = '';
	foreach ($d as $k => $v) $body .= ucfirst($k) . ": $v\n";
	$id = wp_insert_post(['post_type'=>'pendaftaran','post_status'=>'private','post_title'=>$d['nama'].' - '.$d['perusahaan'],'post_content'=>$body]);
	if (!$id) wp_send_json_error('Gagal menyimpan, coba lagi.', 500);
	wp_mail(get_option('admin_email'), 'Pendaftaran pelatihan baru', $body);
	wp_send_json_success('Pendaftaran terkirim. Tim kami akan menghubungi Anda.');
}
add_action('wp_ajax_fc_daftar', 'fc_submit');
add_action('wp_ajax_nopriv_fc_daftar', 'fc_submit');

// Halaman dan contoh data dibuat sekali saat tema diaktifkan.
add_action('after_switch_theme', function () {
	fc_types();
	foreach (['Daftar','Tentang Kami','Artikel','Aktivitas','Kontak'] as $t)
		if (!get_page_by_path(sanitize_title($t))) wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$t]);
	if (!get_posts(['post_type'=>'pelatihan','post_status'=>'any'])) {
		$m = ['tanggal'=>'2 - 4 September 2026','metode'=>'Tatap Muka','lokasi'=>'Yogyakarta','kategori'=>'K3 & Safety','sertifikasi'=>'Ya',
		'kurikulum'=>"#Kelompok Dasar\nPeraturan Perundang-undangan K3 pada Ketinggian (2JP)\n#Kelompok Inti\nAlat Pencegah dan Penahan Jatuh (1JP)\nPrinsip Penerapan Faktor Jatuh (1JP)\n#Kelompok Penunjang\nUpaya Penyelamatan dalam Keadaan Darurat (2JP)",
		'persyaratan'=>"Berpendidikan minimal SD\nBerbadan sehat\nBerkelakuan baik",'fasilitas'=>"Training Kit\nHandout\nSertifikat\nMakan siang & coffee break",
		'training'=>"Pre Test\nPresentation\nDiscussion\nCase Study\nPost Test",'jadwal'=>'12 - 16 Agustus 2026|-|Yogyakarta'];
		foreach (['Pembinaan dan Sertifikasi TKBT Tingkat 2'=>'Ya','Pelatihan Ahli K3 Umum'=>'Ya','Pelatihan Bekerja di Ketinggian'=>'Tidak'] as $t => $s)
			wp_insert_post(['post_type'=>'pelatihan','post_status'=>'publish','post_title'=>$t,'post_content'=>'Pelatihan ini membekali pekerja dengan pengetahuan dan keterampilan untuk bekerja dengan aman.','meta_input'=>array_merge($m, ['sertifikasi'=>$s])]);
	}
	flush_rewrite_rules();
});
