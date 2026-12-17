</main>
<footer class="site-footer">
  <?php mst_tilet('tilet--on-dark'); ?>
  <div class="foot-grid">
    <?php foreach (['footer-about' => 'About', 'footer-services' => 'Services', 'footer-useful' => 'Useful Links'] as $loc => $h) : ?>
    <nav aria-labelledby="f-<?php echo esc_attr($loc); ?>"><h2 id="f-<?php echo esc_attr($loc); ?>"><?php echo esc_html($h); ?></h2><ul>
      <?php foreach (mst_tree($loc) as $i) echo '<li><a href="' . esc_url($i->url) . '">' . esc_html($i->title) . '</a></li>'; ?>
    </ul></nav>
    <?php endforeach; ?>
  </div>
  <div class="foot-base">
    <ul class="social"><li><a href="https://twitter.com/mariestopeseth">X</a></li><li><a href="https://www.facebook.com/mariestopeseth">Facebook</a></li><li><a href="https://linkedin.com/company/mariestopeseth">LinkedIn</a></li></ul>
    <p>© MSI Reproductive Choices 2023 <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy policy</a></p>
  </div>
</footer>
<nav class="action-bar" aria-label="Help">
  <a href="<?php echo esc_url(home_url('/find-us/')); ?>"><?php echo mst_icon('pin'); ?>Find a clinic</a>
  <a href="tel:8044"><?php echo mst_icon('phone'); ?>Call us <strong>8044</strong></a>
  <a href="<?php echo esc_url(home_url('/contact-us/')); ?>"><?php echo mst_icon('chat'); ?>Contact us</a>
</nav>
<?php wp_footer(); ?>
</body>
</html>
