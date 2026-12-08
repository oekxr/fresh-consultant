<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<header class="top"><div class="wrap">
	<a class="logo" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo fc_img('logo.png'); ?>" alt="Fresh Consultant"></a>
	<button class="burger" aria-label="Buka menu" aria-expanded="false">☰</button>
	<nav class="menu"><?php wp_nav_menu(['theme_location'=>'utama','container'=>false,'fallback_cb'=>function () {
		echo '<ul>';
		foreach (['Beranda'=>'','Tentang Kami'=>'tentang-kami','Pelatihan'=>'#program','Artikel'=>'artikel','Aktivitas'=>'aktivitas','Kontak'=>'kontak'] as $t => $s) {
			$p = get_page_by_path($s);
			printf('<li><a href="%s">%s</a></li>', esc_url($p && $s ? get_permalink($p) : home_url('/') . ($s[0] ?? '' ? $s : '')), esc_html($t));
		}
		echo '</ul>';
	}]); ?></nav>
	<a class="btn cta" href="#kontak">Hubungi Kami</a>
</div></header>
