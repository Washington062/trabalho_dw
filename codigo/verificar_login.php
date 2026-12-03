<?php
session_start();
require_once "conexao.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuario WHERE email = '$email' AND senha = '$senha'";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {
    $dados = mysqli_fetch_assoc($resultado);
    $_SESSION['idusuario'] = $dados['idusuario'];
    $_SESSION['nome'] = $dados['nome'];
    
    header("Location: home.php");
} else {
    header("Location: index.php");
}
?>