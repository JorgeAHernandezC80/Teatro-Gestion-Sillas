# Teatro - Gestión de Sillas

**Evidencia Taller:** Uso de formularios para transferencia  
**Programa:** Desarrollo web con PHP — SENA  
**Autor:** Jorge Andres Hernandez Campos  

## Descripción

Aplicación web en PHP puro que simula la gestión de sillas de un teatro de 5×5.  
Permite **comprar**, **reservar** y **liberar** sillas, manteniendo el estado entre  
peticiones mediante un campo oculto serializado (sin base de datos ni sesiones).

## Estructura del proyecto

| Archivo                 | Función                                                       |
| `index.php`             | Controlador principal y vista HTML                            |
| `functions_data.php`    | Capa de datos: inicializar, serializar, deserializar y operar |
| `functions_display.php` | Capa de presentación: renderizar la tabla HTML                |

## Estados de las sillas

| Código | Estado    | Color    |
|  `L`   | Libre     | Verde    |
|  `R`   | Reservado | Amarillo |
|  `V`   | Vendido   | Rojo     |

## Cómo ejecutar

1. Copiar la carpeta en `C:\laragon\www\teatro\`
2. Iniciar Laragon
3. Abrir el navegador en `http://teatro.test` o `http://localhost/teatro`
