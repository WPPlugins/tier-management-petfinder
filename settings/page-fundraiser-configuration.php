<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function kwm_petfinder_fundraiser_column_value($value, $default)
{
    $value = trim((string) $value);
    return ($value === '' || (int) $value < 1) ? (string) $default : $value;
}

function kwm_petfinder_fundraiser_column_choices($selected, $allow_empty = false)
{
    if ($allow_empty) {
        echo '<option value="" ' . selected($selected, '', false) . '></option>';
    }
    for ($i = 1; $i <= 6; $i++) {
        echo '<option value="' . esc_attr($i) . '" ' . selected($selected, (string) $i, false) . '>' . esc_html($i) . '</option>';
    }
}

function kwm_petfinder_settings_page_fundraiser_configuration()
{
    ?>
    <div class="wrap">
        <h1>KWM - Petfinder</h1>
        <p>Hier können Einstellungen zur Anzeige von Spendenaktionen vorgenommen werden.</p>
        <form method="post" action="options.php">
            <?php settings_fields('kwm-petfinder-fundraiser-settings'); ?>
            <?php do_settings_sections('kwm-petfinder-fundraiser-settings'); ?>
            <fieldset>
                <legend>Spenden-Konfiguration</legend>
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row">Anzahl Spalten in Darstellung</th>
                        <td>
                            <div class="fundraiser-column-pair">
                                <div>
                                    <select style="width: 100%;" id="kw_pefinder_fundraiser_number_columns" name="kw_pefinder_fundraiser_number_columns">
                                        <?php kwm_petfinder_fundraiser_column_choices(get_option('kw_pefinder_fundraiser_number_columns')); ?>
                                    </select>
                                </div>
                                <div>
                                    <label for="kw_pefinder_fundraiser_number_columns_mobile">Anzahl Spalten in Darstellung mobil</label>
                                    <select style="width: 100%;" id="kw_pefinder_fundraiser_number_columns_mobile" name="kw_pefinder_fundraiser_number_columns_mobile">
                                        <?php kwm_petfinder_fundraiser_column_choices(kwm_petfinder_fundraiser_column_value(get_option('kw_pefinder_fundraiser_number_columns_mobile'), '2')); ?>
                                    </select>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Anzahl Spalten im PopUp</th>
                        <td>
                            <div class="fundraiser-column-pair">
                                <div>
                                    <select style="width: 100%;" id="kw_pefinder_fundraiser_number_columns_popup" name="kw_pefinder_fundraiser_number_columns_popup">
                                        <?php kwm_petfinder_fundraiser_column_choices(get_option('kw_pefinder_fundraiser_number_columns_popup')); ?>
                                    </select>
                                </div>
                                <div>
                                    <label for="kw_pefinder_fundraiser_number_columns_popup_mobile">Anzahl Spalten im PopUp mobil</label>
                                    <select style="width: 100%;" id="kw_pefinder_fundraiser_number_columns_popup_mobile" name="kw_pefinder_fundraiser_number_columns_popup_mobile">
                                        <?php kwm_petfinder_fundraiser_column_choices(kwm_petfinder_fundraiser_column_value(get_option('kw_pefinder_fundraiser_number_columns_popup_mobile'), '1')); ?>
                                    </select>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Text auf dem "ich habe bestellt"-Button</th>
                        <td>
                            <input style="width: 100%;" type="text" id="kw_pefinder_fundraiser_button_text" name="kw_pefinder_fundraiser_button_text" value="<?php echo esc_attr(get_option('kw_pefinder_fundraiser_button_text')); ?>" />
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Farbe des Rahmens um die Artikeltabelle</th>
                        <td>
                            <input style="width: 100%;" type="text" id="kw_pefinder_fundraiser_draw_lines_color" name="kw_pefinder_fundraiser_draw_lines_color" value="<?php echo esc_attr(get_option('kw_pefinder_fundraiser_draw_lines_color')); ?>" />
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Anzahl Tiere je Seite<br/>(wenn Wert = 0, dann kein paging)</th>
                        <td>
                            <input style="width: 100%;" type="text" id="kw_pefinder_fundraiser_paging" name="kw_pefinder_fundraiser_paging" value="<?php echo esc_attr(get_option('kw_pefinder_fundraiser_paging')); ?>" />
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Eckradius des 'bestellt'-Buttons (für PopUp) in Pixel</th>
                        <td>
                            <input style="width: 100%;" type="text" id="kw_pefinder_fundraiser_button_border_radius" name="kw_pefinder_fundraiser_button_border_radius" value="<?php echo esc_attr(get_option('kw_pefinder_fundraiser_button_border_radius')); ?>" />
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Eckradius des Tierbilds in Pixel</th>
                        <td>
                            <input style="width: 100%;" type="text" id="kw_pefinder_fundraiser_image_border_radius" name="kw_pefinder_fundraiser_image_border_radius" value="<?php echo esc_attr(get_option('kw_pefinder_fundraiser_image_border_radius')); ?>" />
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Artikelbilder (zentriert in Spalte) Größe in Prozent</th>
                        <td>
                            <input style="width: 100%;" type="text" id="kw_pefinder_fundraiser_article_image_size" name="kw_pefinder_fundraiser_article_image_size" value="<?php echo esc_attr(get_option('kw_pefinder_fundraiser_article_image_size')); ?>" />
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Anzeige des Artikelnamens</th>
                        <td>
                            <select style="width: 100%;" id="kw_pefinder_fundraiser_article_show_name" name="kw_pefinder_fundraiser_article_show_name">
                                <option value="hover" <?php selected(get_option('kw_pefinder_fundraiser_article_show_name'), 'hover'); ?>>hover</option>
                                <option value="unterhalb" <?php selected(get_option('kw_pefinder_fundraiser_article_show_name'), 'unterhalb'); ?>>unterhalb</option>
                                <option value="ausblenden" <?php selected(get_option('kw_pefinder_fundraiser_article_show_name'), 'ausblenden'); ?>>ausblenden</option>
                            </select>
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Breite des Tierbilds in Relation zur Tabelle daneben in Prozent</th>
                        <td>
                            <input style="width: 100%;" type="text" id="kw_pefinder_fundraiser_animal_pic_width" name="kw_pefinder_fundraiser_animal_pic_width" value="<?php echo esc_attr(get_option('kw_pefinder_fundraiser_animal_pic_width')); ?>" />
                        </td>
                    </tr>
                </table>
            </fieldset>
            <?php submit_button(); ?>
        </form>
    </div>
<?php
}
