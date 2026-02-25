<?php

declare(strict_types=1);

namespace Hexa\Core;

class Container
{
    protected array $bindings = [];
    protected array $instances = [];

    /**
     * Bind an abstract to a concrete implementation.
     */
    public function bind(string $abstract, callable $factory): void
    {
        $this->bindings[$abstract] = $factory;
    }

    /**
     * Bind as a singleton — only resolved once.
     */
    public function singleton(string $abstract, callable $factory): void
    {
        $this->bindings[$abstract] = function () use ($abstract, $factory) {
            if (!isset($this->instances[$abstract])) {
                $this->instances[$abstract] = $factory($this);
            }
            return $this->instances[$abstract];
        };
    }

    /**
     * Resolve a binding from the container.
     */
    public function make(string $abstract): mixed
    {
        if (isset($this->bindings[$abstract])) {
            return ($this->bindings[$abstract])($this);
        }

        // Auto-resolve via reflection if not explicitly bound
        return $this->resolve($abstract);
    }

    /**
     * Auto-resolve a class and its constructor dependencies.
     */
    protected function resolve(string $class): mixed
    {
        $reflector = new \ReflectionClass($class);

        if (!$reflector->isInstantiable()) {
            throw new \Exception("Class [$class] is not instantiable.");
        }

        $constructor = $reflector->getConstructor();

        if (!$constructor) {
            return new $class();
        }

        $dependencies = array_map(function (\ReflectionParameter $param) {
            $type = $param->getType();
            if ($type && !$type->isBuiltin()) {
                return $this->make($type->getName());
            }
            if ($param->isDefaultValueAvailable()) {
                return $param->getDefaultValue();
            }
            throw new \Exception("Cannot resolve dependency [{$param->getName()}].");
        }, $constructor->getParameters());

        return $reflector->newInstanceArgs($dependencies);
    }
}
