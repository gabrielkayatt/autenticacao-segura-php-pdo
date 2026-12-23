<?php 
    session_start();
    header("Cache-Control: no-store, must-revalidate, max-age=0");
    // Para compatibilidade com navegadores antigos
    header("Cache-Control: post-check=0, pre-check=0, false");
    header("Pragma: no-cache");
    header("Expires: 0");

    if(!isset($_SESSION['logado']) || $_SESSION['logado'] != true){
        header("Location: ./");
        exit;
    }
?>