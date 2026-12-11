<?php

namespace nonini\LinuxHealth;

use InvalidArgumentException;
use nonini\Json\JsonSerialization;
use stdClass;

class ProcessMemoryInfo implements JsonSerialization
{
    protected int $size;
    protected int $rss;
    protected int $shared;

    public function __construct(
        int $size,
        int $rss,
        int $shared
    ) {
        $this->size = $size;
        $this->rss = $rss;
        $this->shared = $shared;
    }

    public static function fromSerialization($any): ProcessMemoryInfo
    {
        if (
            ! is_object($any)
            || ! is_int($any->size ?? null)
            || ! is_int($any->rss ?? null)
            || ! is_int($any->shared ?? null)
        ) {
            throw new InvalidArgumentException("Cannot unserialize ProcessMemoryInfo from " . get_debug_type($any));
        }

        return new ProcessMemoryInfo($any->size, $any->rss, $any->shared);
    }

    public function jsonSerialize(): stdClass
    {
        return (object) [
            'size'   => $this->size,
            'rss'    => $this->rss,
            'shared' => $this->shared,
        ];
    }
}
