<?php get_header();
aa_page_hero( array( 'eyebrow' => 'Supplier Portal', 'l1' => 'Work with', 'l2' => 'Absolute America.', 'lede' => 'Vendors, maintenance shops and partner carriers can register here. Approved suppliers receive service requests and are set up for payment.', 'img' => 'spl-hero.webp', 'alt' => 'Two technicians servicing a truck in a workshop', 'tags' => array( 'Vendors', 'Maintenance shops', 'Partner carriers' ), 'cta' => array( 'Register now', '#register' ), 'scroll' => 'Scroll — How registration works' ) );
?>
<section class="sec" id="process">
  <div class="shell">
    <?php aa_head( 'How it works', 'Three steps to becoming an approved supplier.', 'Registration is reviewed by our Charlotte office. There is no online account; approved suppliers are contacted by email.' ); ?>
    <div class="cards rv">
      <div class="card"><div class="card__i"><?php echo aa_ico( 'doc' ); ?></div><h3>1. Register</h3><p>Send your company details, services and service area using the form below.</p><small>5 minutes</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'check' ); ?></div><h3>2. Review</h3><p>We check your documents and may call with a few questions.</p><small>Within 3 business days</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'handshake' ); ?></div><h3>3. Onboard</h3><p>Sign the vendor agreement and we set you up for service requests and payment.</p><small>By email</small></div>
    </div>
  </div>
</section>
<section class="sec sec--pale" id="register">
  <div class="shell two rv">
    <div class="panel dark">
      <h3>What you will need</h3>
      <p>Have these ready to speed up approval.</p>
      <ul class="reqs">
        <li><?php echo aa_ico( 'check' ); ?><span>Completed W-9 and remittance details</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Current certificate of insurance</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Active operating authority (carrier partners)</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Service area and capabilities summary</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Signed vendor agreement before first order</span></li>
      </ul>
      <p style="margin-top:18px">Questions? Email <a href="mailto:<?php echo esc_attr( aa_fact( 'email' ) ); ?>" style="color:var(--teal-lite)"><?php echo esc_html( aa_fact( 'email' ) ); ?></a>.</p>
    </div>
    <div class="formcard">
      <h3>Supplier &amp; carrier registration</h3>
      <p>Fields marked * are required.</p>
      <?php aa_form( 'Supplier Registration' ); ?>
    </div>
  </div>
</section>
<?php get_footer();
