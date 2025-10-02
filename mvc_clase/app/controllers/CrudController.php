<?php
    namespace app\controllers;
    use lib\Database;
    use app\models\PersonaModel;
    
    class CrudController{
        public function index(){
            return $this->view("InicioView",["titulo"=>"Inicio"]);
        }

        public function add(){
            $reg_email = '#^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$#';
            if(!preg_match($reg_email,trim($_POST['correo']))){
                return $this->view("InicioView",["titulo"=>"Inicio","error"=>"Error el email no cumple los requisitos"]);
            }
            $persona = array("nombre"=>$_POST['nombre'],"correo"=>trim($_POST['correo']),"edad"=>$_POST['edad'],"genero"=>$_POST['genero']);
            if(PersonaModel::addPersona($persona)){
                header("Location: /mvc_clase/public");
            }
            return $this->view("InicioView",["titulo"=>"Error","error"=>"Ocurrio un error al añadir a la persona"]);
        }

        public function delete($id){
            if(PersonaModel::deletePersona($id)){
                header("Location: /mvc_clase/public");
            }
            return $this->view("InicioView",["titulo"=>"Error","error"=>"Ocurrio un error al eliminar la persona"]);
        }

        public function edit($id){
            $persona = PersonaModel::getPersonaById($id);
            if(isset($persona)){
                return $this->view("InicioView",["titulo"=>"Inicio","persona"=>$persona]);
            }
            return $this->view("InicioView",["titulo"=>"Error","error"=>"Ocurrio un error al obtener la persona"]);
        }

        public function editSendchanges(){
            $id = $_POST['id'];
            $reg_correo = "#^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$#";
            if(!preg_match($reg_correo,trim($_POST['correo']))){
                return $this->view("InicioView",["titulo"=>'error',"error"=>'Error correo incorrecto']);
            }
            $persona = array('nombre'=>$_POST['nombre'],'edad'=>$_POST['edad'],'genero'=>$_POST['genero'],'correo'=>$_POST['correo']);
            if(PersonaModel::editPersona($id,$persona)){
                header('Location: /mvc_clase/public');
            }
            return $this->view("InicioView",["titulo"=>'error',"error"=>'Error al editar la persona']);
        }

        public function view($vista, $data=[]){
            if(file_exists("../app/views/".$vista.".php")){
                extract($data);
                ob_start();
                include("../app/views/".$vista.".php");
                $content = ob_get_clean();
                return $content;
            }
            else{
                echo "Archivo no econtrado... (../views/$vista.php)";
            }
        }
    }
?>