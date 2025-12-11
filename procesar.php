<?php
$Nombre = $_POST["Nombre"];
$Correo = $_POST["Correo"];
$Comentario = $_POST["comentario"];

echo "
<html>
<head>
  <title>¡Mensaje Recibido!</title>
  <link rel='stylesheet' href='style.css'>
</head>
<body>
  <div class='formulario'>
    <h2>¡Gracias, $Nombre!</h2>
    <p>Ya estás registrado en nuestra página.</p>
    <p>
      <strong>Nombre:</strong> $Nombre <br>
      <strong>Correo:</strong> $Correo <br>
      <strong>Comentario:</strong> $Comentario <br>
    </p>
  </div>
</body>
</html>
";
?>