<?php
    class ConnectionController extends BaseController{    

        // Probar conexión a la base de datos
        public function testDbConnection()
        {
            $this->requestMethod("GET");

            return $this->tryCatch(function() {
                $db = new Database();
                $db->testConnection();

                $this->json(["message" => "Database connection OK"]);
            });
        }


    }
?>