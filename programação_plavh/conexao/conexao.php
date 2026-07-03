<?php
    class BancoDeDados{
        private $host = "localhost";
        private $user = "root";
        // private $senha = "prof@etec";
        private $senha = "";
        private $db = "barcams";
        public $con;


        function conecta(){
            $this->con = mysqli_connect($this->host, $this->user, $this->senha, $this->db);

            if(!$this->con)
                die("Ocorreu um Erro");
        }

        function fechar(){
            mysqli_close($this->con);
            return;
        }
    }
?>