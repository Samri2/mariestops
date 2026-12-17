<?php get_header(); while (have_posts()) : the_post(); get_template_part('template-parts/page-head'); ?>
<article class="entry contact"><?php the_content(); ?></article>
<section class="next-steps"><?php mst_actions(); ?></section>
<?php endwhile; get_footer();
