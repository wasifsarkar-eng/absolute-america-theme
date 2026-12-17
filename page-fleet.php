<?php get_header();
aa_page_hero( array( 'eyebrow' => 'Fleet', 'l1' => 'Late-model equipment,', 'l2' => 'maintained to a standard.', 'lede' => 'Sleeper and day cab tractors, 53-foot dry vans and liftgate box trucks, all tracked, inspected and serviced on schedule.', 'img' => 'fl-hero.webp', 'alt' => 'Row of tractor-trailers parked under a cloudy sky', 'tags' => array( 'ELD equipped', 'GPS tracked', 'Dash cameras' ), 'cta' => array( 'Get a Quote', aa_u( 'get-a-quote' ) ), 'scroll' => 'Scroll — Equipment' ) );
aa_sec_divisions( array( 'id' => 'equipment', 'items' => aa_fleet_data(), 'eyebrow' => 'Our equipment', 'title' => 'The right truck for every load we accept.', 'lede' => 'We match equipment to freight before we quote, so what shows up at your dock is what your shipment actually needs.', 'marquee' => false ) );
?>
<section class="sec" id="technology">
  <div class="shell">
    <?php aa_head( 'On every truck', 'Technology that keeps freight visible and drivers safe.', 'Standard across the fleet, not an upgrade you have to ask for.' ); ?>
    <div class="cards cards--4 rv">
      <div class="card"><div class="card__i"><?php echo aa_ico( 'sat' ); ?></div><h3>GPS tracking</h3><p>Live location for every power unit, shared by dispatch with your team whenever you need it.</p><small>Live location</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'clock' ); ?></div><h3>Electronic logging</h3><p>ELDs on every tractor keep hours of service accurate and help us plan realistic delivery times.</p><small>Hours of service</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'cam' ); ?></div><h3>Forward-facing cameras</h3><p>Dash cameras support driver coaching and give a clear record if anything happens on the road.</p><small>Driver coaching</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'gauge' ); ?></div><h3>Engine diagnostics</h3><p>Fault codes reach our maintenance lead in real time so small issues are fixed before they cause delays.</p><small>Real-time alerts</small></div>
    </div>
  </div>
</section>
<section class="sec sec--pale" id="maintenance">
  <div class="shell split">
    <div class="split__img rv"><img src="<?php echo esc_url( aa_img( 'fl-maint.webp' ) ); ?>" alt="Mechanic working on a truck engine in the shop" width="1600" height="900" loading="lazy"></div>
    <div class="rv" style="min-width:0">
      <span class="eyebrow" style="color:var(--teal)">Maintenance programme</span>
      <h2>Preventive maintenance, not roadside repairs.</h2>
      <p>Every unit follows a written maintenance schedule. Drivers complete a full pre-trip and post-trip inspection on each shift, and any defect is fixed before the truck is dispatched again.</p>
      <ul class="checks">
        <li><?php echo aa_ico( 'check' ); ?><span>Preventive service every 25,000 miles or 90 days</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Annual inspections on every tractor and trailer</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Tire and brake checks logged on each pre-trip</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Trailers swept and inspected before every load</span></li>
      </ul>
    </div>
  </div>
</section>
<?php get_footer();
