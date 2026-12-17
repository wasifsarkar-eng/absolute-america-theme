</main>
<?php if ( ! is_page( 'get-a-quote' ) ) { aa_cta(); } ?>
<footer class="foot">
  <div class="shell">
    <div class="foot__top">
      <div class="foot__brand">
        <a class="brand" href="<?php echo esc_url( aa_u() ); ?>" style="color:#fff">
          <img class="brand__logo" src="<?php echo esc_url( aa_asset( 'brand/logo-badge.png' ) ); ?>" alt="<?php echo esc_attr( aa_fact( 'name' ) ); ?> logo" width="64" height="64">
          <span class="brand__name" style="display:block">Absolute America<small>Transportation LLC</small></span>
        </a>
        <p>A Charlotte, North Carolina trucking company providing reliable, safe and professional freight transportation. <?php echo esc_html( aa_fact( 'tagline' ) ); ?></p>
      </div>
      <div><h4>Company</h4><ul>
        <li><a href="<?php echo esc_url( aa_u( 'divisions' ) ); ?>">Divisions</a></li>
        <li><a href="<?php echo esc_url( aa_u( 'coverage-area' ) ); ?>">Coverage area</a></li>
        <li><a href="<?php echo esc_url( aa_u( 'markets-served' ) ); ?>">Markets served</a></li>
        <li><a href="<?php echo esc_url( aa_u( 'safety-standards' ) ); ?>">Safety standards</a></li>
      </ul></div>
      <div><h4>Customers</h4><ul>
        <li><a href="<?php echo esc_url( aa_u( 'get-a-quote' ) ); ?>">Get a quote</a></li>
        <li><a href="<?php echo esc_url( aa_u( 'customer-support' ) ); ?>">Customer support</a></li>
        <li><a href="<?php echo esc_url( aa_u( 'testimonials' ) ); ?>">Testimonials</a></li>
        <li><a href="<?php echo esc_url( aa_u( 'newsroom' ) ); ?>">Newsroom</a></li>
      </ul></div>
      <div><h4>Work with us</h4><ul>
        <li><a href="<?php echo esc_url( aa_u( 'supplier-portal' ) ); ?>">Supplier portal</a></li>
        <li><a href="<?php echo esc_url( aa_u( 'contact-us' ) ); ?>">Contact us</a></li>
        <li><a href="mailto:<?php echo esc_attr( aa_fact( 'email' ) ); ?>"><?php echo esc_html( aa_fact( 'email' ) ); ?></a></li>
		   <li><a href="<?php echo esc_url( aa_u( 'careers' ) ); ?>">Careers</a></li>
      </ul></div>
    </div>
    <div class="legal">
      <p><b>Contact.</b> Office: <?php echo esc_html( aa_fact( 'city' ) ); ?>. Mailing address: <?php echo esc_html( aa_fact( 'po' ) ); ?>. Phone <a href="tel:<?php echo esc_attr( aa_fact( 'tel' ) ); ?>"><?php echo esc_html( aa_fact( 'phone' ) ); ?></a> · Email <a href="mailto:<?php echo esc_attr( aa_fact( 'email' ) ); ?>"><?php echo esc_html( aa_fact( 'email' ) ); ?></a>. <?php echo esc_html( aa_fact( 'hours' ) ); ?>.</p>
      <p><b>Rates &amp; quotes.</b> Quotes are based on the shipment details provided and are confirmed on the rate confirmation issued before pickup. Accessorial charges such as detention, lumper or layover apply only as listed on that confirmation.</p>
      <p><b>Equal opportunity &amp; accessibility.</b> <?php echo esc_html( aa_fact( 'name' ) ); ?> is an Equal Opportunity Employer. We aim to meet WCAG 2.1 Level AA; to report a barrier on this site, email <a href="mailto:<?php echo esc_attr( aa_fact( 'email' ) ); ?>"><?php echo esc_html( aa_fact( 'email' ) ); ?></a>.</p>
    </div>
    <div class="foot__bar">
      <span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( aa_fact( 'name' ) ); ?> · Charlotte, North Carolina</span>
      <span><a href="<?php echo esc_url( aa_u( 'contact-us' ) ); ?>">Contact</a> · <a href="<?php echo esc_url( aa_u( 'get-a-quote' ) ); ?>">Get a Quote</a></span>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
