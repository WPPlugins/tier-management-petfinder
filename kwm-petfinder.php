<?php
/*
Plugin Name: Tier-Management - Petfinder
Plugin URI: https://www.tier-management.de/
Description: Plugin für die Anzeige von Tieren aus der Online-Tierverwaltung Tier-Management.
Author: Inventive Spirit (ehemals KW-Management)
Author URI: https://inventive-spirit.de/
Text Domain: tier-management-petfinder
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Version: 3.7.1
*/

use Yoast\WP\SEO\Presenters\Twitter\Image_Presenter as Twitter_Image_Presenter;
use Yoast\WP\SEO\Presenters\Open_Graph\Image_Presenter as OG_Image_Presenter;

defined( 'ABSPATH' ) or die( 'No script kiddies please!' );

function kwm_petfinder_service_url() {
    $customer_id = get_option('kw_pefinder_customer_id');

    if (substr($customer_id, 0, 4) === 'http') {
        return $customer_id;
    }

    $domain = get_option('kw_pefinder_service_provider') === 'inventive-spirit'
        ? 'pet-manager.cloud'
        : 'vereinszugang.de';

    return 'https://' . $customer_id . '.' . $domain;
}

function kwm_petfinder_sanitize_service_provider($value) {
    return $value === 'inventive-spirit' ? 'inventive-spirit' : 'kw-management';
}

define('KWM_PETFINDER_SERVICE_URL', kwm_petfinder_service_url());
define('KWM_PETFINDER_API_ENDPOINT', KWM_PETFINDER_SERVICE_URL . '/api/v1');

function kwm_petfinder_fundraiser_enabled_from($endpoint, $api_key) {
    $response = wp_remote_get($endpoint, array(
        'headers' => array(
            'X-Api-Key' => $api_key,
        ),
        'timeout' => 5,
    ));

    if (is_wp_error($response) || (int) wp_remote_retrieve_response_code($response) !== 200) {
        return null;
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);
    if (!is_array($body) || !array_key_exists('aktionenManagement', $body)) {
        return null;
    }

    return (int) $body['aktionenManagement'] === 1;
}

function kwm_petfinder_fundraiser_enabled() {
    $api_key = (string) get_option('kw_pefinder_api_key');
    if ($api_key === '') {
        return false;
    }

    $base = rtrim(kwm_petfinder_service_url(), '/');
    $endpoints = array(
        $base . '/api/v1/config',
        $base . '/api/server.php?entity=config',
    );

    foreach ($endpoints as $endpoint) {
        $enabled = kwm_petfinder_fundraiser_enabled_from($endpoint, $api_key);
        if ($enabled !== null) {
            return $enabled;
        }
    }

    return false;
}

define('KWM_PETFINDER_IMAGE_BASE', KWM_PETFINDER_SERVICE_URL . '/modules/Tier-Management/');
define('KWM_PETFINDER_VERSION', '3.7.1');

require_once(plugin_dir_path( __FILE__ ) . 'globals.php');
require_once(plugin_dir_path( __FILE__ ) . 'options.php');
require_once(plugin_dir_path( __FILE__ ) . 'helpers.php');

$kwm_petfinder_pet_id = filter_input(INPUT_GET, 'kwm_pf_id', FILTER_VALIDATE_INT);
$kwm_petfinder_view = filter_input(INPUT_GET, 'kwm_pf_v', FILTER_VALIDATE_REGEXP, array("options" => array("regexp"=>"/^(details|request)$/")));

