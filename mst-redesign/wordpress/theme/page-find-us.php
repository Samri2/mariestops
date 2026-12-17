<?php get_header(); while (have_posts()) : the_post(); get_template_part('template-parts/page-head'); ?>
<?php if (trim(wp_strip_all_tags(get_the_content()))) : ?><article class="entry"><?php the_content(); ?></article><?php endif; endwhile;
$q = new WP_Query(['post_type' => 'clinics', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC', 'no_found_rows' => true]); ?>
<section class="clinics"><p class="note">[PLACEHOLDER: clinic locations map (the live map is a third-party Google Map, not used in this demo)] [PLACEHOLDER: Near me behavior]</p>
<h2><?php echo (int) $q->post_count; ?> Locations</h2>
<p class="term-links"><?php foreach (get_terms(['taxonomy' => 'clinic_type']) as $t) echo '<a href="' . esc_url(get_term_link($t)) . '">' . esc_html($t->name) . '</a> '; ?></p>
<?php mst_clinic_list($q); ?></section>
<?php get_footer();
