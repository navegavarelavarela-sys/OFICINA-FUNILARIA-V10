<?php

include("conexao.php");

$data = $_POST['data_compra'];
$descricao = $_POST['descricao'];
$categoria = $_POST['categoria'];
$valor = $_POST['valor'];
$status = $_POST['status'];

$sql = "INSERT INTO navega_despesas
(data_compra, descricao, categoria, valor, status)
VALUES
('$data','$descricao','$categoria','$valor','$status')";

mysqli_query($conexao, $sql);

header("Location: despesas.php");
exit;

?>