function kwm_petfinder_update_procedure() {
    global $kwm_petfinder_globals;

    $currentVersionOption = $kwm_petfinder_globals['optionPrefix'] . 'version';
    $currentVersion = intval(get_site_option($currentVersionOption));
    $versionToSet = intval(str_replace('.', '', KWM_PETFINDER_VERSION));

    if ($currentVersion === false || $currentVersion <= 240) {
        update_option($kwm_petfinder_globals['fieldVisibility']['sectionOptionPrefixDetail'] . 'Bilder', 1);
        update_option($kwm_petfinder_globals['fieldVisibility']['sectionOptionPrefixDetail'] . 'Allgemein', 1);
        update_option($kwm_petfinder_globals['fieldVisibility']['sectionOptionPrefixDetail'] . 'Beschreibung', 1);
        update_option($kwm_petfinder_globals['fieldVisibility']['sectionOptionPrefixDetail'] . 'Paten', 1);
        update_option($kwm_petfinder_globals['fieldVisibility']['sectionOptionPrefixDetail'] . 'Patenschaftsbedarf', 1);
        update_option($kwm_petfinder_globals['fieldVisibility']['sectionOptionPrefixDetail'] . 'Vermittlungskontakt', 1);
        update_option($kwm_petfinder_globals['fieldVisibility']['sectionOptionPrefixDetail'] . 'Patenschaftskontakt', 1);
        update_option($kwm_petfinder_globals['fieldVisibility']['sectionOptionPrefixDetail'] . 'Teilen', 1);
    }

    if ($currentVersion < 350 && $versionToSet === 350) {
      $showBadgesValue = get_option($kwm_petfinder_globals['optionPrefix'] . 'show_badges');

      update_option($kwm_petfinder_globals['optionPrefix'] . 'show_badge_junior', $showBadgesValue);
      update_option($kwm_petfinder_globals['optionPrefix'] . 'show_badge_senior', $showBadgesValue);
      update_option($kwm_petfinder_globals['optionPrefix'] . 'show_badge_emergency', $showBadgesValue);
      update_option($kwm_petfinder_globals['optionPrefix'] . 'show_badge_handicap', $showBadgesValue);
      update_option($kwm_petfinder_globals['optionPrefix'] . 'show_badge_sponsor', $showBadgesValue);
    }

    if ($currentVersion && $versionToSet > $currentVersion) {
        update_site_option($currentVersionOption, $versionToSet);
    } else {
        add_site_option($currentVersionOption, $versionToSet);
    }
}

function kwm_petfinder_load_admin_assets() {
    wp_enqueue_style('kwm-petfinder-css-admin', plugins_url('assets/css/admin/admin.css', __FILE__), [], KWM_PETFINDER_VERSION);
    wp_enqueue_script('kwm-petfinder-js-admin', plugins_url('assets/js/admin/admin.js', __FILE__), ['jquery', 'jquery-ui-sortable'], KWM_PETFINDER_VERSION, true);
}

function kwm_petfinder_enqueue_frontend() {
    $asset_file = plugin_dir_path(__FILE__) . 'assets/js/app/main.asset.php';
    $asset = file_exists($asset_file) ? include $asset_file : array('dependencies' => array('react', 'react-dom', 'react-jsx-runtime'));
    $dependencies = isset($asset['dependencies']) ? $asset['dependencies'] : array('react', 'react-dom', 'react-jsx-runtime');

    wp_enqueue_style('kwm-petfinder-css-main', plugins_url('assets/css/app/main.css', __FILE__), [], KWM_PETFINDER_VERSION);
    wp_enqueue_script('kwm-petfinder-js-main', plugins_url('assets/js/app/main.js', __FILE__), $dependencies, KWM_PETFINDER_VERSION, true);
}

function kwm_petfinder_load_assets() {
    global $post;

    if (!$post instanceof WP_Post) {
        return;
    }

    if (has_shortcode($post->post_content, 'kwm-petfinder') || has_shortcode($post->post_content, 'kwm-petfinder-fundraiser')) {
        kwm_petfinder_enqueue_frontend();
    }
}

