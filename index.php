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
    <h1>Acesso restrito</h1>
    <?php 
    if(isset($_GET['erro'])){
        echo '<p style="color: red;">Usuário ou senha inválidos!</p>';
    }
    ?>
    <form action="validar.php" method="post">
        <label for="login">Login</label><br>
        <input type="text" name="login" id="login"><br>

        <label for="senha">Senha</label><br>
        <input type="password" name="senha" id="senha"><br>

        <input type="submit" name="entrar" value="Entrar">
    </form>

    <script>
        window.addEventListener("pageshow", function(event){
            if(event.persisted){
                window.location.reload();
            }
        });
    </script>
</body>
</html>