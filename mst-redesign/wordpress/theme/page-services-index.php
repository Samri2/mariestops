<?php get_header(); $has = false; while (have_posts()) : the_post(); get_template_part('template-parts/page-head');
$has = (bool) trim(wp_strip_all_tags(get_the_content())); if ($has) echo '<article class="entry">' . apply_filters('the_content', get_the_content()) . '</article>'; endwhile;
if (!$has) { // the live page already lists every service group in its content; only list them when it is empty
  $q = new WP_Query(['post_type' => 'services', 'tax_query' => [['taxonomy' => 'service_group', 'operator' => 'NOT EXISTS']], 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC', 'no_found_rows' => true]);
  echo '<section class="services"><h2>Our Services</h2>'; mst_service_rows($q); echo '</section>'; }
get_footer();
