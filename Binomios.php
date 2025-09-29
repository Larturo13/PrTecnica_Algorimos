<?php
function factorial($n) {
    if ($n <= 1) {
        return 1;
    }
    return $n * factorial($n - 1);
}
function combinatoria($n, $k) {
    return factorial($n) / (factorial($k) * factorial($n - $k));
}

function binomio($n){
    $resultado = "";
    for ($k = 0; $k <= $n; $k++) {
        $coeficiente = combinatoria($n, $k);
        
        $parteA = ($n - $k) > 0 ? "a" . ($n - $k > 1 ? "^" . ($n - $k) : "") : "";
        $parteB = ($k > 0) ? "b" . ($k > 1 ? "^" . $k : "") : "";

        $signo = ($k == 0) ? "" : " + ";

        $resultado .= $signo . $coeficiente . $parteA . $parteB;
    }
    return $resultado;
}

echo "Ingrese la potencia n del binomio (a+b)^n: ";
$handle = fopen("php://stdin", "r");
$n = intval(fgets($handle));

echo "(a+b)^$n = " . binomio($n) . "\n";
?>