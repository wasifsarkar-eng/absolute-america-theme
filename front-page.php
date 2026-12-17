<?php get_header(); ?>
<section class="hero">
  <div class="hero__videowrap">
    <img src="<?php echo esc_url( aa_img( 'hero-poster.jpg' ) ); ?>" alt="" aria-hidden="true" width="1600" height="900" fetchpriority="high" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover">
    <video data-hero-video muted playsinline autoplay loop preload="none" poster="<?php echo esc_url( aa_img( 'hero-poster.jpg' ) ); ?>"
           data-src="<?php echo esc_url( aa_asset( 'video/hero.mp4' ) ); ?>" aria-hidden="true" tabindex="-1"></video>
  </div>
  <div class="hero__spacer"></div>
  <div class="hero__foot">
    <div class="shell hero__row">
      <div style="min-width:0">
        <div class="hero__sub"><i aria-hidden="true"></i><span>Reliable trucking out of Charlotte, North Carolina</span></div>
        <h1><span>Moving Your Business Forward,</span> <span>One Mile at a Time.</span></h1>
        <div class="hero__cta">
          <a class="btn btn--solid" href="<?php echo esc_url( aa_u( 'get-a-quote' ) ); ?>">Get a Quote <?php echo aa_ico( 'arrow' ); ?></a>
          <a class="btn btn--line" href="<?php echo esc_url( aa_u( 'customer-support' ) ); ?>">Customer Support</a>
        </div>
      </div>
      <div class="hero__tags">
        <span class="tag">Full Truckload</span>
        <span class="tag">Regional Delivery</span>
        <span class="tag">Long Haul</span>
      </div>
    </div>
  </div>
  <div class="hero__scroll" aria-hidden="true">Scroll — Our services overview</div>
</section>
<?php
aa_sec_divisions();
aa_sec_coverage();
aa_sec_markets();
aa_sec_safety();
aa_sec_partners();
aa_sec_news( array( 'filters' => false ) );
aa_sec_testimonials();
aa_sec_careers_suppliers();
get_footer();
