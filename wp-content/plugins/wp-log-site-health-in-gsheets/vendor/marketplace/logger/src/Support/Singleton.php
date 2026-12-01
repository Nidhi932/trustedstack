<?php

    namespace Marketplace\Logger\Support;

    class Singleton
    {
        /**
         * The actual singleton's instance almost always resides inside a static
         * field. In this case, the static field is an array, where each subclass of
         * the Singleton stores its own instance.
         */
        private static $instances = [];

        /**
         * Singleton's constructor should not be public. However, it can't be
         * private either if we want to allow subclassing.
         */
        protected function __construct()
        {
        }

        /**
         * The method you use to get the Singleton's instance.
         */
        public static function getInstance()
        {
            $subclass = static::class;
            if (!isset(self::$instances[$subclass])) {
                // when the method is called on the subclass, we want an instance of that
                // subclass to be created here.
                self::$instances[$subclass] = new static();
            }
            return self::$instances[$subclass];
        }

        public function __wakeup()
        {
            throw new \Exception("Cannot unserialize singleton");
        }

        /**
         * Cloning and unserialization are not permitted for singletons.
         */
        protected function __clone()
        {
        }
    }
