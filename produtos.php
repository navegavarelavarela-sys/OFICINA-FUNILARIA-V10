<?php
include("conexao.php");

if(isset($_POST['salvar'])){

    $descricao = $_POST['descricao'];
    $valor = $_POST['valor_unitario'];

    mysqli_query($conexao,"
    INSERT INTO produtos
    (descricao, valor_unitario)
    VALUES
    ('$descricao','$valor')
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Cadastro de Produtos</title>

<style>

body{
    font-family:Arial;
    background:#f4f6f9;
    padding:30px;
}

.card{
    background:white;
    padding:30px;
    border-radius:10px;
    max-width:900px;
    margin:auto;
}

input{
    width:100%;
    padding:10px;
    margin-bottom:15px;
}

button{
    background:#16a34a;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:5px;
}

table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
}

th,td{
    border:1px solid #ddd;
    padding:10px;
}

th{
    background:#1f2937;
    color:white;
}

</style>

</head>
<body>

<div class="card">

<h2>Cadastro de Produtos</h2>

<form method="POST">

<label>Descrição</label>
<input type="text" name="descricao" required>

<label>Valor Unitário</label>
<input type="number" step="0.01" name="valor_unitario" required>

<button type="submit">
💾 Salvar Produto
</button>

</form>

<table>

<tr>
<th>ID</th>
<th>Descrição</th>
<th>Valor</th>
<th>Ações</th>
</tr>

<?php

$consulta = mysqli_query($conexao,
"SELECT * FROM produtos ORDER BY descricao");

while($p = mysqli_fetch_assoc($consulta)){

?>

<tr>
<td><?= $p['id'] ?></td>
<td><?= $p['descricao'] ?></td>
<td>R$ <?= number_format($p['valor_unitario'],2,",",".") ?></td>

<td>
<a href="editar_produto.php?id=<?= $p['id'] ?>">
Editar
</a>

|

<a href="excluir_produto.php?id=<?= $p['id'] ?>"
onclick="return confirm('Excluir produto?')">
Excluir
</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>