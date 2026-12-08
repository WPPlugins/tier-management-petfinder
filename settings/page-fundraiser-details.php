<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function kwm_petfinder_settings_page_fundraiser_details()
{
    $service_url = defined('KWM_PETFINDER_SERVICE_URL') ? KWM_PETFINDER_SERVICE_URL : '';
    wp_add_inline_script(
        'kwm-petfinder-js-admin',
        'window.kwmPetfinderApiEndpoint = ' . wp_json_encode(get_site_url() . '/wp-json/kwm-petfinder/api') . ';'
        . 'window.kwmPetfinderServiceUrl = ' . wp_json_encode($service_url) . ';',
        'before'
    );

    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin view parameter, not a form submission.
    $id = isset($_GET['id']) ? absint(wp_unslash($_GET['id'])) : 0;

    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline" id="fundraiser-details-title">Spendenaktion</h1>
        <a href="<?php echo esc_url(admin_url('admin.php?page=kwm-petfinder-settings-fundraiser')); ?>" class="page-title-action">Zurück zur Übersicht</a>
        <hr class="wp-header-end">
        <p class="description" id="fundraiser_details_hint">Das Laden der Artikel kann einen Moment dauern.</p>
        <div id="fundraiserShowDetails" data-id="<?php echo esc_attr($id); ?>"></div>
    </div>
    <?php
}
