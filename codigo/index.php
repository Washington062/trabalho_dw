<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="estetica.css">
</head>
<body class="container mt-5">
    <h2>Login</h2>
    <form action="verificar_login.php" method="post">
        E-mail: <br>
        <input type="text" name="email" class="form-control" required> <br>
        Senha: <br>
        <input type="password" name="senha" class="form-control" required> <br>

        <input type="submit" value="Logar" class="btn btn-primary">
        <a href="form_usuario.php" class="btn btn-link">Não tem conta? Crie agora!</a>
    </form>
</body>
</html>