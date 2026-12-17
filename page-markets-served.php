<?php get_header();
aa_page_hero( array( 'eyebrow' => 'Markets Served', 'l1' => 'Six industries.', 'l2' => 'One standard of service.', 'lede' => 'Retail, manufacturing, building supply, food and beverage, automotive and healthcare shippers rely on us for dry van freight across the Southeast.', 'img' => 'mkt-hero.webp', 'alt' => 'Warehouse racking loaded with palletized goods', 'tags' => array( 'Retail', 'Manufacturing', 'Building supply', 'Food & beverage' ), 'cta' => array( 'Get a Quote', aa_u( 'get-a-quote' ) ), 'cta2' => array( 'See our coverage', aa_u( 'coverage-area' ) ), 'scroll' => 'Scroll — Industries' ) );
aa_sec_markets();
$how = array(
	array( 'Retail & E-commerce', 'Appointment scheduling with DC receiving, live or drop unloads, and proof of delivery sent the same day.' ),
	array( 'Manufacturing', 'Recurring lanes tied to production schedules, with inbound raw materials and outbound finished goods on one plan.' ),
	array( 'Construction & Building Supply', 'Pallet and floor-loaded materials to yards and job sites, with a call ahead so crews are ready to receive.' ),
	array( 'Food & Beverage', 'Shelf-stable product in clean, inspected dry vans with seal numbers recorded at pickup and delivery.' ),
	array( 'Automotive & Parts', 'Time-definite and multi-stop runs between suppliers, dealers and plants with live tracking on request.' ),
	array( 'Healthcare Supplies', 'Non-hazardous medical and pharmacy supplies moved as sealed loads with signed chain-of-custody records.' ),
);
?>
<section class="sec" id="how">
  <div class="shell">
    <?php aa_head( 'How we handle it', 'What each industry gets from us.', '', array( 'Talk to a planner', aa_u( 'contact-us' ) ) ); ?>
    <div class="news rv">
      <?php foreach ( $how as $i => $h ) : ?>
      <a class="na" href="<?php echo esc_url( aa_u( 'get-a-quote' ) ); ?>"><span class="d"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><span style="min-width:0"><span class="c"><?php echo esc_html( $h[1] ); ?></span><h3><?php echo esc_html( $h[0] ); ?></h3></span><?php echo aa_ico( 'arrow' ); ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="sec sec--pale">
  <div class="shell split">
    <div class="split__img rv"><img src="<?php echo esc_url( aa_img( 'mkt-check.webp' ) ); ?>" alt="Worker checking a delivery list on a clipboard beside a van" width="1600" height="900" loading="lazy"></div>
    <div class="rv" style="min-width:0">
      <span class="eyebrow" style="color:var(--teal)">Not on the list?</span>
      <h2>If it fits in a dry van, we can likely move it.</h2>
      <p>We haul non-hazardous, non-temperature-controlled freight for many other shippers too. Tell us what you ship and where, and a planner will confirm equipment and pricing.</p>
      <ul class="checks">
        <li><?php echo aa_ico( 'check' ); ?><span>Palletized, boxed and floor-loaded freight</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Full truckload and dedicated recurring lanes</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Quotes returned within two business hours</span></li>
      </ul>
    </div>
  </div>
</section>
<section class="mq-band" aria-hidden="true"><?php aa_marquee(); ?></section>
<?php get_footer();
