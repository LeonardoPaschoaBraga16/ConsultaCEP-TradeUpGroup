<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <title>Página PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="flex">
    <h1>Consulta de Cep</h1>

    <h4>Olá! Insira um Cep válido no campo abaixo para consultar as informações dele!</h4>

    <div class="buttons flex">
        <input type="text" placeholder="Digite seu CEP" id="cep">
        <button onclick="consultarCep()">Enviar</button>
    </div>

    <div class="response flex">
        <div class="flex" id="resultado">

        </div>

        <div id="mapa">

        </div>
    </div>
</body>


<script src="system.js"></script>

</html>
