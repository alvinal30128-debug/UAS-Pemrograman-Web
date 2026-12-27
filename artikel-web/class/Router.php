<?php
class Router {
    private array $routes = [];
    public function add(string $pattern, string $module, ?string $role = null): void {
        $this->routes[$pattern] = [$module, $role];
    }
    public function match(string $path): ?array {
        foreach ($this->routes as $pattern => [$module, $role])
            if (preg_match("#^$pattern/?$#", $path, $m)) return [$module, $role, array_slice($m, 1)];
        return null;
    }
}