function kwm_petfinder_render_app($atts) {
    $settings = shortcode_atts(
        array(
            'kategorie' => 'vermittelbar',
            'vorauswahl-spezies' => null,
            'vorauswahl-spezies-operator' => null,
            'vorauswahl-geschlecht' => null,
            'vorauswahl-geschlecht-operator' => null,
            'vorauswahl-aufenthaltsort' => null,
            'vorauswahl-aufenthaltsort-operator' => null,
            'vorauswahl-krankheit' => null,
            'vorauswahl-vermittlungsjahr' => null,
            'filter-text' => 0,
            'filter-tierart' => 0,
            'filter-geschlecht' => 0,
            'filter-aufenthaltsort' => 0,
            'filter-kategorie' => 0,
            'filter-eigenschaften' => 0,
            'kontakt' => null,
            'kontakt-patenschaft' => null,
            'spalten' => 2,
            'pro-seite' => 10,
            'listen-layout' => 'vertical',
            'detail-layout' => 'fixed',
            'details' => 0,
            'zufallsauszug' => 0,
            'fremdvermittlungen' => 0
        ),
        $atts
    );

    if (empty(get_option('kw_pefinder_customer_id')) || empty(get_option('kw_pefinder_api_key'))) {
        return 'Fehlende Einstellungen. Bitte prüfen Sie die Einstellungen des Plugins KWM - Petfinder.';
    }

    $externalContactStoredSpecies = get_option('kw_pefinder_external_contact_url_saved_species');
    $externalContactUrls = [['species' => null, 'form' => get_option('kw_pefinder_external_contact_url')]];
    if (!empty($externalContactStoredSpecies)) {
      $externalContactStoredSpecies = explode(',', $externalContactStoredSpecies);
      foreach ($externalContactStoredSpecies as $speci) {
        $settingName = 'kw_pefinder_external_contact_url_' . $speci;
        $externalContactUrls[] = ['species' => $speci, 'form' => get_option($settingName)];
      }
    }
    
    $config = [
        'serviceUrl'  => get_site_url() . '/wp-json/kwm-petfinder/api',
        'imageBase'   => KWM_PETFINDER_IMAGE_BASE,
        'scrollOffset' => get_option('kw_pefinder_scroll_offset'),

        'externalRequestUrls'       => $externalContactUrls,
        'externalSponsorRequestUrl' => get_option('kw_pefinder_external_sponsor_contact_url'),

        'hideContactButton' => (get_option('kw_pefinder_contact_only_loggedin') === '1' && !is_user_logged_in()),
        'shareActive'       => (get_option('kw_pefinder_share_activate') === '1'),
        'sharePlatforms'    => get_option('kw_pefinder_share_platforms', ['x','facebook','whatsapp']),

        'category' => sanitize_text_field($settings['kategorie']),

        'sortColumn' => kwm_petfinder_get_order_config($settings, 'column') ?: null,
        'sortOrder'  => kwm_petfinder_get_order_config($settings, 'order') ?: null,

        'preFilteredSpecies'      => json_decode( kwm_petfinder_parse_multi_select($settings['vorauswahl-spezies']), true ),
        'preFilteredSex'          => json_decode( kwm_petfinder_parse_multi_select($settings['vorauswahl-geschlecht']), true ),
        'preFilteredPlace'        => json_decode( kwm_petfinder_parse_multi_select($settings['vorauswahl-aufenthaltsort']), true ),
        'preFilteredIllness'      => json_decode( kwm_petfinder_parse_multi_select($settings['vorauswahl-krankheit']), true ),
        'preFilteredMediatedYear' => json_decode( kwm_petfinder_parse_multi_select($settings['vorauswahl-vermittlungsjahr']), true ),

        'filterText'       => (intval($settings['filter-text']) === 1),
        'filterSpecies'    => (intval($settings['filter-tierart']) === 1),
        'filterSex'        => (intval($settings['filter-geschlecht']) === 1),
        'filterPlace'      => (intval($settings['filter-aufenthaltsort']) === 1),
        'filterAttribute'  => (intval($settings['filter-eigenschaften']) === 1),
        'filterCategory'   => (intval($settings['filter-kategorie']) === 1),

        'requestType'             => json_decode( kwm_petfinder_parse_multi_select($settings['kontakt']), true ),
        'sponsorRequestType'      => json_decode( kwm_petfinder_parse_multi_select($settings['kontakt-patenschaft']), true ),

        'desktopCols' => intval($settings['spalten']),
        'pageSize'    => intval($settings['pro-seite']),

        'listLayout'   => sanitize_text_field($settings['listen-layout']),
        'detailLayout' => sanitize_text_field($settings['detail-layout']),

        'detailLinkEnabled' => (intval($settings['details']) === 1),
        'hideInternalNr'    => (get_option('kw_pefinder_hide_internal_nr') === '1'),

        'showBadges' => [
            'junior'   => (get_option('kw_pefinder_show_badge_junior') === '1'),
            'senior'   => (get_option('kw_pefinder_show_badge_senior') === '1'),
            'emergency'=> (get_option('kw_pefinder_show_badge_emergency') === '1'),
            'handicap' => (get_option('kw_pefinder_show_badge_handicap') === '1'),
            'sponsor'  => (get_option('kw_pefinder_show_badge_sponsor') === '1'),
        ],

        'showSearchingSponsors' => (get_option('kw_pefinder_show_searching_sponsors') === '1'),
        'sponsorListOneLine'     => (get_option('kw_pefinder_sponsors_list_one_line') === '1'),
        'sponsorListShowAdopted' => (get_option('kw_pefinder_sponsors_list_show_adopted') === '1'),
        'sponsorListFilterCovered'=> (get_option('kw_pefinder_sponsors_list_filter_covered') === '1'),
        'sponsorListShowCity'     => (get_option('kw_pefinder_sponsors_list_show_city') === '1'),

        'hideSerialNr' => (get_option('kw_pefinder_hide_serial_nr') === '1'),

        'fieldVisibility' => kwm_petfinder_get_field_visiblity_config(),

        'randomCompendium' => (intval($settings['zufallsauszug']) === 1),
        'showForeignPets'  => (intval($settings['fremdvermittlungen']) === 1),

        'texts' => kwm_petfinder_get_texts(),
    ];

    kwm_petfinder_enqueue_frontend();
    wp_add_inline_script(
        'kwm-petfinder-js-main',
        'var petFinderConfig = ' . wp_json_encode($config) . ';',
        'before'
    );

    return '<div id="petfinder"></div>';
}

