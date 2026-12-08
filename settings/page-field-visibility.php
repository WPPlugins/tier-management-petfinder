<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function kwm_petfinder_render_field_lines()
{
    global $kwm_petfinder_globals;

    foreach ($kwm_petfinder_globals['fieldVisibility']['fields'] as $field => $value) {
        $optionNameList = $kwm_petfinder_globals['fieldVisibility']['fieldOptionPrefixList'] . $field;
        $optionNameDetail = $kwm_petfinder_globals['fieldVisibility']['fieldOptionPrefixDetail'] . $field;
?>
        <tr>
            <td>
                <?php echo esc_html($field === 'Groesse' ? 'Größe' : $field); ?>
            </td>
            <td>
                <input type="checkbox" name="<?php echo esc_attr($optionNameList); ?>" value="1" <?php if (esc_attr(get_option($optionNameList)) === '1') echo 'checked' ?> />
            </td>
            <td>
                <input type="checkbox" name="<?php echo esc_attr($optionNameDetail); ?>" value="1" <?php if (esc_attr(get_option($optionNameDetail)) === '1') echo 'checked' ?> />
            </td>
        </tr>
<?php
    }
}

function kwm_petfinder_render_section_lines($column = 'left')
{
    global $kwm_petfinder_globals;

    foreach (kwm_petfinder_get_sections_ordered($column) as $section => $value) {
        $optionName = $kwm_petfinder_globals['fieldVisibility']['sectionOptionPrefixDetail'] . $section;
?>
        <tr class="ui-state-default">
            <td>
                <span class="dashicons dashicons-move" aria-hidden="true"></span>
                <span class="section-name">
                    <?php echo esc_html($section); ?>
                </span>
            </td>
            <td>
                <input type="checkbox" name="<?php echo esc_attr($optionName); ?>" value="1" <?php if (esc_attr(get_option($optionName)) === '1') echo 'checked' ?> />
            </td>
        </tr>
<?php
    }
}

function kwm_petfinder_settings_page_field_visibility()
{
    global $kwm_petfinder_globals;
    ?>
    <div class="wrap">
        <h1>KWM - Petfinder</h1>

        <form method="post" action="options.php">
            <?php settings_fields('kwm-petfinder-settings-group-field-visibility'); ?>
            <?php do_settings_sections('kwm-petfinder-settings-group-visibility'); ?>

            <fieldset name="fields">
                <legend>Sichtbare Felder</legend>
                <table class="form-table">
                    <thead>
                        <tr>
                            <td>
                                Feldname
                            </td>
                            <td>
                                Listenansicht
                            </td>
                            <td>
                                Detailansicht
                            </td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php kwm_petfinder_render_field_lines(); ?>
                    </tbody>
                </table>
            </fieldset>

            <fieldset name="sections">
                <legend>Sichtbare Blöcke</legend>
                Angehakte Blöcke werden in der Detailansicht angezeigt (sofern für die entsprechende Liste zugelassen). Per drag&drop definieren
                Sie das Layout der Blöcke.
                <br><br>
                Das Layout ist einspaltig auf Smartphones, sonst zweispaltig. Die Nummerierung der Blöcke hängt vom gewählten Layout im Shortcode ab:
                <br><br>
                * feste Zeilen: links nach rechts, oben nach unten (5. Stelle befindet sich in der 3. Reihe links usw.)<br>
                * lose Zeilen: erst linke Spalte voll, dann die Rechte (Blöcke teilen sich automatisch an so dass beide Spalten möglichst gleich lang sind)

                <div class="section-visiblity-settings-column-container">
                    <div>
                        <h2>Linke Spalte</h1>

                        <table class="form-table" id="section-visiblity-settings">
                            <thead>
                                <tr>
                                    <td>
                                        Blockname
                                    </td>
                                    <td>
                                        Sichtbar?
                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php kwm_petfinder_render_section_lines(); ?>
                            </tbody>
                        </table>
                    </div>
                    <div>
                        <h2>Rechte Spalte</h1>

                        <table class="form-table" id="section-visiblity-settings-right">
                            <thead>
                                <tr>
                                    <td>
                                        Blockname
                                    </td>
                                    <td>
                                        Sichtbar?
                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php kwm_petfinder_render_section_lines('right'); ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <input
                    type="hidden"
                    name="<?php echo esc_attr($kwm_petfinder_globals['fieldVisibility']['optionSectionOrder']); ?>"
                    value="<?php echo esc_attr(get_option($kwm_petfinder_globals['fieldVisibility']['optionSectionOrder'])); ?>"
                />

                <input
                    type="hidden"
                    name="<?php echo esc_attr($kwm_petfinder_globals['fieldVisibility']['optionSectionOrderRight']); ?>"
                    value="<?php echo esc_attr(get_option($kwm_petfinder_globals['fieldVisibility']['optionSectionOrderRight'])); ?>"
                />
            </fieldset>

            <input type="hidden" name="<?php echo esc_attr($kwm_petfinder_globals['fieldVisibility']['optionConfigureHappened']); ?>" value="1">

            <?php submit_button(); ?>
        </form>
    </div>
<?php
}
?>
