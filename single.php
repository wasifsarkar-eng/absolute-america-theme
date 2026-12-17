<?php get_header();
while ( have_posts() ) : the_post();
	$pc = get_the_category();
	$img = get_post_meta( get_the_ID(), '_aa_img', true );
	$img = $img ? $img : 'blog-hero.webp';
	?>
<section class="hero hero--page">
  <div class="hero__videowrap"><img src="<?php echo esc_url( aa_img( $img ) ); ?>" alt="" width="1600" height="900" fetchpriority="high"></div>
  <div class="hero__spacer"></div>
  <div class="hero__foot">
    <div class="shell hero__row">
      <div style="min-width:0">
        <div class="hero__crumb"><a href="<?php echo esc_url( aa_u() ); ?>">Home</a> / <a href="<?php echo esc_url( aa_u( 'newsroom' ) ); ?>">Newsroom</a></div>
        <div class="hero__sub"><i aria-hidden="true"></i><span><?php echo esc_html( $pc ? $pc[0]->name : 'Blog' ); ?></span></div>
        <h1 style="font-size:clamp(1.9rem,5vw,3.4rem)"><span><?php the_title(); ?></span></h1>
        <div class="post-meta"><span><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></span><span><?php echo esc_html( max( 1, round( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 ) ) ); ?> min read</span><span>Absolute America Transportation</span></div>
      </div>
    </div>
  </div>
</section>
<section class="sec">
  <div class="shell layout-side">
    <article class="prose rv"><?php the_content(); ?>
      <nav class="post-nav" aria-label="Post navigation"><span><?php previous_post_link( '%link', '&larr; %title' ); ?></span><span><?php next_post_link( '%link', '%title &rarr;' ); ?></span></nav>
    </article>
    <aside class="rv">
      <div class="side-card"><h3>Ship with us</h3><p>FTL, regional and long-haul freight out of Charlotte, NC. Quotes in two business hours.</p><a class="btn btn--solid" href="<?php echo esc_url( aa_u( 'get-a-quote' ) ); ?>">Get a Quote <?php echo aa_ico( 'arrow' ); ?></a></div>
      <div class="side-card"><h3>Recent posts</h3><ul>
        <?php foreach ( get_posts( array( 'numberposts' => 4, 'exclude' => array( get_the_ID() ) ) ) as $r ) { echo '<li><a href="' . esc_url( get_permalink( $r ) ) . '">' . esc_html( get_the_title( $r ) ) . '</a></li>'; } ?>
      </ul></div>
    </aside>
  </div>
</section>
<?php endwhile; get_footer();
