<?php get_header();
$divs = aa_divisions_page_data();
$who  = array(
	array( 'Retail and e-commerce shippers moving full loads to distribution centres', 'Manufacturers shipping finished goods on recurring lanes', 'Brokers who need a dependable asset carrier' ),
	array( 'Distribution centres with tight receiving windows', 'Retailers and suppliers across the Charlotte metro', 'Building-supply yards and job sites' ),
	array( 'Shippers with freight bound for Atlanta, Nashville, Richmond and beyond', 'Plants that need firm delivery appointments out of state', 'Loads that should not be re-handled at terminals' ),
	array( 'Companies with weekly or daily recurring volume', 'Production schedules that need guaranteed capacity', 'Teams that want one contact and weekly reporting' ),
);
$ids = array( 'truckload', 'regional', 'long-haul', 'freight-management' );
aa_page_hero( array( 'eyebrow' => 'Divisions', 'l1' => 'Four divisions.', 'l2' => 'One accountable carrier.', 'lede' => 'Each division has its own planners and equipment, and all four share the same dispatch desk, safety standards and on-time commitment.', 'img' => 'div-hero.webp', 'alt' => 'Truck on a highway running along a coastal plain', 'tags' => array( 'Truckload', 'Regional', 'Long Haul', 'Freight Management' ), 'cta' => array( 'Get a Quote', aa_u( 'get-a-quote' ) ), 'cta2' => array( 'Compare services', aa_u( 'services' ) ), 'scroll' => 'Scroll — Division details' ) );
?>
<section class="sec" id="overview">
  <div class="shell">
    <?php aa_head( 'Division overview', 'Pick the division that fits your freight.', 'Not sure which one you need? Send the lane and pallet count and our dispatch team will recommend the right option.' ); ?>
    <div class="cards cards--4 rv">
      <?php foreach ( $divs as $i => $d ) : ?>
      <a class="card" href="#<?php echo esc_attr( $ids[ $i ] ); ?>"><span class="card__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><div class="card__i"><?php echo aa_ico( array( 'truck', 'pin', 'route', 'gauge' )[ $i ] ); ?></div><h3><?php echo esc_html( $d['name'] ); ?></h3><p><?php echo esc_html( wp_trim_words( $d['body'], 18 ) ); ?></p><small><?php echo esc_html( $d['v'] ); ?></small></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php foreach ( $divs as $i => $d ) : ?>
<section class="sec<?php echo $i % 2 ? '' : ' sec--pale'; ?>" id="<?php echo esc_attr( $ids[ $i ] ); ?>">
  <div class="shell split<?php echo $i % 2 ? ' split--rev' : ''; ?>">
    <div class="split__img rv"><img src="<?php echo esc_url( aa_img( $d['img'] ) ); ?>" alt="<?php echo esc_attr( $d['alt'] ); ?>" width="1600" height="900" loading="lazy"></div>
    <div class="rv" style="min-width:0">
      <span class="eyebrow" style="color:var(--teal)">Division <?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?> · <?php echo esc_html( $d['v'] ); ?></span>
      <h2><?php echo esc_html( $d['name'] ); ?></h2>
      <p><?php echo esc_html( $d['body'] ); ?></p>
      <div class="rows" style="margin-top:22px">
        <?php foreach ( $d['spec'] as $s ) : ?><div class="row"><span class="k"><?php echo esc_html( $s[1] ); ?></span><span class="v"><?php echo esc_html( $s[0] ); ?></span></div><?php endforeach; ?>
      </div>
      <ul class="checks">
        <?php foreach ( $who[ $i ] as $w ) : ?><li><?php echo aa_ico( 'check' ); ?><span><?php echo esc_html( $w ); ?></span></li><?php endforeach; ?>
      </ul>
      <p style="margin-top:22px"><a class="btn btn--solid" href="<?php echo esc_url( aa_u( 'get-a-quote' ) ); ?>">Quote this service <?php echo aa_ico( 'arrow' ); ?></a></p>
    </div>
  </div>
</section>
<?php endforeach;
aa_sec_divisions( array( 'items' => $divs, 'id' => 'compare', 'eyebrow' => 'Side by side', 'title' => 'Compare all four divisions at a glance.', 'marquee' => false ) );
aa_sec_markets();
get_footer();
