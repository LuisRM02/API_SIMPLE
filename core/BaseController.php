<?php
class BaseController
{
    public function __call($name, $arguments)
    {
        $this->sendOutput('', array('HTTP/1.1 404 Not Found'));
    }

    protected function getUriSegments()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = explode( '/', $uri );
        return $uri;
    }

    protected function getQueryStringParams()
    {
        $query = [];
        parse_str($_SERVER['QUERY_STRING'], $query);
        return $query;
    }

    protected function getQueryStringBody()
    {
        $query = json_decode(file_get_contents('php://input'), true);
        return $query;
    }

    protected function sendOutput($data, $httpHeaders=array())
    {
        header_remove('Set-Cookie');
        if (is_array($httpHeaders) && count($httpHeaders)) {
            foreach ($httpHeaders as $httpHeader) {
                header($httpHeader);
            }
        }
        echo $data;
        exit;
    }

    protected function requestMethod($expectedMethod)
    {
        $method = strtoupper($_SERVER["REQUEST_METHOD"]);
        if ($method !== strtoupper($expectedMethod)) {
            $this->error("Method $method not allowed. Expected $expectedMethod", 405);
        }
        return true;
    }

    protected function query()
    {
        $query = [];
        parse_str($_SERVER['QUERY_STRING'] ?? '', $query);
        return $query;
    }

    protected function input()
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }

    protected function json($data, $statusCode = 200)
    {
        header_remove("Set-Cookie");
        http_response_code($statusCode);
        header("Content-Type: application/json");
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function error($message, $statusCode = 400)
    {
        $this->json([
            "error" => $message
        ], $statusCode);
    }

    protected function tryCatch(callable $callback)
    {
        try {
            return $callback();
        } catch (\Throwable $e) {
            $this->error("Internal error: " . $e->getMessage(), 500);
        }
    }
}