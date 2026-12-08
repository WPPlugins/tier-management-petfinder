<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function kwm_petfinder_settings_page_fundraiser()
{
    $service_url = defined('KWM_PETFINDER_SERVICE_URL') ? KWM_PETFINDER_SERVICE_URL : '';
    wp_add_inline_script(
        'kwm-petfinder-js-admin',
        'window.kwmPetfinderApiEndpoint = ' . wp_json_encode(get_site_url() . '/wp-json/kwm-petfinder/api') . ';'
        . 'window.kwmPetfinderServiceUrl = ' . wp_json_encode($service_url) . ';',
        'before'
    );
?>
    <div class="wrap">
        <h1>KWM - Petfinder</h1>
        <h2 class="mt-4">Spendenaktionen</h2>
        <p>
            Hier können Sie alle Spendenaktionen einsehen, die im Pet-Manager hinterlegt wurden.<br />
            Zusätzlich kann ein Shortcode für die einzelnen Spendenaktionen erstellt werden.<br />
            Das Plugin kann über diesen Shortcode auf beliebigen Seiten oder Posts eingebunden werden.<br />
            Wählen Sie hierzu die gewünschte Spendenaktion. Die Darstellung können Sie neben dem Shortcode anpassen.
        </p>
        <form onChange="kwmPetfinderFundraiserGenerateShortcode()">
            <fieldset>
                <legend>Liste der Aktionen</legend>
                <p id="fundraiser_hint">Das Laden der Aktionen kann einen Moment dauern.</p>
                <div id="fundraiserShowAll">
                </div>
            </fieldset>
            <fieldset style="border-color: green">
                <legend style="font-weight: bold; color: green">Shortcode (über Button kopieren und auf Seite einfügen)</legend>
                <?php
                $fundraiser_columns = get_option('kw_pefinder_fundraiser_number_columns');
                $fundraiser_columns_mobile = kwm_petfinder_fundraiser_column_value(get_option('kw_pefinder_fundraiser_number_columns_mobile'), '2');
                $fundraiser_columns_popup = get_option('kw_pefinder_fundraiser_number_columns_popup');
                $fundraiser_columns_popup_mobile = kwm_petfinder_fundraiser_column_value(get_option('kw_pefinder_fundraiser_number_columns_popup_mobile'), '1');
                $fundraiser_show_name = get_option('kw_pefinder_fundraiser_article_show_name');
                ?>
                <div class="fundraiser-shortcode-columns">
                    <div class="fundraiser-shortcode-result">
                        <textarea style="width: 100%;" id="fundraiserShortcodeGeneratorResult" rows="8"></textarea>
                        <button type="button" class="button button-primary" onClick="jQuery('#fundraiserShortcodeGeneratorResult')[0].select(); document.execCommand('copy');">Shortcode in Zwischenablage Kopieren</button>
                    </div>
                    <div class="fundraiser-shortcode-options">
                        <table class="form-table">
                            <tr valign="top">
                                <th scope="row">Anzahl Spalten in Darstellung</th>
                                <td>
                                    <div class="fundraiser-column-pair">
                                        <div>
                                            <select style="width: 100%;" id="fundraiserShortcodeNumberColumns">
                                                <?php kwm_petfinder_fundraiser_column_choices($fundraiser_columns, true); ?>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="fundraiserShortcodeNumberColumnsMobile">Anzahl Spalten in Darstellung mobil</label>
                                            <select style="width: 100%;" id="fundraiserShortcodeNumberColumnsMobile">
                                                <?php kwm_petfinder_fundraiser_column_choices($fundraiser_columns_mobile, true); ?>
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
                                            <select style="width: 100%;" id="fundraiserShortcodeNumberColumnsPopup">
                                                <?php kwm_petfinder_fundraiser_column_choices($fundraiser_columns_popup, true); ?>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="fundraiserShortcodeNumberColumnsPopupMobile">Anzahl Spalten im PopUp mobil</label>
                                            <select style="width: 100%;" id="fundraiserShortcodeNumberColumnsPopupMobile">
                                                <?php kwm_petfinder_fundraiser_column_choices($fundraiser_columns_popup_mobile, true); ?>
                                            </select>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr valign="top">
                                <th scope="row">Text auf dem "ich habe bestellt"-Button</th>
                                <td>
                                    <input style="width: 100%;" type="text" id="fundraiserShortcodeButtonText" value="<?php echo esc_attr(get_option('kw_pefinder_fundraiser_button_text')); ?>" />
                                </td>
                            </tr>
                            <tr valign="top">
                                <th scope="row">Farbe des Rahmens um die Artikeltabelle</th>
                                <td>
                                    <input style="width: 100%;" type="text" id="fundraiserShortcodeDrawLinesColor" value="<?php echo esc_attr(get_option('kw_pefinder_fundraiser_draw_lines_color')); ?>" />
                                </td>
                            </tr>
                            <tr valign="top">
                                <th scope="row">Anzahl Tiere je Seite<br/>(wenn Wert = 0, dann kein paging)</th>
                                <td>
                                    <input style="width: 100%;" type="text" id="fundraiserShortcodePaging" value="<?php echo esc_attr(get_option('kw_pefinder_fundraiser_paging')); ?>" />
                                </td>
                            </tr>
                            <tr valign="top">
                                <th scope="row">Eckradius des 'bestellt'-Buttons (für PopUp) in Pixel</th>
                                <td>
                                    <input style="width: 100%;" type="text" id="fundraiserShortcodeButtonBorderRadius" value="<?php echo esc_attr(get_option('kw_pefinder_fundraiser_button_border_radius')); ?>" />
                                </td>
                            </tr>
                            <tr valign="top">
                                <th scope="row">Eckradius des Tierbilds in Pixel</th>
                                <td>
                                    <input style="width: 100%;" type="text" id="fundraiserShortcodeImageBorderRadius" value="<?php echo esc_attr(get_option('kw_pefinder_fundraiser_image_border_radius')); ?>" />
                                </td>
                            </tr>
                            <tr valign="top">
                                <th scope="row">Artikelbilder (zentriert in Spalte) Größe in Prozent</th>
                                <td>
                                    <input style="width: 100%;" type="text" id="fundraiserShortcodeImageSize" value="<?php echo esc_attr(get_option('kw_pefinder_fundraiser_article_image_size')); ?>" />
                                </td>
                            </tr>
                            <tr valign="top">
                                <th scope="row">Anzeige des Artikelnamens</th>
                                <td>
                                    <select style="width: 100%;" id="fundraiserShortcodeArticleShowName">
                                        <option value="" <?php selected($fundraiser_show_name, ''); ?>></option>
                                        <option value="hover" <?php selected($fundraiser_show_name, 'hover'); ?>>hover</option>
                                        <option value="unterhalb" <?php selected($fundraiser_show_name, 'unterhalb'); ?>>unterhalb</option>
                                        <option value="ausblenden" <?php selected($fundraiser_show_name, 'ausblenden'); ?>>ausblenden</option>
                                    </select>
                                </td>
                            </tr>
                            <tr valign="top">
                                <th scope="row">Breite des Tierbilds in Relation zur Tabelle daneben in Prozent</th>
                                <td>
                                    <input style="width: 100%;" type="text" id="fundraiserShortcodeAnimalPicWidth" value="<?php echo esc_attr(get_option('kw_pefinder_fundraiser_animal_pic_width')); ?>" />
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </fieldset>
        </form>
    </div>
<?php
}
