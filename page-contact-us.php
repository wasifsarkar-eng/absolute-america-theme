<?php get_header();
aa_page_hero( array( 'eyebrow' => 'Contact Us', 'l1' => 'Talk to a real person', 'l2' => 'in Charlotte.', 'lede' => 'Questions about a load, a quote or working with us? Our office and dispatch team are ready to help.', 'img' => 'con-hero.webp', 'alt' => 'Office coordinator on a phone call taking notes at a desk', 'tags' => array( 'Dispatch 24/7', 'Office Mon–Fri' ), 'cta' => array( 'Send a message', '#contact-form' ), 'cta2' => array( 'Call ' . aa_fact( 'phone' ), 'tel:' . aa_fact( 'tel' ) ) ) );
?>
<section class="sec" id="contact-form">
  <div class="shell cols-form">
    <div class="rv" style="min-width:0">
      <span class="eyebrow" style="color:var(--teal)">Get in touch</span>
      <h2 style="font-size:clamp(1.75rem,3.7vw,2.7rem);margin-top:12px">We reply within one business day.</h2>
      <div class="rows" style="margin-top:26px">
        <div class="row"><span class="k">Phone</span><span class="v"><a href="tel:<?php echo esc_attr( aa_fact( 'tel' ) ); ?>"><?php echo esc_html( aa_fact( 'phone' ) ); ?></a></span></div>
        <div class="row"><span class="k">Email</span><span class="v"><a href="mailto:<?php echo esc_attr( aa_fact( 'email' ) ); ?>"><?php echo esc_html( aa_fact( 'email' ) ); ?></a></span></div>
        <div class="row"><span class="k">Office</span><span class="v"><?php echo esc_html( aa_fact( 'city' ) ); ?></span></div>
        <div class="row"><span class="k">Mailing address</span><span class="v"><?php echo esc_html( aa_fact( 'po' ) ); ?></span></div>
        <div class="row"><span class="k">Hours</span><span class="v">Office Mon–Fri 7:00 a.m. – 6:00 p.m. ET<br>Dispatch 24 hours, 7 days</span></div>
      </div>
      <div class="anchor-pills"><a href="<?php echo esc_url( aa_u( 'get-a-quote' ) ); ?>">Get a quote</a><a href="<?php echo esc_url( aa_u( 'customer-support' ) ); ?>">Customer support</a><a href="<?php echo esc_url( aa_u( 'supplier-portal' ) ); ?>">Supplier portal</a></div>
    </div>
    <div class="formcard rv">
      <h3>Send us a message</h3>
      <p>Fields marked * are required.</p>
      <?php aa_form( 'Contact Us' ); ?>
    </div>
  </div>
</section>
<section class="sec sec--pale" id="more-help">
  <div class="shell">
    <?php aa_head( 'More ways we can help', 'Find the right team faster.', 'Existing customers, suppliers and the media each have a dedicated page.' ); ?>
    <div class="cards rv">
      <a class="card" href="<?php echo esc_url( aa_u( 'customer-support' ) ); ?>"><div class="card__i"><?php echo aa_ico( 'sat' ); ?></div><h3>Customer support</h3><p>Load status, proof of delivery, billing questions and claims for freight we are moving for you.</p><small>Open support</small></a>
      <a class="card" href="<?php echo esc_url( aa_u( 'supplier-portal' ) ); ?>"><div class="card__i"><?php echo aa_ico( 'handshake' ); ?></div><h3>Supplier portal</h3><p>Vendors, maintenance shops and partner carriers can register to work with us.</p><small>Register</small></a>
      <a class="card" href="<?php echo esc_url( aa_u( 'newsroom' ) ); ?>"><div class="card__i"><?php echo aa_ico( 'doc' ); ?></div><h3>Newsroom</h3><p>Company announcements, lane updates and a direct line for media questions.</p><small>Read the news</small></a>
    </div>
  </div>
</section>
<?php get_footer();
