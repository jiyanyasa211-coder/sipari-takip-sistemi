<?php
// core/Router.php

class Router {
    private $routes = [];

    public function add($method, $uri, $controller, $action) {
        // BASE_URL'yi dikkate alarak temiz bir path oluştur
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller,
            'action' => $action
        ];
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = urldecode($uri);

        // BASE_URL'yi uri'den çıkar
        $basePath = rtrim(BASE_URL, '/');
        if ($basePath !== '' && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        if (empty($uri) || $uri === '/') {
            $uri = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] == $method && $route['uri'] == $uri) {
                $controllerName = $route['controller'];
                $actionName = $route['action'];

                if (class_exists($controllerName)) {
                    $controller = new $controllerName();
                    if (method_exists($controller, $actionName)) {
                        $controller->$actionName();
                        return;
                    }
                }
            }
        }

        // Bulunamadı (404)
        http_response_code(404);
        echo "404 - Sayfa Bulunamadı!";
    }
}
