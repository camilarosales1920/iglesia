<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conteo de Asistencia</title>
    <link rel="stylesheet" href="css/asistencia.css">
</head>
<body>

    <h1>Conteo de Asistencia al Evento</h1>

    <div class="container">
        <button onclick="sumar('hombres')">👨 Hombres</button>
        <button onclick="sumar('mujeres')">👩 Mujeres</button>
        <button onclick="sumar('ninos')">👦 Niños</button>
        <button onclick="sumar('ninas')">👧 Niñas</button>
    </div>

    <div class="resultados">
        <p>Hombres: <span id="hombres">0</span></p>
        <p>Mujeres: <span id="mujeres">0</span></p>
        <p>Niños: <span id="ninos">0</span></p>
        <p>Niñas: <span id="ninas">0</span></p>
        <hr>
        <p><strong>Total: <span id="total">0</span></strong></p>
    </div>

    <button class="reset" onclick="resetear()">🔄 Reiniciar</button>

    <script src="asistencia.js"></script>
</body>
</html>
