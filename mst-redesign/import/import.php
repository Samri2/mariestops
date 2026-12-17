<?php
// Repeatable import. Run: wp eval-file /import/import.php  (see scripts/demo.sh). Safe to re-run: items are matched by type, slug and parent.
$d = json_decode(file_get_contents('/import/data.json'), true);
update_option('blogname', 'Marie Stopes Ethiopia'); update_option('blogdescription', 'We’re here for you');
update_option('blog_public', 0); update_option('default_comment_status', 'closed');
update_option('permalink_structure', '/help-advice/%postname%/'); update_option('category_base', 'help-advice/category'); update_option('tag_base', 'help-advice/tag');
$dest = WP_CONTENT_DIR . '/uploads/mst'; wp_mkdir_p($dest);
foreach (glob('/import/media/*') as $f) { if (!file_exists($dest . '/' . basename($f))) copy($f, $dest . '/' . basename($f)); }
foreach ([['Hello world!', 'post'], ['Sample Page', 'page'], ['Privacy Policy', 'page']] as [$t, $ty]) { $p = get_page_by_title($t, OBJECT, $ty); if ($p && in_array($p->post_name, ['hello-world', 'sample-page', 'privacy-policy'])) wp_delete_post($p->ID, true); }
flush_rewrite_rules();
$tid = [];
foreach ($d['terms'] as $t) {   // parents are listed before children in each taxonomy
    $ex = get_term_by('slug', $t['slug'], $t['tax']);
    if ($ex) { $tid[$t['tax'] . '/' . $t['slug']] = $ex->term_id; continue; }
    $r = wp_insert_term($t['name'], $t['tax'], ['slug' => $t['slug'], 'parent' => $t['parent'] ? ($tid[$t['tax'] . '/' . $t['parent']] ?? 0) : 0]);
    if (!is_wp_error($r)) $tid[$t['tax'] . '/' . $t['slug']] = $r['term_id']; else WP_CLI::warning('term ' . $t['slug'] . ': ' . $r->get_error_message());
}
$ids = []; $n = 0;
usort($d['items'], fn($a, $b) => [$a['parent'] !== '', $a['type']] <=> [$b['parent'] !== '', $b['type']]);
foreach ($d['items'] as $it) {
    $pid = $it['parent'] ? ($ids[$it['type'] . '/' . $it['parent']] ?? 0) : 0;
    $ex = get_posts(['name' => $it['slug'], 'post_type' => $it['type'], 'post_parent' => $pid, 'post_status' => 'any', 'numberposts' => 1]);
    $args = ['post_type' => $it['type'], 'post_name' => $it['slug'], 'post_title' => $it['title'], 'post_content' => $it['content'], 'post_excerpt' => $it['excerpt'],
        'post_status' => 'publish', 'post_parent' => $pid, 'menu_order' => $it['menu_order'], 'post_date' => str_replace('T', ' ', $it['date'])];
    if ($ex) { $args['ID'] = $ex[0]->ID; }
    $id = wp_insert_post(wp_slash($args), true);
    if (is_wp_error($id)) { WP_CLI::warning($it['slug'] . ': ' . $id->get_error_message()); continue; }
    $ids[$it['type'] . '/' . $it['slug']] = $id; $n++;
    foreach ($it['terms'] as $tax => $slugs) if ($slugs) wp_set_object_terms($id, $slugs, $tax);
}
$home = get_posts(['post_type' => 'page', 'title' => 'Homepage', 'numberposts' => 1]);
if ($home) { update_option('show_on_front', 'page'); update_option('page_on_front', $home[0]->ID); }
// Menus, matched to the live header and footer.
$M = [
 'main-menu' => ['Main menu', [
  ['About', '/about/', [['About Marie Stopes Ethiopia', '/about/about-marie-stopes-ethiopia/'], ['Our commitment to you', '/about/our-commitment-to-you/'], ['Public Sector Strengthening', '/about/public-sector-strengthening/'], ['Our centres', '/about/our-centres/'], ['Our Outreach', '/about/outreach/'], ['Social marketing', '/about/social-marketing/'], ['BlueStar clinics', '/about/bluestar-clinics/']]],
  ['Services', '/services/', [['Maternity Services', '/services/maternity-services/'], ['Sexual reproductive health', '/services/sexual-and-reproductive-health-services/'], ['Pregnancy crisis management', '/services/pregnancy-crisis-management-management-of-untended-pregnancy/'], ['Contraception and family planning', '/services/contraception-and-family-planning/'], ['Child health services', '/services/child-health-services/'], ['General services', '/services/general-health-services/'], ['Services for Men', '/services/services-for-men/']]],
  ['Help & Advice', '/help-advice/', [['Why are my breasts painful?', '/help-advice/why-are-my-breasts-painful/'], ['Keeping track of your baby’s development', '/help-advice/keeping-track-of-your-baby-s-development/']]],
  ['Contact us', '/contact-us/', []]]],
 'footer-about' => ['Footer: About', [['Our commitment to you', '/about/our-commitment-to-you/', []], ['Public Sector Strengthening', '/about/public-sector-strengthening/', []], ['Our centres', '/about/our-centres/', []], ['Outreach clinics', '/about/outreach/', []], ['Social marketing', '/about/social-marketing/', []], ['BlueStar clinics', '/about/bluestar-clinics/', []]]],
 'footer-services' => ['Footer: Services', [['Maternity Services', '/services/maternity-services/', []], ['Sexual reproductive health', '/services/sexual-and-reproductive-health-services/', []], ['Pregnancy crisis management', '/services/pregnancy-crisis-management-management-of-untended-pregnancy/', []], ['Contraception and family planning', '/services/contraception-and-family-planning/', []], ['Child health services', '/services/child-health-services/', []], ['General services', '/services/general-health-services/', []], ['Services for Men', '/services/services-for-men/', []]]],
 'footer-useful' => ['Footer: Useful Links', [['Contact Us', '/contact-us/', []], ['For professionals', '/for-professionals/', []], ['Join our team', '/join-our-team/', []], ['Help & Advice', '/help-advice/', []], ['Find Us', '/find-us/', []]]],
];
$loc = [];
foreach ($M as $slug => [$name, $items]) {
    $old = wp_get_nav_menu_object($name); if ($old) wp_delete_nav_menu($old->term_id);
    $mid = wp_create_nav_menu($name); $loc[$slug] = $mid;
    foreach ($items as [$t, $u, $kids]) {
        $p = wp_update_nav_menu_item($mid, 0, ['menu-item-title' => $t, 'menu-item-url' => home_url($u), 'menu-item-type' => 'custom', 'menu-item-status' => 'publish']);
        foreach ($kids as [$kt, $ku]) wp_update_nav_menu_item($mid, 0, ['menu-item-title' => $kt, 'menu-item-url' => home_url($ku), 'menu-item-type' => 'custom', 'menu-item-status' => 'publish', 'menu-item-parent-id' => $p]);
    }
}
set_theme_mod('nav_menu_locations', $loc);
flush_rewrite_rules(true);
WP_CLI::success("Imported/updated $n items, " . count($tid) . " terms, " . count($M) . " menus.");
