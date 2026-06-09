<?php
/**
 * functions_display.php
 * Capa de presentación: mostrar el teatro en el navegador
 * 
* @author   Jorge Andres Hernandez Campos
 * @programa Desarrollo web con PHP - SENA
 * @evidencia Taller "Uso de formularios para transferencia"
 */

/**
 * Muestra el teatro como una tabla HTML 5x5 con los estados de las sillas
 * @param array $teatro Matriz 5x5
 */
function mostrarTeatro($teatro) {
    echo '<table border="1" cellpadding="10" cellspacing="0" style="border-collapse: collapse; margin: 20px auto;">';
    echo '<caption><strong>Estado del Teatro</strong></caption>';
    
    // Encabezado con números de puesto
    echo '<tr>';
    echo '<th>Fila/Puesto</th>';
    for ($p = 1; $p <= 5; $p++) {
        echo "<th>Puesto $p</th>";
    }
    echo '</tr>';
    
    // Filas del teatro
    for ($f = 0; $f < 5; $f++) {
        echo '<tr>';
        echo "<th>Fila " . ($f + 1) . "</th>";
        for ($p = 0; $p < 5; $p++) {
            $estado = $teatro[$f][$p];
            // Asignar color de fondo según estado
            $color = '';
            if ($estado == 'L') $color = '#c8e6c9'; // verde claro (libre)
            if ($estado == 'R') $color = '#fff9c4'; // amarillo (reservado)
            if ($estado == 'V') $color = '#ffcdd2'; // rojo claro (vendido)
            echo "<td style='background-color: $color; text-align: center; font-weight: bold;'>$estado</td>";
        }
        echo '</tr>';
    }
    echo '</table>';
}
?>