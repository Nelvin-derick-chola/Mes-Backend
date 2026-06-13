<?php

use Monolog\Handler\NullHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\SyslogUdpHandler;
use Monolog\Processor\PsrLogMessageProcessor;

// config/logging.php - Add these channels
return [
    'channels' => [
        // Service categories log
        'service_categories' => [
            'driver' => 'daily',
            'path' => storage_path('logs/service-categories.log'),
            'level' => 'info',
            'days' => 30,
        ],
        
        // Services log
        'services' => [
            'driver' => 'daily',
            'path' => storage_path('logs/services.log'),
            'level' => 'info',
            'days' => 30,
        ],
        
        // Tracking log
        'tracking' => [
            'driver' => 'daily',
            'path' => storage_path('logs/tracking.log'),
            'level' => 'info',
            'days' => 90,
        ],
        
        // API access log
        'api' => [
            'driver' => 'daily',
            'path' => storage_path('logs/api.log'),
            'level' => 'info',
            'days' => 60,
        ],

            'testimonials' => [
            'driver' => 'daily',
            'path' => storage_path('logs/testimonials.log'),
            'level' => env('LOG_LEVEL', 'info'),
            'days' => 30,
            'permission' => 0664,
        ],

        ],
];
