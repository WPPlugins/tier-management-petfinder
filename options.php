<?php
if ( ! defined( 'ABSPATH' ) ) exit;

require_once('settings/page-general.php');
require_once('settings/page-forms.php');
require_once('settings/page-lists.php');
require_once('settings/page-social-media.php');
require_once('settings/page-shortcode.php');
require_once('settings/page-field-visibility.php');
require_once('settings/page-texts.php');
require_once('settings/page-fundraiser.php');
require_once('settings/page-fundraiser-details.php');
require_once('settings/page-fundraiser-configuration.php');

function kwm_petfinder_create_menu()
{
    add_menu_page('Petfinder Einstellungen - Allgemein', 'Petfinder', 'administrator', 'kwm-petfinder-settings', 'kwm_petfinder_settings_page_general', plugins_url('/assets/images/settings_icon.png', __FILE__));
    add_submenu_page('kwm-petfinder-settings', 'Petfinder Einstellungen - Formulare', 'Formulare', 'administrator', 'kwm-petfinder-settings-forms', 'kwm_petfinder_settings_page_forms');
    add_submenu_page('kwm-petfinder-settings', 'Petfinder Einstellungen - Listen', 'Listen', 'administrator', 'kwm-petfinder-settings-lists', 'kwm_petfinder_settings_page_lists');
    add_submenu_page('kwm-petfinder-settings', 'Petfinder Einstellungen - Social Media', 'Social Media', 'administrator', 'kwm-petfinder-settings-social-media', 'kwm_petfinder_settings_page_social_media');
    add_submenu_page('kwm-petfinder-settings', 'Petfinder Einstellungen - Sichtbare Felder', 'Sichtbare Felder', 'administrator', 'kwm-petfinder-settings-field-visibility', 'kwm_petfinder_settings_page_field_visibility');
    add_submenu_page('kwm-petfinder-settings', 'Petfinder Einstellungen - Texte', 'Texte', 'administrator', 'kwm-petfinder-settings-texts', 'kwm_petfinder_settings_page_texts');
    add_submenu_page('kwm-petfinder-settings', 'Petfinder Einstellungen - Shortcode', 'Shortcode', 'administrator', 'kwm-petfinder-settings-shortcode', 'kwm_petfinder_settings_page_shortcode');
    if (kwm_petfinder_fundraiser_enabled()) {
        add_submenu_page('kwm-petfinder-settings', 'Petfinder Einstellungen - Spendenaktionen', 'Spendenaktionen', 'administrator', 'kwm-petfinder-settings-fundraiser', 'kwm_petfinder_settings_page_fundraiser');
        add_submenu_page('kwm-petfinder-settings', 'Petfinder Einstellungen - Spenden-Konfiguration', 'Spenden-Konfiguration', 'administrator', 'kwm-petfinder-settings-fundraiser-configuration', 'kwm_petfinder_settings_page_fundraiser_configuration');
        add_submenu_page(null, 'Petfinder Einstellungen - Spendenaktionen Details', 'Spendenaktionen Details', 'administrator', 'kwm-petfinder-settings-fundraiser-details', 'kwm_petfinder_settings_page_fundraiser_details');
    }
    add_action('admin_init', 'kwm_petfinder_register_settings');
}

function kwm_petfinder_sanitize_setting($value)
{
    if (is_array($value)) {
        return array_map('sanitize_text_field', $value);
    }

    if ($value === null) {
        return '';
    }

    return sanitize_text_field((string) $value);
}

function kwm_petfinder_register_text_setting($group, $name)
{
    register_setting($group, $name, array(
        'sanitize_callback' => 'kwm_petfinder_sanitize_setting',
    ));
}

