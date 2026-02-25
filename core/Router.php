<?php

declare(strict_types=1);

namespace Hexa\Core;

class Router
{
    protected array $routes  = [];
    protected array $named   = []; // name → ['method', 'path']
    public Request  $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    // -----------------------------------------------------------------------
    // Registration
    // -----------------------------------------------------------------------

    public function get(string $path, mixed $callback, array $middlewares = [], ?string $name = null): void
    {
        $this->register('GET', $path, $callback, $middlewares, $name);
    }

    public function post(string $path, mixed $callback, array $middlewares = [], ?string $name = null): void
    {
        $this->register('POST', $path, $callback, $middlewares, $name);
    }

    public function put(string $path, mixed $callback, array $middlewares = [], ?string $name = null): void
    {
        $this->register('PUT', $path, $callback, $middlewares, $name);
    }

    public function patch(string $path, mixed $callback, array $middlewares = [], ?string $name = null): void
    {
        $this->register('PATCH', $path, $callback, $middlewares, $name);
    }

    public function delete(string $path, mixed $callback, array $middlewares = [], ?string $name = null): void
    {
        $this->register('DELETE', $path, $callback, $middlewares, $name);
    }

    /**
     * Register resourceful routes with automatic naming:
     *   {base}.index   GET    /items
     *   {base}.create  GET    /items/create
     *   {base}.store   POST   /items
     *   {base}.show    GET    /items/{id}
     *   {base}.edit    GET    /items/{id}/edit
     *   {base}.update  PUT    /items/{id}
     *   {base}.destroy DELETE /items/{id}
     */
    public function resource(string $path, string $controller, array $middlewares = []): void
    {
        $base = trim($path, '/');

        $this->get($path,                    [$controller, 'index'],   $middlewares, "{$base}.index");
        $this->get("{$path}/create",         [$controller, 'create'],  $middlewares, "{$base}.create");
        $this->post($path,                   [$controller, 'store'],   $middlewares, "{$base}.store");
        $this->get("{$path}/{id}",           [$controller, 'show'],    $middlewares, "{$base}.show");
        $this->get("{$path}/{id}/edit",      [$controller, 'edit'],    $middlewares, "{$base}.edit");
        $this->put("{$path}/{id}",           [$controller, 'update'],  $middlewares, "{$base}.update");
        $this->delete("{$path}/{id}",        [$controller, 'destroy'], $middlewares, "{$base}.destroy");
    }

    // -----------------------------------------------------------------------
    // Named Route Resolution
    // -----------------------------------------------------------------------

    /**
     * Generate a URL from a named route.
     * route('tasks.show', ['id' => 5]) → '/tasks/5'
     */
    public function route(string $name, array $params = []): string
    {
        if (!isset($this->named[$name])) {
            throw new \RuntimeException("Named route [{$name}] not defined.");
        }

        $path = $this->named[$name]['path'];

        // Replace {param} placeholders
        foreach ($params as $key => $value) {
            $path = str_replace('{' . $key . '}', $value, $path);
        }

        return $path;
    }

    /**
     * Get all registered named routes (for route:list command).
     */
    public function getNamedRoutes(): array
    {
        return $this->named;
    }

    public function getAllRoutes(): array
    {
        return $this->routes;
    }

    // -----------------------------------------------------------------------
    // Internals
    // -----------------------------------------------------------------------

    protected function register(
        string  $method,
        string  $path,
        mixed   $callback,
        array   $middlewares,
        ?string $name = null
    ): void {
        $method = strtoupper($method);
        $path   = $this->normalize($path);

        $this->routes[$method][$path] = [
            'callback'    => $callback,
            'middlewares' => $middlewares,
            'name'        => $name,
        ];

        if ($name) {
            $this->named[$name] = ['method' => $method, 'path' => $path];
        }
    }

    protected function normalize(string $path): string
    {
        $path = trim($path, '/');
        return $path === '' ? '/' : '/' . $path;
    }

    /**
     * Match request path against registered routes.
     * Supports {param} wildcards.
     * Returns [route_data, params] or [null, []].
     */
    protected function match(string $method, string $path): array
    {
        $routes = $this->routes[$method] ?? [];

        // 1. Exact match
        if (isset($routes[$path])) {
            return [$routes[$path], []];
        }

        // 2. Wildcard match
        foreach ($routes as $pattern => $route) {
            $regex = preg_replace('/\{([a-zA-Z_]+)\}/', '([^/]+)', $pattern);
            $regex = '#^' . $regex . '$#';

            if (preg_match($regex, $path, $matches)) {
                array_shift($matches);
                preg_match_all('/\{([a-zA-Z_]+)\}/', $pattern, $paramNames);
                $params = array_combine($paramNames[1], $matches);
                return [$route, $params];
            }
        }

        return [null, []];
    }

    public function resolve(): mixed
    {
        $path   = $this->normalize($this->request->getPath());
        $method = $this->request->getMethod();

        [$route, $params] = $this->match($method, $path);

        if (!$route) {
            return $this->abort(404);
        }

        // Global middleware
        $kernel = new \Hexa\App\Http\Kernel();
        foreach ($kernel->getGlobalMiddlewares() as $mw) {
            (new $mw())->handle($this->request);
        }

        // Route middleware
        foreach ($route['middlewares'] as $alias) {
            $mwClass = $kernel->resolveMiddleware($alias);
            if ($mwClass) {
                (new $mwClass())->handle($this->request);
            }
        }

        // Execute
        $callback = $route['callback'];

        if (is_array($callback)) {
            [$controllerClass, $action] = $callback;
            $controller = new $controllerClass();
            return call_user_func([$controller, $action], $this->request, ...array_values($params));
        }

        if (is_callable($callback)) {
            return call_user_func($callback, $this->request, ...array_values($params));
        }

        return $this->abort(500);
    }

    public function abort(int $code): string
    {
        http_response_code($code);

        $errorView = Application::$ROOT_DIR . "/resources/views/errors/{$code}.php";

        if (file_exists($errorView)) {
            ob_start();
            include $errorView;
            return ob_get_clean();
        }

        return match($code) {
            404 => '404 — Page Not Found',
            500 => '500 — Internal Server Error',
            403 => '403 — Forbidden',
            default => "Error {$code}",
        };
    }
}
