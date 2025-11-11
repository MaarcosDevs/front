<!DOCTYPE html>
<html lang="es-ES">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php
include 'backend.php';

function mostrarMapaHTML($mapa) {
    $html = '<table class="mapa">';
    
    foreach ($mapa as $fila) {
        $html .= '<tr>';
        foreach ($fila as $casilla) {
            switch ($casilla) {
                case 'C':
                    $value = 'Corral';
                    break;
                case 'Q':
                    $value = 'ImpactoCorral';
                    break;
                case '0':
                    $value = 'Terreno';
                    break;
                case 'X':
                    $value = 'ImpactoTerreno';
                    break;
                case '~':
                    $value = 'Atmosfera';
                    break;
                case 'S':
                    $value = 'ImpactoAtmosfera';
                    break;
                default:
                    $value = 'Desconocido';
            }

            $html .= '<td class="'.$value.'"></td>';
        }
        $html .= '</tr>';
    }
    $html .= '</table>';
    return $html;
}

echo "<h1>🌌 Mapa original de Capra Majoris</h1><br>";

echo mostrarMapaHTML($capraMajoris);

echo "<br><br><br><h1>💥 Corrales	quesificados</h1><br>";

$mapaAfectados = corralesAfectadas($capraMajoris,$impacts);

echo mostrarMapaHTML($mapaAfectados);

$arrayCabrasDesodorante = calcuarDesodorante($mapaAfectados);

echo "🐐 Cabras	afectadas: <strong>".formatearNumero($arrayCabrasDesodorante[0]) ."</strong><br>"."🥛 Litros	de	desodorante	anticheddar: <strong>" .  formatearNumero($arrayCabrasDesodorante[1]) ." L </strong><br><br><br>";

$mapaAfectadosTodos = zonasAfectadas($capraMajoris,$impacts);

echo "<br><h1>🔧 Mapa	de	daños	totales</h1><br>";  

echo mostrarMapaHTML($mapaAfectadosTodos);

$dineroDanos = calcularDanos($mapaAfectadosTodos); echo "💸 Coste	total	de	limpieza: <strong>".formatearNumero($dineroDanos)." €</strong><br>";

$totalAtmosferaLimpia = calcularAtomosefraLimpia($mapaAfectadosTodos);

$totalAtmosferaAfectada = calcularAtomosefraAfectada($mapaAfectadosTodos);

$totalAtmosfera = $totalAtmosferaAfectada + $totalAtmosferaLimpia;

$recaudacionONG = calcularRecaudacionONG($totalAtmosferaAfectada,$totalAtmosfera); echo "🐟 Recaudación	ONG	Cocineros	Cósmicos: <strong>" .formatearNumero($recaudacionONG)." €</strong><br>";

$beneficio = calcularBeneficio($recaudacionONG , $dineroDanos);echo "🧾 Daños	netos	estimados: <strong>" . formatearNumero($beneficio)." €</strong>";

?>
</body>
</html>