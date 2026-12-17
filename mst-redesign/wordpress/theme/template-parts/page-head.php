<?php if (is_archive() || !mst_content_has_h1()) : ?>
<section class="page-head">
  <h1><?php echo is_archive() ? esc_html(single_term_title('', false)) : esc_html(get_the_title()); ?></h1>
</section>
<?php endif; ?>
