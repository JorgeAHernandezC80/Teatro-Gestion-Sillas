<?php
/**
 * functions_data.php
 * Capa de datos: procesamiento del arreglo de sillas
 * 
 * @author   Jorge Andres Hernandez Campos
 * @programa Desarrollo web con PHP - SENA
 * @evidencia Taller "Uso de formularios para transferencia"
 */

/**
 * Crea una matriz 5x5 con todas las sillas en estado libre (L)
 * @return array Matriz de 5 filas x 5 columnas
 */
function inicializarTeatro() {
    $teatro = [];
    for ($fila = 0; $fila < 5; $fila++) {
        for ($puesto = 0; $puesto < 5; $puesto++) {
            $teatro[$fila][$puesto] = 'L'; // L = Libre
        }
    }
    return $teatro;
}

/**
 * Convierte una matriz (teatro) en una cadena para almacenar en textarea oculto
 * Formato: fila0:estado,estado,estado,estado,estado|fila1:... etc.
 * @param array $teatro Matriz 5x5
 * @return string Cadena serializada
 */
function serializarTeatro($teatro) {
    $partes = [];
    foreach ($teatro as $fila) {
        $partes[] = implode(',', $fila);
    }
    return implode('|', $partes);
}

/**
 * Convierte una cadena serializada de vuelta a matriz
 * @param string $cadena Cadena en formato definido en serializarTeatro()
 * @return array Matriz 5x5
 */
function deserializarTeatro($cadena) {
    if (empty($cadena)) {
        return inicializarTeatro();
    }
    $filas = explode('|', $cadena);
    $teatro = [];
    foreach ($filas as $fila) {
        $teatro[] = explode(',', $fila);
    }
    return $teatro;
}

/**
 * Aplica una operación sobre una silla específica si es válida
 * @param array $teatro Matriz original (por referencia)
 * @param int $fila Número de fila (1 a 5)
 * @param int $puesto Número de puesto (1 a 5)
 * @param string $accion 'comprar', 'reservar' o 'liberar'
 * @return string Mensaje de resultado o error
 */
function aplicarOperacion(&$teatro, $fila, $puesto, $accion) {
    $filaIndex = $fila - 1;
    $puestoIndex = $puesto - 1;
    
    // Validar rango
    if ($filaIndex < 0 || $filaIndex >= 5 || $puestoIndex < 0 || $puestoIndex >= 5) {
        return "Error: Fila o puesto fuera de rango (1-5).";
    }
    
    $estadoActual = $teatro[$filaIndex][$puestoIndex];
    
    // Reglas de negocio
    if ($accion === 'comprar') {
        if ($estadoActual === 'L' || $estadoActual === 'R') {
            $teatro[$filaIndex][$puestoIndex] = 'V';
            return "Compra exitosa en fila $fila, puesto $puesto.";
        } else {
            return "Operación no válida: El puesto ya está VENDIDO (V).";
        }
    }
    
    if ($accion === 'reservar') {
        if ($estadoActual === 'L') {
            $teatro[$filaIndex][$puestoIndex] = 'R';
            return "Reserva exitosa en fila $fila, puesto $puesto.";
        } else {
            return "Operación no válida: Solo se puede reservar un puesto LIBRE (L).";
        }
    }
    
    if ($accion === 'liberar') {
        if ($estadoActual === 'R') {
            $teatro[$filaIndex][$puestoIndex] = 'L';
            return "Liberación exitosa en fila $fila, puesto $puesto.";
        } else {
            return "Operación no válida: Solo se puede liberar un puesto RESERVADO (R).";
        }
    }
    
    return "Acción desconocida.";
}
?>