<?php
/**
 * Reusable page sections. Markup follows the approved reference layout;
 * copy is rewritten for Absolute America Transportation LLC.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function aa_head( $eyebrow, $title, $lede = '', $btn = null, $teal = true ) {
	echo '<div class="head rv"><div style="min-width:0"><span class="eyebrow"' . ( $teal ? ' style="color:var(--teal)"' : '' ) . '>' . esc_html( $eyebrow ) . '</span><h2>' . esc_html( $title ) . '</h2></div>';
	if ( $btn ) {
		echo '<a class="btn btn--line" href="' . esc_url( $btn[1] ) . '">' . esc_html( $btn[0] ) . '</a>';
	} elseif ( $lede ) {
		echo '<p>' . esc_html( $lede ) . '</p>';
	}
	echo '</div>';
}

/* ---------------- data ---------------- */
function aa_services_data() {
	return array(
		array( 'name' => 'Full Truckload (FTL)', 'v' => 'Dry van', 'img' => 'fleet-1.webp', 'alt' => 'Line of semi trucks staged in a yard',
			'body' => 'Dedicated 53-foot dry van capacity for palletized and floor-loaded freight. One shipper, one truck, direct from pickup to delivery with no re-handling along the way.',
			'tags' => array( 'Up to 26 pallets', '45,000 lb max', 'Drop & hook', 'Live load / unload' ),
			'spec' => array( array( '53 ft', 'Trailer length' ), array( '24/7', 'Dispatch' ), array( '2 hr', 'Quote turnaround' ) ) ),
		array( 'name' => 'Regional & Local Delivery', 'v' => 'Same day', 'img' => 'fleet-6.webp', 'alt' => 'Semi trucks parked side by side',
			'body' => 'Same-day and next-morning runs across the Charlotte metro and the Carolinas, sized for distribution centres, retailers and job sites that run on tight receiving windows.',
			'tags' => array( 'Charlotte metro', 'Appointment delivery', 'Multi-stop routes', 'Liftgate on request' ),
			'spec' => array( array( '250 mi', 'Same-day radius' ), array( '2', 'States in core zone' ), array( '7 a.m.', 'Earliest drop' ) ) ),
		array( 'name' => 'Long-Haul Freight', 'v' => 'Interstate', 'img' => 'fleet-11.webp', 'alt' => 'Tractor units lined up at a truck stop',
			'body' => 'Interstate lanes out of Charlotte along I-85, I-77, I-40 and I-95 into the Southeast, Mid-Atlantic and Tennessee Valley, with check calls at every stop.',
			'tags' => array( 'I-85 / I-77 / I-40', 'Team drivers available', 'GPS tracking', 'Check calls' ),
			'spec' => array( array( '9', 'States served' ), array( '1–2', 'Days typical transit' ), array( '100%', 'Loads tracked' ) ) ),
		array( 'name' => 'Freight Management', 'v' => 'Dedicated', 'img' => 'fleet-16.webp', 'alt' => 'Trucks in a fleet yard viewed from the front',
			'body' => 'Recurring and dedicated lanes planned around your production calendar: one point of contact, scheduled capacity, and weekly reporting on every load we move for you.',
			'tags' => array( 'Dedicated capacity', 'Weekly reporting', 'One account manager', 'Surge planning' ),
			'spec' => array( array( '1', 'Point of contact' ), array( 'Weekly', 'Lane reports' ), array( '30 day', 'Capacity planning' ) ) ),
	);
}
function aa_fleet_data() {
	return array(
		array( 'name' => 'Sleeper Tractors', 'v' => '12 units', 'img' => 'fl-sleeper.webp', 'alt' => 'Two white sleeper tractors with trailers parked side by side',
			'body' => 'Late-model sleeper tractors for regional and long-haul lanes. Every unit runs an electronic logging device, GPS tracking and forward-facing camera.',
			'tags' => array( 'ELD equipped', 'GPS tracked', 'Dash cameras', 'Automatic transmissions' ),
			'spec' => array( array( '12', 'Units' ), array( '3.1 yr', 'Average age' ), array( '25k mi', 'Service interval' ) ) ),
		array( 'name' => 'Day Cab Tractors', 'v' => '6 units', 'img' => 'fl-daycab.webp', 'alt' => 'Blue day cab tractor pulling a trailer on a two-lane road',
			'body' => 'Day cabs for Charlotte-area and Carolinas runs, shuttle work between docks and drop-trailer programmes where drivers are home every night.',
			'tags' => array( 'Local & shuttle', 'Home daily', 'Drop & hook', 'Yard moves' ),
			'spec' => array( array( '6', 'Units' ), array( '2.7 yr', 'Average age' ), array( '250 mi', 'Typical radius' ) ) ),
		array( 'name' => '53 ft Dry Vans', 'v' => '22 trailers', 'img' => 'fl-dryvan.webp', 'alt' => 'Red tractor hauling a long white dry van trailer past desert hills',
			'body' => 'Air-ride 53-foot dry vans with logistic posts and load bars for secure, weather-tight transport of palletized and floor-loaded freight.',
			'tags' => array( 'Air-ride suspension', 'Logistic posts', 'Load bars & straps', 'Swing doors' ),
			'spec' => array( array( '22', 'Trailers' ), array( '45,000 lb', 'Max payload' ), array( '26', 'Pallet positions' ) ) ),
		array( 'name' => 'Box Trucks', 'v' => '4 units', 'img' => 'fl-box.webp', 'alt' => 'White box truck driving a winding road through forest',
			'body' => '26-foot box trucks with liftgates for retail, residential-adjacent and limited-access deliveries where a full tractor-trailer cannot reach the dock.',
			'tags' => array( 'Liftgate', 'Pallet jack on board', 'Inside delivery', 'Tight access' ),
			'spec' => array( array( '4', 'Units' ), array( '10,000 lb', 'Max payload' ), array( '26 ft', 'Box length' ) ) ),
	);
}

