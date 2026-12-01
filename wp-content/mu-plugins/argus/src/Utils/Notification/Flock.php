<?php

namespace TeamPE\Argus\Utils\Notification;

use TeamPE\Argus\Utils\Notification\Contracts\Notifiable;

class Flock implements Notifiable
{
    protected $webhookUrl;
    protected $users;

    /**
     * @param string|null $webhookUrl Override the default webhook URL from config.
     */
    public function __construct($webhookUrl = null)
    {
        $config = require __DIR__ . '/../../Config/Flock.php';
        $this->webhookUrl = $webhookUrl ?: $config['webhook_url'];
        $this->users = $config['users'];
    }

    /**
     * Send a notification to Flock with optional user tagging.
     */
    public function send(Notification $notification): void
    {
        $mentions = $notification->getMentions();
        $message = $notification->getMessage();

        // Build FlockML body with user tags appended
        $flockml = '<flockml>' . $message;
        foreach ($mentions as $userId) {
            $flockml .= ' ' . $this->buildUserTag($userId);
        }
        $flockml .= '</flockml>';

        // Plain-text notification fallback
        $plainText = strip_tags($message);
        foreach ($mentions as $userId) {
            $name = $this->resolveUserName($userId);
            $plainText .= ' @' . $name;
        }

        $payload = [
            'flockml'      => $flockml,
            'notification'  => $plainText,
            'text'          => '',
        ];

        if (!empty($mentions)) {
            $payload['mentions'] = $mentions;
        }

        $attachments = $notification->getAttachments();
        if (!empty($attachments)) {
            $payload['attachments'] = $attachments;
        }

        $json = wp_json_encode($payload);

        if ($json === false) {
            error_log('[Argus] Flock notification failed: JSON encode error — ' . json_last_error_msg());
            return;
        }

        $response = wp_remote_post($this->webhookUrl, [
            'headers' => ['Content-Type' => 'application/json'],
            'body'    => $json,
            'timeout' => 15,
        ]);

        if (is_wp_error($response)) {
            error_log('[Argus] Flock notification failed: ' . $response->get_error_message());
            return;
        }

        $code = wp_remote_retrieve_response_code($response);
        if ($code == 400) {
            $body = wp_remote_retrieve_body($response);
            $decoded = json_decode($body, true);

            // If the message is too large, retry with a compact stats-only message
            if (isset($decoded['error']) && $decoded['error'] === 'MessageTooLarge') {
                error_log('[Argus] Flock message too large, retrying with stats-only summary.');
                $this->sendCompactFallback($notification);
                return;
            }

            error_log('[Argus] Flock notification failed: HTTP ' . $code . ' — ' . $body);
        }
    }

    /**
     * Re-send a compact stats-only message when the original payload exceeds Flock's size limit.
     */
    private function sendCompactFallback(Notification $notification): void
    {
        $mentions = $notification->getMentions();
        $siteUrl  = site_url('/wp-admin/admin.php?page=argus-monitoring');

        $flockml = '<flockml>' . $notification->getMessage()
                 . '<br><br>The full report was too large to include here.'
                 . '<br>Please check the Argus dashboard for details: <a href="' . esc_url($siteUrl) . '">' . esc_html($siteUrl) . '</a>';
        foreach ($mentions as $userId) {
            $flockml .= ' ' . $this->buildUserTag($userId);
        }
        $flockml .= '</flockml>';

        $plainText = strip_tags($notification->getMessage());
        foreach ($mentions as $userId) {
            $name = $this->resolveUserName($userId);
            $plainText .= ' @' . $name;
        }

        $payload = [
            'flockml'      => $flockml,
            'notification'  => $plainText,
            'text'          => '',
        ];

        if (!empty($mentions)) {
            $payload['mentions'] = $mentions;
        }

        $json = wp_json_encode($payload);
        if ($json === false) {
            return;
        }

        $response = wp_remote_post($this->webhookUrl, [
            'headers' => ['Content-Type' => 'application/json'],
            'body'    => $json,
            'timeout' => 15,
        ]);

        if (is_wp_error($response)) {
            error_log('[Argus] Flock compact fallback failed: ' . $response->get_error_message());
        } else {
            $code = wp_remote_retrieve_response_code($response);
            if ($code == 400) {
                error_log('[Argus] Flock compact fallback failed: HTTP ' . $code . ' — ' . wp_remote_retrieve_body($response));
            }
        }
    }

    /**
     * Build a FlockML <user> tag for tagging a user.
     *
     * Example output:
     * <user data-chatname="Hitesh Ingale" data-jid="vipi01li0jl3119l@go.to"
     *       data-value="@Hitesh Ingale" userId="u:vipi01li0jl3119l">@Hitesh Ingale</user>
     */
    public function buildUserTag(string $userId): string
    {
        $name = $this->resolveUserName($userId);
        $jid = str_replace('u:', '', $userId) . '@go.to';

        return sprintf(
            '<user data-chatname="%s" data-jid="%s" data-value="@%s" userId="%s">@%s</user>',
            esc_attr($name),
            esc_attr($jid),
            esc_attr($name),
            esc_attr($userId),
            esc_html($name)
        );
    }

    /**
     * Resolve a Flock user ID to a display name from the config.
     */
    public function resolveUserName(string $userId): string
    {
        $flipped = array_flip($this->users);
        return isset($flipped[$userId]) ? $flipped[$userId] : $userId;
    }
}