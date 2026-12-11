<?php

namespace nonini\LinuxHealth;

class Cpu
{
    /**
     * @return array<string, array<string, int>>
     */
    public static function getCounters(string $procFile = '/proc/stat'): array
    {
        // $info = [];
        $cpus = [];

        $cpuKeys = [     // From 'man proc':
            'user',      // Time spent in user mode.
            'nice',      // Time spent in user mode with low priority (nice).
            'system',    // Time spent in system mode.
            'idle',      // Time spent in the idle task.
            // This value should be USER_HZ times the second entry in the
            // /proc/uptime pseudo-file.
            'iowait',    // Time waiting for I/O to complete. (Linux >= 2.5.41)
            'irq',       // Time servicing interrupts. (Linux >= 2.6.0-test4)
            'softirq',   // Time servicing softirqs. (Linux >= 2.6.0-test4)
            'steal',     // Stolen time, which is the time spent in other operating
            // systems when running in a virtualized environment
            // (Linux >= 2.6.11)
            'guest',     // Time spent running a virtual CPU for guest operating systems
            // under the control of the Linux kernel. (Linux >= 2.6.24)
            'guest_nice' // Time spent running a niced guest (virtual CPU for guest
            // operating systems under the control of the Linux kernel).
            // (Linux >= 2.6.33)
        ];

        // TODO:
        // ctxt 891299797    -> The number of context switches that the system underwent
        // btime 1540828526  -> boot   time,  in  seconds  since  the  Epoch
        // processes 2079015 -> Number of forks since boot
        // procs_running 6   -> Number of processes in  runnable  state
        // procs_blocked 0   -> Number  of processes blocked waiting for I/O to complete
        $lines = file($procFile, FILE_IGNORE_NEW_LINES);
        if (! is_array($lines)) {
            return [];
        }

        foreach ($lines as $line) {
            $parts = preg_split('/\s+/', $line);
            if (! is_array($parts)) {
                continue; // phpstan, will not happen
            }
            $key = array_shift($parts);
            if ($key !== null && substr($key, 0, 3) === 'cpu') {
                // TODO: handle count mismatch
                $parts = array_map(fn ($val) => (int) $val, $parts); // fails for values > 2^63, no unsigned int
                $combined = array_combine(
                    array_slice($cpuKeys, 0, count($parts), true),
                    $parts
                );
                if (false === $combined) {
                    continue; // phpstan, will not happen
                }

                $cpus[$key] = $combined;
                for ($i = count($cpus[$key]) - 1; $i < count($cpuKeys); $i++) {
                    $cpus[$key][$cpuKeys[$i]] = 0;
                }
            // } else {
            //     $info[$key] = $parts;
            }
        }
        // print_r($info); -> intr, ctxt, btime, processes, procs_running, procs__blocked, softirq

        return $cpus;
    }
}
