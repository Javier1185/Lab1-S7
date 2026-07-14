<?php
$resultado = "";
$error = "";

if(isset($_POST['radio'])) {

    $radio = trim($_POST['radio']);

    if(is_numeric($radio) && $radio > 0) {
        $area = pi() * pow($radio, 2);
        $resultado = $area;
    } else {
        $error = "Número inválido";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>

<div class="container">

    <h2>Resultado</h2>

    <?php if($resultado): ?>
        <p class="resultado">El área es: <?php echo $resultado; ?></p>
    <?php endif; ?>

    <?php if($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <a href="index.html" class="btn">Volver</a>

</div>

</body>
</html>