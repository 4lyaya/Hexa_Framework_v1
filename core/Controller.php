<?php

declare(strict_types=1);

namespace Hexa\Core;

class Controller
{
    protected Session $session;

    public function __construct()
    {
        $this->session = new Session();
    }

    // -----------------------------------------------------------------------
    // View Rendering
    // -----------------------------------------------------------------------

    /**
     * Render a view inside the main layout.
     * If request is JSON/AJAX, returns JSON automatically.
     *
     * Usage: return $this->render('tasks.index', compact('tasks'));
     */
    public function render(string $view, array $data = []): string
    {
        // Auto API Response — detect JSON request and respond accordingly
        if ($this->wantsJson()) {
            return $this->json($data);
        }

        $viewContent   = $this->renderView($view, $data);
        $layoutContent = $this->renderLayout();
        return str_replace('{{content}}', $viewContent, $layoutContent);
    }

    /**
     * Render a view without the layout wrapper.
     */
    public function renderView(string $view, array $data = []): string
    {
        $basePath  = Application::$ROOT_DIR;
        $glassPath = $basePath . '/resources/views/' . str_replace('.', '/', $view) . '.glass.php';
        $phpPath   = $basePath . '/resources/views/' . str_replace('.', '/', $view) . '.php';

        $viewPath = file_exists($glassPath) ? $glassPath : (file_exists($phpPath) ? $phpPath : null);

        if (!$viewPath) {
            throw new \RuntimeException("View [{$view}] not found.");
        }

        if (str_ends_with($viewPath, '.glass.php')) {
            $cachePath = $basePath . '/storage/framework/views/';
            if (!is_dir($cachePath)) mkdir($cachePath, 0777, true);

            $cacheFile = $cachePath . md5($view) . '.php';

            if (!file_exists($cacheFile) || filemtime($viewPath) > filemtime($cacheFile)) {
                $compiled = GlassCompiler::compile(file_get_contents($viewPath));
                file_put_contents($cacheFile, $compiled);
            }
            $viewPath = $cacheFile;
        }

        extract($data);
        ob_start();
        include $viewPath;
        return ob_get_clean();
    }

    protected function renderLayout(): string
    {
        $layoutPath = Application::$ROOT_DIR . '/resources/views/layouts/main.glass.php';

        if (!file_exists($layoutPath)) {
            return '{{content}}';
        }

        ob_start();
        include_once $layoutPath;
        return ob_get_clean();
    }

    // -----------------------------------------------------------------------
    // Auto API Response Detection
    // -----------------------------------------------------------------------

    /**
     * Returns true if the client expects a JSON response.
     * Checks Accept header and X-Requested-With header.
     */
    protected function wantsJson(): bool
    {
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        $xrw    = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';

        return str_contains($accept, 'application/json')
            || strtolower($xrw) === 'xmlhttprequest';
    }

    // -----------------------------------------------------------------------
    // Redirects
    // -----------------------------------------------------------------------

    public function redirect(string $url): never
    {
        header("Location: {$url}");
        exit;
    }

    public function back(): never
    {
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/'));
        exit;
    }

    public function redirectWith(string $url, string $key, string $message): never
    {
        $this->session->setFlash($key, $message);
        $this->redirect($url);
    }

    // -----------------------------------------------------------------------
    // Responses
    // -----------------------------------------------------------------------

    /**
     * Return a JSON response.
     * If request wants JSON this is called automatically by render().
     */
    public function json(mixed $data, int $status = 200): string
    {
        http_response_code($status);
        header('Content-Type: application/json');
        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    /**
     * Return a JSON success envelope.
     * { "status": "success", "data": [...] }
     */
    public function success(mixed $data = null, string $message = 'OK', int $status = 200): string
    {
        return $this->json([
            'status'  => 'success',
            'message' => $message,
            'data'    => $data,
        ], $status);
    }

    /**
     * Return a JSON error envelope.
     * { "status": "error", "message": "..." }
     */
    public function error(string $message, int $status = 400, mixed $errors = null): string
    {
        return $this->json([
            'status'  => 'error',
            'message' => $message,
            'errors'  => $errors,
        ], $status);
    }

    public function abort(int $code): never
    {
        if ($this->wantsJson()) {
            echo $this->error(match($code) {
                404 => 'Not Found',
                403 => 'Forbidden',
                500 => 'Internal Server Error',
                default => 'Error',
            }, $code);
            exit;
        }

        echo Application::$app->router->abort($code);
        exit;
    }

    // -----------------------------------------------------------------------
    // Validation
    // -----------------------------------------------------------------------

    /**
     * Validate request input.
     * On failure: JSON request → returns JSON errors, else redirects back.
     */
    public function validate(Request $request, array $rules): array
    {
        $validator = new Validator();
        $data      = $request->all();

        if (!$validator->validate($data, $rules)) {
            if ($this->wantsJson()) {
                echo $this->error('Validation failed.', 422, $validator->getErrors());
                exit;
            }

            $this->session->setFlash('errors', $validator->getErrors());
            $this->session->setFlash('old', $data);
            $this->back();
        }

        return $data;
    }
}
