<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function kwm_petfinder_settings_page_forms()
{
    global $kwm_petfinder_globals;
    $species = kwm_petfinder_get_species();
    ?>

    <div class="wrap">
        <h1>KWM - Petfinder</h1>

        <form method="post" action="options.php">
            <?php settings_fields('kwm-petfinder-settings-group-forms'); ?>
            <?php do_settings_sections('kwm-petfinder-settings-group-forms'); ?>

            <fieldset name="general">
                <legend>Adoption</legend>
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row">URL zum Formular Adoptantenanfrage</th>
                        <td>
                            <input style="width: 100%;" type="text" name="kw_pefinder_external_contact_url" value="<?php echo esc_attr(get_option('kw_pefinder_external_contact_url')); ?>" />
                        </td>
                    </tr>
                    <?php
                    if (!empty($species)) {
                        foreach ($species as $speci) {
                            $settingName = $kwm_petfinder_globals['optionPrefix'] . 'external_contact_url_' . $speci['id'];
                            $settingNameStoredSpecies = $kwm_petfinder_globals['optionPrefix'] . 'external_contact_url_saved_species';
                            ?>
                            <tr valign="top">
                                <th scope="row">URL zum Formular Adoptantenanfrage für <?php echo esc_html($speci['Art']); ?></th>
                                <td>
                                    <input style="width: 100%;" type="text" name="<?php echo esc_attr($settingName); ?>" value="<?php echo esc_attr(get_option($settingName)); ?>" />
                                </td>
                            </tr>
                            <?php
                        } ?>

                        <tr valign="top">
                            <td>
                                <input style="width: 100%;" type="hidden" name="<?php echo esc_attr($settingNameStoredSpecies); ?>" value="<?php echo esc_attr(implode(',', array_map('strval', array_column($species, 'id')))); ?>" />
                            </td>
                        </tr>
                    <?php
                    } else {
                    ?>
                    <tr>
                        <td>
                            <?php echo 'Für Konfiguration pro Tierart, bitte Kunden-ID und API-Key einstellen'; ?>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>
                </table>
            </fieldset>
            <fieldset name="general">
                <legend>Patenschaft</legend>
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row">URL zum Formular Patenschaftsanfrage</th>
                        <td><input style="width: 100%;" type="text" name="kw_pefinder_external_sponsor_contact_url" value="<?php echo esc_attr(get_option('kw_pefinder_external_sponsor_contact_url')); ?>" /></td>
                    </tr>
                </table>
            </fieldset>
            <?php submit_button(); ?>
        </form>
    </div>
<?php
}
