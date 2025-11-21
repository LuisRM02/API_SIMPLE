<?php
    class ErrorController extends BaseController{    

        // Probar conexión a la base de datos
        public function page404()
        {
            $this->error("Página no encontrada", 404);
        }


    }
?>