function kwm_petfinder_fundraiser_render_app($atts) {
    $settings = shortcode_atts(
        array(
            'id' => null,
            'number-columns' => null,
            'number-columns-mobile' => null,
            'number-columns-popup' => null,
            'number-columns-popup-mobile' => null,
            'button-text' => null,
            'draw-lines-color' => null,
            'paging' => null,
            'button-border-radius' => null,
            'image-border-radius' => null,
            'image-size' => null,
            'article-show-name' => null,
            'animal-pic-width' => null
        ),
        $atts
    );

    if (empty(get_option('kw_pefinder_customer_id')) || empty(get_option('kw_pefinder_api_key'))) {
        return 'Fehlende Einstellungen. Bitte prüfen Sie die Einstellungen des Plugins KWM - Petfinder.';
    }

    $article_image_size = $settings['image-size'] !== null
        ? $settings['image-size']
        : get_option('kw_pefinder_fundraiser_article_image_size');

    $config = [
        'serviceUrl'  => get_site_url() . '/wp-json/kwm-petfinder/api',
        'imageBase'   => KWM_PETFINDER_IMAGE_BASE,
        'scrollOffset' => get_option('kw_pefinder_scroll_offset'),

        'fundraiserAktionId' => intval($settings['id']) ?: null,

        'fundraiserNumberColumns' => $settings['number-columns'] !== null
            ? $settings['number-columns']
            : get_option('kw_pefinder_fundraiser_number_columns'),

        'fundraiserNumberColumnsMobile' => $settings['number-columns-mobile'] !== null && trim((string) $settings['number-columns-mobile']) !== ''
            ? $settings['number-columns-mobile']
            : kwm_petfinder_fundraiser_column_value(get_option('kw_pefinder_fundraiser_number_columns_mobile'), '2'),

        'fundraiserNumberColumnsPopup' => $settings['number-columns-popup'] !== null
            ? $settings['number-columns-popup']
            : get_option('kw_pefinder_fundraiser_number_columns_popup'),

        'fundraiserNumberColumnsPopupMobile' => $settings['number-columns-popup-mobile'] !== null && trim((string) $settings['number-columns-popup-mobile']) !== ''
            ? $settings['number-columns-popup-mobile']
            : kwm_petfinder_fundraiser_column_value(get_option('kw_pefinder_fundraiser_number_columns_popup_mobile'), '1'),

        'fundraiserButtonText' => $settings['button-text'] !== null
            ? sanitize_text_field($settings['button-text'])
            : get_option('kw_pefinder_fundraiser_button_text'),

        'fundraiserDrawLinesColor' => $settings['draw-lines-color'] !== null
            ? sanitize_text_field($settings['draw-lines-color'])
            : get_option('kw_pefinder_fundraiser_draw_lines_color'),

        'fundraiserPaging' => $settings['paging'] !== null
            ? $settings['paging']
            : get_option('kw_pefinder_fundraiser_paging'),

        'fundraiserButtonBorderRadius' => $settings['button-border-radius'] !== null
            ? $settings['button-border-radius']
            : get_option('kw_pefinder_fundraiser_button_border_radius'),

        'fundraiserImageBorderRadius' => $settings['image-border-radius'] !== null
            ? $settings['image-border-radius']
            : get_option('kw_pefinder_fundraiser_image_border_radius'),

        'fundraiserArticleImageSize' => $article_image_size,

        'fundraiserArticleShowName' => $settings['article-show-name'] !== null
            ? sanitize_text_field($settings['article-show-name'])
            : get_option('kw_pefinder_fundraiser_article_show_name'),

        'fundraiserAnimalPicWidth' => $settings['animal-pic-width'] !== null
            ? $settings['animal-pic-width']
            : get_option('kw_pefinder_fundraiser_animal_pic_width'),

        'texts' => kwm_petfinder_get_texts(),
    ];

    kwm_petfinder_enqueue_frontend();
    wp_add_inline_script(
        'kwm-petfinder-js-main',
        'var petFinderFundraiserConfig = ' . wp_json_encode($config) . ';',
        'before'
    );

    return '<div id="pet-manager-fundraiser"></div>';
}

