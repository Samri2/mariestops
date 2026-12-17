<?php get_header(); while (have_posts()) : the_post(); ?>
<section class="page-head"><h1><?php the_title(); ?></h1><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('l j F Y')); ?></time></section>
<article class="entry"><?php the_content(); ?></article>
<section class="next-steps"><?php mst_actions(); ?></section>
<?php $rel = new WP_Query(['post_type' => 'post', 'posts_per_page' => 3, 'post__not_in' => [get_the_ID()], 'no_found_rows' => true]);
if ($rel->have_posts()) { echo '<section class="advice"><h2>Browse our latest help and advice articles</h2>'; mst_teasers($rel); echo '</section>'; }
endwhile; get_footer();
