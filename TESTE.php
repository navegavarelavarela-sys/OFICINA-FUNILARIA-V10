<?php
include("conexao.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Nova Despesa</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    padding:30px;
}

.card{
    max-width:700px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

input, select{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
}

button{
    background:#16a34a;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:5px;
    cursor:pointer;
}
</style>

</head>
<body>

<div class="card">

<h2>Nova Despesa</h2>

<form action="salva_despesas.php" method="POST">

<label>Data</label>
<input type="date" name="data_compra" required>

<label>Descrição</label>
<input type="text" name="descricao" required>

<label>Categoria</label>
<select name="categoria">
    <option>Peças</option>
    <option>Tinta</option>
    <option>Ferramentas</option>
    <option>Energia</option>
    <option>Aluguel</option>
    <option>Outros</option>
</select>

<label>Valor</label>
<input type="number" step="0.01" name="valor" required>

<label>Status</label>
<select name="status">
    <option>Pago</option>
    <option>Pendente</option>
</select>

<button type="submit">
Salvar Despesa
</button>

</form>

</div>

</body>
</html>