<?php
$resultado = "";
$error = "";

if(isset($_POST['pulgadas'])) {

    $pulgadas = trim($_POST['pulgadas']);

    if(is_numeric($pulgadas) && $pulgadas > 0) {
        $centi = $pulgadas * 2.54;
        $resultado = "$pulgadas pulgadas son: $centi cm";
    } else {
        $error = "Ingrese un número válido mayor que 0";
    }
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
