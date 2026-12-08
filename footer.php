<footer class="foot" id="kontak"><div class="wrap">
	<div class="cols3">
		<div><a class="logo"><img src="<?php echo fc_img('logo.png'); ?>" alt=""></a><h3>PT FRESH GALANG MANDIRI</h3>
		<p>No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162</p>
		<p>Terdaftar di &amp; tersertifikasi</p><img src="<?php echo fc_img('badges.png'); ?>" alt="ALPK3, ISO 9001, ISO 45001"></div>
		<div><h4>Navigasi</h4><ul><?php foreach (['Beranda'=>'','Tentang Kami'=>'tentang-kami','Kontak'=>'kontak','Artikel'=>'artikel','Aktivitas'=>'aktivitas'] as $t => $s) printf('<li><a href="%s">%s</a></li>', esc_url(home_url("/$s")), esc_html($t)); ?></ul></div>
		<div><h4>Butuh bantuan?</h4><p>Kontak<br><a href="tel:+622744221986">(0274) 422-1986</a></p><p>Email<br><a href="mailto:fresh_consultant@yahoo.com">fresh_consultant@yahoo.com</a></p></div>
	</div>
	<div class="copy">Copyright <?php echo esc_html(wp_date('Y')); ?>. PT FRESH GALANG MANDIRI</div>
</div></footer>
<?php wp_footer(); ?></body></html>
