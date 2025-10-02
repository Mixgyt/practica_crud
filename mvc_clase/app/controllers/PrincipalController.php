<?php 
    namespace app\controllers;

    class PrincipalController{
        public function index(){
            return $this->view("PrincipalView", ["title"=>"Pagina Principal"]);
        }

        public function view($vista, $data = []){
            if(file_exists("../app/views/$vista.php")){
                extract($data);
                ob_start();
                include "../app/views/$vista.php";
                $content = ob_get_clean();
                return $content;
            }
            else{
                echo "vista no encotrada ../app/views/$vista.php";
            }
        }
    }
?>