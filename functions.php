<?php
/**
 * Absolute America Transportation — theme bootstrap.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'AA_VER', '1.0.3' );

/* ---------- company facts (dummy items are logged in dummy-content.md) ---------- */
function aa_fact( $k ) {
	$f = array(
		'name'     => 'Absolute America Transportation LLC',
		'short'    => 'Absolute America',
		'tagline'  => 'Moving Your Business Forward, One Mile at a Time.',
		'email'    => 'tras@absolute-us.online',
		'phone'    => '(704)212-5896 ',
		'tel'      => '+17045380916',
		'city'     => 'Charlotte, NC 28215',
		'po'       => 'P.O. Box 42351, Charlotte, NC 28215',
		'hours'    => 'Office Mon–Fri 7:00 a.m. – 6:00 p.m. ET · Dispatch 24/7',
	);
	return isset( $f[ $k ] ) ? $f[ $k ] : '';
}
function aa_u( $slug = '' ) { return $slug ? home_url( '/' . trim( $slug, '/' ) . '/' ) : home_url( '/' ); }
function aa_img( $f ) { return get_template_directory_uri() . '/assets/img/' . $f; }
function aa_asset( $f ) { return get_template_directory_uri() . '/assets/' . $f; }
function aa_ico( $id, $cls = '' ) { return '<svg viewBox="0 0 24 24"' . ( $cls ? ' class="' . esc_attr( $cls ) . '"' : '' ) . ' aria-hidden="true"><use href="#i-' . esc_attr( $id ) . '"/></svg>'; }

/* ---------- setup ---------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => 'Primary (drawer)' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'aa-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap', array(), null );
	wp_enqueue_style( 'aa-theme', aa_asset( 'css/theme.css' ), array(), AA_VER );
	wp_enqueue_script( 'aa-theme', aa_asset( 'js/theme.js' ), array(), AA_VER, true );
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}, 20 );

add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( aa_asset( 'brand/favicon.ico' ) ) . '" sizes="any">' . "\n";
		echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( aa_asset( 'brand/icon-32.png' ) ) . '">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( aa_asset( 'brand/icon-180.png' ) ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#0A0A0B">' . "\n";
}, 2 );

add_filter( 'document_title_separator', function () { return '·'; } );
add_filter( 'wpcf7_autop_or_not', '__return_false' );
add_filter( 'excerpt_length', function () { return 28; } );
add_filter( 'excerpt_more', function () { return '…'; } );

/* ---------- drawer menu ---------- */
function aa_menu_items() {
	$out = array();
	$loc = get_nav_menu_locations();
	if ( ! empty( $loc['primary'] ) ) {
		$items = wp_get_nav_menu_items( $loc['primary'] );
		if ( $items ) {
			foreach ( $items as $it ) {
				if ( (int) $it->menu_item_parent ) { continue; }
				$out[] = array( 'title' => $it->title, 'url' => $it->url, 'id' => (int) $it->object_id );
			}
		}
	}
	return $out;
}

/* ---------- inner page hero (same structure as the home hero) ---------- */
function aa_page_hero( $args ) {
	$a = wp_parse_args( $args, array( 'eyebrow' => '', 'l1' => '', 'l2' => '', 'lede' => '', 'img' => 'cov-hero.webp', 'alt' => '', 'tags' => array(), 'cta' => null, 'cta2' => null, 'scroll' => '' ) );
	?>
<section class="hero hero--page">
  <div class="hero__videowrap">
    <img src="<?php echo esc_url( aa_img( $a['img'] ) ); ?>" alt="<?php echo esc_attr( $a['alt'] ); ?>" width="1600" height="900" fetchpriority="high">
  </div>
  <div class="hero__spacer"></div>
  <div class="hero__foot">
    <div class="shell hero__row">
      <div style="min-width:0">
        <div class="hero__crumb"><a href="<?php echo esc_url( aa_u() ); ?>">Home</a> / <?php echo esc_html( get_the_title() ); ?></div>
        <div class="hero__sub"><i aria-hidden="true"></i><span><?php echo esc_html( $a['eyebrow'] ); ?></span></div>
        <h1><span><?php echo esc_html( $a['l1'] ); ?></span> <span><?php echo esc_html( $a['l2'] ); ?></span></h1>
        <?php if ( $a['lede'] ) : ?><p class="hero__lede"><?php echo esc_html( $a['lede'] ); ?></p><?php endif; ?>
        <?php if ( $a['cta'] || $a['cta2'] ) : ?>
        <div class="hero__cta">
          <?php if ( $a['cta'] ) : ?><a class="btn btn--solid" href="<?php echo esc_url( $a['cta'][1] ); ?>"><?php echo esc_html( $a['cta'][0] ); ?> <?php echo aa_ico( 'arrow' ); ?></a><?php endif; ?>
          <?php if ( $a['cta2'] ) : ?><a class="btn btn--line" href="<?php echo esc_url( $a['cta2'][1] ); ?>"><?php echo esc_html( $a['cta2'][0] ); ?></a><?php endif; ?>
        </div>
        <?php endif; ?>
      </div>
      <?php if ( $a['tags'] ) : ?>
      <div class="hero__tags"><?php foreach ( $a['tags'] as $t ) { echo '<span class="tag">' . esc_html( $t ) . '</span>'; } ?></div>
      <?php endif; ?>
    </div>
  </div>
  <?php if ( $a['scroll'] ) : ?><div class="hero__scroll" aria-hidden="true"><?php echo esc_html( $a['scroll'] ); ?></div><?php endif; ?>
</section>
	<?php
}

/* section partials live in inc/sections.php */
require get_template_directory() . '/inc/sections.php';

/* ---------- CF7 form markup helper ---------- */
function aa_form( $title ) {
	if ( ! function_exists( 'wpcf7_contact_form' ) ) { return; }
	$q = get_posts( array( 'post_type' => 'wpcf7_contact_form', 'title' => $title, 'numberposts' => 1, 'post_status' => 'publish' ) );
	if ( $q ) { echo do_shortcode( '[contact-form-7 id="' . (int) $q[0]->ID . '" title="' . esc_attr( $title ) . '" html_class="aa-form"]' ); }
}

/* Blog index excludes Company News (those live in the Newsroom). */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_home() ) {
		$cn = get_category_by_slug( 'company-news' );
		if ( $cn ) { $q->set( 'category__not_in', array( (int) $cn->term_id ) ); }
	}
} );

/* Blog, Fleet and Careers are hidden (client change 2026-10-30): 301 their URLs, and the
   retired blog-only posts, to Home. Theme-level only; remove this block to restore. */
function aa_hidden_paths() {
	return array( 'blog', 'fleet', 'how-to-prepare-freight-for-pickup', 'ftl-vs-ltl-which-is-right', 'pre-trip-inspections-why-they-matter', 'now-hiring-cdl-a-drivers-charlotte' );
}
add_action( 'template_redirect', function () {
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	$base = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
	if ( $base && 0 === strpos( $path, $base ) ) { $path = trim( substr( $path, strlen( $base ) ), '/' ); }
	$first = strtolower( strtok( $path, '/' ) );
	if ( $first && in_array( $first, aa_hidden_paths(), true ) ) { wp_safe_redirect( home_url( '/' ), 301, 'Absolute America' ); exit; }
}, 1 );
