<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<style>

body{
font-family:Arial;
background:#f5f5f5;
margin:0;
}

.topo{
background:#1f2937;
color:white;
padding:20px;
}

.menu{
display:flex;
gap:15px;
padding:20px;
flex-wrap:wrap;
}

.card{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 2px 10px rgba(0,0,0,.1);
width:220px;
text-align:center;
}

.card a{
text-decoration:none;
font-weight:bold;
color:#1f2937;
}

</style>

</head>

<body>

<div class="topo">
<h1>Sistema Oficina JNV</h1>
</div>

<div class="menu">

<div class="card">
<a href="clientes.php">👥 Clientes</a>
</div>

<div class="card">
<a href="fornecedores.php">🚚 Fornecedores</a>
</div>

<div class="card">
<a href="funcionarios.php">👨‍🔧 Funcionários</a>
</div>

<div class="card">
<a href="produtos.php">📦 Produtos</a>
</div>

<div class="card">
<a href="nova_despesa.php">💰 Nova Despesa</a>
</div>

<div class="card">
<a href="despesas.php">📋 Despesas</a>
</div>

<div class="card">
<a href="faturamento.php">📈 Faturamento</a>
</div>

<div class="card">
<a href="orcamentos.php">📄 Orçamentos</a>
</div>

<div class="card">
<a href="ordens_servico.php">🔧 Ordens de Serviço</a>
</div>

<div class="card">
<a href="fluxo_caixa.php">💵 Fluxo de Caixa</a>
</div>


</div>

</body>
</html>