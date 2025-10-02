<?php
    namespace app\models;
    use lib\Database;
    use PDO;
    class PersonaModel{
        public int $idPersona;
        public string $nombre;
        public string $correo;
        public int $edad;
        public string $genero;

        public static function getPersonas(){
            $con = Database::getConnection();
            $stmt = $con->query("SELECT * FROM tbl_personas");
            $personas = [];
            while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                $persona = new PersonaModel();
                $persona->idPersona = (int)$row["idPersona"];
                $persona->nombre = $row["nombre"];
                $persona->edad = (int)$row["edad"];
                $persona->genero = $row["genero"];
                $persona->correo = $row["correo"];

                $personas[] = $persona;
            }

            return $personas;
        }

        public static function addPersona(array $persona){
            $conn = Database::getConnection();
            $stmt = $conn->prepare("INSERT INTO tbl_personas (nombre,correo,edad,genero) VALUES (?,?,?,?)");
            $stmt->bindParam(1,$persona["nombre"]);
            $stmt->bindParam(2,$persona["correo"]);
            $stmt->bindParam(3,$persona["edad"]);
            $stmt->bindParam(4,$persona["genero"]);

            return $stmt->execute();
        }

        public static function deletePersona($id){
            $conn = Database::getConnection();
            $stmt = $conn->prepare("DELETE FROM tbl_personas WHERE idPersona = ?");
            $stmt->bindParam(1,$id);

            return $stmt->execute();
        }

        public static function editPersona($id, array $persona){
            $conn = Database::getConnection();
            $stmt = $conn->prepare("UPDATE tbl_personas SET nombre = ? ,correo = ? ,edad = ? ,genero = ? WHERE idPersona = ?");

            $stmt->bindParam(1,$persona["nombre"]);
            $stmt->bindParam(2,$persona["correo"]);
            $stmt->bindParam(3,$persona["edad"]);
            $stmt->bindParam(4,$persona["genero"]);
            $stmt->bindParam(5,$id);

            return $stmt->execute();
        }

        public static function getPersonaById($id){
            $conn = Database::getConnection();
            $stmt = $conn->query("SELECT * FROM tbl_personas WHERE idPersona = $id");
            $persona = new PersonaModel();
            while($row = $stmt->fetch(PDO::FETCH_ASSOC))
            {
                $persona->idPersona = $row["idPersona"];
                $persona->nombre = $row["nombre"];
                $persona->edad = $row["edad"];
                $persona->genero = $row["genero"];
                $persona->correo = $row["correo"];
            }
            
            return $persona;
        }
    }
?>