<?php

declare(strict_types=1);

/**
 * @author Roman Meier / mailbox@r-meier.com
 */
class StopWatch
{

    private const KEY_TIME = 'time';
    private const KEY_MEMORY = 'memory';
    private const KEY_STEP = 'count';

    private static array $values = [];

    private static array $log = [];

    /**
     * @throws Exception
     */
    public static function start(string $key): void
    {
        if (isset(self::$values[$key]) === true) {
            throw new Exception(sprintf('Second start with the same key [%s]', $key));
        }

        $step = count(self::$values);

        self::$values[$key] = [
            self::KEY_STEP => $step,
            self::KEY_TIME => microtime(true),
            self::KEY_MEMORY => memory_get_usage(),
        ];
    }

    /**
     * @throws Exception
     */
    public static function stop(string $key): void
    {
        if (isset(self::$values[$key]) === false) {
            throw new Exception(sprintf('No start was found with key [%s]', $key));
        }

        $step = self::$values[$key][self::KEY_STEP];

        $start = substr((string) self::$values[$key][self::KEY_TIME], 7);
        $end = substr((string) microtime(true), 7);
        $time = round((float) ($end - $start), 4);

        $memory = memory_get_usage() - self::$values[$key][self::KEY_MEMORY];

        self::$log[] = [
            'step' => $step,
            'key' => $key,
            'time' => $time,
            'memory' => $memory,
        ];
    }

    public static function get(): array
    {
        return self::$log;
    }
}
