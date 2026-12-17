<?php get_header();
aa_page_hero( array( 'eyebrow' => 'Newsroom', 'l1' => 'Company news', 'l2' => 'from Charlotte, NC.', 'lede' => 'Announcements, lane updates and hiring news from Absolute America Transportation, plus a direct line for media questions.', 'img' => 'news-hero.webp', 'alt' => 'Reader with a newspaper and a cup of coffee at a cafe table', 'tags' => array( 'Company News', 'Lane updates', 'Careers' ), 'cta' => array( 'Media contact', '#media' ), 'cta2' => array( 'Contact us', aa_u( 'contact-us' ) ), 'scroll' => 'Scroll — Latest announcements' ) );
aa_sec_news( array( 'filters' => false, 'query' => new WP_Query( array( 'category_name' => 'company-news', 'posts_per_page' => 12, 'ignore_sticky_posts' => true ) ), 'n' => 12, 'title' => 'Latest announcements.', 'btn' => array( 'Contact the team', aa_u( 'contact-us' ) ) ) );
?>
<section class="sec" id="media">
  <div class="shell">
    <?php aa_head( 'Media resources', 'Working on a story about regional freight?', 'We are happy to talk about trucking in the Carolinas, driver careers and how shippers can plan around capacity swings.' ); ?>
    <div class="cards rv">
      <div class="card"><div class="card__i"><?php echo aa_ico( 'mail' ); ?></div><h3>Media enquiries</h3><p>Email <a href="mailto:<?php echo esc_attr( aa_fact( 'email' ) ); ?>"><?php echo esc_html( aa_fact( 'email' ) ); ?></a> with your deadline and topic. We reply within one business day.</p><small>Press desk</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'phone' ); ?></div><h3>Call the office</h3><p>Reach our Charlotte office on <a href="tel:<?php echo esc_attr( aa_fact( 'tel' ) ); ?>"><?php echo esc_html( aa_fact( 'phone' ) ); ?></a>, <?php echo esc_html( aa_fact( 'hours' ) ); ?>.</p><small>Charlotte, NC</small></div>
      <div class="card"><div class="card__i"><?php echo aa_ico( 'doc' ); ?></div><h3>Company overview</h3><p><?php echo esc_html( aa_fact( 'name' ) ); ?> is a Charlotte, North Carolina trucking company offering truckload, regional, long-haul and freight management services.</p><small>Boilerplate</small></div>
    </div>
  </div>
</section>
<?php get_footer();
