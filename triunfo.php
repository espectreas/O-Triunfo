<?php

// criar objetos

require_once("modelo/Rei.php");

$cartas = [];

$cartas[0] = new Rei("Espadas", "https://upload.wikimedia.org/wikipedia/commons/thumb/0/03/King_of_spades_fr.svg/960px-King_of_spades_fr.svg.png");
$cartas[1] = new Rei("Copas", "https://upload.wikimedia.org/wikipedia/commons/thumb/f/fa/King_of_hearts_fr.svg/960px-King_of_hearts_fr.svg.png");
$cartas[2] = new Rei("Ouros", "https://upload.wikimedia.org/wikipedia/commons/thumb/f/f7/King_of_diamonds_fr.svg/960px-King_of_diamonds_fr.svg.png");
$cartas[3] = new Rei("Paus", "https://upload.wikimedia.org/wikipedia/commons/thumb/d/dd/King_of_clubs_fr.svg/960px-King_of_clubs_fr.svg.png");

// imprimir base do html

echo("
<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <title>O Triunfo</title>
    <link rel='preconnect' href='https://fonts.googleapis.com'>
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
    <link href='https://fonts.googleapis.com/css2?family=Mrs+Saint+Delafield&family=UnifrakturMaguntia&display=swap' rel='stylesheet'>
    <style>
        html{
            background-color: black;
            background-image: url(https://www.greenerprinter.com/blog/wp-content/uploads/2024/08/jack-hamilton-9SewS6lowEU-unsplash.jpg);
            background-repeat: no-repeat;
            background-size: cover;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        body
        {
            background-color: rgb(255, 255, 255);
            border-radius: 90px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: brown;
            padding: 120px 180px 90px 180px;
        }
        h1
        {
            font-family: 'Mrs Saint Delafield', cursive;
            font-weight: 400;
            font-style: normal;
            font-size: 120px;
            text-align: center;
            line-height: 100px;
            margin: 0 0 40px 0;
        }
        p
        {
            text-align: center;
            font-size: 30px;
            margin-top: 90px;
        }
        .cartas
        {
            display: flex;
            justify-content: center;
            align-items: center;
            width: auto;
            gap: 20px;
        }
    </style>
    
</head>

<body>
    <div class='tudo'>
        <h1>Qual dos reis é o vitorioso?</h1>
        <div class='cartas'>
");

//imprimir cartas

foreach($cartas as $carta)
{
    echo ($carta);
}

echo("</div>");

// lógica do redirect e rand

$rand = rand(0,3);
echo("<script>console.log(" . $rand . ")</script>");


$correto = $cartas[$rand];

if ($_GET["tipo"] == $correto->getTipo())
{
    echo ("<p class='resultado'>Este rei triunfou.</p>");
}
else
{
    echo ("<p class='resultado'>Este rei não triunfou.</p>");
}

echo("
    </div>
</body>

</html>");