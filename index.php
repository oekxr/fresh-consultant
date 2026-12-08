<?php get_header(); ?>
<main class="wrap sec"><?php if (have_posts()) : while (have_posts()) : the_post(); ?>
	<article><h1><?php if (is_singular()) the_title(); else echo '<a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a>'; ?></h1><?php the_content(); ?></article>
<?php endwhile; the_posts_pagination(); else : ?><p>Belum ada konten.</p><?php endif; ?></main>
<?php get_footer();
