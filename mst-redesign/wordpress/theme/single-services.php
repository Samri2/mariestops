<?php get_header(); while (have_posts()) : the_post(); get_template_part('template-parts/page-head'); ?>
<article class="entry"><?php the_content(); ?></article>
<?php $kids = new WP_Query(['post_type' => 'services', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC', 'no_found_rows' => true, 'post__not_in' => [get_the_ID()],
  'tax_query' => [['taxonomy' => 'service_group', 'field' => 'slug', 'terms' => get_post_field('post_name')]]]);
if ($kids->have_posts()) { echo '<section class="services"><h2>Our Services</h2>'; mst_service_rows($kids); echo '</section>'; } ?>
<section class="next-steps"><?php mst_actions(); ?></section>
<?php endwhile; get_footer();
