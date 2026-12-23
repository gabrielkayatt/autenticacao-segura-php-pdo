<?php 
    include_once 'includes/proteger.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <meta http-equiv="Cache-Control" content="no-store">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
</head>
<body>
    <h1>Olá, seja bem vindo(a) ao site!</h1>
    <a href="logoff.php">Sair</a>
    <script>
        window.addEventListener("pageshow", function(event){
            if(event.persisted){
                window.location.reload();
            }
        });
    </script>
</body>
</html>