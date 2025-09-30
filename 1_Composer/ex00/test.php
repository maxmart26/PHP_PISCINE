<?php

require __DIR__ . '/vendor/autoload.php';

use Monolog\Logger;
use Monolog\Handler\StreamHandler;

// Crée un logger
$log = new Logger('test');
$log->pushHandler(new StreamHandler('php://stdout', Logger::DEBUG));

// Test
$log->info('✅ Composer fonctionne correctement !');
