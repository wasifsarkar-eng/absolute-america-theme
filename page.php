<?php get_header();
while ( have_posts() ) : the_post();
	aa_page_hero( array( 'eyebrow' => get_the_title(), 'l1' => get_the_title(), 'l2' => '', 'img' => 'pg-hero.webp' ) );
	?>
<section class="sec"><div class="shell"><div class="prose rv"><?php the_content(); ?></div></div></section>
<?php endwhile; get_footer();
