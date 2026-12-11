<?php

namespace nonini\LinuxHealth;

use stdClass;

class Memory
{
    /** @var int|false|null */
    protected static $pageSize = null;

    public static function getUsageForPid(int $pid): ?stdClass
    {
        return static::getUsageFromFile("/proc/$pid/statm");
    }

    public static function getPageSize(): ?int
    {
        if (self::$pageSize === false) {
            return null;
        }
        if (null === ($size = self::detectPageSize())) {
            self::$pageSize = false;
            return null;
        }
        self::$pageSize = $size;

        return self::$pageSize;
    }

    public static function getUsageFromFile(string $filename): ?stdClass
    {
        $content = @file_get_contents($filename);
        if ($content === false) {
            return null;
        }

        $pageSize = static::getPageSize();
        if ($pageSize === null) {
            return null;
        }
        $parts = explode(' ', $content);

        return (object) [
            'size'   => $pageSize * (int) $parts[0],
            'rss'    => $pageSize * (int) $parts[1],
            'shared' => $pageSize * (int) $parts[3],
        ];
    }

    protected static function setPageSize(int $pageSize): void
    {
        self::$pageSize = $pageSize;
    }

    protected static function detectPageSize(): ?int
    {
        $output = shell_exec('getconf PAGESIZE 2>&1');
        if (is_string($output) && strlen($output)) {
            return (int) trim($output);
        }

        return null;
    }
}
