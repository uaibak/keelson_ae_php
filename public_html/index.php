<?php

declare(strict_types=1);

$settings = require __DIR__ . '/../config/config.php';
date_default_timezone_set($settings['timezone']);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('CONFIG_PATH', BASE_PATH . '/config');
define('PUBLIC_PATH', __DIR__);
define('VIEW_PATH', APP_PATH . '/views');

require APP_PATH . '/helpers/helpers.php';

spl_autoload_register(function (string $class): void {
    $paths = [
        APP_PATH . '/core/' . $class . '.php',
        APP_PATH . '/controllers/' . $class . '.php',
        APP_PATH . '/models/' . $class . '.php',
        APP_PATH . '/middleware/' . $class . '.php',
    ];

    foreach ($paths as $file) {
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

Session::start($settings['session_name']);

$app = new App($settings);
$app->run();