<?php
// Marie Stopes Ethiopia design proposal. Child of Kadence (free). Local demo only: never deploy.
define('MST_V', '0.1.0');

add_action('init', function () {
    register_post_type('services', ['label' => 'Services', 'public' => true, 'hierarchical' => false, 'has_archive' => false,
        'rewrite' => ['slug' => 'services', 'with_front' => false], 'supports' => ['title', 'editor', 'excerpt', 'page-attributes'], 'show_in_rest' => true]);
    register_post_type('clinics', ['label' => 'Clinics', 'public' => true, 'has_archive' => false,
        'rewrite' => ['slug' => 'find-us/service-delivery-locations', 'with_front' => false], 'supports' => ['title', 'editor'], 'show_in_rest' => true]);
    register_taxonomy('service_group', ['services'], ['label' => 'Service groups', 'public' => true, 'hierarchical' => true,
        'rewrite' => ['slug' => 'help-advice/service-groups', 'with_front' => false], 'show_in_rest' => true]);
    register_taxonomy('clinic_type', ['clinics'], ['label' => 'Clinic types', 'public' => true, 'hierarchical' => true,
        'rewrite' => ['slug' => 'clinic-type', 'with_front' => false], 'show_in_rest' => true]);
    // Live addresses: /services/<service-group>/<service>/ for grouped services, /services/<service>/ for the rest.
    add_rewrite_rule('^services/([^/]+)/([^/]+)/?$', 'index.php?services=$matches[2]', 'top');
    register_nav_menu('main-menu', 'Main menu');
    register_nav_menu('footer-about', 'Footer: About');
    register_nav_menu('footer-services', 'Footer: Services');
    register_nav_menu('footer-useful', 'Footer: Useful Links');
});

add_filter('post_type_link', function ($url, $post) {
    if ($post->post_type !== 'services') return $url;
    $g = wp_get_object_terms($post->ID, 'service_group', ['number' => 1]);
    return $g && !is_wp_error($g) ? home_url('/services/' . $g[0]->slug . '/' . $post->post_name . '/') : $url;
}, 10, 2);

// Demo rules: noindex everywhere, no outside requests, no emoji/embed scripts.
add_filter('wp_robots', fn($r) => ['noindex' => true, 'nofollow' => true]);
add_action('send_headers', fn() => header('X-Robots-Tag: noindex, nofollow'));
remove_action('wp_head', 'print_emoji_detection_script', 7); remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_oembed_add_discovery_links'); remove_action('wp_head', 'wp_oembed_add_host_js');
remove_action('wp_head', 'rest_output_link_wp_head'); remove_action('wp_head', 'wp_generator'); remove_action('wp_head', 'rsd_link');
add_filter('embed_oembed_discover', '__return_false'); add_filter('comments_open', '__return_false');
add_filter('show_admin_bar', '__return_false');

add_action('wp_enqueue_scripts', function () {
    $u = get_stylesheet_directory_uri() . '/assets/';
    wp_enqueue_style('mst-tokens', $u . 'tokens.css', [], MST_V);
    wp_enqueue_style('mst-theme', $u . 'concept.css', ['mst-tokens', 'kadence-global'], MST_V);
    wp_enqueue_style('mst-extras', $u . 'extras.css', ['mst-theme'], MST_V);
}, 20);
// Kadence's header/footer/navigation assets style markup this child theme replaces; drop them to save weight.
add_action('wp_enqueue_scripts', function () {
    foreach (['kadence-content', 'kadence-footer', 'kadence-header'] as $h) wp_dequeue_style($h);
    wp_dequeue_script('kadence-navigation');
    if (is_front_page()) wp_dequeue_style('wp-block-library');
}, 100);
add_action('wp_head', function () {
    $f = get_stylesheet_directory_uri() . '/assets/fonts/atkinson-hyperlegible-next-latin-%s-normal.woff2';
    foreach ([400, 700] as $w) printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", sprintf($f, $w));
}, 1);

// Keep the organization's exact characters: no curly-quote or ellipsis rewriting.
add_filter('run_wptexturize', '__return_false');

// One h1 per page: keep the content's first h1, demote the rest to h2.
add_filter('the_content', function ($c) {
    $n = 0; $keep = is_singular('post') ? 0 : 1;   // posts get the title as h1, so every content h1 is demoted
    return preg_replace_callback('#<(/?)h1\b#i', function ($m) use (&$n, $keep) { if ($m[1] === '') $n++; return $n > $keep ? '<' . $m[1] . 'h2' : $m[0]; }, $c);
}, 19);
function mst_content_has_h1() { return (bool) preg_match('#<h1\b#i', get_post_field('post_content')); }