/* Swap images per page so every content photo is unique site-wide (Home keeps the defaults). */
function aa_with_imgs( $items, $imgs ) {
	foreach ( $imgs as $k => $p ) { if ( isset( $items[ $k ] ) ) { $items[ $k ]['img'] = $p[0]; $items[ $k ]['alt'] = $p[1]; } }
	return $items;
}
function aa_services_page_data() {
	return aa_with_imgs( aa_services_data(), array(
		array( 'svc-ftl.webp', 'Crates being loaded onto a truck at a lit loading bay at dusk' ),
		array( 'svc-regional.webp', 'Driver carrying stacked boxes from a white delivery van' ),
		array( 'svc-longhaul.webp', 'Semi tractor driving toward the camera on an open highway' ),
		array( 'svc-freight.webp', 'Coordinator with a headset working on a laptop' ),
	) );
}
function aa_divisions_page_data() {
	return aa_with_imgs( aa_services_data(), array(
		array( 'div-ftl.webp', 'Forklift loading timber pallets into a trailer at a loading dock' ),
		array( 'div-regional.webp', 'Two workers unloading boxes from a van on a city street' ),
		array( 'div-longhaul.webp', 'Road train parked on the shoulder of an open highway' ),
		array( 'div-freight.webp', 'Dispatcher on the phone at a desk in a bright office' ),
	) );
}

