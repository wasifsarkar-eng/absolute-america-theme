<?php get_header();
aa_page_hero( array( 'eyebrow' => 'Services', 'l1' => 'Truckload freight,', 'l2' => 'delivered on schedule.', 'lede' => 'Full truckload, regional delivery, long-haul lanes and managed freight programmes from our Charlotte, North Carolina base.', 'img' => 'svc-hero.webp', 'alt' => 'Long warehouse aisle with pallets stacked on racking', 'tags' => array( 'Full Truckload', 'Regional', 'Long Haul', 'Dedicated' ), 'cta' => array( 'Get a Quote', aa_u( 'get-a-quote' ) ), 'cta2' => array( 'View our divisions', aa_u( 'divisions' ) ), 'cta3' => array( 'Talk to dispatch', 'tel:' . aa_fact( 'tel' ) ), 'scroll' => 'Scroll — Service details' ) );
aa_sec_divisions( array( 'items' => aa_services_page_data(), 'title' => 'One trucking partner. Four ways to move your freight.' ) );
?>
<section class="sec" id="process">
  <div class="shell">
    <?php aa_head( 'How it works', 'From quote to proof of delivery in four steps.', 'Clear communication at every stage: you always know where your freight is and who is responsible for it.' ); ?>
    <div class="cards cards--4 rv">
      <div class="card"><span class="card__n">01</span><div class="card__i"><?php echo aa_ico( 'doc' ); ?></div><h3>Request a quote</h3><p>Send lane, freight and timing details online or by phone. We reply within two business hours.</p><small>Online · Phone · Email</small></div>
      <div class="card"><span class="card__n">02</span><div class="card__i"><?php echo aa_ico( 'handshake' ); ?></div><h3>Confirm the load</h3><p>You receive a rate confirmation with pickup, delivery appointments and any accessorials spelled out.</p><small>Rate confirmation</small></div>
      <div class="card"><span class="card__n">03</span><div class="card__i"><?php echo aa_ico( 'route' ); ?></div><h3>Track in transit</h3><p>GPS tracking and proactive check calls from dispatch at pickup, in transit and before arrival.</p><small>GPS · Check calls</small></div>
      <div class="card"><span class="card__n">04</span><div class="card__i"><?php echo aa_ico( 'check' ); ?></div><h3>Deliver &amp; document</h3><p>Signed proof of delivery is sent the same day, followed by a clean, accurate invoice.</p><small>Same-day POD</small></div>
    </div>
  </div>
</section>
<?php
aa_sec_markets();
aa_sec_partners();
get_footer();
