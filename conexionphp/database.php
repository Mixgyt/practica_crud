<?php
    class Database {
        private $host = "db";
        private $db_name = "db_estudiante";
        private $usuario = "root";
        private $password = "rootpass";
        public $conn;

        public function getConnection() {
            $this->conn = null;

            try {
                $this->conn = new PDO("mysql:host=".$this->host.";dbname=".$this->db_name, $this->usuario, $this->password);
                $this->conn->exec("set names utf8");
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                //echo "Connected successfully";
            }
            catch(PDOException $exception) {
                echo "Connection error: " . $exception->getMessage();
            }
            return $this->conn;
        }
    }

    class Persona {
        public $nombre;
        public $direccion;
        public $edad;
    }

    $database = new Database();
    $con_temp = $database->getConnection();

    $nombre = "Carlos";
    $direccion = "Calle Falsa 123";
    $edad = 30;

    /*$stmt = $con_temp->prepare("INSERT INTO tbl_persona (nombre, direccion, edad) VALUES (?, ?, ?)");
    $stmt->bindParam(1, $nombre);
    $stmt->bindParam(2, $direccion);
    $stmt->bindParam(3, $edad);*/

    //$stmt = $con_temp->prepare("INSERT INTO tbl_persona (nombre, direccion, edad) VALUES (:nombre, :direccion, :edad)");
    
    /*$stmt->bindParam(":nombre", $nombre);
    $stmt->bindParam(":direccion", $direccion);
    $stmt->bindParam(":edad", $edad);*/
    
    /*$data = array(":nombre"=>$nombre, ":direccion"=>$direccion, ":edad"=>$edad);
    if($stmt->execute($data)){
        echo "Creado correctamente";
    }*/

    //$stmt->execute();

    /*
    $persona_obj = new Persona();
    $persona_obj->nombre = "Pepe";
    $persona_obj->direccion = "Calle Luna 456";
    $persona_obj->edad = 25;

    if($stmt->execute((array)$persona_obj)){
        echo "Creado correctamente";
    }*/

    /*$stmt = $con_temp->prepare("SELECT * FROM tbl_persona");
    $stmt->setFetchMode(PDO::FETCH_NUM);
    $stmt->execute();

    while($row=$stmt->fetch()){
        echo json_encode($row);
    }*/

    $stmt = $con_temp->query("SELECT * FROM tbl_persona");
    $data = $stmt->fetchAll();
    while($row = array_shift($data)){
        echo json_encode($row[0]);
    }
?>