/* ---------------- divisions switcher ---------------- */
function aa_sec_divisions( $o = array() ) {
	$o = wp_parse_args( $o, array( 'id' => 'divisions', 'items' => aa_services_data(), 'eyebrow' => 'Our service offerings', 'title' => 'One trucking partner. Every service your freight needs.', 'lede' => 'Truckload, regional and long-haul transportation out of Charlotte, North Carolina, with dispatch that answers around the clock.', 'counters' => true, 'marquee' => true ) );
	$items = $o['items'];
	$json  = array();
	foreach ( $items as $it ) { $json[] = array( 'body' => $it['body'], 'tags' => $it['tags'], 'spec' => $it['spec'] ); }
	$first = $items[0];
	?>
<section class="div" id="<?php echo esc_attr( $o['id'] ); ?>">
  <div class="shell">
    <div class="div__head">
      <div style="min-width:0">
        <span class="eyebrow"><?php echo esc_html( $o['eyebrow'] ); ?></span>
        <h2><?php echo esc_html( $o['title'] ); ?></h2>
      </div>
      <p><?php echo esc_html( $o['lede'] ); ?></p>
    </div>
    <div class="div__grid">
      <div style="min-width:0">
        <div class="dlist" data-dlist data-items="<?php echo esc_attr( wp_json_encode( $json ) ); ?>" role="tablist">
          <?php foreach ( $items as $k => $it ) : ?>
          <button class="drow" data-d="<?php echo (int) $k; ?>" aria-selected="<?php echo 0 === $k ? 'true' : 'false'; ?>" role="tab">
            <span class="drow__n"><?php printf( '%02d', $k + 1 ); ?></span>
            <span class="drow__t"><?php echo esc_html( $it['name'] ); ?></span>
            <span class="drow__v"><?php echo esc_html( $it['v'] ); ?></span>
            <span class="drow__bar"></span>
          </button>
          <?php endforeach; ?>
        </div>
        <div class="dbody">
          <p data-dtext><?php echo esc_html( $first['body'] ); ?></p>
          <ul data-dtags><?php foreach ( $first['tags'] as $t ) { echo '<li>' . esc_html( $t ) . '</li>'; } ?></ul>
        </div>
      </div>
      <div class="dplate" data-dplate>
        <?php foreach ( $items as $k => $it ) : ?>
        <img<?php echo 0 === $k ? ' class="on"' : ''; ?> src="<?php echo esc_url( aa_img( $it['img'] ) ); ?>" alt="<?php echo esc_attr( $it['alt'] ); ?>" width="1600" height="900" loading="lazy">
        <?php endforeach; ?>
        <div class="dplate__scrim"></div>
        <div class="dplate__spec">
          <?php foreach ( $first['spec'] as $k => $s ) : ?>
          <div><b class="tab" data-dspec="<?php echo (int) $k; ?>"><?php echo esc_html( $s[0] ); ?></b><span data-dspeclbl="<?php echo (int) $k; ?>"><?php echo esc_html( $s[1] ); ?></span></div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php if ( $o['counters'] ) : ?>
    <div class="counters">
      <div class="counters__row">
        <div><b class="tab" data-count="98.6" data-suf="%" data-dec="1">98.6%</b><span>On-time delivery</span></div>
        <div><b class="tab" data-count="18" data-dec="0">18</b><span>Power units</span></div>
        <div><b class="tab" data-count="26" data-dec="0">26</b><span>Trailers &amp; box trucks</span></div>
        <div><b class="tab" data-count="9" data-dec="0">9</b><span>States served</span></div>
      </div>
    </div>
    <?php endif; ?>
  </div>
  <?php if ( $o['marquee'] ) { aa_marquee(); } ?>
</section>
	<?php
}
function aa_marquee() {
	$c = array( 'Charlotte, NC', 'Greensboro, NC', 'Raleigh, NC', 'Columbia, SC', 'Greenville, SC', 'Atlanta, GA', 'Richmond, VA', 'Knoxville, TN', 'Nashville, TN', 'Savannah, GA', 'Jacksonville, FL', 'Birmingham, AL', 'Lexington, KY', 'Charleston, WV' );
	echo '<div class="marquee" aria-hidden="true"><div class="marquee__t" data-marquee>';
	foreach ( $c as $x ) { echo '<span>' . esc_html( $x ) . '</span>'; }
	echo '</div></div>';
}

