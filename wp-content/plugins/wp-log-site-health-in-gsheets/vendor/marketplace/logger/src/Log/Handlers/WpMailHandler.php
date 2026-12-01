<?php declare(strict_types=1);

    namespace Marketplace\Logger\Log\Handlers;

    use Monolog\Formatter\LineFormatter;
    use Monolog\Handler\MailHandler;
    use Monolog\Logger;

    /**
     * Class WpMailHandler
     * @package Marketplace\src\Log\Handlers
     */
    class WpMailHandler extends MailHandler
    {
        /**
         * The Content-type for the message
         * @var string|null
         */
        private $contentType;
        /**
         * The encoding for the message
         * @var string
         */
        private string $encoding = 'utf-8';
        /**
         * Array or comma-separated list of email addresses to send message.
         * @var string[]
         */
        private ?array $to;
        /**
         * Email subject.
         * @var string
         */
        private string $subject;
        /**
         * Additional headers.
         * @var string[]
         */
        private array $headers;

        /**
         * WpMailHandler constructor.
         * @param array $to
         * @param string $subject
         * @param array $headers
         * @param int $level
         * @param bool $bubble
         */
        public function __construct(
            ?array $to,
            string $subject,
            array $headers = [],
            $level = Logger::INFO,
            bool $bubble = true
        ) {
            parent::__construct($level, $bubble);
            $this->to = (array)$to;
            $this->subject = $subject;
            $this->headers = $headers;
        }

        /**
         * Send a mail with the given content
         * @param string $content formatted email body to be sent
         * @param array $records the array of log records that formed this content
         */
        protected function send(string $content, array $records): void
        {
            $contentType = $this->getContentType() ?: ($this->isHtmlBody($content) ? 'text/html' : 'text/plain');
            $this->headers[] = 'Content-type: ' . $contentType . '; charset=' . $this->getEncoding();

            $subject = $this->subject;
            if ($records) {
                $subjectFormatter = new LineFormatter($this->subject);
                $highestRecord = $this->getHighestRecord($records);
                $subject = $subjectFormatter->format($highestRecord);
                $subject = "[{$highestRecord['level_name']}] $subject";
            }
            if (function_exists('wp_mail')) {
                wp_mail(
                    $this->to,
                    $subject,
                    $content,
                    $this->headers
                );
            }
        }

        /**
         * @return string|null
         */
        public function getContentType(): ?string
        {
            return $this->contentType;
        }

        /**
         * @param string $contentType The content type of the email - Defaults to text/plain. Use text/html for HTML messages.
         * @return WpMailHandler
         */
        public function setContentType(string $contentType): self
        {
            if (strpos($contentType, "\n") !== false || strpos($contentType, "\r") !== false) {
                throw new \InvalidArgumentException('The content type can not contain newline characters to prevent email header injection');
            }

            $this->contentType = $contentType;

            return $this;
        }

        /**
         * @return string
         */
        public function getEncoding(): string
        {
            return $this->encoding;
        }

        /**
         * @param string $encoding
         * @return WpMailHandler
         */
        public function setEncoding(string $encoding): self
        {
            if (strpos($encoding, "\n") !== false || strpos($encoding, "\r") !== false) {
                throw new \InvalidArgumentException('The encoding can not contain newline characters to prevent email header injection');
            }

            $this->encoding = $encoding;

            return $this;
        }
    }
