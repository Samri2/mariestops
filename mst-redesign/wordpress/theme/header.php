<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); get_template_part('template-parts/sprite'); ?>
<a class="skip" href="#main">Skip to content</a>
<div class="proposal">Design proposal</div>
<header class="site-header">
  <div class="bar">
    <a class="logo" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_theme_file_uri('assets/img/logo.webp')); ?>" width="180" height="156" alt="Marie Stopes Ethiopia"></a>
    <?php $tree = mst_tree('main-menu'); ?>
    <nav class="primary" aria-label="Primary">
      <?php foreach ($tree as $i) echo '<a href="' . esc_url($i->url) . '">' . esc_html($i->title) . '</a>'; ?>
    </nav>
    <div class="head-actions">
      <a class="btn btn-quiet" href="tel:8044"><?php echo mst_icon('phone'); ?>Call us <strong>8044</strong></a>
      <a class="btn btn-primary" href="<?php echo esc_url(home_url('/find-us/')); ?>"><?php echo mst_icon('pin'); ?>Find a clinic</a>
    </div>
    <details class="menu"><summary>Menu</summary>
      <div class="menu-panel">
        <?php foreach ($tree as $i) { echo '<section><p class="menu-h"><a href="' . esc_url($i->url) . '">' . esc_html($i->title) . '</a></p>';
          if ($i->kids) { echo '<ul>'; foreach ($i->kids as $k) echo '<li><a href="' . esc_url($k->url) . '">' . esc_html($k->title) . '</a></li>'; echo '</ul>'; } echo '</section>'; } ?>
        <section><p class="menu-h">Contact</p><ul>
          <li><a href="tel:8044">8044</a></li><li><a href="https://wa.me/251986079053">WhatsApp</a></li>
          <li><a href="https://m.me/999417013581590">Messenger</a></li><li><a href="<?php echo esc_url(home_url('/book-an-appointment/')); ?>">Book now</a></li></ul></section>
      </div>
    </details>
  </div>
  <?php mst_tilet('tilet--weave'); ?>
</header>
<main id="main">