function kwm_petfinder_register_settings()
{
    global $kwm_petfinder_globals;

    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-general', $kwm_petfinder_globals['optionPrefix'] . 'customer_id');
    register_setting(
        'kwm-petfinder-settings-group-general',
        $kwm_petfinder_globals['optionPrefix'] . 'service_provider',
        array(
            'type' => 'string',
            'sanitize_callback' => 'kwm_petfinder_sanitize_service_provider',
            'default' => 'kw-management',
        )
    );
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-general', $kwm_petfinder_globals['optionPrefix'] . 'api_key');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-general', $kwm_petfinder_globals['optionPrefix'] . 'contact_only_loggedin');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-general', $kwm_petfinder_globals['optionPrefix'] . 'delete_data_on_deinstallation');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-general', $kwm_petfinder_globals['optionPrefix'] . 'scroll_offset');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-forms', $kwm_petfinder_globals['optionPrefix'] . 'external_contact_url');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-forms', $kwm_petfinder_globals['optionPrefix'] . 'external_sponsor_contact_url');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-social-media', $kwm_petfinder_globals['optionPrefix'] . 'share_title');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-social-media', $kwm_petfinder_globals['optionPrefix'] . 'share_activate');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-social-media', $kwm_petfinder_globals['optionPrefix'] . 'share_platforms');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'list_sorting_column');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'list_sorting_order');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'list_sorting_column_vermittelt');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'list_sorting_order_vermittelt');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'list_sorting_column_fremdvermittlung');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'list_sorting_order_fremdvermittlung');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'list_sorting_column_verstorben');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'list_sorting_order_verstorben');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'list_sorting_column_patengesuch');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'list_sorting_order_patengesuch');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'list_sorting_column_patengedeckt');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'list_sorting_order_patengedeckt');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'list_sorting_column_andere');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'list_sorting_order_andere');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'hide_internal_nr');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'hide_serial_nr');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'show_badge_junior');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'show_badge_senior');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'show_badge_emergency');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'show_badge_handicap');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'show_badge_sponsor');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'show_searching_sponsors');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'sponsors_list_one_line');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'sponsors_list_show_adopted');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'sponsors_list_filter_covered');
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-lists', $kwm_petfinder_globals['optionPrefix'] . 'sponsors_list_show_city');

    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-field-visibility', $kwm_petfinder_globals['fieldVisibility']['optionConfigureHappened']);
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-field-visibility', $kwm_petfinder_globals['fieldVisibility']['optionSectionOrder']);
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-field-visibility', $kwm_petfinder_globals['fieldVisibility']['optionSectionOrderRight']);

    foreach ($kwm_petfinder_globals['fieldVisibility']['fields'] as $field => $value) {
        kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-field-visibility', $kwm_petfinder_globals['fieldVisibility']['fieldOptionPrefixList'] . $field);
        kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-field-visibility', $kwm_petfinder_globals['fieldVisibility']['fieldOptionPrefixDetail'] . $field);
    }

    foreach ($kwm_petfinder_globals['fieldVisibility']['sections'] as $section => $value) {
        kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-field-visibility', $kwm_petfinder_globals['fieldVisibility']['sectionOptionPrefixDetail'] . $section);
    }

    foreach ($kwm_petfinder_globals['texts'] as $id => $default) {
        kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-texts', $kwm_petfinder_globals['optionPrefix'] . 'text_' . $id);
    }

    $species = kwm_petfinder_get_species();
    foreach ($species as $speci) {
        $settingName = $kwm_petfinder_globals['optionPrefix'] . 'external_contact_url_' . $speci['id'];
        kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-forms', $settingName);
    }
    kwm_petfinder_register_text_setting('kwm-petfinder-settings-group-forms', $kwm_petfinder_globals['optionPrefix'] . 'external_contact_url_saved_species');

    $fundraiser_args = array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    );
    register_setting('kwm-petfinder-fundraiser-settings', 'kw_pefinder_fundraiser_number_columns', $fundraiser_args);
    register_setting('kwm-petfinder-fundraiser-settings', 'kw_pefinder_fundraiser_number_columns_mobile', array_merge($fundraiser_args, array('default' => '2')));
    register_setting('kwm-petfinder-fundraiser-settings', 'kw_pefinder_fundraiser_number_columns_popup', $fundraiser_args);
    register_setting('kwm-petfinder-fundraiser-settings', 'kw_pefinder_fundraiser_number_columns_popup_mobile', array_merge($fundraiser_args, array('default' => '1')));
    register_setting('kwm-petfinder-fundraiser-settings', 'kw_pefinder_fundraiser_button_text', $fundraiser_args);
    register_setting('kwm-petfinder-fundraiser-settings', 'kw_pefinder_fundraiser_draw_lines_color', $fundraiser_args);
    register_setting('kwm-petfinder-fundraiser-settings', 'kw_pefinder_fundraiser_paging', $fundraiser_args);
    register_setting('kwm-petfinder-fundraiser-settings', 'kw_pefinder_fundraiser_button_border_radius', $fundraiser_args);
    register_setting('kwm-petfinder-fundraiser-settings', 'kw_pefinder_fundraiser_image_border_radius', $fundraiser_args);
    register_setting('kwm-petfinder-fundraiser-settings', 'kw_pefinder_fundraiser_article_image_size', $fundraiser_args);
    register_setting('kwm-petfinder-fundraiser-settings', 'kw_pefinder_fundraiser_article_show_name', $fundraiser_args);
    register_setting('kwm-petfinder-fundraiser-settings', 'kw_pefinder_fundraiser_animal_pic_width', $fundraiser_args);
}

add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {
    $mylinks = array(
        '<a href="' . admin_url('admin.php?page=kwm-petfinder%2Foptions.php') . '">Einstellungen</a>',
    );

    return array_merge($links, $mylinks);
});

add_action('admin_menu', 'kwm_petfinder_create_menu');

function kwm_petfinder_settings_admin_notices()
{
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;

    if (!$screen || strpos($screen->id, 'kwm-petfinder') === false) {
        return;
    }

    settings_errors();
}

add_action('admin_notices', 'kwm_petfinder_settings_admin_notices');
