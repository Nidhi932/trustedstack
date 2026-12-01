<?php declare(strict_types=1);

namespace Marketplace\Logger\Log\Handlers;

use Exception;
use Marketplace\Logger\Log\Formatters\FlockFormatter;
use Monolog\Formatter\FormatterInterface;
use Monolog\Handler\AbstractProcessingHandler;
use Monolog\Handler\Curl\Util;
use Monolog\Handler\MissingExtensionException;
use Monolog\Logger;

class FlockWebhookHandler extends AbstractProcessingHandler
{
    private string $webHookUrl;

    /**
     * @param string $webHookUrl
     * @param int $level
     * @param bool $bubble
     * @throws MissingExtensionException
     */
    public function __construct(
        string $webHookUrl,
        int    $level = Logger::ERROR,
        bool   $bubble = true
    )
    {
        if (!extension_loaded('curl')) {
            throw new MissingExtensionException('The curl extension is needed to use the FlockWebhookHandler');
        }
        parent::__construct($level, $bubble);
        $this->setWebHookUrl($webHookUrl);
    }

    /**
     * @param string $webHookUrl
     */
    private function setWebHookUrl(string $webHookUrl): void
    {
        if (filter_var($webHookUrl, FILTER_VALIDATE_URL) === false) {
            return;
        }
        if (strpos($webHookUrl, 'https://api.flock.com/hooks/sendMessage/') === false) {
            return;
        }
        $this->webHookUrl = $webHookUrl;
    }

    /**
     * @param array $record
     * @return void
     */
    protected function write(array $record): void
    {
        try {
            $this->send($record);
        } catch (Exception $ex) {
        }
    }

    /**
     * @param $record
     * @return void
     */
    public function send($record): void
    {
        $ch = curl_init();
        $options = [
            CURLOPT_URL => $this->webHookUrl,
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 1,
            CURLOPT_HTTPHEADER => ['content-type: application/json'],
            CURLOPT_POSTFIELDS => json_encode([
                "attachments" => [
                    [
                        "views" => [
                            "html" => [
                                "inline" => $this->getDefaultFormatter()->format($record),
                                "height" => 250
                            ]
                        ]
                    ]
                ]
            ]),
        ];
        curl_setopt_array($ch, $options);
        Util::execute($ch, 1);
    }

    /**
     * @return FormatterInterface
     */
    protected function getDefaultFormatter(): FormatterInterface
    {
        return $this->defaultFormatter();
    }

    /**
     * @return FormatterInterface
     */
    public function defaultFormatter(): FormatterInterface
    {
        return new FlockFormatter();
    }
}