<?php 
    session_start();
    include_once 'classes/Usuario.class.php';
    
    $usuario = new Usuario();
    $login = $_POST['login'];
    $senha = $_POST['senha'];
    $dados = $usuario->logar($login, $senha);

    if($dados){
        // Gera um novo ID de sessão
        session_regenerate_id(true);

        $_SESSION['logado']     = true;
        $_SESSION['tempo']      = time();
        $_SESSION['id_usuario'] = $dados['id_usuario'];
        $_SESSION['nome']       = $dados['nome'];

        header('Location: painel.php');
        exit;
    }else{
        header('Location: ./?erro=1');
    }

    
?>