/* ---------------- coverage map + region table ---------------- */
function aa_regions() {
	return array(
		array( 'k' => 'metro', 'name' => 'Charlotte Metro', 'st' => 'Mecklenburg · Cabarrus · York', 'lanes' => 'Local', 'days' => 'Same day', 'n' => '2', 'pin' => 'left:66%;top:52%', 'flip' => false ),
		array( 'k' => 'carolinas', 'name' => 'Carolinas', 'st' => 'NC · SC', 'lanes' => 'I-85 · I-77 · I-26', 'days' => 'Same day', 'n' => '2', 'pin' => 'left:72%;top:47%', 'flip' => true ),
		array( 'k' => 'midatl', 'name' => 'Mid-Atlantic', 'st' => 'VA · WV', 'lanes' => 'I-85 · I-77 · I-81', 'days' => '1 day', 'n' => '2', 'pin' => 'left:74%;top:37%', 'flip' => true ),
		array( 'k' => 'southeast', 'name' => 'Southeast', 'st' => 'GA · FL · AL', 'lanes' => 'I-85 · I-95 · I-20', 'days' => '1–2 days', 'n' => '3', 'pin' => 'left:63%;top:66%', 'flip' => false ),
		array( 'k' => 'tnvalley', 'name' => 'Tennessee Valley', 'st' => 'TN · KY', 'lanes' => 'I-40 · I-75', 'days' => '1 day', 'n' => '2', 'pin' => 'left:57%;top:47%', 'flip' => false ),
	);
}
function aa_sec_coverage( $o = array() ) {
	$o = wp_parse_args( $o, array( 'img' => 'atlas-map.webp', 'alt' => 'Map of the United States painted on pavement', 'eyebrow' => 'Where we run', 'title' => 'Based in Charlotte. Running the Southeast every day.', 'lede' => 'Hover a region to see its lanes and typical transit time from our Charlotte, NC base. Lanes outside this footprint are quoted on request.' ) );
	?>
<section class="sec sec--dark" id="operations">
  <div class="shell">
    <?php aa_head( $o['eyebrow'], $o['title'], $o['lede'], null, false ); ?>
    <div class="fp rv" data-fp>
      <div class="fp__map">
        <img src="<?php echo esc_url( aa_img( $o['img'] ) ); ?>" alt="<?php echo esc_attr( $o['alt'] ); ?>" width="1400" height="1050" loading="lazy">
        <div class="fp__grid" aria-hidden="true"></div>
        <?php foreach ( aa_regions() as $r ) : ?>
        <div class="pin" data-pin="<?php echo esc_attr( $r['k'] ); ?>"<?php echo $r['flip'] ? ' data-flip' : ''; ?> style="<?php echo esc_attr( $r['pin'] ); ?>"><span class="dot"></span><span class="lbl"><?php echo esc_html( $r['name'] ); ?></span></div>
        <?php endforeach; ?>
      </div>
      <div class="fptab">
        <div class="fptab__r fptab__h"><span>Region</span><span class="n">Main lanes</span><span class="n">Transit</span><span class="n">States</span></div>
        <?php foreach ( aa_regions() as $r ) : ?>
        <div class="fptab__r" data-row="<?php echo esc_attr( $r['k'] ); ?>"><b><span><?php echo esc_html( $r['name'] ); ?></span><span class="st"><?php echo esc_html( $r['st'] ); ?></span></b><span class="n"><?php echo esc_html( $r['lanes'] ); ?></span><span class="n tab"><?php echo esc_html( $r['days'] ); ?></span><span class="n tab"><?php echo esc_html( $r['n'] ); ?></span></div>
        <?php endforeach; ?>
        <div class="fptab__r tot"><b>Total footprint</b><span class="n">5 regions</span><span class="n tab">≤ 2 days</span><span class="n tab">9</span></div>
        <p class="note">Transit times are typical for full-truckload freight picked up in Charlotte and depend on appointment times, hours-of-service rules and weather.</p>
      </div>
    </div>
  </div>
</section>
	<?php
}

/* ---------------- markets ---------------- */
function aa_sec_markets() {
	$m = array(
		array( 'cart', 'Retail & E-commerce', 'Store replenishment and distribution-centre transfers on appointment, with the check calls your receiving team relies on.', 'DC appointments · Store drops' ),
		array( 'factory', 'Manufacturing', 'Raw materials in and finished goods out, scheduled around your production calendar so lines keep running.', 'Inbound · Outbound · JIT' ),
		array( 'cone', 'Construction & Building Supply', 'Palletized building materials and supplies delivered to yards and job sites when the crew is ready for them.', 'Job sites · Supply yards' ),
		array( 'snow', 'Food & Beverage', 'Shelf-stable food, packaged beverages and packaging materials moved with clean, inspected trailers.', 'Clean trailers · Seal checks' ),
		array( 'truck', 'Automotive & Parts', 'Parts and components between suppliers, dealers and assembly plants, with time-definite delivery windows.', 'Time-definite · Multi-stop' ),
		array( 'cross', 'Healthcare Supplies', 'Medical and pharmacy supplies and non-hazardous healthcare products handled with care and chain-of-custody records.', 'Sealed loads · POD records' ),
	);
	?>
<section class="sec sec--pale" id="markets">
  <div class="shell">
    <?php aa_head( 'Markets served', 'Freight solutions for the industries that keep the Carolinas moving.', 'Every delivery is backed by our commitment to safety and reliability, so your cargo arrives intact and on schedule.' ); ?>
    <div class="cards rv">
      <?php foreach ( $m as $c ) : ?>
      <div class="card"><div class="card__i"><?php echo aa_ico( $c[0] ); ?></div><h3><?php echo esc_html( $c[1] ); ?></h3><p><?php echo esc_html( $c[2] ); ?></p><small><?php echo esc_html( $c[3] ); ?></small></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
	<?php
}

