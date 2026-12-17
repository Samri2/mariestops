<?php get_header(); while (have_posts()) : the_post(); get_template_part('template-parts/page-head'); ?>
<article class="entry"><?php the_content(); ?></article>
<?php endwhile; get_footer();