function kwm_petfinder_add_og_meta_tags() {
    global $kwm_petfinder_pet_id;
    global $kwm_petfinder_view;

    if ($kwm_petfinder_pet_id && ($kwm_petfinder_view === 'details' || $kwm_petfinder_view === 'request')) {
        $response = wp_remote_get(
            KWM_PETFINDER_API_ENDPOINT . '/pet/' . $kwm_petfinder_pet_id,
            array('headers' => array('X-Api-Key' => get_option('kw_pefinder_api_key')))
        );

        if (wp_remote_retrieve_response_code($response) === 200) {
            $pet = json_decode(wp_remote_retrieve_body($response));
            $pet_name = isset($pet->Name) ? (string) $pet->Name : '';
            $pet_description = isset($pet->BeschreibungNurText) ? (string) $pet->BeschreibungNurText : '';
            $share_title = str_replace('{name}', $pet_name, (string) get_option('kw_pefinder_share_title'));
            $fallback_image_url = KWM_PETFINDER_IMAGE_BASE . '/images/animals/no-image.jpg';
            $image_url = $fallback_image_url;
            if (!empty($pet->Bilder) && is_array($pet->Bilder)) {
                $image_url = KWM_PETFINDER_IMAGE_BASE . $pet->Bilder[0];
            }
            echo '<meta property="og:title" content="' . esc_attr($share_title) . '" />';
            echo '<meta property="og:description" content="' . esc_attr($pet_description) . '" />';
            echo '<meta property="og:image" content="' . esc_url($image_url) . '" />';
            echo '<meta property="og:type" content="website" />';
            echo '<meta property="og:url" content="' . esc_url(home_url(add_query_arg(array()))) . '" />';
        }
    }
}

