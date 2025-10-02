<?php
    require_once PROJECT_ROOT_PATH . "/Model/Database.php";

    class Product extends Database{

        // Obtener todos los productos (Leer)
        public function getAllProducts($limit = 10) {
            $sql = "SELECT * FROM productos LIMIT ?";
            $params = [
                [1, $limit, PDO::PARAM_INT]
            ];
            return $this->select($sql, $params);
        }
            

        // Obtener un producto por su ID (Leer)
        public function getProductById($id) {
            $sql = "SELECT * FROM productos WHERE id = ?";
            $params = [
                [1, $id, PDO::PARAM_INT]
            ];
            return $this->select($sql, $params);
        }

        // Insertar un nuevo producto (Crear)
        public function createProduct($nombre, $descripcion, $precio, $cantidad) {
            $sql = "INSERT INTO productos (nombre, descripcion, precio, cantidad) 
                    VALUES (?, ?, ?, ?)";
            $params = [
                [1, $nombre, PDO::PARAM_STR],
                [2, $descripcion, PDO::PARAM_STR],
                [3, $precio, PDO::PARAM_STR],
                [4, $cantidad, PDO::PARAM_INT]
            ];
            return $this->add($sql, $params);
        }

        // Actualizar un producto existente (Actualizar)
        public function updateProduct($id, $nombre, $descripcion, $precio, $cantidad) {
            $sql = "UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, cantidad = ? WHERE id = ?";
            $params = [
                [1, $nombre, PDO::PARAM_STR],
                [2, $descripcion, PDO::PARAM_STR],
                [3, $precio, PDO::PARAM_STR],
                [4, $cantidad, PDO::PARAM_INT],
                [5, $id, PDO::PARAM_INT]
            ];
            return $this->add($sql, $params);
        }

        // Eliminar un producto (Eliminar)
        public function deleteProduct($id) {
            $sql = "DELETE FROM productos WHERE id = ?";
            $params = [
                [1, $id, PDO::PARAM_INT]
            ];
            return $this->add($sql, $params);
        }
    }

?>