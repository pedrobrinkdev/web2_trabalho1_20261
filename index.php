<?php
$nm = "";
$saborp = "";
$bordaR = "Não";
$bebida = [];
$vlsaborpizza = 0;
$vltotalapagar = 0;

if ($_SERVER["REQUEST_METHOD"] == 'POST') {

  $nm = $_POST['nome'];
  $saborp = $_POST['saborpizza'];
  $bordaR = $_POST['bordaR'] ?? "Não";
  $bebida = $_POST['bebida'] ?? [];

  // Valor da pizza
  if ($saborp == "Mussarela") {
    $vlsaborpizza = 50;
  } 
  elseif ($saborp == "Calabresa") {
    $vlsaborpizza = 52;
  } 
  elseif ($saborp == "Portuguesa") {
    $vlsaborpizza = 60;
  }

  $vltotalapagar = $vlsaborpizza;

  // Borda recheada
  if ($bordaR == "Sim") {
    $vltotalapagar += 5;
  }

  // Bebidas
  foreach ($bebida as $b) {

    if ($b == "Refrigerante Lata") {
      $vltotalapagar += 8;
    }

    elseif ($b == "Refrigerante 2L") {
      $vltotalapagar += 20;
    }

    elseif ($b == "Agua") {
      $vltotalapagar += 5;
    }

  }
}
?>

<!DOCTYPE html>
<html lang="PT-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PizzaManeira</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<form action="#" method="POST">

<h1>PizzaManeira</h1>
<h2>Novo Pedido</h2>

<label><b>Seu Nome:</b></label>
<br>

<input type="text" name="nome" placeholder="Ex: Seu nome" value="<?= $nm ?>" required>

<br><br>

<label><b>Escolha o sabor da pizza:</b></label>
<br>

<select name="saborpizza">

<option value="Mussarela" <?= $saborp == "Mussarela" ? "selected" : "" ?>>
Mussarela - R$ 50,00
</option>

<option value="Calabresa" <?= $saborp == "Calabresa" ? "selected" : "" ?>>
Calabresa - R$ 52,00
</option>

<option value="Portuguesa" <?= $saborp == "Portuguesa" ? "selected" : "" ?>>
Portuguesa - R$ 60,00
</option>

</select>

<br><br>

<div class="grupo-radio">

<label><b>Borda Recheada:</b></label>

<div class="opcao-radio">
<input type="radio" name="bordaR" value="Não" <?= $bordaR == "Não" ? "checked" : "" ?>> Não
</div>

<div class="opcao-radio">
<input type="radio" name="bordaR" value="Sim" <?= $bordaR == "Sim" ? "checked" : "" ?>> Sim (+ R$ 5,00)
</div>

</div>

<br>

<div class="grupo-checkbox">

<label><b>Bebidas (você pode escolher mais de uma):</b></label>

<div class="opcao-checkbox">
<input type="checkbox" name="bebida[]" value="Refrigerante Lata"
<?= in_array("Refrigerante Lata", $bebida) ? "checked" : "" ?>>
Refrigerante Lata - R$ 8,00
</div>

<div class="opcao-checkbox">
<input type="checkbox" name="bebida[]" value="Refrigerante 2L"
<?= in_array("Refrigerante 2L", $bebida) ? "checked" : "" ?>>
Refrigerante 2L - R$ 20,00
</div>

<div class="opcao-checkbox">
<input type="checkbox" name="bebida[]" value="Agua"
<?= in_array("Agua", $bebida) ? "checked" : "" ?>>
Água 500ml - R$ 5,00
</div>

</div>

<br>

<input type="submit" value="Finalizar Pedido">

</form>

<?php if ($_SERVER["REQUEST_METHOD"] == 'POST'): ?>

<div class="resumo">

<h3>Resumo do Pedido</h3>

<p><b>Nome:</b> <?= $nm ?></p>

<p><b>Sabor da pizza:</b> <?= $saborp ?> (R$ <?= $vlsaborpizza ?>,00)</p>

<p><b>Borda recheada:</b> <?= $bordaR ?> <?= $bordaR == "Sim" ? "(+ R$ 5,00)" : "" ?></p>

<p><b>Bebidas:</b>
<?= !empty($bebida) ? implode(', ', $bebida) : "Nenhuma" ?>
</p>

<p><b>Total a pagar:</b> R$ <?= $vltotalapagar ?>,00</p>

</div>

<?php endif; ?>

</div>

</body>
</html>