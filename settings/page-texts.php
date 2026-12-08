<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function kwm_petfinder_settings_page_texts()
{
    global $kwm_petfinder_globals;
?>
    <div class="wrap">
        <h1>KWM - Petfinder</h1>

        <form method="post" action="options.php">
            <?php settings_fields('kwm-petfinder-settings-group-texts'); ?>
            <?php do_settings_sections('kwm-petfinder-settings-group-texts'); ?>

            <fieldset name="general">
                <legend>Texte</legend>

                <p>
                  Texte mit * können ausgeblendet werden indem als Wert "disabled" angeben wird.
                </p>

                <table class="form-table settings-texts">
                    <tr>
                        <th>
                             Standard
                        </th>
                        <th>
                            Benutzerdefiniert
                        </th>
                    </tr>
<?php
                    foreach($kwm_petfinder_globals['texts'] as $id => $value) {
                        $optionName = $kwm_petfinder_globals['optionPrefix'] . 'text_' . $id;

                        if (is_array($value)) {
                            $default = $value['default'];
                            $hint = !empty($value['hint']) ? $value['hint'] : null;
                            $deactivatable = !empty($value['deactivatable']);
                        } else {
                            $default = $value;
                            $hint = null;
                            $deactivatable = false;
                        }
?>
                        <tr>
                            <td>
                                <?php echo esc_html($default . ($deactivatable ? '*' : '')); ?>
                            </td>
                            <td>
                                <input type="text" name="<?php echo esc_attr($optionName); ?>" value="<?php echo esc_attr(get_option($optionName)); ?>" />
                                <?php if ($hint) { echo esc_html($hint); } ?>
                            </td>
                        </tr>
<?php
                    }
?>
                </table>
            </fieldset>

            <?php submit_button(); ?>
        </form>
    </div>
<?php
}
