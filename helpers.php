<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function kwm_petfinder_get_sections_ordered($column = 'left') {
    global $kwm_petfinder_globals;

    $leftSections = get_option($kwm_petfinder_globals['fieldVisibility']['optionSectionOrder']);
    $rightSections = get_option($kwm_petfinder_globals['fieldVisibility']['optionSectionOrderRight']);
    $sectionsToGet = $column === 'left' ? $leftSections : $rightSections;

    // Use default columns only if left is to be retrieved and right column was not filled
    $sectionsToRender = $column === 'left' && empty($rightSections) ? $kwm_petfinder_globals['fieldVisibility']['sections'] : [];
    $sectionsOrdered = $sectionsToGet ? explode(',', $sectionsToGet) : [];

    if (!empty($sectionsOrdered)) {
      $sectionsToRender = array_merge(array_flip($sectionsOrdered), $sectionsToRender);
    }

    return $sectionsToRender;
}

function kwm_petfinder_get_order_config($settings, $setting) {
    if (in_array($settings['kategorie'], ['vermittelt', 'fremdvermittlung', 'verstorben', 'patengesuch', 'patengedeckt']) ){
        return get_option('kw_pefinder_list_sorting_' . $setting . '_' . $settings['kategorie']);
    } else if (in_array($settings['kategorie'], ['vermittelbar', 'fundtier']) ){
        return get_option('kw_pefinder_list_sorting_' . $setting);
    } else if (in_array($settings['kategorie'], ['notfall', 'handicap', 'senior', 'junior'])) {
        return get_option('kw_pefinder_list_sorting_' . $setting . '_andere');
    }

    return null;
}

function kwm_petfinder_get_field_visiblity_config() {
    global $kwm_petfinder_globals;

    $config = [
        'fields' => [
            'list' => [],
            'detail' => []
        ],
        'sections' => [
          'left' => [],
          'right' => []
        ]
    ];

    foreach ($kwm_petfinder_globals['fieldVisibility']['fields'] as $field => $value) {
        $optionNameList = $kwm_petfinder_globals['fieldVisibility']['fieldOptionPrefixList'] . $field;
        $optionNameDetail = $kwm_petfinder_globals['fieldVisibility']['fieldOptionPrefixDetail'] . $field;

        if (get_option($optionNameList) === '1') {
            array_push($config['fields']['list'], $field);
        }

        if (get_option($optionNameDetail) === '1') {
            array_push($config['fields']['detail'], $field);
        }
    }
    
    foreach (kwm_petfinder_get_sections_ordered('left') as $section => $value) {
        $optionName = $kwm_petfinder_globals['fieldVisibility']['sectionOptionPrefixDetail'] . $section;

        if (get_option($optionName) === '1') {
            array_push($config['sections']['left'], ['name' => $section, 'attributes' => $value]);
        }
    }

    foreach (kwm_petfinder_get_sections_ordered('right') as $section => $value) {
        $optionName = $kwm_petfinder_globals['fieldVisibility']['sectionOptionPrefixDetail'] . $section;

        if (get_option($optionName) === '1') {
            array_push($config['sections']['right'], ['name' => $section, 'attributes' => $value]);
        }
    }

    return $config;
}

function kwm_petfinder_get_texts()
{
    global $kwm_petfinder_globals;

    $textsToRender = [];

    foreach ($kwm_petfinder_globals['texts'] as $id => $value) {
        $textOption = get_option($kwm_petfinder_globals['optionPrefix'] . 'text_' . $id);

        if ($textOption) {
            $textsToRender[$id] = $textOption;
        } else {
            $textsToRender[$id] = is_array($value) ? $value['default'] : $value;
        }
    }

    return $textsToRender;
}

function kwm_petfinder_parse_multi_select($valueString) {
    $values = array_filter(explode(',', $valueString), function($value) {
        return !empty($value);
    });

    if (count($values) === 0) {
        return json_encode([]);
    }

    return json_encode(array_map(function($value) {
        return is_numeric($value) ? intval($value) : $value;
    }, $values));
}

function kwm_petfinder_get_species() {
    global $kwm_petfinder_globals;

    $apiKey = get_option('kw_pefinder_api_key');
    $customerId = get_option('kw_pefinder_customer_id');
    $endpoint = get_site_url() . '/wp-json/kwm-petfinder/api';

    if (empty($apiKey) || empty($customerId)) {
      return null;
    }

    $response = wp_remote_get($endpoint . '/species');

    if (!is_array($response) || is_wp_error($response)) {
      return null;
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);

    if (!empty($body['code'])) {
      return null;
    }

    return $body;
}
