<?php
    require PROJECT_ROOT_PATH . "/Model/Product.php";

    class ProductController extends BaseController{


        // Función para testear API sin base de datos
        public function helloAction()
        {
            $this->json("hello");
        }

        // Obtener lista de productos (READ)
        public function index()
        {
            $this->requestMethod("GET");

            return $this->tryCatch(function() {
                $productModel = new Product();
                $limit = $this->query()['limit'] ?? 2;

                $products = $productModel->getAllProducts($limit);
                $this->json($products);
            });
        }


        // Obtener un producto por ID (READ)
        public function productById()
        {
            $this->requestMethod("GET");

            $params = $this->query();
            if (!isset($params['id'])) {
                $this->error("ID parameter is required", 422);
            }

            return $this->tryCatch(function () use ($params) {
                $productModel = new Product();
                $product = $productModel->getProductById($params['id']);

                if (!$product) {
                    $this->error("Product not found", 404);
                }

                $this->json($product);
            });
        }

        // Crear un nuevo producto (CREATE)
        public function store()
        {
            $this->requestMethod("POST");

            $input = $this->input();
            
            if (empty($input['nombre']) || empty($input['descripcion']) ||
                !isset($input['precio']) || !isset($input['cantidad'])) {
                $this->error("Invalid input data", 422);
            }

            return $this->tryCatch(function() use ($input) {
                $productModel = new Product();
                $productModel->createProduct(
                    $input['nombre'],
                    $input['descripcion'],
                    $input['precio'],
                    $input['cantidad']
                );

                $this->json(["message" => "Product created"], 201);
            });
        }


        // Actualizar un producto (UPDATE)
        public function update()
        {
            $this->requestMethod("PUT");

            $params = $this->query();
            $input = $this->input();

            if (!isset($params['id'])) {
                $this->error("ID parameter is required", 422);
            }

            if (empty($input['nombre']) || empty($input['descripcion']) ||
                !isset($input['precio']) || !isset($input['cantidad'])) {
                $this->error("Invalid input data", 422);
            }

            return $this->tryCatch(function () use ($params, $input) {
                $productModel = new Product();
                $productModel->updateProduct(
                    $params['id'],
                    $input['nombre'],
                    $input['descripcion'],
                    $input['precio'],
                    $input['cantidad']
                );

                $this->json(["message" => "Product updated"]);
            });
        }

        // Eliminar un producto (DELETE)
        public function delete()
        {
            $this->requestMethod("DELETE");

            $params = $this->query();
            if (!isset($params['id'])) {
                $this->error("ID parameter is required", 422);
            }

            return $this->tryCatch(function () use ($params) {
                $productModel = new Product();
                $productModel->deleteProduct($params['id']);

                $this->json(["message" => "Product deleted"]);
            });
        }     

    }
?>