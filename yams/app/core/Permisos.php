<?php
/**
 * Permisos por rol (ajustes 14 y 15 de la cotización).
 *
 * Los empleados (rol Operador) consultan y registran información, pero no
 * eliminan registros. También pueden editar clientes. Las demás ediciones
 * quedan a cargo del Administrador.
 * Las vistas usan yams_puede_modificar() para ocultar los botones y los
 * controladores llaman a Controller::soloAdministrador() para impedirlo en el
 * servidor aunque alguien llame la ruta directamente.
 */

function yams_rol(): string
{
    return $_SESSION['user']['role'] ?? '';
}

function yams_puede_modificar(): bool
{
    return yams_rol() === 'Administrador';
}

function yams_puede_editar_clientes(): bool
{
    return in_array(yams_rol(), ['Administrador', 'Operador'], true);
}

/** El Operador también edita los datos de instructores; eliminar sigue siendo del Administrador. */
function yams_puede_editar_instructores(): bool
{
    return in_array(yams_rol(), ['Administrador', 'Operador'], true);
}

/** Los recuadros de totales de Pagos y Egresos solo los ve el Administrador. */
function yams_puede_ver_totales(): bool
{
    return yams_rol() === 'Administrador';
}