// Forms stay visible but cannot submit; embedded scripts are dropped.
add_filter('the_content', function ($c) {
    $c = preg_replace('#<script\b.*?</script>#si', '', $c);
    $c = preg_replace('#<a\b[^>]*>\s*</a>#i', '', $c);   // empty links (no text, no image) fail link-name; nothing visible is lost
    $c = preg_replace_callback('#<form\b[^>]*>#i', fn($m) => '<p class="note">Form submission is disabled in this demo.</p><form onsubmit="return false" novalidate>', $c);
    $c = preg_replace('#<(input|button)\b([^>]*type="submit"[^>]*)>#i', '<$1$2 disabled aria-disabled="true">', $c);
    return $c;
}, 20);

function mst_tree($loc) {
    $l = get_nav_menu_locations(); if (empty($l[$loc])) return [];
    $items = wp_get_nav_menu_items($l[$loc]) ?: []; $by = []; $root = [];
    foreach ($items as $i) { $i->kids = []; $by[$i->ID] = $i; }
    foreach ($items as $i) { if ($i->menu_item_parent && isset($by[$i->menu_item_parent])) $by[$i->menu_item_parent]->kids[] = $i; else $root[] = $i; }
    return $root;
}
function mst_icon($n, $c = 'ico') { return '<svg class="' . $c . '" aria-hidden="true"><use href="#i-' . $n . '"/></svg>'; }
function mst_tilet($cls = '') { echo '<div class="tilet ' . esc_attr($cls) . '" aria-hidden="true"></div>'; }
function mst_actions() {
    echo '<div class="actions"><a class="btn btn-primary" href="' . esc_url(home_url('/find-us/')) . '">' . mst_icon('pin') . 'Find a clinic</a>'
       . '<a class="btn btn-outline" href="tel:8044">' . mst_icon('phone') . 'Call us <strong>8044</strong></a>'
       . '<a class="btn btn-quiet" href="' . esc_url(home_url('/contact-us/')) . '">Contact us</a></div>';
}
function mst_service_rows($q) {
    echo '<ul class="service-list plain">';
    foreach ($q->posts as $p) printf('<li><a href="%s"><span class="label">%s</span>%s</a></li>', esc_url(get_permalink($p)), esc_html(get_the_title($p)), mst_icon('arrow', 'ico arrow'));
    echo '</ul>';
}
function mst_teasers($q) {
    echo '<ul class="articles">';
    foreach ($q->posts as $p) {
        $ex = $p->post_excerpt ?: wp_trim_words(wp_strip_all_tags($p->post_content), 28);
        printf('<li><time datetime="%s">%s</time><h3><a href="%s">%s</a></h3><p>%s</p><a class="more" href="%s">Read more<span class="sr"> about %s</span></a></li>',
            esc_attr(get_the_date('c', $p)), esc_html(get_the_date('l j F Y', $p)), esc_url(get_permalink($p)), esc_html(get_the_title($p)), esc_html($ex), esc_url(get_permalink($p)), esc_html(get_the_title($p)));
    }
    echo '</ul>';
}
function mst_clinic_list($q) {
    echo '<ul class="clinic-list">';
    foreach ($q->posts as $p) {
        $t = wp_strip_all_tags(explode('</p>', $p->post_content)[0]);
        printf('<li><h3><a href="%s">%s</a></h3>%s<p class="clinic-links"><a class="btn btn-outline" href="%s">Book Appointment</a></p></li>', esc_url(get_permalink($p)), esc_html(get_the_title($p)), $t ? '<p>' . esc_html($t) . '</p>' : '', esc_url(home_url('/book-an-appointment/')));
    }
    echo '</ul>';
}
// Template routing by live address, so every path uses one of the seven templates.
add_filter('template_include', function ($t) {
    $map = ['contact-us' => 'contact', 'get-in-touch' => 'contact', 'book-an-appointment' => 'contact', 'help-advice' => 'help-advice', 'services' => 'services-index', 'find-us' => 'find-us'];
    if (is_page() && isset($map[get_post_field('post_name')]) && !is_front_page()) { $f = locate_template('page-' . $map[get_post_field('post_name')] . '.php'); if ($f) return $f; }
    return $t;
});
