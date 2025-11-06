<!DOCTYPE html> 
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Datos del Sitio Turístico</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f7; /* Fondo suave */
            text-align: center;
            margin-top: 40px;
        }
        h2 {
            color: #2c3e50;
            margin-bottom: 25px;
        }
        table {
            border-collapse: collapse;
            width: 70%;
            margin: 0 auto;
            background-color: #ffffff; /* Fondo blanco para la tabla */
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.15); /* Sombra elegante */
        }
        th, td {
            border: 1px solid #bbb;
            padding: 12px 15px;
            text-align: left;
        }
        th {
            background-color: #3498db; /* Azul encabezado */
            color: white;
            text-align: center;
        }
        tr:nth-child(even) {
            background-color: #ecf0f1; /* Gris claro para filas pares */
        }
        tr:hover {
            background-color: #d6eaf8; /* Color al pasar el mouse */
        }
        p {
            color: red;
        }
    </style>
</head>
<body>

<h2>Información del Sitio Turístico</h2>

<?php
if (isset($_GET['nombre'])) {
    $nombre = htmlspecialchars($_GET['nombre']);
    $descripcion = htmlspecialchars($_GET['descripcion']);
    $provincia = htmlspecialchars($_GET['provincia']);
    $tipo = htmlspecialchars($_GET['tipo']);
    $servicios = htmlspecialchars($_GET['servicios']);
    $imagen = htmlspecialchars($_GET['imagen']);
    $correo = htmlspecialchars($_GET['correo']);
    $fecha = htmlspecialchars($_GET['fecha']);

    echo "<table>
            <tr><th>Campo</th><th>Valor</th></tr>
            <tr><td><strong>Nombre del sitio turístico</strong></td><td>$nombre</td></tr>
            <tr><td><strong>Descripción</strong></td><td>$descripcion</td></tr>
            <tr><td><strong>Provincia</strong></td><td>$provincia</td></tr>
            <tr><td><strong>Tipo de turismo</strong></td><td>$tipo</td></tr>
            <tr><td><strong>Servicios disponibles</strong></td><td>$servicios</td></tr>
            <tr><td><strong>Imagen representativa</strong></td><td>$imagen</td></tr>
            <tr><td><strong>Correo de contacto</strong></td><td>$correo</td></tr>
            <tr><td><strong>Fecha de registro</strong></td><td>$fecha</td></tr>
          </table>";
} else {
    echo "<p>No se recibieron datos.</p>";
}
?>

</body>
</html>
