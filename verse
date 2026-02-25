#!/usr/bin/env php
<?php

declare(strict_types=1);

// ============================================================
// Hexa Verse CLI
// ============================================================

require_once __DIR__ . '/vendor/autoload.php';

if (file_exists(__DIR__ . '/.env')) {
    (Dotenv\Dotenv::createImmutable(__DIR__))->load();
}

// -----------------------------------------------------------------------
// ANSI palette
// -----------------------------------------------------------------------
const CLR = [
    'reset'   => "\e[0m",
    'bold'    => "\e[1m",
    'dim'     => "\e[2m",
    'green'   => "\e[32m",
    'blue'    => "\e[34m",
    'yellow'  => "\e[33m",
    'red'     => "\e[31m",
    'cyan'    => "\e[36m",
    'magenta' => "\e[35m",
    'white'   => "\e[97m",
    'grey'    => "\e[90m",
    'bg_red'  => "\e[41m",
    'bg_grn'  => "\e[42m",
    'bg_blue' => "\e[44m",
    'bg_cyn'  => "\e[46m",
];

function c(string ...$keys): string
{
    return implode('', array_map(fn($k) => CLR[$k] ?? '', $keys));
}

// -----------------------------------------------------------------------
// Output helpers
// -----------------------------------------------------------------------

function line(string $text = ''): void
{
    echo $text . "\n";
}
function blank(): void
{
    echo "\n";
}

function label(string $tag, string $bg, string $text): void
{
    $pad = str_pad($tag, 7);
    echo c('bold', $bg, 'white') . " {$pad}" . c('reset') . " " . $text . "\n";
}

function ok(string $text): void
{
    label('DONE',    'bg_grn',  c('bold') . $text . c('reset'));
}
function fail(string $text): void
{
    label('ERROR',   'bg_red',  c('bold', 'red') . $text . c('reset'));
}
function info(string $text): void
{
    label('INFO',    'bg_blue', c('white') . $text . c('reset'));
}
function warn(string $text): void
{
    label('WARN',    'bg_cyn',  c('yellow') . $text . c('reset'));
}
function step(string $text): void
{
    echo c('grey') . "  ↳ " . c('reset') . $text . "\n";
}

function die_err(string $text): never
{
    fail($text);
    exit(1);
}

function separator(int $width = 52): void
{
    echo c('grey') . str_repeat('─', $width) . c('reset') . "\n";
}

function banner(): void
{
    blank();
    echo c('bold', 'cyan') . "  ⬡  VERSE" . c('reset');
    echo c('grey')         . " — Hexa Framework CLI";
    echo c('reset')        . "\n";
    separator();
}

// -----------------------------------------------------------------------
// Argument parsing
// -----------------------------------------------------------------------

$action  = $argv[1] ?? null;
$allArgs = array_slice($argv, 2);

$name = null;
foreach ($allArgs as $arg) {
    if (!str_starts_with($arg, '-')) {
        $name = $arg;
        break;
    }
}

$isResource = in_array('--resource', $allArgs, true) || in_array('-r', $allArgs, true);
$withSeed   = in_array('--seed', $allArgs, true);

$flags = '';
foreach ($allArgs as $arg) {
    if (preg_match('/^-[a-z]+$/', $arg)) $flags .= ltrim($arg, '-');
}

// -----------------------------------------------------------------------
// Commands
// -----------------------------------------------------------------------

