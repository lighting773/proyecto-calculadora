<?php
// leer entrada JSON
// {"numero1":5,"numero2":3,"operacion":"sumar"}
header("Content-Type: application/json");
$data = json_decode(file_get_contents("php://input"), true);

$numero1 = $data["numero1"] ?? 0;
$numero2 = $data["numero2"] ?? 0;
$operacion = $data["operacion"] ?? "";
$resultado = null;

if (!is_numeric($numero1) || !is_numeric($numero2)) {
    echo json_encode(["mensaje" => " Ingrese números válidos"]);
    exit;
}

switch ($operacion) {
    case "sumar":
        $resultado = $numero1 + $numero2;
        break;
    case "restar":
        $resultado = $numero1 - $numero2;
        break;
    case "multiplicar":
        $resultado = $numero1 * $numero2;
        break;
    case "dividir":
        $resultado = ($numero2 != 0) ? $numero1 / $numero2 : "Error: división por cero";
        break;
    default:
        $resultado = "Operación no válida";
}

// devolvemos JSON
echo json_encode([
    "operacion" => $operacion,
    "numero1" => $numero1,
    "numero2" => $numero2,
    "resultado" => $resultado,
    "mensaje" => "El resultado de $operacion es: $resultado"
]);
exit;
?>