<?php

namespace Yisus\GoogleFacade\Facades;

use Exception;

abstract class Facade
{
    protected static $resolvedInstance;

    /**
     * Set the instance that the facade represents.
     *
     * @param mixed $instance
     */
    public static function setResolvedInstance($instance): void
    {
        static::$resolvedInstance = $instance;
    }

    /**
     * Handle dynamic, static calls to the object.
     *
     * @param string $method
     * @param array $args
     * @return mixed
     * @throws Exception
     */
    public static function __callStatic(string $method, array $args)
    {
        $instance = static::$resolvedInstance;

        if (!$instance) {
            throw new Exception("Facade instance not resolved. Please initialize the client first.");
        }

        return $instance->$method(...$args);
    }
}
