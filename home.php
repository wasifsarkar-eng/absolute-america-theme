<?php get_header();
$bp = (int) get_option( 'page_for_posts' );
if ( $bp ) { $GLOBALS['post'] = get_post( $bp ); setup_postdata( $GLOBALS['post'] ); }
aa_page_hero( array( 'eyebrow' => 'Blog', 'l1' => 'News, guides and', 'l2' => 'notes from the road.', 'lede' => 'Shipping tips, safety updates and careers stories from the Absolute America team.', 'img' => 'blog-hero.webp', 'alt' => 'Two warehouse workers walking between racking, seen from above', 'tags' => array( 'Shipping Tips', 'Safety', 'Careers' ), 'scroll' => 'Scroll — Latest posts' ) );
wp_reset_postdata();
global $wp_query;
$cn = get_category_by_slug( 'company-news' );
aa_sec_news( array( 'exclude_cats' => $cn ? array( (int) $cn->term_id ) : array(), 'query' => $wp_query, 'title' => 'All posts', 'btn' => array( 'Visit the newsroom', aa_u( 'newsroom' ) ) ) );
the_posts_pagination( array( 'class' => 'shell pagination' ) );
get_footer();
