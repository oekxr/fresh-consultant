<?php get_header(); ?>
<main class="gray sec"><div class="wrap reg">
<aside class="side"><div><h1>Pendaftaran Pelatihan</h1><p>Lengkapi data secara bertahap</p></div><img src="<?php echo fc_img('worker.jpg'); ?>" alt=""></aside>
<form class="fc-form" novalidate><h2>Daftarkan kebutuhan pelatihan Anda</h2>
	<div class="bar"><i class="on"></i><i></i><i></i></div><p class="count" aria-live="polite">Langkah 1 dari 3</p>
	<fieldset class="step on"><h3>Informasi Pelatihan</h3><div class="two"><?php fc_field('judul', 'Judul Pelatihan', false); fc_field('peserta', 'Jumlah Peserta', false, 'number', '', 'Contoh: 10'); ?></div><?php fc_field('perusahaan', 'Nama Perusahaan'); ?></fieldset>
	<fieldset class="step"><h3>Informasi Kontak</h3><?php fc_field('nama', 'Nama Lengkap'); ?><div class="two"><?php fc_field('email', 'Email', true, 'email'); fc_field('hp', 'No HP', true, 'tel'); ?></div></fieldset>
	<fieldset class="step"><h3>Jadwal dan Catatan</h3><?php fc_field('tanggal', 'Rencana Tanggal', false, 'date'); fc_field('pesan', 'Pesan', false); ?></fieldset>
	<input class="hp" name="website" tabindex="-1" autocomplete="off">
	<div class="nav-step"><button type="button" class="btn back" hidden>‹ Kembali</button><span></span><button class="btn next">Selanjutnya ›</button></div>
</form></div></main>
<?php get_footer();