switch ($action) {

    // ── start ──────────────────────────────────────────────────────────
    case 'start':
        banner();
        info("Starting development server on port 8000");
        echo c('grey') . "  " . c('reset')
            . c('cyan') . "http://localhost:8000" . c('reset')
            . c('grey') . "  ·  Ctrl+C to stop" . c('reset') . "\n";
        blank();
        passthru("php -S localhost:8000 -t public");
        break;

    // ── make:model ─────────────────────────────────────────────────────
    case 'make:model':
        if (!$name) die_err("Model name is required  →  verse make:model Product -mcr");
        banner();

        $table = toSnakePlural($name);
        makeFromStub('Model', "app/Models/{$name}.php", ['name' => $name, 'table' => $table]);
        ok("app/Models/{$name}.php");

        if (str_contains($flags, 'm')) makeMigration($table);
        if (str_contains($flags, 'c')) makeController($name, $isResource || str_contains($flags, 'r'));
        if (str_contains($flags, 's')) makeSeeder($name, $table);
        blank();
        break;

    // ── make:controller ────────────────────────────────────────────────
    case 'make:controller':
        if (!$name) die_err("Controller name is required  →  verse make:controller ProductController");
        banner();
        makeController($name, $isResource);
        blank();
        break;

    // ── make:migration ─────────────────────────────────────────────────
    case 'make:migration':
        if (!$name) die_err("Migration name is required  →  verse make:migration create_products_table");
        banner();
        $table = extractTableName($name);
        makeMigration($table, $name);
        blank();
        break;

    // ── make:view ──────────────────────────────────────────────────────
    case 'make:view':
        if (!$name) die_err("View name is required  →  verse make:view tasks.index");
        banner();

        $file = str_replace('.', '/', $name) . '.glass.php';
        $path = "resources/views/{$file}";

        if (!is_dir(dirname($path))) mkdir(dirname($path), 0777, true);

        if (file_exists($path)) {
            warn("View already exists: {$file}");
        } else {
            file_put_contents($path, "<div>\n    {{-- {$name} --}}\n</div>\n");
            ok("resources/views/{$file}");
        }
        blank();
        break;

    // ── make:middleware ────────────────────────────────────────────────
    case 'make:middleware':
        if (!$name) die_err("Middleware name is required  →  verse make:middleware AdminOnly");
        banner();

        $path = "app/Http/Middleware/{$name}.php";
        if (!is_dir(dirname($path))) mkdir(dirname($path), 0777, true);

        file_put_contents($path, <<<PHP
<?php

declare(strict_types=1);

namespace Hexa\App\Http\Middleware;

use Hexa\Core\Middleware;
use Hexa\Core\Request;

class {$name} implements Middleware
{
    public function handle(Request \$request): void
    {
        // TODO: implement middleware logic
    }
}
PHP);
        ok("{$path}");
        step("Register alias in " . c('cyan') . "app/Http/Kernel.php" . c('reset') . c('grey') . " → protected array \$named" . c('reset'));
        blank();
        break;

    // ── make:action ────────────────────────────────────────────────────
    case 'make:action':
        if (!$name) die_err("Action name required  →  verse make:action CreateInvoiceAction");
        banner();

        $n    = str_ends_with($name, 'Action') ? $name : $name . 'Action';
        $path = "app/Actions/{$n}.php";

        if (!is_dir('app/Actions')) mkdir('app/Actions', 0777, true);

        file_put_contents($path, <<<PHP
<?php

declare(strict_types=1);

namespace Hexa\App\Actions;

use Hexa\Core\Action;

/**
 * {$n} — single-responsibility action.
 * Called from a Controller, Handler, or Service.
 */
final class {$n} extends Action
{
    public function execute(mixed ...\$args): mixed
    {
        // TODO: implement action logic
    }
}
PHP);
        ok("{$path}");
        blank();
        break;

    // ── make:command ────────────────────────────────────────────────────
    case 'make:command':
        if (!$name) die_err("Command name required  →  verse make:command CreateUser");
        banner();

        $n       = str_ends_with($name, 'Command') ? $name : $name . 'Command';
        $handler = str_replace('Command', 'Handler', $n);
        $cmdPath = "app/UseCases/Commands/{$n}.php";
        $hndPath = "app/UseCases/Handlers/{$handler}.php";

        if (!is_dir('app/UseCases/Commands')) mkdir('app/UseCases/Commands', 0777, true);
        if (!is_dir('app/UseCases/Handlers')) mkdir('app/UseCases/Handlers', 0777, true);

        file_put_contents($cmdPath, <<<PHP
<?php

declare(strict_types=1);

namespace Hexa\App\UseCases\Commands;

use Hexa\Core\Command;

/** Handled by: {$handler} */
final class {$n} extends Command
{
    public function __construct(
        // public readonly string \$field,
    ) {}
}
PHP);
        ok("{$cmdPath}");

        file_put_contents($hndPath, <<<PHP
<?php

declare(strict_types=1);

namespace Hexa\App\UseCases\Handlers;

use Hexa\App\UseCases\Commands\\{$n};

final class {$handler}
{
    public function handle({$n} \$command): mixed
    {
        // TODO: implement handler logic
        return null;
    }
}
PHP);
        ok("{$hndPath}");
        step("Dispatch: " . c('cyan') . "CommandBus::dispatch(new {$n}(...))" . c('reset'));
        blank();
        break;

    // ── make:dto ────────────────────────────────────────────────────────
    case 'make:dto':
        if (!$name) die_err("DTO name required  →  verse make:dto CreateUserDTO");
        banner();

        $n    = str_ends_with($name, 'DTO') ? $name : $name . 'DTO';
        $path = "app/DTOs/{$n}.php";

        if (!is_dir('app/DTOs')) mkdir('app/DTOs', 0777, true);

        file_put_contents($path, <<<PHP
<?php

declare(strict_types=1);

namespace Hexa\App\DTOs;

use Hexa\Core\DTO;

final class {$n} extends DTO
{
    public function __construct(
        // public readonly string \$field,
    ) {}
}
PHP);
        ok("{$path}");
        blank();
        break;

    // ── make:enum ───────────────────────────────────────────────────────
    case 'make:enum':
        if (!$name) die_err("Enum name required  →  verse make:enum UserStatus");
        banner();

        $path = "app/Enums/{$name}.php";

        if (!is_dir('app/Enums')) mkdir('app/Enums', 0777, true);

        file_put_contents($path, <<<PHP
<?php

declare(strict_types=1);

namespace Hexa\App\Enums;

enum {$name}: string
{
    case Active   = 'active';
    case Inactive = 'inactive';

    public function label(): string
    {
        return match(\$this) {
            self::Active   => 'Active',
            self::Inactive => 'Inactive',
        };
    }
}
PHP);
        ok("{$path}");
        blank();
        break;

    // ── make:event ──────────────────────────────────────────────────────
    case 'make:event':
        if (!$name) die_err("Event name required  →  verse make:event UserCreated");
        banner();

        $evtPath = "app/Domain/Events/{$name}.php";
        $lstPath = "app/Domain/Listeners/{$name}Listener.php";

        if (!is_dir('app/Domain/Events'))     mkdir('app/Domain/Events', 0777, true);
        if (!is_dir('app/Domain/Listeners'))  mkdir('app/Domain/Listeners', 0777, true);

        file_put_contents($evtPath, <<<PHP
<?php

declare(strict_types=1);

namespace Hexa\App\Domain\Events;

use Hexa\Core\DomainEvent;

final class {$name} extends DomainEvent
{
    public function __construct(
        // public readonly mixed \$payload,
    ) {
        parent::__construct();
    }
}
PHP);
        ok("{$evtPath}");

        file_put_contents($lstPath, <<<PHP
<?php

declare(strict_types=1);

namespace Hexa\App\Domain\Listeners;

use Hexa\App\Domain\Events\\{$name};

/**
 * Register in bootstrap/events.php:
 *   EventDispatcher::listen({$name}::class, {$name}Listener::class);
 */
final class {$name}Listener
{
    public function handle({$name} \$event): void
    {
        // TODO: implement listener logic
    }
}
PHP);
        ok("{$lstPath}");
        step("Register: " . c('cyan') . "EventDispatcher::listen({$name}::class, {$name}Listener::class)" . c('reset'));
        step(c('grey') . "File: bootstrap/events.php" . c('reset'));
        blank();
        break;

    // ── make:resource ───────────────────────────────────────────────────
    case 'make:resource':
        if (!$name) die_err("Resource name required  →  verse make:resource UserResource");
        banner();

        $n    = str_ends_with($name, 'Resource') ? $name : $name . 'Resource';
        $path = "app/Http/Resources/{$n}.php";

        if (!is_dir('app/Http/Resources')) mkdir('app/Http/Resources', 0777, true);

        file_put_contents($path, <<<PHP
<?php

declare(strict_types=1);

namespace Hexa\App\Http\Resources;

/**
 * {$n} — transforms a domain object into a JSON-safe array.
 * Keeps the API contract stable even if internals change.
 */
final class {$n}
{
    private function __construct(private readonly mixed \$model) {}

    public static function make(mixed \$model): self  { return new self(\$model); }

    /** @param mixed[] \$items */
    public static function collection(array \$items): array
    {
        return array_map(fn(\$m) => (new self(\$m))->toArray(), \$items);
    }

    public function toArray(): array
    {
        return [
            // 'id' => \$this->model->id,
        ];
    }
}
PHP);
        ok("{$path}");
        blank();
        break;

    // ── migrate / migrate:fresh ────────────────────────────────────────
    case 'migrate':
    case 'migrate:fresh':
        banner();

        $db = \Hexa\Core\Database::getInstance()->getConnection();

        if ($action === 'migrate:fresh') {
            warn("Dropping all tables...");
            $db->exec("SET FOREIGN_KEY_CHECKS = 0");
            $tables = $db->query("SHOW TABLES")->fetchAll(\PDO::FETCH_COLUMN);
            foreach ($tables as $t) {
                $db->exec("DROP TABLE `{$t}`");
                step(c('red') . "dropped" . c('reset') . " {$t}");
            }
            $db->exec("SET FOREIGN_KEY_CHECKS = 1");
            blank();
        }

        $migDir = __DIR__ . '/database/migrations';
        if (!is_dir($migDir)) die_err("/database/migrations directory not found.");

        $files = array_filter(scandir($migDir), fn($f) => pathinfo($f, PATHINFO_EXTENSION) === 'php');

        if (empty($files)) {
            warn("No migration files found.");
            break;
        }

        $passed = 0;
        $failed = 0;

        foreach ($files as $file) {
            try {
                $m = require "{$migDir}/{$file}";
                $m->up();
                step(c('green') . "migrated" . c('reset') . " {$file}");
                $passed++;
            } catch (\Throwable $e) {
                step(c('red') . "failed  " . c('reset') . " {$file}");
                step(c('red') . "         └─ " . $e->getMessage() . c('reset'));
                $failed++;
            }
        }

        blank();
        separator();

        if ($failed === 0) {
            ok("{$passed} migration(s) completed successfully.");
        } else {
            warn("{$passed} passed · " . c('red') . "{$failed} failed" . c('reset'));
        }

        if ($withSeed) {
            blank();
            info("Running seeders...");
            runSeeder('DatabaseSeeder');
        }
        blank();
        break;

    // ── db:seed ────────────────────────────────────────────────────────
    case 'db:seed':
        banner();
        info("Running seeders...");

        $target = 'DatabaseSeeder';
        foreach ($allArgs as $arg) {
            if (str_starts_with($arg, '--class=')) $target = substr($arg, 8);
        }

        runSeeder($target);
        blank();
        separator();
        ok("Seeding complete.");
        blank();
        break;

    // ── tinker ─────────────────────────────────────────────────────────
    case 'tinker':
        banner();
        info("Starting Hexa Tinker REPL");
        line(c('grey') . "  Type 'exit' or press Ctrl+C to quit" . c('reset'));
        line(c('grey') . "  Use " . c('cyan') . "app()" . c('grey') . ", " . c('cyan') . "session()" . c('grey') . ", " . c('cyan') . "db()" . c('grey') . " helpers" . c('reset'));
        blank();

        // Bootstrap the application
        require_once __DIR__ . '/vendor/autoload.php';

        if (file_exists(__DIR__ . '/.env')) {
            (Dotenv\Dotenv::createImmutable(__DIR__))->load();
        }

        require_once __DIR__ . '/core/Helpers.php';

        // Initialize application
        $app = new \Hexa\Core\Application(__DIR__);
        \Hexa\Core\Route::setRouter($app->router);
        require_once __DIR__ . '/bootstrap/bindings.php';
        require_once __DIR__ . '/bootstrap/events.php';
        require_once __DIR__ . '/routes/web.php';

        // Store app in global for sandbox access
        $GLOBALS['__tinker_app'] = $app;

        // Define Tinker helpers only if not exists (using prefixed names to avoid conflicts)
        if (!function_exists('__tinker_db')) {
            function __tinker_db(): \PDO
            {
                return \Hexa\Core\Database::getInstance()->getConnection();
            }
        }

        if (!function_exists('__tinker_model')) {
            function __tinker_model(string $name): \Hexa\Core\Model
            {
                $class = "Hexa\\App\\Models\\{$name}";
                if (!class_exists($class)) {
                    throw new \RuntimeException("Model {$name} not found");
                }
                return new $class();
            }
        }

        if (!function_exists('__tinker_dump')) {
            function __tinker_dump(mixed ...$vars): void
            {
                foreach ($vars as $var) {
                    echo c('cyan') . "=> " . c('reset');
                    var_dump($var);
                }
            }
        }

        if (!function_exists('__tinker_dd')) {
            function __tinker_dd(mixed ...$vars): never
            {
                __tinker_dump(...$vars);
                exit;
            }
        }

        // Create sandbox with variables available to eval
        $sandbox = function (string $code) {
            // Make variables available in sandbox
            $app = $GLOBALS['__tinker_app'] ?? null;
            $container = $app?->container ?? null;
            $router = $app?->router ?? null;

            // Import helper functions into scope
            $db = '__tinker_db';
            $model = '__tinker_model';
            $dump = '__tinker_dump';
            $dd = '__tinker_dd';

            return eval($code);
        };

        // REPL Loop
        $history = [];
        $multiLine = '';
        $inMultiLine = false;

        while (true) {
            $prompt = $inMultiLine ? '... ' : '>>> ';
            echo c('yellow') . $prompt . c('reset');

            $input = fgets(STDIN);
            if ($input === false) {
                line(c('grey') . "\n  Goodbye! 👋" . c('reset'));
                blank();
                break;
            }

            $input = trim($input);

            // Exit commands
            if ($input === 'exit' || $input === 'quit' || $input === 'q') {
                line(c('grey') . "\n  Goodbye! 👋" . c('reset'));
                blank();
                break;
            }

            // Empty input
            if ($input === '' && !$inMultiLine) {
                continue;
            }

            // Multi-line support (ends with \ or open braces)
            if (
                substr($input, -1) === '\\' ||
                (substr_count($input, '{') > substr_count($input, '}')) ||
                (substr_count($input, '(') > substr_count($input, ')')) ||
                (substr_count($input, '[') > substr_count($input, ']'))
            ) {
                $multiLine .= rtrim($input, '\\') . "\n";
                $inMultiLine = true;
                continue;
            }

            // Complete multi-line
            if ($inMultiLine) {
                $input = $multiLine . $input;
                $multiLine = '';
                $inMultiLine = false;
            }

            // Save to history
            $history[] = $input;

            // Special commands
            if ($input === 'help') {
                showTinkerHelp();
                continue;
            }

            if ($input === 'history') {
                foreach ($history as $i => $cmd) {
                    line(c('grey') . str_pad((string)($i + 1), 4) . c('reset') . $cmd);
                }
                continue;
            }

            if ($input === 'clear') {
                echo "\033[2J\033[H"; // Clear screen
                banner();
                continue;
            }

            if (str_starts_with($input, '!')) {
                $num = (int) substr($input, 1);
                if (isset($history[$num - 1])) {
                    $input = $history[$num - 1];
                    line(c('grey') . "  [history] " . c('reset') . $input);
                } else {
                    fail("History item {$num} not found");
                    continue;
                }
            }

            // Execute PHP code
            try {
                ob_start();

                $code = trim($input);

                // Handle special cases
                if (preg_match('/^\s*(echo|print|var_dump|print_r|__tinker_dump|__tinker_dd)\s/', $code)) {
                    // Direct output commands - execute as-is
                    if (!str_ends_with($code, ';')) {
                        $code .= ';';
                    }
                    $sandbox($code);
                } elseif (preg_match('/^\s*(if|while|for|foreach|switch|function|class|namespace|use|return)\s/', $code)) {
                    // Control structures - execute as-is
                    if (!str_ends_with($code, ';') && !str_ends_with($code, '}') && !str_ends_with($code, '{')) {
                        $code .= ';';
                    }
                    $sandbox($code);
                } elseif (preg_match('/^\s*\$[\w_]+\s*=/', $code)) {
                    // Assignment - execute and show value
                    if (!str_ends_with($code, ';')) {
                        $code .= ';';
                    }
                    $sandbox($code);

                    // Extract variable name and show value
                    preg_match('/^\s*(\$[\w_]+)\s*=/', $code, $matches);
                    if (isset($matches[1])) {
                        $varName = ltrim($matches[1], '$');
                        $showCode = "echo c('green') . '=> ' . c('reset'); var_dump(\${$varName});";
                        $sandbox($showCode);
                    }
                } else {
                    // Expression - try to get return value
                    if (!str_ends_with($code, ';')) {
                        $code .= ';';
                    }

                    // Try as expression with return
                    $result = $sandbox('return ' . $code);
                    if ($result !== null) {
                        echo c('green') . "=> " . c('reset');
                        var_dump($result);
                    }
                }

                $output = ob_get_clean();
                if ($output !== '') {
                    echo $output;
                }
            } catch (\Throwable $e) {
                while (ob_get_level() > 0) ob_end_clean();
                fail(get_class($e) . ": " . $e->getMessage());
                step("in " . $e->getFile() . ":" . $e->getLine());
            }
        }

        // Cleanup
        unset($GLOBALS['__tinker_app']);
        break;

    // ── route:list ─────────────────────────────────────────────────────
    case 'route:list':
        banner();

        // Boot the router
        require_once __DIR__ . '/core/Helpers.php';
        $app = new \Hexa\Core\Application(__DIR__);
        \Hexa\Core\Route::setRouter($app->router);
        require_once __DIR__ . '/routes/web.php';

        $named  = $app->router->getNamedRoutes();
        $all    = $app->router->getAllRoutes();

        // Build flat list
        $rows = [];
        foreach ($all as $method => $routes) {
            foreach ($routes as $path => $route) {
                $rows[] = [
                    'method' => $method,
                    'path'   => $path,
                    'name'   => $route['name'] ?? '-',
                    'mw'     => implode(', ', $route['middlewares']) ?: '-',
                ];
            }
        }

        $methodColor = [
            'GET'    => c('green'),
            'POST'   => c('yellow'),
            'PUT'    => c('cyan'),
            'PATCH'  => c('magenta'),
            'DELETE' => c('red'),
        ];

        $colW = [8, 32, 28, 14];
        $hdr  = [
            c('grey') . str_pad('METHOD',  $colW[0]) . c('reset'),
            c('grey') . str_pad('PATH',    $colW[1]) . c('reset'),
            c('grey') . str_pad('NAME',    $colW[2]) . c('reset'),
            c('grey') . str_pad('MIDDLEWARE', $colW[3]) . c('reset')
        ];

        line(implode('  ', $hdr));
        separator(array_sum($colW) + count($colW) * 2);

        foreach ($rows as $row) {
            $mc = $methodColor[$row['method']] ?? c('white');
            echo $mc . c('bold') . str_pad($row['method'], $colW[0]) . c('reset') . '  ';
            echo c('white') . str_pad($row['path'],   $colW[1]) . c('reset') . '  ';
            echo c('grey')  . str_pad($row['name'],   $colW[2]) . c('reset') . '  ';
            echo c('grey')  . str_pad($row['mw'],     $colW[3]) . c('reset') . "\n";
        }

        blank();
        separator();
        step(count($rows) . " route(s) registered.");
        blank();
        break;

    // ── default / help ─────────────────────────────────────────────────
    default:
        blank();

        // Logo
        echo c('bold', 'cyan');
        echo "  ╔══════════════════════════════╗\n";
        echo "  ║   ⬡  VERSE  ·  Hexa CLI  ║\n";
        echo "  ╚══════════════════════════════╝\n";
        echo c('reset');
        blank();

        // Usage
        echo c('grey') . "  Usage  " . c('reset') . c('white') . "verse <command> [name] [flags]\n" . c('reset');
        blank();

        // Generators — Scaffold (MVC)
        echo c('bold', 'yellow') . "  Scaffold\n" . c('reset');
        separator();
        $scafCmds = [
            ['make:model <n>',      '-m migration  -c controller  -s seeder  -r resource'],
            ['make:controller <n>', '--resource for full 7-method CRUD scaffold'],
            ['make:migration <n>',  'Creates a timestamped migration file'],
            ['make:middleware <n>', 'Creates a middleware class stub'],
            ['make:view <n>',       'Dot-notation: tasks.index → resources/views/tasks/'],
        ];
        foreach ($scafCmds as [$cmd, $desc]) {
            echo "  " . c('green', 'bold') . str_pad($cmd, 34) . c('reset');
            echo c('grey') . $desc . c('reset') . "\n";
        }
        blank();

        // Generators — Clean Architecture
        echo c('bold', 'yellow') . "  Clean Architecture\n" . c('reset');
        separator();
        $archCmds = [
            ['make:command <n>',    'CQRS Command + Handler pair (app/UseCases/)'],
            ['make:action <n>',     'Single-responsibility Action class (app/Actions/)'],
            ['make:event <n>',      'Domain Event + Listener pair (app/Domain/)'],
            ['make:dto <n>',        'Data Transfer Object (app/DTOs/)'],
            ['make:enum <n>',       'Backed enum with label() helper (app/Enums/)'],
            ['make:resource <n>',   'API Resource transformer (app/Http/Resources/)'],
        ];
        foreach ($archCmds as [$cmd, $desc]) {
            echo "  " . c('cyan', 'bold') . str_pad($cmd, 34) . c('reset');
            echo c('grey') . $desc . c('reset') . "\n";
        }
        blank();

        // Database
        echo c('bold', 'yellow') . "  Database\n" . c('reset');
        separator();
        $dbcmds = [
            ['migrate',             'Run all pending migration files'],
            ['migrate:fresh',       'Drop all tables → re-run migrations  [--seed]'],
            ['db:seed',             'Run DatabaseSeeder  [--class=NameSeeder]'],
        ];
        foreach ($dbcmds as [$cmd, $desc]) {
            echo "  " . c('yellow', 'bold') . str_pad($cmd, 34) . c('reset');
            echo c('grey') . $desc . c('reset') . "\n";
        }
        blank();

        // Other
        echo c('bold', 'yellow') . "  Other\n" . c('reset');
        separator();
        echo "  " . c('magenta', 'bold') . str_pad('start', 34)      . c('reset') . c('grey') . "Start built-in dev server on localhost:8000\n" . c('reset');
        echo "  " . c('magenta', 'bold') . str_pad('route:list', 34) . c('reset') . c('grey') . "Print all registered routes with names & middleware\n" . c('reset');
        blank();

        // Examples
        echo c('bold', 'yellow') . "  Examples\n" . c('reset');
        separator();
        $examples = [
            'verse make:model Post -mcsr'            => 'Model + migration + controller + seeder',
            'verse make:command CreateOrder'         => 'CQRS Command + Handler pair',
            'verse make:event OrderPlaced'           => 'Domain Event + Listener pair',
            'verse make:dto CreateOrderDTO'          => 'Typed Data Transfer Object',
            'verse make:enum OrderStatus'            => 'Backed enum with helpers',
            'verse make:resource OrderResource'      => 'API JSON transformer',
            'verse migrate:fresh --seed'             => 'Wipe DB, migrate, and seed',
            'verse route:list'                       => 'Show all registered routes',
        ];
        foreach ($examples as $cmd => $desc) {
            echo "  " . c('grey') . "$ " . c('reset') . c('white') . str_pad($cmd, 44) . c('reset');
            echo c('grey') . $desc . c('reset') . "\n";
        }
        blank();
        break;
}

