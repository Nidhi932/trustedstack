<?php

namespace WPLogSiteHealthInGSheets;

use Marketplace\Logger\Log\AbstractLogger;
use Marketplace\Logger\Log\Handlers\WpMailHandler;
use Monolog\Formatter\LineFormatter;
use Monolog\Handler\HandlerInterface;
use Monolog\Handler\RotatingFileHandler;

class ErrorLogger extends AbstractLogger
{
        /**
     * @return HandlerInterface[]
     */
    protected function handlers(): array
    {
        $handlers = [];

        try {
            $rotatingFileHandler = new RotatingFileHandler(
                $this->directory(),
                15
            );
    
            $rotatingFileHandler->setFormatter(
                new LineFormatter(null, $this->dateFormat, true, true, true)
            );
            $handlers[] = $rotatingFileHandler;
    
            //Notifies all messages above level warning by default
            $email = EnvReader::get('EMAIL_ADDRESS_FOR_ALERTS');
            if (is_email($email)) {
                $wpMailFileHandler = new WpMailHandler(
                    [$email],
                    vsprintf(
                        '%s | Log Site Health in GSheets Plugin',
                        [
                            strtoupper($this->channel())
                        ]
                    )
                );
                $handlers[] = $wpMailFileHandler;
            }
        } catch (\Exception $e) {
        }

        return $handlers;
    }

    protected function directory()
    {
        $path = '';
        $uploads = wp_upload_dir();
        if (isset($uploads['basedir'])) {
            $path = $uploads['basedir'] . DIRECTORY_SEPARATOR . "logs" . DIRECTORY_SEPARATOR . strtolower($this->channel()) . DIRECTORY_SEPARATOR . strtolower($this->channel()) . ".log";
        }
        return $path;
    }

    /**
     * @return string
     */
    protected function channel(): string
    {
        return "wp_log_site_health_in_gsheets_logs";
    }
}
