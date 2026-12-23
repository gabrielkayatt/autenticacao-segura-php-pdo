<?php
    class Conexao{
        private static $connect;
        public static function getConexao(){
            if(!isset(self::$connect)){
                self::$connect = new PDO(
                    'mysql:host=localhost;dbname=loginseguro;charset=utf8mb4',
                    'seu_usuario',
                    'sua_senha'
                );
                return self::$connect;
            }else{
                return self::$connect;
            }
        }
    }
?>
