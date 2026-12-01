<?php
$puedeEditarCliente = yams_puede_editar_clientes();
$puedeEliminarCliente = yams_puede_modificar();
?>

<!--  Panel Clientes  -->
<div class="card yams-panel">
<div class="yams-panel-header">
  <h2 class="yams-panel-title"><i class="fas fa-address-book"></i>Clientes</h2>

<div class="yams-toolbar-actions">

  <div class="d-flex align-items-center gap-2">
    <label for="filtroTipoClaseClientes" class="form-label mb-0 fw-semibold">
      Tipo de clase:
    </label>

    <select id="filtroTipoClaseClientes" class="form-select">
      <option value="">Todos</option>
      <?php foreach (($tipos ?? []) as $tipoFiltro): ?>
        <option value="<?= htmlspecialchars($tipoFiltro["nombre"] ?? "") ?>">
          <?= htmlspecialchars($tipoFiltro["nombre"] ?? "") ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="d-flex align-items-center gap-2">
    <label for="filtroEstadoPagoClientes" class="form-label mb-0 fw-semibold">
      Estado de pago:
    </label>

    <select id="filtroEstadoPagoClientes" class="form-select">
      <option value="">Todos</option>
      <option value="Pagado">Pagado</option>
      <option value="Por Vencer">Por Vencer</option>
      <option value="Vencido">Vencido</option>
      <option value="Sin registro">Sin registro</option>
    </select>
  </div>

  <button type="button" class="btn btn-primary btn-tabla-nuevo" onclick="showAddClientModal()">
    <i class="fas fa-plus me-1"></i> Nuevo Cliente
  </button>
</div>

</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="tablaClientes">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Tipo de Clase</th>
                        <th>Fecha Registro</th>
                        <th>Estado Pago</th>
                        <th>Días Restantes</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($clientes) && is_array($clientes)): ?>
                        <?php
                        // Filas compactas: con miles de clientes cada byte de sangría se repite
                        // miles de veces en la página (ajuste 21).
                        foreach ($clientes as $c):
                            $id         = (int)$c["id"];
                            $nombre     = htmlspecialchars($c["nombre"] ?? '');
                            $telefono   = htmlspecialchars($c["telefono"] ?? '');
                            $estadoPago = $c["estado_pago"] ?? "Sin registro";
                            $estadoHtml = htmlspecialchars($estadoPago);
                            if ($estadoPago === "Sin registro" || $c["dias_restantes"] === null) {
                                $diasHtml = '<span class="text-muted">--</span>';
                            } else {
                                $dias = (int)$c["dias_restantes"];
                                $estadoDias = $dias < 0 ? 'Vencido' : ($dias <= 5 ? 'Por Vencer' : 'Pagado');
                                $diasHtml = '<span class="yams-dias-pago fw-bold" data-estado-visual="' . $estadoDias . '">' . $dias . '</span>';
                            }
                        ?>
<tr><td><?= $id ?></td><td><?= $nombre ?></td><td><?= $telefono ?></td><td><?= htmlspecialchars($c["tipo_clase"] ?? '') ?></td><td><?= htmlspecialchars($c["fecha_registro"] ?? '') ?></td><td data-search="<?= $estadoHtml ?>"><span class="badge yams-estado" data-estado-visual="<?= $estadoHtml ?>"><?= $estadoHtml ?></span></td><td><?= $diasHtml ?></td><td><?php if ($puedeEditarCliente): ?><button type="button" class="btn btn-sm btn-tabla-accion btn-tabla-editar btn-edit" aria-label="Editar" data-id="<?= $id ?>"><i class="fa-solid fa-pen" aria-hidden="true"></i></button> <?php endif; ?> <?php if ($puedeEliminarCliente): ?> <button type="button" class="btn btn-sm btn-tabla-accion btn-tabla-eliminar btn-delete" aria-label="Eliminar" data-id="<?= $id ?>"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button> <?php endif; ?><button type="button" class="btn btn-sm btn-tabla-accion btn-tabla-horarios btn-horarios" data-id="<?= $id ?>" title="Ver días y horarios" aria-label="Ver días y horarios"><i class="fa-regular fa-clock" aria-hidden="true"></i></button><?php if ($telefono !== ''): ?> <button type="button" class="btn btn-sm btn-tabla-accion btn-tabla-whatsapp btn-reminder" data-telefono="<?= $telefono ?>" data-estado="<?= $estadoHtml ?>" data-cliente="<?= $nombre ?>" title="Enviar recordatorio por WhatsApp" aria-label="Enviar recordatorio por WhatsApp"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></button><?php endif; ?></td></tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                No hay clientes registrados.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Ver días y horarios del cliente -->
<div class="modal fade" id="modalVerHorariosCliente" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Días y horarios de:
          <span id="horarioClienteNombre" class="fw-bold"></span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-sm table-hover mb-0">
            <thead>
              <tr>
                <th>Día</th>
                <th>Hora</th>
              </tr>
            </thead>
            <tbody id="horariosClienteBody">
              <tr>
                <td colspan="2" class="text-center text-muted">
                  Sin horarios asignados
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          Cerrar
        </button>
      </div>
    </div>
  </div>
</div>

<?php include "app/views/clientes/form.php"; ?>

<!-- jQuery (requerido antes que DataTables) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>


<script>
$(document).ready(function() {
  // Paginación + scroll interno con encabezado fijo (ver YamsTabla en app.core.js)
  const tabla = YamsTabla.init('#tablaClientes');

  // Filtro por Tipo de Clase
  $('#filtroTipoClaseClientes').on('change', function() {
    const tipoClase = $.fn.dataTable.util.escapeRegex($(this).val());

    // Columna 3 = Tipo de Clase
    tabla.column(3).search(tipoClase ? '^' + tipoClase + '$' : '', true, false).draw();
  });

  // Filtro por Estado de Pago (también lo usa el Dashboard al redirigir)
  // Columna 5 = Estado Pago; se filtra sobre el atributo data-search de la celda
  $('#filtroEstadoPagoClientes').on('change', function() {
    const estado = $.fn.dataTable.util.escapeRegex($(this).val());
    tabla.column(5).search(estado ? '^' + estado + '$' : '', true, false).draw();
  });

  // Vincula el buscador externo
  $('#searchClientes').on('keyup', function() {
    tabla.search(this.value).draw();
  });
});
</script>
