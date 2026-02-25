<?php

// ============================================================
// Hexa Global Helper Functions
// ============================================================

if (!function_exists('app')) {
    function app(): \Hexa\Core\Application
    {
        return \Hexa\Core\Application::$app;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $baseUrl  = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        return "{$protocol}://{$host}{$baseUrl}/" . ltrim($path, '/');
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url): never
    {
        header("Location: {$url}");
        exit;
    }
}

if (!function_exists('back')) {
    function back(): never
    {
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/'));
        exit;
    }
}

if (!function_exists('session')) {
    function session(): \Hexa\Core\Session
    {
        static $session;
        return $session ??= new \Hexa\Core\Session();
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        $s = session();
        if (!$s->get('csrf_token')) {
            $s->set('csrf_token', bin2hex(random_bytes(32)));
        }
        return $s->get('csrf_token');
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return "<input type='hidden' name='csrf_token' value='" . csrf_token() . "'>";
    }
}

if (!function_exists('method_field')) {
    function method_field(string $method): string
    {
        return "<input type='hidden' name='_method' value='" . strtoupper($method) . "'>";
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed
    {
        return session()->getFlash('old')[$key] ?? $default;
    }
}

if (!function_exists('flash')) {
    function flash(string $key, mixed $default = null): mixed
    {
        return session()->getFlash($key, $default);
    }
}

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        return $_ENV[$key] ?? getenv($key) ?: $default;
    }
}

if (!function_exists('abort')) {
    function abort(int $code): never
    {
        echo app()->router->abort($code);
        exit;
    }
}

if (!function_exists('view')) {
    /**
     * Render a Glass view and return its HTML string.
     * Usage: return view('tasks.index', compact('tasks'));
     */
    function view(string $name, array $data = []): string
    {
        $basePath  = defined('HEXA_ROOT') ? HEXA_ROOT : dirname(__DIR__);
        $glassPath = $basePath . '/resources/views/' . str_replace('.', '/', $name) . '.glass.php';
        $phpPath   = $basePath . '/resources/views/' . str_replace('.', '/', $name) . '.php';

        $viewPath = file_exists($glassPath) ? $glassPath : (file_exists($phpPath) ? $phpPath : null);

        if (!$viewPath) {
            return "<p style='color:red'>View [{$name}] not found.</p>";
        }

        // Compile Glass if needed
        if (str_ends_with($viewPath, '.glass.php')) {
            $cachePath = $basePath . '/storage/framework/views/';
            if (!is_dir($cachePath)) mkdir($cachePath, 0777, true);
            $cacheFile = $cachePath . md5($name) . '.php';

            if (!file_exists($cacheFile) || filemtime($viewPath) > filemtime($cacheFile)) {
                $compiled = \Hexa\Core\GlassCompiler::compile(file_get_contents($viewPath));
                file_put_contents($cacheFile, $compiled);
            }
            $viewPath = $cacheFile;
        }

        extract($data);
        ob_start();
        require $viewPath;
        return ob_get_clean();
    }
}

if (!function_exists('route')) {
    /**
     * Generate a URL from a named route.
     *
     * Usage:
     *   route('tasks.index')              → /tasks
     *   route('tasks.show', ['id' => 5]) → /tasks/5
     *   route('tasks.store')              → /tasks  (POST route, returns path only)
     */
    function route(string $name, array $params = []): string
    {
        return app()->router->route($name, $params);
    }
}

if (!function_exists('config')) {
    /**
     * Read a value from a config file.
     * Usage: config('database.host')
     */
    function config(string $key, mixed $default = null): mixed
    {
        static $cache = [];

        [$file, $dotKey] = array_pad(explode('.', $key, 2), 2, null);

        if (!isset($cache[$file])) {
            $path = (defined('HEXA_ROOT') ? HEXA_ROOT : dirname(__DIR__)) . "/config/{$file}.php";
            $cache[$file] = file_exists($path) ? require $path : [];
        }

        if ($dotKey === null) return $cache[$file] ?? $default;

        $val = $cache[$file];
        foreach (explode('.', $dotKey) as $segment) {
            if (!is_array($val) || !array_key_exists($segment, $val)) return $default;
            $val = $val[$segment];
        }

        return $val;
    }
}

if (!function_exists('tinker')) {
    /**
     * Start an interactive Tinker session from code.
     * Useful for debugging inside controllers.
     */
    function tinker(mixed ...$vars): never
    {
        echo "\n\033[36m=== Hexa Tinker Debug Session ===\033[0m\n";

        // Dump provided variables
        foreach ($vars as $i => $var) {
            echo "\033[33m\$__var{$i}:\033[0m\n";
            var_dump($var);
            echo "\n";
        }

        echo "\033[36mType 'exit' to continue execution\033[0m\n\n";

        while (true) {
            echo "\033[33m>>> \033[0m";
            $input = trim(fgets(STDIN));

            if ($input === 'exit' || $input === 'q') {
                echo "\033[36m=== Resuming execution ===\033[0m\n";
                break;
            }

            try {
                $result = eval('return ' . $input . ';');
                if ($result !== null) {
                    echo "\033[32m=> \033[0m";
                    var_dump($result);
                }
            } catch (\Throwable $e) {
                echo "\033[31mError: " . $e->getMessage() . "\033[0m\n";
            }
        }

        exit; // tinker() is never
    }
}
