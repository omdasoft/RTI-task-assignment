<?php
namespace App;

class Router {
    private array $routes = [];

    public function add(string $method, string $path, callable $handler) {
        $this->routes[] = compact('method', 'path', 'handler');
    }

    public function dispatch(string $method, string $uri) {
        $uri = parse_url($uri, PHP_URL_PATH); // strip query params

        foreach ($this->routes as $route) {
            $pattern = "@^" . preg_replace('/\{(\w+)\}/', '(?P<\1>[^/]+)', $route['path']) . "$@";
            
            if ($method === $route['method'] && preg_match($pattern, $uri, $matches)) {
                return call_user_func_array($route['handler'], array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY));
            }
        }

        http_response_code(404);
        echo json_encode(["error" => "Route not found"]);
    }
}
