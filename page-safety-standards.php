<?php get_header();
aa_page_hero( array( 'eyebrow' => 'Safety Standards', 'l1' => 'Safety is not a slogan.', 'l2' => 'It is how we operate.', 'lede' => 'Driver qualification, equipment maintenance and cargo handling standards applied to every load, every day.', 'img' => 'saf-hero.webp', 'alt' => 'Driver in a high-visibility vest at the wheel of a truck', 'tags' => array( 'Driver standards', 'Equipment checks', 'Cargo care' ), 'cta' => array( 'Get a Quote', aa_u( 'get-a-quote' ) ), 'scroll' => 'Scroll — Our standards' ) );
aa_sec_safety( array( 'cta' => array( 'Ask about our safety programme', aa_u( 'contact-us' ) ) ) );
?>
<section class="sec" id="programmes">
  <div class="shell">
    <?php aa_head( 'Our standards', 'Six standards every load is held to.', 'They cover the people, equipment and processes behind each delivery.' ); ?>
    <div class="cards rv">
      <div class="card"><div class="card__i"><?php echo aa_ico( 'users' ); ?></div><h3>Driver qualification</h3><p>Valid CDL, clean motor-vehicle record, DOT medical card and road test before a driver is dispatched.</p><small>Hiring standard</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'shield' ); ?></div><h3>Drug &amp; alcohol programme</h3><p>Pre-employment, random and post-incident testing in line with federal motor carrier rules.</p><small>Federal rules</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'clock' ); ?></div><h3>Hours of service</h3><p>Electronic logs and realistic scheduling so no driver is pushed to beat a delivery window.</p><small>ELD monitored</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'wrench' ); ?></div><h3>Equipment inspection</h3><p>Documented pre-trip and post-trip inspections and preventive maintenance on a fixed schedule.</p><small>Every shift</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'box' ); ?></div><h3>Cargo securement</h3><p>Load bars, straps and seal checks on every load, with photos at pickup when requested.</p><small>Seal &amp; photo record</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'cam' ); ?></div><h3>Ongoing coaching</h3><p>Monthly safety meetings and camera-based coaching to keep good habits sharp.</p><small>Monthly</small></div>
    </div>
  </div>
</section>
<section class="sec" id="credentials">
  <div class="shell">
    <?php aa_head( 'Credentials & insurance', 'Paperwork you can check before the first load.', 'We share carrier documents directly with shippers and brokers during onboarding rather than publishing them here.' ); ?>
    <div class="cards rv">
      <div class="card"><div class="card__i"><?php echo aa_ico( 'doc' ); ?></div><h3>Operating authority</h3><p>USDOT and MC details are provided on request and printed on every rate confirmation, so you can verify them with FMCSA yourself.</p><small>On request</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'shield' ); ?></div><h3>Certificate of insurance</h3><p>Auto liability and cargo coverage certificates are issued to you as certificate holder before freight moves.</p><small>Issued per customer</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'handshake' ); ?></div><h3>Carrier packet</h3><p>W-9, insurance certificate and signed carrier agreement sent the same business day you ask for them.</p><small>Same-day turnaround</small></div>
    </div>
  </div>
</section>
<section class="sec sec--pale">
  <div class="shell split">
    <div class="rv" style="min-width:0">
      <span class="eyebrow" style="color:var(--teal)">If something goes wrong</span>
      <h2>A clear process for incidents and claims.</h2>
      <p>Our commitment to professionalism includes owning problems quickly. If a delivery is delayed or freight is damaged, you hear it from us first, with a plan.</p>
      <ul class="checks">
        <li><?php echo aa_ico( 'check' ); ?><span>Immediate call from dispatch with the facts and a revised ETA</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Photos and driver statement collected the same day</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Claims acknowledged within one business day</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Root-cause review shared with you after resolution</span></li>
      </ul>
    </div>
    <div class="split__img rv"><img src="<?php echo esc_url( aa_img( 'saf-team.webp' ) ); ?>" alt="Three team members in high-visibility vests talking in a warehouse" width="1600" height="900" loading="lazy"></div>
  </div>
</section>
<?php get_footer();
