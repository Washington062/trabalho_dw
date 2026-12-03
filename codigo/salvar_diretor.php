<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$nome = $_POST['nome_diretor'];
$pais = $_POST['pais_diretor'];

$sql = "INSERT INTO diretor (nome_diretor, pais_diretor) VALUES ('$nome', '$pais')";
mysqli_query($conexao, $sql);

header("Location: home.php");
?>