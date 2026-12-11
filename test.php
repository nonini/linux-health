<?php

require_once __DIR__ . '/vendor/autoload.php';

print_r(\nonini\LinuxHealth\Network::getInterfaceCounters());
