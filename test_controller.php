<?php
// Silenciar warnings de sesión para la prueba en consola
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);

// Simulamos una sesión vacía antes de requerir el controlador
$_SESSION = [];

require_once 'controller.php';

echo "=== INICIANDO PRUEBAS DEL METODO jugar() ===\n\n";

$controlador = new Controller();

// Obtener puntaje inicial
$puntajeInicial = $_SESSION['puntaje'] ?? 2000;
echo "Puntaje Inicial: $puntajeInicial\n";

// Ejecutamos la función jugar 5 veces para ver cómo se comporta
for ($i = 1; $i <= 5; $i++) {
    // Obtener el puntaje antes de jugar desde la sesión (o el valor por defecto de 2000)
    $puntajeAntes = isset($_SESSION['puntaje']) ? $_SESSION['puntaje'] : 2000;
    
    // Ejecutamos el método a probar
    $controlador->jugar();
    
    // Obtenemos los resultados de la sesión (donde el método guarda sus datos)
    $numeros = $_SESSION['numeros'];
    $resultado = $_SESSION['resultado'];
    $puntajeNuevo = $_SESSION['puntaje'];
    
    echo "Intento #$i:\n";
    echo "- Numeros que salieron: [" . implode(", ", $numeros) . "]\n";
    echo "- Resultado evaluado: $resultado\n";
    
    // Verificamos si la lógica matemática se cumplió
    if ($resultado === 'Ganaste') {
        if ($puntajeNuevo == ($puntajeAntes + 200)) {
            echo "- [TEST PASSED] El puntaje sumó 200 correctamente. (Nuevo puntaje: $puntajeNuevo)\n";
        } else {
            echo "- [TEST FAILED] El puntaje no sumó 200.\n";
        }
    } else {
        if ($puntajeNuevo == ($puntajeAntes - 10)) {
            echo "- [TEST PASSED] El puntaje restó 10 correctamente. (Nuevo puntaje: $puntajeNuevo)\n";
        } else {
            echo "- [TEST FAILED] El puntaje no restó 10.\n";
        }
    }
    echo "----------------------------------------\n";
}

echo "=== FIN DE LAS PRUEBAS ===\n";
?>
