<div class="container-fluid p-3">
    <div class="card yams-panel">
        <div class="yams-panel-header">
            <h2 class="yams-panel-title"><i class="fas fa-file-invoice-dollar"></i>Egresos</h2>
            <button class="btn btn-primary btn-tabla-nuevo" onclick="showAddEgresoModal()">
                <i class="fas fa-plus me-2"></i>Registrar Egreso
            </button>
        </div>
        <div class="card-body">
            <!-- Búsqueda y filtros de consulta (ajustes 11 y 12) -->
            <div class="yams-filtros">
                <div class="yams-filtro yams-filtro-texto">
                    <label for="buscarEgreso">Buscar</label>
                    <input type="text" id="buscarEgreso" class="form-control" placeholder="Concepto del egreso...">
                </div>
                <div class="yams-filtro">
                    <label for="egresoDesde">Desde</label>
                    <input type="date" id="egresoDesde" class="form-control">
                </div>
                <div class="yams-filtro">
                    <label for="egresoHasta">Hasta</label>
                    <input type="date" id="egresoHasta" class="form-control">
                </div>
                <div class="yams-filtro">
                    <label for="egresoPeriodo">Periodo</label>
                    <select id="egresoPeriodo" class="form-select">
                        <option value="">Personalizado</option>
                        <option value="hoy">Hoy</option>
                        <option value="semana">Esta semana</option>
                        <option value="mes">Este mes</option>
                        <option value="mesAnterior">Mes anterior</option>
                        <option value="anio">Este año</option>
                    </select>
                </div>
                <button type="button" class="btn btn-outline-secondary yams-limpiar" id="limpiarFiltrosEgresos">
                    <i class="fas fa-eraser me-1"></i>Limpiar
                </button>
            </div>

            <!-- Total según los filtros aplicados -->
            <?php if (yams_puede_ver_totales()): // los operadores no ven los totales ?>
            <div class="yams-totales" id="totalesEgresos" aria-live="polite"></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover" id="tablaEgresos">
                    <thead>
                        <tr>
                            <th>Concepto</th>
                            <th class="text-end">Monto</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($egresos)): ?>
                            <?php foreach($egresos as $e): ?>
                            <tr>
                                <td><?= htmlspecialchars($e['concepto']) ?></td>
                                <td data-monto="<?= (float)$e['monto'] ?>">$<?= number_format($e['monto'],2) ?></td>
                                <td><?= $e['fecha'] ?></td>
                                <td>
                                  <?php if (yams_puede_modificar()): // ajustes 14 y 15 ?>
                                  <button class="btn btn-sm btn-tabla-accion btn-tabla-editar btn-edit-egreso" aria-label="Editar"
                                          data-id="<?= $e['id'] ?>">
                                      <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                  </button>
                                  <button class="btn btn-sm btn-tabla-accion btn-tabla-eliminar btn-delete-egreso" aria-label="Eliminar"
                                          data-id="<?= $e['id'] ?>">
                                      <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                  </button>
                                  <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">No hay egresos registrados</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal único para Crear/Editar Egreso -->
<div class="modal fade yams-modal-registro" id="modalEgreso" tabindex="-1"
     aria-labelledby="modalEgresoTitulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formEgreso">
        <div class="modal-header">
          <span class="yams-modal-icono" aria-hidden="true"><i class="fas fa-arrow-down"></i></span>
          <h2 class="modal-title" id="modalEgresoTitulo" data-titulo-alta="Registrar egreso" data-titulo-edicion="Editar egreso">Registrar egreso</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body yams-modal-campos">
          <input type="hidden" name="id" id="egresoId">

        <div class="yams-modal-ancho">
          <label for="egresoConcepto">Concepto</label>
          <input type="text" name="concepto" id="egresoConcepto" class="form-control" required>
        </div>

        <div>
          <label for="egresoMonto">Monto</label>
          <input type="number" step="0.01" name="monto" id="egresoMonto" class="form-control" required>
        </div>

        <input type="hidden" name="forma_pago" value="Efectivo">

        <div>
          <label for="egresoFecha">Fecha</label>
          <input type="date" name="fecha" id="egresoFecha" class="form-control" required>
        </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Cancelar
          </button>

          <button type="submit" class="btn btn-primary">
            Guardar
          </button>
        </div>
      </form>
    </div>
  </div>
</div>


<script>
// Tabla de egresos: paginada, con scroll interno y encabezado fijo
$(function () {
  YamsTabla.init('#tablaEgresos', { buscador: false });
  if (typeof prepararFiltrosEgresos === 'function') prepararFiltrosEgresos(); // ajustes 11 y 12
});
</script>