// ============================================================
// HELPER FUNCTIONS
// ============================================================

function runSeeder(string $className): void
{
    $file = __DIR__ . "/database/seeders/{$className}.php";

    if (!file_exists($file)) {
        fail("{$className}.php not found in database/seeders/");
        return;
    }

    require_once $file;

    $fqn = "\\Hexa\\Database\\Seeders\\{$className}";

    if (!class_exists($fqn)) {
        fail("Class {$fqn} not found after require.");
        return;
    }

    $result = (new $fqn())->run();

    if (is_array($result)) {
        foreach ($result as $class) {
            $shortName = basename(str_replace('\\', '/', $class));
            runSeeder($shortName);
        }
    } else {
        step(c('green') . "seeded  " . c('reset') . $className);
    }
}

function makeMigration(string $table, ?string $customName = null): void
{
    $slug = $customName ?: "create_{$table}_table";
    $file = date('Y_m_d_His') . "_{$slug}.php";
    makeFromStub('Migration', "database/migrations/{$file}", ['table' => $table]);
    ok("database/migrations/{$file}");
}

function makeController(string $name, bool $resource): void
{
    $n    = str_ends_with($name, 'Controller') ? $name : $name . 'Controller';
    $stub = $resource ? 'ControllerResource' : 'Controller';
    $view = strtolower(preg_replace('/Controller$/', '', $n));
    makeFromStub($stub, "app/Controllers/{$n}.php", ['name' => $n, 'view' => $view]);
    ok("app/Controllers/{$n}.php" . ($resource ? c('grey') . "  (resource)" . c('reset') : ''));
}

