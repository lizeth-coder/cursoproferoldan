<?php

print(true && true); //true papu

// Verdadero
var_dump(true && true);

// Falso
var_dump(true && false);
var_dump(false && true);
var_dump(false && false);

echo true && false; // No imprime nada
echo "<br>";
echo (int)(true && false); // Imprime 0
echo "<br>";

// Ver tipo y valor
var_dump(true && false);
echo "<br>";

// Operador OR (||)
echo (int)(true || false); // 1
echo "<br>";
echo (int)(false || false); // 0


// AND
var_dump(true || true);
echo "<hr>";
var_dump(true || false);
echo "<hr>";
var_dump(false || true);
echo "<hr>";
var_dump(false || false);
echo "<hr>";

// OR
var_dump(true || true); // Verdadero
echo "<hr>";
var_dump(true || false); // Verdadero
echo "<hr>";
var_dump(false || true); // Verdadero
echo "<hr>";
var_dump(false || false); // Falso
echo "<hr>";

// XOR
var_dump(true xor true);
echo "<hr>";
var_dump(true xor false);
echo "<hr>";
var_dump(false xor true);
echo "<hr>";
var_dump(false xor false);
echo "<hr>";

// Operador NOT
var_dump(!true); // Falso
echo "<hr>";
var_dump(!false); // Verdadero
echo "<hr>";
?>