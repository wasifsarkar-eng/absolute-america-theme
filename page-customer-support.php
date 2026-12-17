<?php get_header();
aa_page_hero( array( 'eyebrow' => 'Customer Support', 'l1' => 'Help with freight', 'l2' => 'already on the move.', 'lede' => 'Load status, paperwork, billing and claims, handled by people who know your shipment. Have your load or reference number ready.', 'img' => 'sup-hero.webp', 'alt' => 'Support coordinator wearing a headset', 'tags' => array( 'Dispatch 24/7', 'PODs same day', 'Billing' ), 'cta' => array( 'Open a request', '#support-form' ), 'cta2' => array( 'Call ' . aa_fact( 'phone' ), 'tel:' . aa_fact( 'tel' ) ), 'scroll' => 'Scroll — Support options' ) );
?>
<section class="sec" id="support">
  <div class="shell">
    <?php aa_head( 'Support options', 'The right person for each question.', 'Choose the topic that matches your request. Urgent issues with a load in transit should always go to dispatch by phone.' ); ?>
    <div class="cards cards--4 rv">
      <div class="card"><div class="card__i"><?php echo aa_ico( 'sat' ); ?></div><h3>Load status</h3><p>Location and ETA updates from dispatch at any hour, any day.</p><small>Call <?php echo esc_html( aa_fact( 'phone' ) ); ?></small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'doc' ); ?></div><h3>Proof of delivery</h3><p>Signed PODs and bills of lading are emailed the same day as delivery.</p><small>Same day</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'mail' ); ?></div><h3>Billing questions</h3><p>Invoice copies, payment status and rate confirmation questions.</p><small>1 business day</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'shield' ); ?></div><h3>Claims</h3><p>Report damage or shortage with photos and the delivery receipt. We acknowledge within one business day.</p><small>Choose "Claim" below</small></div>
    </div>
  </div>
</section>
<section class="sec sec--pale" id="support-form">
  <div class="shell cols-form">
    <div class="rv" style="min-width:0">
      <span class="eyebrow" style="color:var(--teal)">Open a request</span>
      <h2 style="font-size:clamp(1.75rem,3.7vw,2.7rem);margin-top:12px">Tell us what you need.</h2>
      <div class="rows" style="margin-top:26px">
        <div class="row"><span class="k">Dispatch</span><span class="v"><a href="tel:<?php echo esc_attr( aa_fact( 'tel' ) ); ?>"><?php echo esc_html( aa_fact( 'phone' ) ); ?></a> · 24 hours, 7 days</span></div>
        <div class="row"><span class="k">Email</span><span class="v"><a href="mailto:<?php echo esc_attr( aa_fact( 'email' ) ); ?>"><?php echo esc_html( aa_fact( 'email' ) ); ?></a></span></div>
        <div class="row"><span class="k">Office hours</span><span class="v">Mon–Fri 7:00 a.m. – 6:00 p.m. ET</span></div>
        <div class="row"><span class="k">Claims</span><span class="v">Include photos, the delivery receipt and the load number</span></div>
      </div>
    </div>
    <div class="formcard rv">
      <h3>Support request</h3>
      <p>Fields marked * are required.</p>
      <?php aa_form( 'Customer Support' ); ?>
    </div>
  </div>
</section>
<?php get_footer();
