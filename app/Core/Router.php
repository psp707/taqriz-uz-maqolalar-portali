<?php
// app/Core/Router.php — yo'naltiruvchi: so'rov manziliga mos Controller amalini tanlaydi (§5.2)
declare(strict_types=1);

class Router {
    private array $routes = [];
    public function add(string $method, string $pattern, array $handler): void {
        $regex = '#^' . preg_replace('#\{[a-z_]+\}#', '([^/]+)', $pattern) . '$#u';
        $this->routes[] = [$method, $regex, $handler];
    }
    public function dispatch(string $method, string $path): void {
        foreach ($this->routes as [$m, $regex, [$ctrl, $action]]) {
            if ($m !== $method) continue;
            if (preg_match($regex, $path, $mm)) {
                array_shift($mm);
                (new $ctrl())->$action(...$mm);
                return;
            }
        }
        http_response_code(404);
        View::render('errors/404', ['title' => 'Sahifa topilmadi']);
    }
}
