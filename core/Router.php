<?php
class Router {
    private $routes = [];

    public function add($route, $controller, $action) {
        $this->routes[$route] = ['controller' => $controller, 'action' => $action];
    }

    public function dispatch($url) {
        if (array_key_exists($url, $this->routes)) {
            $controllerName = $this->routes[$url]['controller'];
            $actionName = $this->routes[$url]['action'];

            require_once "../app/controllers/$controllerName.php";
            $controller = new $controllerName();
            $controller->$actionName();
        } else {
            echo "404 Not Found";
        }
    }
}
?>
