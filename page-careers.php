<?php get_header();
aa_page_hero( array( 'eyebrow' => 'Careers', 'l1' => 'Drive with a team', 'l2' => 'that has your back.', 'lede' => 'Weekly pay, late-model equipment and dispatchers who plan routes that respect your time at home.', 'img' => 'car-hero.webp', 'alt' => 'Technician with crossed arms standing beside a blue truck cab', 'tags' => array( 'CDL-A Drivers', 'Dispatch', 'Operations' ), 'cta' => array( 'Apply now', '#apply' ), 'scroll' => 'Scroll — Open positions' ) );
$jobs = array(
	array( 'CDL-A Regional Driver', 'Full time · Charlotte, NC', 'Home most weekends · Southeast lanes' ),
	array( 'CDL-A Local Driver', 'Full time · Charlotte, NC', 'Home daily · Day cab, Carolinas runs' ),
	array( 'Dispatcher', 'Full time · Charlotte, NC', 'Day shift · Load planning and check calls' ),
	array( 'Diesel Technician', 'Full time · Charlotte, NC', 'Preventive maintenance and repairs' ),
);
?>
<section class="sec" id="openings">
  <div class="shell">
    <?php aa_head( 'Open positions', 'Current openings in Charlotte.', 'All positions are based at our Charlotte, North Carolina operation.' ); ?>
    <div class="news rv">
      <?php foreach ( $jobs as $j ) : ?>
      <a class="na" href="#apply"><span class="d"><?php echo esc_html( $j[1] ); ?></span><span style="min-width:0"><span class="c"><?php echo esc_html( $j[2] ); ?></span><h3><?php echo esc_html( $j[0] ); ?></h3></span><?php echo aa_ico( 'arrow' ); ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="sec sec--dark" id="benefits">
  <div class="shell">
    <?php aa_head( 'Why drive with us', 'Pay, equipment and respect.', 'What every driver and team member can count on.', null, false ); ?>
    <div class="cards cards--dark rv">
      <div class="card"><div class="card__i"><?php echo aa_ico( 'clock' ); ?></div><h3>Weekly pay</h3><p>Paid every week by direct deposit, with clear settlement statements.</p><small>Direct deposit</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'truck' ); ?></div><h3>Late-model trucks</h3><p>Well-maintained, automatic tractors with ELDs, GPS and cameras.</p><small>Scheduled maintenance</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'pin' ); ?></div><h3>Home time</h3><p>Regional drivers home most weekends; local drivers home every night.</p><small>Planned routes</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'cross' ); ?></div><h3>Health &amp; dental</h3><p>Health and dental coverage options after the introductory period.</p><small>Benefits</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'handshake' ); ?></div><h3>Respectful dispatch</h3><p>Dispatchers who plan realistic loads and pick up the phone.</p><small>24/7 support</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'star' ); ?></div><h3>Safety bonus</h3><p>Quarterly bonus for clean inspections and safe driving records.</p><small>Paid quarterly</small></div>
    </div>
  </div>
</section>
<section class="sec sec--pale" id="apply">
  <div class="shell cols-form">
    <div class="rv" style="min-width:0">
      <span class="eyebrow" style="color:var(--teal)">Apply</span>
      <h2 style="font-size:clamp(1.75rem,3.7vw,2.7rem);margin-top:12px">Start your application.</h2>
      <p style="color:var(--muted);margin-top:14px;font-size:15px">Tell us about yourself and our hiring team will contact you within two business days. Driver positions require a valid CDL-A and DOT medical card.</p>
      <ul class="checks">
        <li><?php echo aa_ico( 'check' ); ?><span>Minimum 21 years of age for CDL positions</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>12 months of verifiable experience preferred</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Background check and drug screen required</span></li>
      </ul>
      <p class="eeo" style="font-size:12px;color:var(--muted);margin-top:22px"><?php echo esc_html( aa_fact( 'name' ) ); ?> is an Equal Opportunity Employer. Reasonable accommodation for the application process is available on request at <?php echo esc_html( aa_fact( 'phone' ) ); ?>.</p>
    </div>
    <div class="formcard rv">
      <h3>Employment application</h3>
      <p>Fields marked * are required.</p>
      <?php aa_form( 'Careers Application' ); ?>
    </div>
  </div>
</section>
<?php get_footer();
