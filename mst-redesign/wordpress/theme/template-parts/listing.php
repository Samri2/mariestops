<?php get_template_part('template-parts/page-head'); $d = term_description(); if ($d) echo '<article class="entry">' . $d . '</article>';
$tax = get_queried_object()->taxonomy;
if ($tax === 'service_group') { echo '<section class="services">'; mst_service_rows($GLOBALS['wp_query']); echo '</section>'; }
elseif ($tax === 'clinic_type') { echo '<section class="clinics">'; mst_clinic_list($GLOBALS['wp_query']); echo '</section>'; }
else { echo '<section class="advice">'; mst_teasers($GLOBALS['wp_query']); echo '</section>'; }
