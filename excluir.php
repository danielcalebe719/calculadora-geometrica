<?php

include("conexao.php");

$id = $_GET['id'];

$sql = "DELETE FROM historico_calculos
WHERE id = '$id'";

mysqli_query($conexao,$sql);

header("Location:index.php");

?>