/* ---------------- safety ---------------- */
function aa_sec_safety( $o = array() ) {
	$o = wp_parse_args( $o, array( 'cta' => array( 'Read our safety standards', aa_u( 'safety-standards' ) ) ) );
	?>
<section class="sec sec--dark" id="safety">
  <div class="shell ehs">
    <div class="rv" style="min-width:0">
      <span class="eyebrow">Safety first</span>
      <h2 style="font-size:clamp(1.75rem,3.7vw,2.7rem);margin-top:12px">Responsible driving. Careful freight handling. Every mile.</h2>
      <p class="lede">Safety is the first of our commitments. These are the measures we track across our drivers, equipment and deliveries, and review every month.</p>
      <?php if ( $o['cta'] ) : ?><a class="btn btn--onDark" href="<?php echo esc_url( $o['cta'][1] ); ?>" style="margin-top:22px"><?php echo aa_ico( 'shield' ); ?> <span><?php echo esc_html( $o['cta'][0] ); ?></span></a><?php endif; ?>
    </div>
    <div class="rv" style="min-width:0">
      <div class="stats">
        <div class="stat"><b>0</b><span>Preventable accidents</span><small>last 12 months</small><div class="bars"><i style="height:100%"></i><i style="height:74%"></i><i style="height:52%"></i><i style="height:30%"></i><i style="height:8%"></i></div></div>
        <div class="stat"><b>100%</b><span>Pre-trip inspections</span><small>logged before every dispatch</small></div>
        <div class="stat"><b>25k</b><span>Mile service interval</span><small>preventive maintenance</small></div>
        <div class="stat"><b>98.6%</b><span>On-time deliveries</span><small>trailing 12 months</small><div class="bars"><i style="height:82%"></i><i style="height:88%"></i><i style="height:91%"></i><i style="height:95%"></i><i style="height:99%"></i></div></div>
        <div class="stat"><b>&lt;0.1%</b><span>Cargo claims</span><small>share of loads delivered</small></div>
        <div class="stat"><b>4.9/5</b><span>Customer satisfaction</span><small>post-delivery surveys</small></div>
      </div>
      <p class="note">Figures from internal dispatch, maintenance and customer-survey records.</p>
    </div>
  </div>
</section>
	<?php
}

