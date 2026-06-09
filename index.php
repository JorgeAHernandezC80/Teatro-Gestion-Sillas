<?php
/**
 * index.php
 * Página principal del teatro. Procesa y muestra el estado de las sillas.
 * 
 * @author   Jorge Andres Hernandez Campos
 * @programa Desarrollo web con PHP - SENA
 * @evidencia Taller "Uso de formularios para transferencia"
 */

// Incluir bibliotecas
require_once 'functions_data.php';
require_once 'functions_display.php';

$mensaje = '';
$teatroSerializado = '';

// Si se envió el formulario (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recuperar el estado del teatro desde el textarea oculto
    $teatroSerializado = isset($_POST['teatro_estado']) ? $_POST['teatro_estado'] : '';
    $teatro = deserializarTeatro($teatroSerializado);
    
    // Recoger datos del formulario
    $fila    = isset($_POST['fila']) ? (int)$_POST['fila'] : 0;
    $puesto  = isset($_POST['puesto']) ? (int)$_POST['puesto'] : 0;
    $accion  = isset($_POST['accion']) ? $_POST['accion'] : '';
    
    // Validar que los campos estén completos
    if ($fila >= 1 && $fila <= 5 && $puesto >= 1 && $puesto <= 5 && !empty($accion)) {
        // Aplicar la operación (pasar por referencia modifica $teatro)
        $mensaje = aplicarOperacion($teatro, $fila, $puesto, $accion);
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['fila']) || isset($_POST['puesto']))) {
        $mensaje = "Error: Complete todos los campos (fila, puesto y acción).";
    }
    
    // Volver a serializar el teatro después de la modificación
    $teatroSerializado = serializarTeatro($teatro);
} else {
    // Primera carga: inicializar teatro
    $teatro = inicializarTeatro();
    $teatroSerializado = serializarTeatro($teatro);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Teatro - Gestión de Sillas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 30px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;
        }
        .form-group {
            margin: 15px 0;
        }
        label {
            font-weight: bold;
        }
        input, select, button {
            padding: 8px;
            margin: 5px;
            font-size: 14px;
        }
        .message {
            margin: 20px auto;
            padding: 10px;
            border-radius: 5px;
            font-weight: bold;
        }
        .error {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }
        .success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }
        button {
            background-color: #1976d2;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover {
            background-color: #1565c0;
        }
        .legend {
            margin: 20px auto;
            font-size: 14px;
            text-align: center;
        }
        .legend span {
            display: inline-block;
            width: 30px;
            padding: 5px;
            margin: 0 5px;
            font-weight: bold;
        }
    </style>
    <script>
        // Mostrar mensaje de operación no válida usando JavaScript (requerido por la evidencia)
        window.onload = function() {
            var msgDiv = document.getElementById('mensaje-sistema');
            if (msgDiv && msgDiv.innerText.includes('Operación no válida')) {
                alert(msgDiv.innerText);
            }
        };
    </script>
</head>
<body>
<div class="container">
    <h1>Gestión de Sillas del Teatro</h1>
    <p>Teatro de 5 filas x 5 sillas</p>
    
    <!-- Mostrar mensaje del sistema -->
    <?php if (!empty($mensaje)): ?>
        <div id="mensaje-sistema" class="message <?php echo (strpos($mensaje, 'exitosa') !== false) ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
    <?php endif; ?>
    
    <!-- Mostrar el teatro en forma de tabla -->
    <?php
    // Deserializamos para mostrar (por si venimos de GET o reinicio)
    $teatroMostrar = deserializarTeatro($teatroSerializado);
    mostrarTeatro($teatroMostrar);
    ?>
    
    <!-- Leyenda de colores -->
    <div class="legend">
        <strong>Leyenda:</strong>
        <span style="background-color:#c8e6c9;">L</span> = Libre
        <span style="background-color:#fff9c4;">R</span> = Reservado
        <span style="background-color:#ffcdd2;">V</span> = Vendido
    </div>
    
    <!-- Formulario para modificar una silla -->
    <h3>Modificar una silla</h3>
    <form method="POST" action="index.php">
        <!-- Textarea oculto que mantiene el estado del teatro -->
        <textarea name="teatro_estado" style="display: none;"><?php echo htmlspecialchars($teatroSerializado); ?></textarea>
        
        <div class="form-group">
            <label>Fila (1-5):</label>
            <input type="number" name="fila" min="1" max="5" required>
        </div>
        
        <div class="form-group">
            <label>Puesto (1-5):</label>
            <input type="number" name="puesto" min="1" max="5" required>
        </div>
        
        <div class="form-group">
            <label>Acción:</label>
            <select name="accion" required>
                <option value="">-- Seleccione --</option>
                <option value="comprar">Comprar</option>
                <option value="reservar">Reservar</option>
                <option value="liberar">Liberar</option>
            </select>
        </div>
        
        <button type="submit">Ejecutar</button>
        <button type="reset">Limpiar</button>
    </form>
    
    <p><small>Nota: Si la operación no es válida, el sistema mostrará una alerta (JavaScript) y un mensaje en pantalla.</small></p>
</div>
</body>
</html>