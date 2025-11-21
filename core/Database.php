<?php
class Database
{
    protected $connection = null;
    public function __construct()
    {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_DATABASE_NAME . ";charset=utf8";
            $this->connection = new PDO($dsn, DB_USERNAME, DB_PASSWORD);
            
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            throw new Exception($e->getMessage());   
        }			
    }
    public function select($query = "" , $params = [])
    {
        try {
            $stmt = $this->executeStatement( $query , $params );
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch(Exception $e) {
            throw New Exception( $e->getMessage() );
        }
        return false;
    }

    public function add($query = "" , $params = [])
    {
        try{
            $stmt = $this->executeStatement($query, $params);
            return true;
        } catch(Exception $e){
            throw New Exception( $e->getMessage() );
        }
        return false;
    }
    
    private function executeStatement($query = "" , $params = [])
    {
        try {
            $stmt = $this->connection->prepare( $query );
            if($stmt === false) {
                throw New Exception("Unable to do prepared statement: " . $query);
            }
            if ($params) {
                foreach ($params as $param) {
                    $stmt->bindParam($param[0], $param[1], $param[2] ?? PDO::PARAM_STR);  // El tipo de dato se puede pasar (ej. PDO::PARAM_INT)
                }
            }
            $stmt->execute();
            return $stmt;
        } catch(PDOException $e) {
            throw New Exception( $e->getMessage() );
        }	
    }

    public function testConnection() {
        try {
            // Ejecuta un SELECT simple que siempre debe funcionar
            return $this->connection->query("SELECT 1");
        } catch (PDOException $e) {
            throw new Exception("Database connection test failed: " . $e->getMessage());
        }
    }
    
}