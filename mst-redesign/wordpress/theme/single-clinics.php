<?php get_header(); while (have_posts()) : the_post(); get_template_part('template-parts/page-head'); ?>
<article class="entry"><?php the_content(); ?>
  <p><a class="btn btn-primary" href="<?php echo esc_url(home_url('/book-an-appointment/')); ?>">Book Appointment</a></p></article>
<section class="next-steps"><?php mst_actions(); ?></section>
<?php endwhile; get_footer();