function makeSeeder(string $name, string $table): void
{
    $n = $name . 'Seeder';

    if (!is_dir('database/seeders')) mkdir('database/seeders', 0777, true);

    makeFromStub('Seeder', "database/seeders/{$n}.php", ['name' => $name, 'table' => $table]);
    ok("database/seeders/{$n}.php");
    step("Register " . c('cyan') . "{$n}::class" . c('reset') . c('grey') . " in DatabaseSeeder → run()" . c('reset'));
}

function makeFromStub(string $stub, string $dest, array $vars): void
{
    $path = __DIR__ . "/core/Stubs/{$stub}.stub";

    if (!file_exists($path)) die_err("Stub [{$stub}] not found at {$path}");

    $content = file_get_contents($path);
    foreach ($vars as $k => $v) {
        $content = str_replace("{{{$k}}}", $v, $content);
    }

    if (!is_dir(dirname($dest))) mkdir(dirname($dest), 0777, true);
    file_put_contents($dest, $content);
}

function toSnakePlural(string $name): string
{
    return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $name)) . 's';
}

function extractTableName(string $migrationName): string
{
    return (string) preg_replace('/^create_|_table$/', '', $migrationName);
}

function showTinkerHelp(): void
{
    line();
    echo c('bold', 'cyan') . "  Hexa Tinker Commands:\n" . c('reset');
    separator(50);

    $commands = [
        ['exit, quit, q', 'Exit Tinker'],
        ['help', 'Show this help'],
        ['history', 'Show command history'],
        ['!n', 'Execute history item n'],
        ['clear', 'Clear screen'],
        ['app()', 'Get Application instance'],
        ['session()', 'Get Session instance'],
        ['db()', 'Get PDO connection'],
        ['model("User")', 'Instantiate a Model'],
        ['dump($var)', 'Pretty dump variable'],
        ['dd($var)', 'Dump and die'],
    ];

    foreach ($commands as [$cmd, $desc]) {
        echo "  " . c('yellow') . str_pad($cmd, 20) . c('reset');
        echo c('grey') . $desc . c('reset') . "\n";
    }

    line();
    echo c('bold', 'green') . "  Quick Examples:\n" . c('reset');
    separator(50);

    $examples = [
        '$users = model("User")->all()',
        'model("User")->where("active", "=", 1)->get()',
        'db()->query("SELECT * FROM users")->fetchAll()',
        'session()->get("user")',
        'app()->container->make(SomeService::class)',
        'config("database.host")',
    ];

    foreach ($examples as $ex) {
        echo "  " . c('cyan') . ">>> " . $ex . c('reset') . "\n";
    }

    line();
}
