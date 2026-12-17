<?php get_header(); while (have_posts()) : the_post(); get_template_part('template-parts/page-head'); ?>
<?php if (trim(wp_strip_all_tags(get_the_content()))) : ?><article class="entry"><?php the_content(); ?></article><?php endif; endwhile;
$q = new WP_Query(['post_type' => 'post', 'posts_per_page' => -1, 'no_found_rows' => true]);
echo '<section class="advice"><h2>Browse our latest help and advice articles</h2>'; mst_teasers($q);
echo '<p class="term-links">'; foreach (get_terms(['taxonomy' => 'category', 'hide_empty' => true]) as $t) echo '<a href="' . esc_url(get_term_link($t)) . '">' . esc_html($t->name) . '</a> '; echo '</p></section>';
get_footer();
