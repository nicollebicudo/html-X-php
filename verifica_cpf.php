<!DOCTYPE html>
<html lang="en">
<head>
<title>Projeto CPF</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
   <style>
    .valido
    {
        color: green;
        background-color: rgb(255, 255, 255);
        text-align: left;
        padding-left: 50px;
        padding-top: 50px;
        padding-bottom: 50px;
        font-size: 30pt;
        border-style: solid;
    }
    .invalido
    {
        color: red;
        background-color: rgb(255, 255, 255);
        text-align: left;
        padding-left: 50px;
        padding-top: 50px;
        padding-bottom: 50px;
        font-size: 30pt;
        border-style: solid;
    }

    .p {
    background-color: rgb(87, 148, 68);
    color: rgb(233, 233, 215);
    text-align: center;
    padding-left: 50px;
    padding-top: 50px;
    padding-bottom: 50px;
  }
    </style>
</head>
<body>
<div class='p'>
        <h1><strong>PROJETO PAW</strong></h1><br>
        <h4>Verificador de CPF</h4> 
    </div>
<?php
   $cpf = $_GET['cpf']; 

   
   if (strlen($cpf) != 11)
    {
        echo "<div class='invalido'>CPF $cpf INVALIDO</div>";
        exit;
    }

    

    $soma1 = 0;
    for ($x = 0; $x < 9; $x++) {
        $soma1 += (int) $cpf[$x] * (10 - $x);
    }
    $resto1 = $soma1 % 11;
    if ($resto1 < 2) {
        $resto1 = 0;
    } else {
        $resto1 = 11 - $resto1;
    }

    
    $soma2 = 0;
    for ($x = 0; $x < 10; $x++) {
        $soma2 += (int) $cpf[$x] * (11 - $x);
    }
    $resto2 = $soma2 % 11;
    if ($resto2 < 2) {
        $resto2 = 0;
    } else {
        $resto2 = 11 - $resto2;
    }

   
    if ($resto1 == (int) $cpf[9] && $resto2 == (int) $cpf[10]) {
        echo "<div class='valido'>CPF $cpf VALIDO!</div>";
    } else {
        echo "<div class='invalido'>CPF $cpf INVALIDO</div>";
    }

    ?>
</body>
</html>
