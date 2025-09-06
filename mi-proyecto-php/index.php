<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Calculadora con JSON y JS</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <h1>Calculadora con JSON</h1>

  <input type="number" id="numero1" placeholder="Número 1">
  <input type="number" id="numero2" placeholder="Número 2">
  <br><br>
  <button onclick="enviar('sumar')">Sumar</button>
  <button onclick="enviar('restar')">Restar</button>
  <button onclick="enviar('multiplicar')">Multiplicar</button>
  <button onclick="enviar('dividir')">Dividir</button>

  <div id="resultado" style="margin-top:20px; font-weight:bold;"></div>
</body>
</html>