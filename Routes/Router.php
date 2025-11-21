<?php
require PROJECT_ROOT_PATH . "/core/ErrorController.php";

class Router{
    private $uri;
    private $method;
    private $routes = [];

    function __construct()
    {
        $this->getUri();
        $this->method = $_SERVER['REQUEST_METHOD'];
        //var_dump(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    }

    private function getUri(){
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = explode( '/', trim($uri, '/'));
        $this->uri = $uri;
    }

    public function addRoute($method, $url, $controller, $action){
        $this->routes[] = [
            'method' => strtoupper($method),
            'url' => PROJ_NAME . $url,
            'controller' => $controller,
            'action' => $action
        ];
    }

    public function createRoute(){
        foreach($this->routes as $route){
            if ($this->method === $route['method'] && $this->uriMatch($route['url'])) {
                $controller = $route['controller'];
                $action = $route['action'];

                if(class_exists($controller) && method_exists($controller, $action)){
                    $objController = new $controller();
                    $objController->$action();
                    return;
                }else{
                    $this->handleError("Controlador o método no encotrado.");
                    return;
                }
            }
        }
    }


    public function uriMatch($url){
        $urlParts = explode('/', trim($url, '/'));

        if(count($this->uri) !== count($urlParts)){
            return false;
        }

        foreach($urlParts as $key => $part){
            if(strpos($part, '{') !== false && strpos($part, '}') !== false){
                continue;
            }

            if($this->uri[$key] !== $part){
                return false;
            }
        }

        return true;
    }

    public function handleError($message){
        echo $message;
    }
}
?>