/* ---------------- partners (adapted from the reference "investors" block) ---------------- */
function aa_sec_partners() {
	?>
<section class="sec" id="partners">
  <div class="shell">
    <?php aa_head( 'For shippers & partners', 'Everything you need to start moving freight with us.', '', array( 'Talk to our team', aa_u( 'contact-us' ) ) ); ?>
    <div class="inv rv">
      <div class="quote">
        <div class="quote__t"><span>Service snapshot</span><span>Trailing 12 months</span></div>
        <div class="quote__p"><b class="tab">98.6%</b><span class="up tab">on-time delivery</span></div>
        <div class="quote__m">Loads tracked 100% · Quote turnaround under 2 business hours · Dispatch 24/7</div>
        <div class="spark" aria-hidden="true">
          <i style="height:62%"></i><i style="height:66%"></i><i style="height:64%"></i><i style="height:71%"></i><i style="height:69%"></i><i style="height:76%"></i><i style="height:74%"></i><i style="height:80%"></i><i style="height:83%"></i><i style="height:86%"></i><i style="height:90%"></i><i class="hi" style="height:94%"></i>
        </div>
        <div class="quote__m" style="margin-bottom:14px">Monthly on-time performance, measured against the appointment time on the rate confirmation.</div>
        <div class="cal">
          <div style="font-family:var(--mono);font-size:10px;letter-spacing:.14em;text-transform:uppercase;color:var(--muted);margin-bottom:8px">When to reach us</div>
          <div class="cal__r"><span>Office &amp; quotes</span><span>Mon–Fri 7a–6p ET</span></div>
          <div class="cal__r"><span>Dispatch &amp; load status</span><span>24/7</span></div>
          <div class="cal__r"><span>Weekend pickups</span><span>By appointment</span></div>
        </div>
      </div>
      <div class="filings">
        <div class="filing"><b>Request a freight quote</b><span class="m">FTL, regional or long haul · reply within 2 business hours</span><a class="dl" href="<?php echo esc_url( aa_u( 'get-a-quote' ) ); ?>">Start <?php echo aa_ico( 'arrow' ); ?></a></div>
        <div class="filing"><b>Shipper onboarding</b><span class="m">Set up an account, billing contact and lane profile</span><a class="dl" href="<?php echo esc_url( aa_u( 'contact-us' ) ); ?>#contact-form">Request <?php echo aa_ico( 'arrow' ); ?></a></div>
        <div class="filing"><b>Certificate of insurance</b><span class="m">Sent directly to you or your broker on request</span><a class="dl" href="<?php echo esc_url( aa_u( 'contact-us' ) ); ?>#contact-form">Request <?php echo aa_ico( 'arrow' ); ?></a></div>
        <div class="filing"><b>W-9 &amp; carrier packet</b><span class="m">For brokers and shippers adding us as a carrier</span><a class="dl" href="<?php echo esc_url( aa_u( 'contact-us' ) ); ?>#contact-form">Request <?php echo aa_ico( 'arrow' ); ?></a></div>
        <div class="filing"><b>Load status &amp; tracking</b><span class="m">Live updates from dispatch, any hour</span><a class="dl" href="tel:<?php echo esc_attr( aa_fact( 'tel' ) ); ?>">Call <?php echo aa_ico( 'arrow' ); ?></a></div>
        <div class="filing"><b>Customer support</b><span class="m">Billing, PODs, claims and delivery questions</span><a class="dl" href="<?php echo esc_url( aa_u( 'customer-support' ) ); ?>">View <?php echo aa_ico( 'arrow' ); ?></a></div>
      </div>
    </div>
  </div>
</section>
	<?php
}

/* ---------------- newsroom (WP posts) ---------------- */
function aa_sec_news( $o = array() ) {
	$o = wp_parse_args( $o, array( 'n' => 6, 'head' => true, 'query' => null, 'title' => 'Latest from the road', 'filters' => true, 'exclude_cats' => array(), 'btn' => array( 'Visit the newsroom', aa_u( 'newsroom' ) ) ) );
	$q = $o['query'] ? $o['query'] : new WP_Query( array( 'posts_per_page' => $o['n'], 'ignore_sticky_posts' => true ) );
	$cats = get_categories( array( 'hide_empty' => true, 'exclude' => array_merge( array( (int) get_option( 'default_category' ) ), $o['exclude_cats'] ) ) );
	?>
<section class="sec sec--pale" id="newsroom">
  <div class="shell">
    <?php if ( $o['head'] ) { aa_head( 'Newsroom', $o['title'], '', $o['btn'] ); } ?>
    <?php if ( $o['filters'] ) : ?>
    <div class="filters rv" role="group" aria-label="Filter posts">
      <button aria-pressed="true" data-cat="all">All</button>
      <?php foreach ( $cats as $c ) : ?><button aria-pressed="false" data-cat="<?php echo esc_attr( $c->slug ); ?>"><?php echo esc_html( $c->name ); ?></button><?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="news rv" data-news>
      <?php while ( $q->have_posts() ) : $q->the_post(); $pc = get_the_category(); $pc = $pc ? $pc[0] : null; ?>
      <a class="na" href="<?php the_permalink(); ?>" data-cat="<?php echo esc_attr( $pc ? $pc->slug : '' ); ?>"><span class="d"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span><span style="min-width:0"><span class="c"><?php echo esc_html( $pc ? $pc->name : '' ); ?></span><h3><?php the_title(); ?></h3></span><?php echo aa_ico( 'arrow' ); ?></a>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  </div>
</section>
	<?php
}

