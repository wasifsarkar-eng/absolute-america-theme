<?php get_header();
aa_page_hero( array( 'eyebrow' => 'Coverage Area', 'l1' => 'Charlotte-based.', 'l2' => 'Southeast-wide.', 'lede' => 'Daily runs across North and South Carolina, with regular lanes into Virginia, Georgia, Tennessee and beyond.', 'img' => 'cov-hero.webp', 'alt' => 'Aerial view of a multi-level highway interchange', 'tags' => array( '9 states', 'Same-day Carolinas', '1–2 day Southeast' ), 'cta' => array( 'Quote a lane', aa_u( 'get-a-quote' ) ), 'scroll' => 'Scroll — Coverage map' ) );
aa_sec_coverage( array( 'img' => 'cov-globe.webp', 'alt' => 'Close-up of a classroom globe showing the eastern United States' ) );
$lanes = array(
	array( 'Charlotte, NC → Atlanta, GA', 'I-85 · 245 mi', 'Same day' ),
	array( 'Charlotte, NC → Raleigh, NC', 'I-85 / I-40 · 170 mi', 'Same day' ),
	array( 'Charlotte, NC → Columbia → Savannah', 'I-77 / I-26 · 250 mi', 'Same day' ),
	array( 'Charlotte, NC → Richmond, VA', 'I-85 · 290 mi', 'Same day' ),
	array( 'Charlotte, NC → Nashville, TN', 'I-40 · 410 mi', 'Next day' ),
	array( 'Charlotte, NC → Jacksonville, FL', 'I-77 / I-95 · 380 mi', 'Next day' ),
);
?>
<section class="sec sec--pale" id="lanes">
  <div class="shell">
    <?php aa_head( 'Regular lanes', 'Lanes we run every week.', '', array( 'Quote one of these lanes', aa_u( 'get-a-quote' ) ) ); ?>
    <div class="news rv">
      <?php foreach ( $lanes as $l ) : ?>
      <a class="na" href="<?php echo esc_url( aa_u( 'get-a-quote' ) ); ?>"><span class="d"><?php echo esc_html( $l[2] ); ?></span><span style="min-width:0"><span class="c"><?php echo esc_html( $l[1] ); ?></span><h3><?php echo esc_html( $l[0] ); ?></h3></span><?php echo aa_ico( 'arrow' ); ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="mq-band" aria-hidden="true"><?php aa_marquee(); ?></section>
<?php aa_sec_markets(); get_footer();
