<?php get_header(); while (have_posts()) : the_post(); $id = get_the_ID(); ?>
<div class="wrap intro"><div><h1><?php the_title(); ?></h1>
	<?php if (get_post_meta($id, 'sertifikasi', true) === 'Ya') echo '<p class="note">Termasuk Sertifikat Kompetensi (lulus ujian evaluasi)</p>'; ?>
	<a class="btn" href="#form">Daftar Pelatihan Sekarang</a></div>
	<img src="<?php echo has_post_thumbnail() ? esc_url(get_the_post_thumbnail_url($id, 'large')) : fc_img('training.jpg'); ?>" alt=""></div>
<div class="gray"><div class="wrap meta"><?php foreach (['tanggal'=>'📅','metode'=>'📘','lokasi'=>'📍'] as $k => $i) echo '<p>' . $i . ' ' . esc_html(get_post_meta($id, $k, true)) . '</p>'; ?></div></div>
<nav class="tabs"><div class="wrap"><?php foreach (['overview'=>'Overview','kurikulum'=>'Kurikulum','persyaratan'=>'Persyaratan','fasilitas'=>'Fasilitas','training'=>'Training Method','jadwal'=>'Jadwal'] as $k => $t) echo "<a href='#$k'>$t</a>"; ?></div></nav>
<div class="wrap cols sec"><main>
	<section id="overview"><h2>Tentang Pelatihan</h2><?php the_content(); ?></section>
	<section id="kurikulum"><h2>Modul yang Dipelajari</h2><?php
	$open = false;
	foreach (fc_lines('kurikulum') as $l) {
		if ($l[0] === '#' || !$open) {
			if ($open) echo '</ul></details>';
			echo '<details open><summary>' . esc_html($l[0] === '#' ? ltrim($l, '# ') : 'Materi') . '</summary><ul class="list">';
			$open = true;
			if ($l[0] === '#') continue;
		}
		echo '<li>' . esc_html($l) . '</li>';
	}
	if ($open) echo '</ul></details>'; ?></section>
	<?php foreach (['persyaratan'=>'Persyaratan Peserta','fasilitas'=>'Fasilitas','training'=>'Training Method'] as $k => $t) {
		echo "<section id='$k'><h2>$t</h2><ul class='list'>";
		foreach (fc_lines($k) as $l) echo '<li>' . esc_html($l) . '</li>';
		echo '</ul></section>';
	} ?>
	<section id="jadwal"><h2>Jadwal Pelatihan Tersedia</h2><div class="table"><table><tr><th>Tanggal</th><th>Tempat</th><th>Kota</th></tr>
	<?php foreach (fc_lines('jadwal') as $l) { echo '<tr>'; foreach (array_pad(explode('|', $l), 3, '-') as $c) echo '<td>' . esc_html($c) . '</td>'; echo '</tr>'; } ?></table></div></section>
</main>
<aside class="box" id="form"><form class="fc-form" novalidate>
	<?php fc_field('nama', 'Nama Lengkap'); fc_field('perusahaan', 'Nama Perusahaan'); fc_field('email', 'Email', true, 'email'); fc_field('hp', 'No HP', true, 'tel'); fc_field('judul', 'Judul Pelatihan', true, 'text', get_the_title()); fc_field('pesan', 'Pesan'); ?>
	<input class="hp" name="website" tabindex="-1" autocomplete="off">
	<button class="btn">Daftar Pelatihan Sekarang</button>
</form></aside></div>
<?php $rel = new WP_Query(['post_type'=>'pelatihan','posts_per_page'=>3,'post__not_in'=>[$id]]); ?>
<section class="sec gray"><div class="wrap"><h2>Pelatihan yang Mungkin Anda Butuhkan</h2><div class="grid"><?php while ($rel->have_posts()) { $rel->the_post(); fc_card(); } wp_reset_postdata(); ?></div></div></section>
<?php endwhile; get_footer();
