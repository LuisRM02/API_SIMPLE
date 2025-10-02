<?php
    class ProductController extends BaseController{


        // Función para testear API sin base de datos
        public function helloAction() {
            $this->sendOutput(json_encode("hello"), array('Content-Type: application/json', 'HTTP/1.1 200 OK'));
        }

        // Obtener lista de productos (READ)
        public function index() {
            $strErrorDesc = '';
            $requestMethod = $_SERVER["REQUEST_METHOD"];
            $arrQueryStringParams = $this->getQueryStringParams();

            if (strtoupper($requestMethod) === 'GET') {
                try {
                    $productModel = new Product();
                    $intLimit = isset($arrQueryStringParams['limit']) ? $arrQueryStringParams['limit'] : 10;
                    $arrProducts = $productModel->getAllProducts($intLimit);
                    $responseData = json_encode($arrProducts);
                } catch (\Throwable $e) {
                    $strErrorDesc = $e->getMessage() . ' Something went wrong! Please contact support.';
                    $strErrorHeader = 'HTTP/1.1 500 Internal Server Error';
                }
            } else {
                $strErrorDesc = 'Method not supported';
                $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            }

            // Respuesta
            if (!$strErrorDesc) {
                $this->sendOutput($responseData, array('Content-Type: application/json', 'HTTP/1.1 200 OK'));
            } else {
                $this->sendOutput(json_encode(array('error' => $strErrorDesc)),
                    array('Content-Type: application/json', $strErrorHeader)
                );
            }
        }

        // Obtener un producto por ID (READ)
        public function productById() {
            $strErrorDesc = '';
            $requestMethod = $_SERVER["REQUEST_METHOD"];
            $arrQueryStringParams = $this->getQueryStringParams();

            if (strtoupper($requestMethod) === 'GET') {
                try {
                    if (isset($arrQueryStringParams['id'])) {
                        $id = $arrQueryStringParams['id'];
                        $productModel = new Product();
                        $product = $productModel->getProductById($id);
                        if ($product) {
                            $responseData = json_encode($product);
                            $this->sendOutput($responseData, array('Content-Type: application/json', 'HTTP/1.1 200 OK'));
                        } else {
                            throw new Exception("Product not found");
                        }
                    } else {
                        $strErrorDesc = 'ID parameter is required';
                        $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
                    }
                } catch (\Throwable $e) {
                    $strErrorDesc = $e->getMessage();
                    $strErrorHeader = 'HTTP/1.1 404 Not Found';
                }
            } else {
                $strErrorDesc = 'Method not supported';
                $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            }

            // Respuesta
            if ($strErrorDesc) {
                $this->sendOutput(json_encode(array('error' => $strErrorDesc)),
                    array('Content-Type: application/json', $strErrorHeader)
                );
            }
        }

        // Crear un nuevo producto (CREATE)
        public function store() {
            $strErrorDesc = '';
            $requestMethod = $_SERVER["REQUEST_METHOD"];

            if (strtoupper($requestMethod) === 'POST') {
                // Obtener datos del cuerpo de la solicitud
                $inputData = $this->getQueryStringBody();

                if (!empty($inputData['nombre']) && !empty($inputData['descripcion']) && isset($inputData['precio']) && isset($inputData['cantidad'])) {
                    try {
                        $productModel = new Product();
                        $productModel->createProduct(
                            $inputData['nombre'],
                            $inputData['descripcion'],
                            $inputData['precio'],
                            $inputData['cantidad']
                        );
                        $responseData = json_encode(array('message' => 'Product created successfully.'));
                        $this->sendOutput($responseData, array('Content-Type: application/json', 'HTTP/1.1 201 Created'));
                    } catch (\Throwable $e) {
                        $strErrorDesc = $e->getMessage();
                        $strErrorHeader = 'HTTP/1.1 500 Internal Server Error';
                    }
                } else {
                    $strErrorDesc = 'Invalid input data';
                    $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
                }
            } else {
                $strErrorDesc = 'Method not supported';
                $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            }

            // Respuesta
            if ($strErrorDesc) {
                $this->sendOutput(json_encode(array('error' => $strErrorDesc)),
                    array('Content-Type: application/json', $strErrorHeader)
                );
            }
        }

        // Actualizar un producto (UPDATE)
        public function update() {
            $strErrorDesc = '';
            $requestMethod = $_SERVER["REQUEST_METHOD"];
            $arrQueryStringParams = $this->getQueryStringParams();

            if (strtoupper($requestMethod) === 'PUT') {
                // Obtener datos del cuerpo de la solicitud
                $inputData = $this->getQueryStringBody();

                if (isset($arrQueryStringParams['id']) && !empty($inputData['nombre']) && !empty($inputData['descripcion']) && isset($inputData['precio']) && isset($inputData['cantidad'])) {
                    try {
                        $id = $arrQueryStringParams['id'];
                        $productModel = new Product();
                        $productModel->updateProduct(
                            $id,
                            $inputData['nombre'],
                            $inputData['descripcion'],
                            $inputData['precio'],
                            $inputData['cantidad']
                        );
                        $responseData = json_encode(array('message' => 'Product updated successfully.'));
                        $this->sendOutput($responseData, array('Content-Type: application/json', 'HTTP/1.1 200 OK'));
                    } catch (\Throwable $e) {
                        $strErrorDesc = $e->getMessage();
                        $strErrorHeader = 'HTTP/1.1 500 Internal Server Error';
                    }
                } else {
                    $strErrorDesc = 'Invalid input data or missing ID';
                    $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
                }
            } else {
                $strErrorDesc = 'Method not supported';
                $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            }

            // Respuesta
            if ($strErrorDesc) {
                $this->sendOutput(json_encode(array('error' => $strErrorDesc)),
                    array('Content-Type: application/json', $strErrorHeader)
                );
            }
        }

        // Eliminar un producto (DELETE)
        public function delete() {
            $strErrorDesc = '';
            $requestMethod = $_SERVER["REQUEST_METHOD"];
            $arrQueryStringParams = $this->getQueryStringParams();

            if (strtoupper($requestMethod) === 'DELETE') {
                try {
                    if (isset($arrQueryStringParams['id'])) {
                        $id = $arrQueryStringParams['id'];
                        $productModel = new Product();
                        $productModel->deleteProduct($id);
                        $responseData = json_encode(array('message' => 'Product deleted successfully.'));
                        $this->sendOutput($responseData, array('Content-Type: application/json', 'HTTP/1.1 200 OK'));
                    } else {
                        $strErrorDesc = 'ID parameter is required';
                        $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
                    }
                } catch (\Throwable $e) {
                    $strErrorDesc = $e->getMessage();
                    $strErrorHeader = 'HTTP/1.1 500 Internal Server Error';
                }
            } else {
                $strErrorDesc = 'Method not supported';
                $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            }

            // Respuesta
            if ($strErrorDesc) {
                $this->sendOutput(json_encode(array('error' => $strErrorDesc)),
                    array('Content-Type: application/json', $strErrorHeader)
                );
            }
        }      
    }
?>