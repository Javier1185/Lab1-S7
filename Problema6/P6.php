<?php

if(isset($_POST["num1"], $_POST["num2"], $_POST["operacion"])) {

    $num1 = (float) $_POST["num1"];
    $num2 = (float) $_POST["num2"];
    $op = $_POST["operacion"];

    switch($op) {
        case "suma":
            echo $num1 + $num2;
            break;
        case "resta":
            echo $num1 - $num2;
            break;
        case "multiplicacion":
            echo $num1 * $num2;
            break;
        case "división":
            echo $num1 / $num2;
            break;
        default:
            echo "Error";
    }

}
?>