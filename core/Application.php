<?php

declare(strict_types=1);

namespace Hexa\Core;

class Application
{
    public static string $ROOT_DIR;
    public static Application $app;

    public Container $container;
    public Router $router;
    public Request $request;

    public function __construct(string $rootPath)
    {
        self::$ROOT_DIR = $rootPath;
        self::$app      = $this;

        $this->container = new Container();
        $this->request   = new Request();
        $this->router    = new Router($this->request);

        $this->registerCoreBindings();
        $this->loadHelpers();
    }

    protected function registerCoreBindings(): void
    {
        $this->container->singleton(Database::class, fn() => Database::getInstance());
        $this->container->singleton(Session::class, fn() => new Session());
    }

    protected function loadHelpers(): void
    {
        $helperPath = self::$ROOT_DIR . '/core/Helpers.php';
        if (file_exists($helperPath)) {
            require_once $helperPath;
        }
    }

    public function resolve(): mixed
    {
        return $this->router->resolve();
    }
}
