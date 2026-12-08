<?php get_header();
global $wpdb;
$get = function ($k) { return sanitize_text_field(wp_unslash($_GET[$k] ?? '')); };
?>
<section class="hero" style="background-image:linear-gradient(#000d2633,#000d2666),url(<?php echo fc_img('hero.jpg'); ?>)"><div class="wrap"><p>Program Pelatihan</p><h1>Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</h1></div></section>
<section class="sec" id="program"><form class="wrap" action="<?php echo esc_url(home_url('/')); ?>#program">
	<div class="search"><input name="q" value="<?php echo esc_attr($get('q')); ?>" placeholder="Cari pelatihan atau kompetensi..."><button class="btn">Cari Pelatihan</button></div>
	<div class="filters"><?php
	$opts = ['kategori'=>null,'metode'=>null,'sertifikasi'=>['Ya','Tidak'],'lokasi'=>null,'urut'=>['Terbaru','Judul A-Z']];
	foreach ($opts as $k => $list) {
		$list = $list ?: $wpdb->get_col($wpdb->prepare("SELECT DISTINCT meta_value FROM $wpdb->postmeta WHERE meta_key=%s AND meta_value<>''", $k));
		echo '<select name="' . $k . '" aria-label="' . $k . '" onchange="this.form.submit()"><option value="">' . ($k === 'urut' ? 'Urutkan' : ucfirst($k)) . '</option>';
		foreach ($list as $v) echo '<option ' . selected($get($k), $v, false) . '>' . esc_html($v) . '</option>';
		echo '</select>';
	} ?></div>
</form></section>
<?php foreach (['Ya'=>['Sertifikasi','ps',''],'Tidak'=>['Non Sertifikasi','pn','alt']] as $s => [$title, $param, $class]) {
	if ($get('sertifikasi') && $get('sertifikasi') !== $s) continue;
	$meta = [['key'=>'sertifikasi','value'=>$s]];
	foreach (['kategori','metode','lokasi'] as $k) if ($get($k)) $meta[] = ['key'=>$k,'value'=>$get($k)];
	$page = max(1, absint($_GET[$param] ?? 1));
	$az = $get('urut') === 'Judul A-Z';
	$q = new WP_Query(['post_type'=>'pelatihan','posts_per_page'=>12,'paged'=>$page,'s'=>$get('q'),'meta_query'=>$meta,'orderby'=>$az ? 'title' : 'date','order'=>$az ? 'ASC' : 'DESC']);
	echo "<section class='sec $class'><div class='wrap'><h2>$title</h2><div class='grid'>";
	while ($q->have_posts()) { $q->the_post(); fc_card(); }
	echo '</div>';
	if (!$q->found_posts) echo '<p>Belum ada pelatihan yang cocok. Ubah kata kunci atau filter.</p>';
	echo '<div class="pages">' . paginate_links(['base'=>esc_url_raw(add_query_arg($param, '%#%')),'format'=>'','current'=>$page,'total'=>$q->max_num_pages,'prev_text'=>'‹','next_text'=>'›']) . '</div></div></section>';
	wp_reset_postdata();
}
get_footer();
