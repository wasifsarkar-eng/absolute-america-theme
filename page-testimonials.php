<?php get_header();
aa_page_hero( array( 'eyebrow' => 'Testimonials', 'l1' => 'Trusted by shippers', 'l2' => 'across the Carolinas.', 'lede' => 'Long-term relationships built through consistent service, honest communication and freight that arrives as promised.', 'img' => 'tst-hero.webp', 'alt' => 'Two business partners shaking hands', 'tags' => array( 'Reliability', 'Professionalism', 'Customer Satisfaction' ), 'cta' => array( 'Become a customer', aa_u( 'get-a-quote' ) ), 'scroll' => 'Scroll — Customer stories' ) );
aa_sec_testimonials( array( 'btn' => array( 'Share your experience', aa_u( 'contact-us' ) . '#contact-form' ) ) );
$more = array(
	array( 'Derrick Hall', 'Plant Manager · Metal fabrication, Gastonia NC', 'Our outbound loads used to slip a day every week. Since switching, the trucks are at the dock at seven and our customers get their steel when we promised.' ),
	array( 'Priya Shah', 'Supply Chain Analyst · Consumer goods distributor', 'The weekly lane report is simple and accurate. I can show my director exactly how we performed without chasing anyone for data.' ),
	array( 'Carla Mendes', 'Purchasing Lead · Construction supply, Concord NC', 'Job-site deliveries are hard. Their drivers call ahead, unload carefully and work with our crews instead of around them.' ),
	array( 'Robert King', 'Freight Broker · Atlanta GA', 'Paperwork is right the first time, check calls happen without reminders, and the rate on the confirmation is the rate on the invoice.' ),
	array( 'Angela Brooks', 'Office Manager · Packaging company, Fort Mill SC', 'Small company, big-company service. When I call, a real person in Charlotte answers and solves the problem.' ),
	array( 'Kevin Osei', 'Warehouse Supervisor · Food & beverage, Columbia SC', 'Clean trailers, sealed loads and delivery inside our receiving window. That is all we ask, and they deliver it every time.' ),
);
?>
<section class="sec sec--pale">
  <div class="shell">
    <?php aa_head( 'More feedback', 'In their words.', 'Comments shared by customers after delivery. Names are published with permission.' ); ?>
    <div class="tqs rv">
      <?php foreach ( $more as $m ) : ?>
      <figure class="tq"><?php echo aa_ico( 'quote' ); ?><blockquote>&ldquo;<?php echo esc_html( $m[2] ); ?>&rdquo;</blockquote><figcaption class="who"><b><?php echo esc_html( $m[0] ); ?></b><span><?php echo esc_html( $m[1] ); ?></span></figcaption></figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php aa_sec_safety(); get_footer();
