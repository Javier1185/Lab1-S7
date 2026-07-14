<?php
$resultado = "";
$error = "";

if(isset($_POST["nombre"]) && isset($_POST["edad"])) {

    $nom = trim($_POST["nombre"]);
    $edad = trim($_POST["edad"]);

    // Sanitización + normalización
    $nom = htmlspecialchars($nom);
    $nom = strtoupper($nom);

    if(!empty($nom) && is_numeric($edad)) {

        $resultado = "El nombre es: $nom";

        if($edad > 18) {
            $resultado .= "<br>Usted puede votar en las próximas elecciones 2028";
        } else {
            $resultado .= "<br>Usted no es mayor de edad";
        }

    } else {
        $error = "Datos inválidos";
    }

} else {
    $error = "Faltan datos";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Resultado</h2>

    <?php if($resultado !== ""): ?>
        <p class="resultado"><?php echo $resultado; ?></p>
    <?php endif; ?>

    <?php if($error !== ""): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <a href="index.html" class="btn">Volver</a>
</div>

</body>
</html>