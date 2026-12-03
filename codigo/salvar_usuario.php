<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$apelido = $_POST['apelido'];
$email = $_POST['email'];
$senha = $_POST['senha'];

$nome_arquivo = $_FILES['foto']['name'];
$caminho = "fotos/" . $nome_arquivo;
move_uploaded_file($_FILES['foto']['tmp_name'], $caminho);

$sql = "INSERT INTO usuario (nome, apelido, email, senha, foto) 
        VALUES ('$nome', '$apelido', '$email', '$senha', '$caminho')";

mysqli_query($conexao, $sql);

header("Location: index.php");
?>