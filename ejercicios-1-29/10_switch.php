<?php

// Switch para múltiples casos

$opcionDia = 5;

switch ($opcionDia) {
    case 1:
        echo "Lunes";
        break;
    case 2:
        echo "Martes";
        break;
    case 3:
        echo "Miércoles";
        break;
    case 4:
        echo "Jueves";
        break;
    case 5:
        echo "Viernes";
        break;
    case 6:
        echo "Sábado";
        break;
    case 7:
        echo "Domingo";
        break;
    default:
        echo "Día no válido";
        break;
}



// 3. SWITCH (Evaluación de casos específicos)
$colorSeleccionado = "rojo";

switch ($colorSeleccionado) {
    case "azul":
        echo "El color es azul";
        break; // Importante el break para evitar fallthrough
    case "rojo":
        echo "Color rojo seleccionado";
        break;
    default:
        echo "Color desconocido";
}
echo "<hr>";



?>