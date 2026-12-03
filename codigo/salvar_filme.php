<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$titulo = $_POST['titulo_filme'];
$ano = $_POST['ano_filme'];
$genero = $_POST['genero_id_genero'];
$diretor = $_POST['diretor_id_diretor'];

$plataformas = "";
if (isset($_POST['plataformas'])) {
    $plataformas = implode(", ", $_POST['plataformas']);
}

$sql = "INSERT INTO filme (titulo_filme, ano_filme, plataforma_filme, genero_id_genero, diretor_id_diretor) 
        VALUES ('$titulo', $ano, '$plataformas', $genero, $diretor)";

mysqli_query($conexao, $sql);

header("Location: home.php");
?>