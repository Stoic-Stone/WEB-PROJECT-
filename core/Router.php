<?php

namespace Core;

class Router {
    protected $routes = [];

    public function add($route, $params) {
        $this->routes[$route] = $params;
    }

    public function dispatch($url) {
        // Trim slash at start/end
        $url = trim($url, '/');
        
        // Match route
        if (array_key_exists($url, $this->routes)) {
            $controller = "Controllers\\" . $this->routes[$url]['controller'];
            $action = $this->routes[$url]['action'];

            if (class_exists($controller)) {
                $controller_object = new $controller();
                if (method_exists($controller_object, $action)) {
                    $controller_object->$action();
                } else {
                    die("Action $action not found in controller $controller");
                }
            } else {
                die("Controller class $controller not found");
            }
        } else {
            // Default route (home) if url is empty
            if ($url === "" && array_key_exists("", $this->routes)) {
                $controller = "Controllers\\" . $this->routes[""]['controller'];
                $action = $this->routes[""]['action'];
                $controller_object = new $controller();
                $controller_object->$action();
            } else {
                http_response_code(404);
                echo "404 - Page Non Trouvée";
            }
        }
    }
}
