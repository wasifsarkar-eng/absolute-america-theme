<?php get_header();
aa_page_hero( array( 'eyebrow' => 'Get a Quote', 'l1' => 'Freight quotes', 'l2' => 'in two business hours.', 'lede' => 'Share the lane, freight and timing. A Charlotte-based coordinator will reply with a clear, all-in rate.', 'img' => 'quo-hero.webp', 'alt' => 'Shipping checklist on a clipboard resting on a carton', 'tags' => array( 'FTL', 'Regional', 'Long Haul' ), 'cta' => array( 'Start your quote', '#quote' ) ) );
?>
<section class="sec sec--pale" id="quote">
  <div class="shell layout-side">
    <div class="formcard rv">
      <h3>Request a freight quote</h3>
      <p>Fields marked * are required. The more detail you provide, the more accurate your rate.</p>
      <?php aa_form( 'Get a Quote' ); ?>
    </div>
    <aside class="rv">
      <div class="side-card"><h3>What happens next</h3>
        <ul class="checks" style="margin-top:12px">
          <li><?php echo aa_ico( 'check' ); ?><span>We confirm equipment and availability</span></li>
          <li><?php echo aa_ico( 'check' ); ?><span>You receive an all-in rate by email</span></li>
          <li><?php echo aa_ico( 'check' ); ?><span>Accept and we send a rate confirmation</span></li>
        </ul>
      </div>
      <div class="side-card"><h3>Need it today?</h3><p>Same-day and urgent loads go straight to dispatch.</p><a class="btn btn--solid" href="tel:<?php echo esc_attr( aa_fact( 'tel' ) ); ?>"><?php echo aa_ico( 'phone' ); ?> <?php echo esc_html( aa_fact( 'phone' ) ); ?></a></div>
      <div class="side-card"><h3>Prefer email?</h3><p>Send lane, freight and dates to <a href="mailto:<?php echo esc_attr( aa_fact( 'email' ) ); ?>" style="color:var(--teal)"><?php echo esc_html( aa_fact( 'email' ) ); ?></a>.</p></div>
    </aside>
  </div>
</section>
<?php aa_sec_partners(); get_footer();
