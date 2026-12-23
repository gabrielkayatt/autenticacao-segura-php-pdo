<?php
    include_once 'Conexao.class.php';
    class Usuario{
        private $pdo;
        public function __construct(){
            $conexao = new Conexao();
            $this->pdo = $conexao->getConexao();
        }

        public function logar($login, $senha){
            $sql = $this->pdo->prepare("SELECT * FROM tab_usuarios 
                                        WHERE login = :login");
            $sql->bindValue(":login", $login);
            $sql->execute();

            if($sql->rowCount() > 0){
                $dados = $sql->fetch(PDO::FETCH_ASSOC);
                if(password_verify($senha, $dados['senha'])){
                    return $dados;
                }
            }
            return false;
        }
    }
?>