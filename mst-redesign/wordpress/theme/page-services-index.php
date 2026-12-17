<?php get_header(); while (have_posts()) : the_post(); get_template_part('template-parts/page-head'); ?>
<?php if (trim(wp_strip_all_tags(get_the_content()))) : ?><article class="entry"><?php the_content(); ?></article><?php endif; endwhile;
$q = new WP_Query(['post_type' => 'services', 'tax_query' => [['taxonomy' => 'service_group', 'operator' => 'NOT EXISTS']], 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC', 'no_found_rows' => true]);
echo '<section class="services"><h2>Our Services</h2>'; mst_service_rows($q); echo '</section>'; get_footer();