function kwm_petfinder_field_visibility_set_defaults()
{
    global $kwm_petfinder_globals;

    if (empty(get_option($kwm_petfinder_globals['fieldVisibility']['optionConfigureHappened']))) {
        foreach ($kwm_petfinder_globals['fieldVisibility']['fields'] as $field => $value) {
            if ($value['defaults']['list']) {
                add_option($kwm_petfinder_globals['fieldVisibility']['fieldOptionPrefixList'] . $field, '1');
            }

            if ($value['defaults']['detail']) {
                add_option($kwm_petfinder_globals['fieldVisibility']['fieldOptionPrefixDetail'] . $field, '1');
            }
        }

        foreach ($kwm_petfinder_globals['fieldVisibility']['sections'] as $section => $value) {
            if ($value['defaults']) {
                add_option($kwm_petfinder_globals['fieldVisibility']['sectionOptionPrefixDetail'] . $section, '1');
            }
        }

        add_option($kwm_petfinder_globals['fieldVisibility']['optionConfigureHappened'], '1');
    }
}

function kwm_petfinder_activate()
{
	register_uninstall_hook(__FILE__, 'kwm_petfinder_uninstall');
}

function kwm_petfinder_uninstall()
{
    if (get_option('kw_pefinder_delete_data_on_deinstallation') === '1') {
        foreach (array_filter(wp_load_alloptions(), function($key) {
            return strpos($key, 'kw_pefinder_') !== false;
        }, ARRAY_FILTER_USE_KEY) as $key => $value) {
            delete_option($key);
        }
    }
}

function kwm_petfinder_api_rest_route(WP_REST_Request $request)
{
    $args = [
        'method' => $request->get_method(),
        'headers' => [
            'X-Api-Key' => get_option('kw_pefinder_api_key'),
            'Content-Type' => 'application/json; charset=UTF8'
        ]
    ];

    if (!empty($request->get_json_params())) {
        $args['body'] = json_encode($request->get_json_params());
        $args['data_format'] = 'body';
    }

    $query_params = $request->get_query_params();
    unset($query_params['route']);
    $query_string = !empty($query_params) ? '?' . http_build_query($query_params) : '';

    $response = wp_remote_request(KWM_PETFINDER_API_ENDPOINT . '/' . $request->get_params()['route'] . $query_string, $args);
    $response_code = wp_remote_retrieve_response_code($response);
    $response_message = wp_remote_retrieve_response_message($response);
    $response_body = wp_remote_retrieve_body($response);

    if ($response_code >= 200 && $response_code < 300) {
        return new WP_REST_Response(
            json_decode($response_body, true),
            $response_code,
            ['Cache-Control' => 'must-revalidate, no-cache, no-store, private']
        );
    } else {
        return new WP_Error($response_code, $response_message, $response_body);
    }
}

register_activation_hook(__FILE__, 'kwm_petfinder_activate');

add_action('plugins_loaded', 'kwm_petfinder_field_visibility_set_defaults');
add_action('wp_head', 'kwm_petfinder_add_og_meta_tags', 0);
add_action('wp_enqueue_scripts', 'kwm_petfinder_load_assets');
add_action('admin_enqueue_scripts', 'kwm_petfinder_load_admin_assets');
add_action('plugins_loaded', 'kwm_petfinder_update_procedure');

add_action('update_option_kw_pefinder_delete_data_on_deinstallation', function() {
    register_uninstall_hook(__FILE__, 'kwm_petfinder_uninstall');
}, 10, 0);

add_action('rest_api_init', function () {
    register_rest_route('kwm-petfinder', '/api/(?P<route>[a-zA-Z0-9-\/]+)', [
      'methods' => ['GET', 'POST'],
      'callback' => 'kwm_petfinder_api_rest_route',
      'permission_callback' => '__return_true',
    ]);
});

if ($kwm_petfinder_pet_id && ($kwm_petfinder_view === 'details' || $kwm_petfinder_view === 'request')) {
    add_action('wpseo_frontend_presenters', function ($presenters) {
        return array_map(function ($presenter) {
            if (!$presenter instanceof Twitter_Image_Presenter && !$presenter instanceof OG_Image_Presenter) {
                return $presenter;
            }
        }, $presenters);
    });

    add_action('rank_math/head', function() {
        remove_all_actions('rank_math/opengraph/facebook');
        remove_all_actions('rank_math/opengraph/twitter');
    });
}

add_shortcode('kwm-petfinder', 'kwm_petfinder_render_app');
add_shortcode('kwm-petfinder-fundraiser', 'kwm_petfinder_fundraiser_render_app');
