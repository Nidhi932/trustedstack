<?php declare(strict_types=1);

    namespace Marketplace\Logger\Log;

    use BadMethodCallException;
    use DateTimeZone;
    use Marketplace\Logger\Support\Singleton;
    use Monolog\Handler\HandlerInterface;
    use Monolog\Logger;
    use Psr\Log\InvalidArgumentException;
    use Psr\Log\LoggerInterface;

    abstract class AbstractLogger extends Singleton implements LoggerInterface
    {
        /**
         * @var Logger
         */
        protected Logger $logger;
        /**
         * @var string
         */
        protected string $channel;
        /**
         * The standard date format to use when writing logs.
         *
         * @var string
         */
        protected string $dateFormat = 'Y-m-d H:i:s';

        /**
         * AbstractLogger constructor.
         */
        protected function __construct()
        {
            $this->channel = $this->channel() ?? 'default-channel';
            $this->logger = new Logger(
                $this->channel,
                $this->preparedHandlers(
                    $this->handlers()
                ),
                $this->preparedProcessors(
                    $this->processors()
                ),
                $this->timezone()
            );
        }

        /**
         * @return string
         */
        abstract protected function channel(): string;

        /**
         * @param array $handlers
         * @return HandlerInterface[]
         */
        private function preparedHandlers(array $handlers)
        {
            return array_filter(
                $handlers,
                function ($handler) {
                    return $handler instanceof HandlerInterface;
                }
            );
        }

        /**
         * @return HandlerInterface[]
         */
        abstract protected function handlers(): array;

        /**
         * @param array $processors
         * @return callable[]
         */
        private function preparedProcessors(array $processors): array
        {
            return array_filter(
                $processors,
                function ($processor) {
                    return is_callable($processor);
                }
            );
        }

        /**
         * @return callable[]
         */
        protected function processors(): array
        {
            return [];
        }

        /**
         * @return DateTimeZone|null
         */
        protected function timezone()
        {
            return null;
        }

        /**
         * System is unusable.
         *
         * @param string $message
         * @param mixed[] $context
         *
         * @return void
         */
        public function emergency($message, array $context = array()): void
        {
            $this->log(__FUNCTION__, $message, $context);
        }

        /**
         * Logs with an arbitrary level.
         *
         * @param mixed $level
         * @param string $message
         * @param mixed[] $context
         *
         * @return void
         *
         * @throws InvalidArgumentException
         */
        public function log($level, $message, array $context = array()): void
        {
            if (!method_exists($this->logger, $level)) {
                throw new BadMethodCallException();
            }
            $this->logger->{$level}($message = $this->formatMessage($message), $context);
        }

        /**
         * Format the message based on type
         * @param $message
         * @return mixed
         */
        protected function formatMessage($message)
        {
            if (is_array($message)) {
                return var_export($message, true);
            }
            return $message;
        }

        /**
         * Action must be taken immediately.
         *
         * Example: Entire website down, database unavailable, etc. This should
         * trigger the SMS alerts and wake you up.
         *
         * @param string $message
         * @param mixed[] $context
         *
         * @return void
         */
        public function alert($message, array $context = array()): void
        {
            $this->log(__FUNCTION__, $message, $context);
        }

        /**
         * Critical conditions.
         *
         * Example: Application component unavailable, unexpected exception.
         *
         * @param string $message
         * @param mixed[] $context
         *
         * @return void
         */
        public function critical($message, array $context = array()): void
        {
            $this->log(__FUNCTION__, $message, $context);
        }

        /**
         * Runtime errors that do not require immediate action but should typically
         * be logged and monitored.
         *
         * @param string $message
         * @param mixed[] $context
         *
         * @return void
         */
        public function error($message, array $context = array()): void
        {
            $this->log(__FUNCTION__, $message, $context);
        }

        /**
         * Exceptional occurrences that are not errors.
         *
         * Example: Use of deprecated APIs, poor use of an API, undesirable things
         * that are not necessarily wrong.
         *
         * @param string $message
         * @param mixed[] $context
         *
         * @return void
         */
        public function warning($message, array $context = array()): void
        {
            $this->log(__FUNCTION__, $message, $context);
        }

        /**
         * Normal but significant events.
         *
         * @param string $message
         * @param mixed[] $context
         *
         * @return void
         */
        public function notice($message, array $context = array()): void
        {
            $this->log(__FUNCTION__, $message, $context);
        }

        /**
         * Interesting events.
         *
         * Example: User logs in, SQL logs.
         *
         * @param string $message
         * @param mixed[] $context
         *
         * @return void
         */
        public function info($message, array $context = array()): void
        {
            $this->log(__FUNCTION__, $message, $context);
        }

        /**
         * Detailed debug information.
         *
         * @param string $message
         * @param mixed[] $context
         *
         * @return void
         */
        public function debug($message, array $context = array()): void
        {
            $this->log(__FUNCTION__, $message, $context);
        }

        /**
         * @return string
         */
        protected function getDateFormat(): string
        {
            return $this->dateFormat;
        }

        /**
         * @param string $dateFormat
         */
        protected function setDateFormat($dateFormat)
        {
            $this->dateFormat = $dateFormat;
        }
    }
