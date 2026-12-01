<?php
/**
 * Argus Monitoring – Admin Settings Page Template
 *
 * Available variables (extracted by the calling method):
 *  @var array  $settings  Current saved settings.
 *  @var array  $pocUsers  Hardcoded POC users [name => flock_id].
 *  @var string $trusted   Newline-separated trusted usernames.
 */

defined('ABSPATH') || exit;
?>

<div class="wrap">
    <h1>Monitoring Settings</h1>
    <form method="post">
        <?php wp_nonce_field('argus_monitoring_nonce'); ?>

        <table class="form-table" role="presentation">
            <!-- Trusted Usernames -->
            <tr>
                <th scope="row"><label for="argus_trusted_usernames">Trusted Usernames</label></th>
                <td>
                    <textarea id="argus_trusted_usernames" name="argus_trusted_usernames"
                              rows="5" cols="40" class="large-text code"
                              placeholder="Enter one WordPress username per line"><?php echo esc_textarea($trusted); ?></textarea>
                    <p class="description">
                        One username per line. Logins from these users will <strong>not</strong> tag the POC.
                    </p>
                </td>
            </tr>

            <!-- POC Selector -->
            <tr>
                <th scope="row"><label for="argus_poc_user">POC (Point of Contact)</label></th>
                <td>
                    <select id="argus_poc_user" name="argus_poc_user">
                        <option value="">— Select POC —</option>
                        <?php foreach ($pocUsers as $name => $uid) : ?>
                            <option value="<?php echo esc_attr($uid); ?>"
                                <?php selected($settings['poc_user_id'], $uid); ?>>
                                <?php echo esc_html($name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p class="description">The selected person will be tagged on Flock for monitored events.</p>
                </td>
            </tr>

            <!-- Webhook URL -->
            <tr>
                <th scope="row"><label for="argus_webhook_url">Flock Webhook URL</label></th>
                <td>
                    <input type="url" id="argus_webhook_url" name="argus_webhook_url"
                           value="<?php echo esc_attr($settings['webhook_url']); ?>"
                           class="regular-text" placeholder="https://api.flock.com/hooks/sendMessage/..." />
                    <p class="description">Override the default webhook URL. Leave blank to use the one from config.</p>
                </td>
            </tr>

        </table>

        <?php submit_button('Save Settings', 'primary', 'argus_save_settings'); ?>
    </form>
</div>
