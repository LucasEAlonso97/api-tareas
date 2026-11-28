<?php
declare(strict_types=1);

namespace App;

final class Router
{
    /** @var array<int, array{string, string, callable}> */
    private array $routes = [];

    public function add(string $method, string $pattern, callable $handler): void
    {
        // Convierte "/tareas/{id}" en una regex con grupo nombrado
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
        $this->routes[] = [strtoupper($method), $regex, $handler];
    }

    public function dispatch(string $method, string $path): void
    {
        $path = rtrim($path, '/') ?: '/';
        $methodAllowed = false;

        foreach ($this->routes as [$m, $regex, $handler]) {
            if (!preg_match($regex, $path, $matches)) {
                continue;
            }
            $methodAllowed = true;
            if ($m !== $method) {
                continue;
            }
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            $handler(...$params);
            return;
        }

        throw $methodAllowed
            ? new HttpException(405, 'Método no permitido')
            : new HttpException(404, 'Ruta no encontrada');
    }
}
