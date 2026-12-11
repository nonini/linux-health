<?php

namespace nonini\LinuxHealth;

use stdClass;

class Network
{
    /**
     * @param string $procFile
     * @return array<string, stdClass>
     */
    public static function getInterfaceCounters(string $procFile = '/proc/net/dev'): array
    {
        // Header looks like this:
        // Inter-|   Receive                                                |  Transmit
        //  face |bytes    packets errs drop fifo frame compressed multicast|bytes    packets
        //        (...from above line) errs drop fifo colls carrier compressed

        $lines = \file($procFile, FILE_IGNORE_NEW_LINES);
        if (! is_array($lines)) {
            return [];
        }
        \array_shift($lines);
        $headers = preg_split('/\|/', array_shift($lines) ?? '');
        if (! is_array($headers)) {
            return [];
        }
        $rxHeaders = preg_split('/\s+/', $headers[1]);
        $txHeaders = preg_split('/\s+/', $headers[2]);
        if (! is_array($rxHeaders) || ! is_array($txHeaders)) {
            return [];
        }

        $headers = [];
        foreach ($rxHeaders as $rx) {
            $headers[] = 'rx' . ucfirst($rx);
        }
        foreach ($txHeaders as $tx) {
            $headers[] = 'tx' . ucfirst($tx);
        }
        $interfaces = [];
        foreach ($lines as $line) {
            $parts = preg_split('/\s+|\|/', trim($line));
            if (! is_array($parts)) {
                continue;
            }
            $ifName = rtrim(array_shift($parts) ?? '', ':');
            $interfaces[$ifName] = (object) array_combine($headers, $parts);
        }

        return $interfaces;
    }
}
