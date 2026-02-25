<?php

// ============================================================
// Hexa Framework — Entry Point
// ============================================================

define('HEXA_START', microtime(true));
define('HEXA_ROOT',  dirname(__DIR__));

// 1. Composer Autoloader
require_once HEXA_ROOT . '/vendor/autoload.php';

// 2. Helpers — loaded before everything else
require_once HEXA_ROOT . '/core/Helpers.php';

// 3. Load .env
if (file_exists(HEXA_ROOT . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(HEXA_ROOT);
    $dotenv->load();
}

use Hexa\Core\Application;
use Hexa\Core\Route;

// 4. Boot Application
$app = new Application(HEXA_ROOT);

// 5. Register Router Facade
Route::setRouter($app->router);

// 6. Load DI Bindings (Contracts → Concrete implementations)
require_once HEXA_ROOT . '/bootstrap/bindings.php';

// 7. Load Event Listeners
require_once HEXA_ROOT . '/bootstrap/events.php';

// 8. Load Routes
require_once HEXA_ROOT . '/routes/web.php';

// 9. Dispatch
echo $app->resolve();
