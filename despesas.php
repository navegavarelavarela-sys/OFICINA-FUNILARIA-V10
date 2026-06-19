<?php

include("conexao.php");

$sql = "SELECT * FROM navega_despesas";
$resultado = mysqli_query($conexao, $sql);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Controle de Despesas</title>

<style>

body{
    margin:0;
    font-family:Arial, Helvetica, sans-serif;
    background:#f4f6f9;
}

.topo{
    background:#1f2937;
    color:white;
    padding:20px;
}

.container{
    padding:20px;
}

.botao{
    background:#16a34a;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    border-radius:8px;
    display:inline-block;
    margin-bottom:20px;
}

.card{
    background:white;
    border-radius:12px;
    padding:20px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#1f2937;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f9f9f9;
}

</style>

</head>

<body>

<div class="topo">
    <h1>💰 Controle de Despesas</h1>
</div>

<div class="container">

<a href="nova_despesas.php" class="botao">
+ Nova Despesa
</a>

<div class="card">

<table>

<tr>
    <th>ID</th>
    <th>Data</th>
    <th>Descrição</th>
    <th>Valor</th>
    <th>Status</th>
</tr>

<?php
$total = 0;

while($linha = mysqli_fetch_assoc($resultado)){
    $total += $linha['valor'];
?>

<tr>
<td><?= $linha['id']; ?></td>
<td><?= $linha['data_compra']; ?></td>
<td><?= $linha['descricao']; ?></td>
<td>R$ <?= number_format($linha['valor'],2,",","."); ?></td>
<td><?= $linha['status']; ?></td>
</tr>

<?php } ?>
</table>

<div style="margin-top:20px;">
    <h3>
        Total do Mês:
        R$ <?= number_format($total,2,",","."); ?>
    </h3>
</div>

</table>

</div>

</div>

</body>
</html>