/* ---------------- testimonials (replaces reference leadership grid) ---------------- */
function aa_testimonials() {
	return array(
		array( 'img' => 'portrait-1.webp', 'n' => 'Marcus Bell', 'r' => 'Logistics Manager', 'co' => 'Piedmont building-supply distributor', 'q' => 'They pick up when they say they will and the driver calls ahead every time. Our yard runs smoother since we moved our Charlotte-to-Atlanta lane to them.' ),
		array( 'img' => 'portrait-2.webp', 'n' => 'Tanya Ruiz', 'r' => 'Operations Director', 'co' => 'Regional retail chain', 'q' => 'Store deliveries land inside the window, and when weather hit I-77 dispatch had a new ETA to us before we even asked.' ),
		array( 'img' => 'portrait-3.webp', 'n' => 'Elaine Porter', 'r' => 'Owner', 'co' => 'Specialty packaging company, Rock Hill SC', 'q' => 'Quotes come back the same morning, the paperwork is clean, and our customers notice how professional the drivers are.' ),
	);
}
function aa_sec_testimonials( $o = array() ) {
	$o = wp_parse_args( $o, array( 'head' => true, 'btn' => array( 'Read all testimonials', aa_u( 'testimonials' ) ) ) );
	?>
<section class="sec" id="testimonials">
  <div class="shell">
    <?php if ( $o['head'] ) { aa_head( 'Testimonials', 'What our customers say', '', $o['btn'] ); } ?>
    <div class="team team--3 rv">
      <?php foreach ( aa_testimonials() as $t ) : ?>
      <div class="tm"><img src="<?php echo esc_url( aa_img( $t['img'] ) ); ?>" alt="Portrait of <?php echo esc_attr( $t['n'] ); ?>" width="700" height="875" loading="lazy">
        <div class="stars" aria-label="5 out of 5"><?php echo str_repeat( aa_ico( 'star' ), 5 ); ?></div>
        <blockquote>&ldquo;<?php echo esc_html( $t['q'] ); ?>&rdquo;</blockquote>
        <h3><?php echo esc_html( $t['n'] ); ?></h3><div class="role"><?php echo esc_html( $t['r'] ); ?></div><div class="since"><?php echo esc_html( $t['co'] ); ?></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
	<?php
}

/* ---------------- careers + suppliers ---------------- */
function aa_sec_careers_suppliers() {
	?>
<section class="sec sec--pale" id="suppliers-band">
  <div class="shell rv">
    <div class="panel dark" id="suppliers">
      <h3>Suppliers &amp; carrier partners</h3>
      <p>Vendors, maintenance shops and partner carriers can register with us to receive service requests and get set up for payment.</p>
      <ul class="reqs">
        <li><?php echo aa_ico( 'check' ); ?><span>Completed W-9 and remittance details</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Current certificate of insurance</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Active operating authority (carrier partners)</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Service area and capabilities summary</span></li>
        <li><?php echo aa_ico( 'check' ); ?><span>Signed vendor agreement before first order</span></li>
      </ul>
      <div style="display:flex;gap:9px;flex-wrap:wrap;margin-top:24px">
        <a class="btn btn--onDark" href="<?php echo esc_url( aa_u( 'supplier-portal' ) ); ?>">Supplier registration</a>
        <a class="btn btn--lineDark" href="mailto:<?php echo esc_attr( aa_fact( 'email' ) ); ?>?subject=Supplier%20inquiry">Email procurement</a>
      </div>
    </div>
  </div>
</section>
	<?php
}

/* ---------------- CTA band ---------------- */
function aa_cta() {
	?>
<section class="cta">
  <img class="cta__plate" src="<?php echo esc_url( aa_img( 'cta-band.webp' ) ); ?>" alt="" aria-hidden="true" width="1600" height="900" loading="lazy">
  <div class="shell cta__in">
    <div style="min-width:0">
      <span class="eyebrow">Get in touch with us</span>
      <h2 style="margin-top:12px">Tell us about your shipping needs.</h2>
      <p>Freight quotes are answered within two business hours. Urgent and same-day loads go straight to dispatch.</p>
    </div>
    <div style="display:flex;gap:9px;flex-wrap:wrap">
      <a class="btn btn--onDark" href="<?php echo esc_url( aa_u( 'get-a-quote' ) ); ?>">Get a quote <?php echo aa_ico( 'arrow' ); ?></a>
      <a class="btn btn--lineDark" href="tel:<?php echo esc_attr( aa_fact( 'tel' ) ); ?>"><?php echo esc_html( aa_fact( 'phone' ) ); ?></a>
    </div>
  </div>
</section>
	<?php
}
