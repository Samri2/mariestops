<?php get_header(); get_template_part('template-parts/page-head'); echo '<article class="entry">'; while (have_posts()) { the_post(); the_content(); } echo '</article>'; get_footer();
