<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="estetica.css">
</head>
<body class="container mt-5">
    <h2>Cadastrar Usuário</h2>
    <form action="salvar_usuario.php" method="post" enctype="multipart/form-data">
        Nome: <br>
        <input type="text" name="nome" class="form-control" required> <br>
        Apelido: <br>
        <input type="text" name="apelido" class="form-control" required> <br>
        E-mail: <br>
        <input type="text" name="email" class="form-control" required> <br>
        Senha: <br>
        <input type="password" name="senha" class="form-control" required> <br>
        Foto: <br>
        <input type="file" name="foto" class="form-control" required> <br>

        <input type="submit" value="Cadastrar" class="btn btn-success">
    </form>
</body>
</html>