## Installation

Add repo url to projects composer.json
```
    "repositories": [
        {
            "type": "vcs",
            "url": "git@gitlab.com:PESites/composer-packages/marketplace-logger.git"
        }
    ]
```
Require Package
```
composer require marketplace/logger:v1.0.0
```

Example Logger
```php
<?php

    use Marketplace\Logger\Log\AbstractLogger;
    use Monolog\Formatter\LineFormatter;
    use Monolog\Handler\HandlerInterface;
    use Monolog\Handler\RotatingFileHandler;

    class ExampleLogger extends AbstractLogger
    {

        /**
         * @return string
         */
        protected function channel()
        {
            return 'bankrate';
        }

        /**
         * @return HandlerInterface[]
         */
        protected function handlers()
        {
            $handlers = [];
            
            $rotatingFileHandler = new RotatingFileHandler(
                PATH_WHERE_LOG_SHOULD_BE_GENERATED."sync-log",
                15
            );
            $rotatingFileHandler->setFormatter(
                new LineFormatter(null, $this->dateFormat, true, true, true)
            );
            
            $handlers[] = $rotatingFileHandler;
            
            return $handlers;
        }
    }
?>
```

To add a process override the processors method from Abstract :pgger
```php

    protected function processors()
    {
        $processors = []
        $processors[] = function($record){
            ...
        }
        return $processors;
    }
```
