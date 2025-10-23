<?php
class Router {
    private $routes = [];

    public function add($route, $controllerAction) {
        $this->routes[$route] = $controllerAction;
    }

    public function dispatch($uri) {
        // Limpiar la URI
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = str_replace('/gestipro', '', $uri); // Ajustar según la instalación
        $uri = trim($uri, '/');

        // Buscar coincidencia exacta primero
        if (isset($this->routes[$uri])) {
            $this->callControllerAction($this->routes[$uri]);
            return;
        }

        // Buscar coincidencia con parámetros
        foreach ($this->routes as $route => $controllerAction) {
            $pattern = $this->buildPattern($route);
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // Remover el match completo
                $this->callControllerAction($controllerAction, $matches);
                return;
            }
        }

        // 404 - No encontrado
        http_response_code(404);
        include APP_PATH . '/views/errors/404.php';
    }

    private function buildPattern($route) {
        $pattern = str_replace('/', '\/', $route);
        $pattern = preg_replace('/\{([a-z]+)\}/', '(?P<$1>[^\/]+)', $pattern);
        return '/^' . $pattern . '$/';
    }

    private function callControllerAction($controllerAction, $params = []) {
        list($controller, $action) = explode('@', $controllerAction);
        $controllerFile = APP_PATH . '/controllers/' . $controller . '.php';
        
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controllerInstance = new $controller();
            call_user_func_array([$controllerInstance, $action], $params);
        } else {
            throw new Exception("Controller $controller not found");
        }
    }
}
?>