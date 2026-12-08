<div class="container-fluid p-3">
    <div class="card yams-panel">
    <div class="yams-panel-header">
        <h2 class="yams-panel-title"><i class="fas fa-receipt"></i>Pagos</h2>
        <div class="yams-toolbar-actions">

          <input
            type="text"
            id="buscarPagoInput"
            class="form-control yams-buscador"
            placeholder="Buscar por nombre de cliente..."
          >

          <select id="filtroEstadoPago" class="form-select">
            <option value="">Todos</option>
            <option value="Pagado">Pagado</option>
            <option value="Por Vencer">Por Vencer</option>
            <option value="Vencido">Vencido</option>
          </select>

          <button type="button" class="btn btn-primary btn-tabla-nuevo" data-bs-toggle="modal" data-bs-target="#modalAddPago">
              <i class="fas fa-plus me-2"></i>Registrar Pago
          </button>
        </div>
    </div>
        <div class="card-body">
            <!-- Filtros de consulta: forma de pago y rango de fechas -->
            <div class="yams-filtros">
                <div class="yams-filtro">
                    <label for="filtroFormaPago">Forma de pago</label>
                    <select id="filtroFormaPago" class="form-select">
                        <option value="">Todas</option>
                        <option value="Efectivo">Efectivo</option>
                        <option value="Tarjeta">Tarjeta</option>
                        <option value="Transferencia">Transferencia</option>
                    </select>
                </div>
                <div class="yams-filtro">
                    <label for="pagoDesde">Pagado desde</label>
                    <input type="date" id="pagoDesde" class="form-control">
                </div>
                <div class="yams-filtro">
                    <label for="pagoHasta">Hasta</label>
                    <input type="date" id="pagoHasta" class="form-control">
                </div>
                <button type="button" class="btn btn-outline-secondary yams-limpiar" id="limpiarFiltrosPagos">
                    <i class="fas fa-eraser me-1"></i>Limpiar
                </button>
            </div>

            <!-- Totales por forma de pago (según los filtros aplicados) -->
            <?php if (yams_puede_ver_totales()): // los operadores no ven los totales ?>
            <div class="yams-totales" id="totalesPagos" aria-live="polite"></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover" id="tablaPagos">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th class="text-end">Monto</th>
                            <th>Fecha Pago</th>
                            <th>Próximo Pago</th>
                            <th>Estado</th>
                            <th>Días Restantes</th>
                            <th>Forma de Pago</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pagos)): ?>
                            <?php
                            // Filas compactas (sin comentarios ni sangría por fila): con miles de
                            // pagos cada byte se repite miles de veces (ajuste 21).
                            // Estado y días vienen del servidor (Pago::sincronizarEstados).
                            $puedeModificar = yams_puede_modificar(); // ajustes 14 y 15
                            foreach ($pagos as $p):
                                $dias    = $p['dias_restantes'] === null ? null : (int)$p['dias_restantes'];
                                $estado  = htmlspecialchars($p['estado'] ?? '');
                                $forma   = htmlspecialchars($p['forma_pago'] ?? '');
                                $cliente = htmlspecialchars($p['cliente'] ?? '');
                                $cid     = (int)$p['cliente_id'];
                                $claseFila = $dias === null ? '' : ($dias < 0 ? 'payment-expired' : ($dias <= 3 ? 'payment-due-soon' : 'payment-current'));
                                $estadoDias = $dias === null ? '' : ($dias < 0 ? 'Vencido' : ($dias <= 3 ? 'Por Vencer' : 'Pagado'));
                            ?>
<tr class="<?= $claseFila ?>"><td><?= $cliente ?></td><td data-monto="<?= (float)$p['monto'] ?>">$<?= number_format($p['monto'], 2) ?></td><td><?= $p['fecha_pago'] ?></td><td><?= $p['proximo_pago'] ?></td><td><span class="badge yams-estado" data-estado-visual="<?= $estado ?>"><?= $estado ?></span></td><td class="yams-dias-pago fw-bold" data-estado-visual="<?= $estadoDias ?>"><?= $dias === null ? '--' : ($dias === 0 ? 'Hoy vence' : $dias . ' días') ?></td><td data-search="<?= $forma ?>"><span class="badge yams-forma yams-forma-<?= strtolower($forma) ?>"><?= $forma ?: '—' ?></span></td><td><?php if ($puedeModificar): ?><button class="btn btn-sm btn-tabla-accion btn-tabla-editar btn-edit-pago" data-id="<?= (int)$p['id'] ?>" title="Editar / Marcar como Pagado" aria-label="Editar / Marcar como pagado"><i class="fa-solid fa-pen" aria-hidden="true"></i></button> <?php endif; ?><?php if ($p['estado'] === 'Por Vencer' || $p['estado'] === 'Vencido'): ?><button type="button" class="btn btn-sm btn-tabla-accion btn-tabla-whatsapp btn-reminder" data-id="<?= (int)$p['id'] ?>" data-telefono="<?= htmlspecialchars($p['telefono'] ?? '') ?>" data-estado="<?= $estado ?>" data-cliente="<?= $cliente ?>" title="Enviar recordatorio por WhatsApp" aria-label="Enviar recordatorio por WhatsApp"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></button> <?php endif; ?><?php if ($p['estado'] === 'Pagado'): ?><button type="button" class="btn btn-sm btn-tabla-accion btn-tabla-historial btn-historial" data-cliente="<?= $cid ?>" title="Ver historial de pagos" aria-label="Ver historial de pagos"><i class="fa-regular fa-file-lines" aria-hidden="true"></i></button> <?php endif; ?><button type="button" class="btn btn-sm btn-tabla-accion btn-tabla-horarios btn-horarios-pago" title="Ver días y horarios" aria-label="Ver días y horarios" data-cliente="<?= $cid ?>"><i class="fa-regular fa-clock" aria-hidden="true"></i></button></td></tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No hay pagos registrados</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

    <!-- Modal Add Pago -->

    <div class="modal fade yams-modal-registro" id="modalAddPago" tabindex="-1" data-bs-backdrop="static"
         aria-labelledby="modalAddPagoTitulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <form id="formAddPago" method="POST" action="index.php?route=pago/store">
                    <div class="modal-header">
                      <span class="yams-modal-icono" aria-hidden="true"><i class="fas fa-receipt"></i></span>
                      <h2 class="modal-title" id="modalAddPagoTitulo">Registrar pago</h2>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body yams-modal-campos">
                        <?php $clientePagoInput = 'clienteNombre'; require __DIR__ . '/_selector_cliente.php'; ?>
                        <div>
                            <label for="addPagoMonto">Monto</label>
                            <input name="monto" id="addPagoMonto" type="number" step="0.01" class="form-control" required>
                        </div>
                      <div>
                        <label for="addPagoFormaPago">Forma de pago</label>
                          <select name="forma_pago" id="addPagoFormaPago" class="form-select" required>
                            <option value="Efectivo">Efectivo</option>
                            <option value="Transferencia">Transferencia</option>
                            <option value="Tarjeta">Tarjeta</option>
                          </select>
                      </div>                        
                        <div>
                            <label for="addPagoFecha">Fecha de pago</label>
                            <input type="date" name="fecha_pago" id="addPagoFecha" class="form-control" required>
                        </div>
                        <div>
                            <label for="addPagoProximo">Próximo pago</label>
                            <input type="date" name="proximo_pago" id="addPagoProximo" class="form-control" required>
                        </div>
                        <div class="yams-modal-ancho yams-modal-estado">
                            <span>Estado</span>
                            <span class="badge yams-estado ms-2" data-estado-visual="Pagado">Pagado</span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button class="btn btn-primary" type="submit">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<!-- Modal Editar Pago -->

<div class="modal fade yams-modal-registro" id="modalEditPago" tabindex="-1" data-bs-backdrop="static"
     aria-labelledby="modalEditPagoTitulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formEditPago" method="POST" action="index.php?route=pago/update">
        <div class="modal-header">
          <span class="yams-modal-icono" aria-hidden="true"><i class="fas fa-receipt"></i></span>
          <h2 class="modal-title" id="modalEditPagoTitulo">Editar pago</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body yams-modal-campos">
          <input type="hidden" name="id" id="editPagoId">

          <?php $clientePagoInput = 'editPagoClienteNombre'; require __DIR__ . '/_selector_cliente.php'; ?>

          <div>
            <label for="editPagoMonto">Monto</label>
            <input name="monto" id="editPagoMonto" type="number" step="0.01" class="form-control" required>
          </div>

          <div>
            <label for="editPagoFormaPago">Forma de pago</label>
              <select name="forma_pago" id="editPagoFormaPago" class="form-select" required>
                <option value="Efectivo">Efectivo</option>
                <option value="Transferencia">Transferencia</option>
                <option value="Tarjeta">Tarjeta</option>
              </select>
          </div>
          
          <div>
            <label for="editPagoFecha">Fecha de pago</label>
            <input type="date" name="fecha_pago" id="editPagoFecha" class="form-control" required>
          </div>

          <div>
            <label for="editPagoProximo">Próximo pago</label>
            <input type="date" name="proximo_pago" id="editPagoProximo" class="form-control" required>
          </div>

          <div>
            <label for="editPagoEstado">Estado</label>
            <select name="estado" id="editPagoEstado" class="form-select">
              <option>Por Vencer</option>
              <option>Vencido</option>
              <option>Pagado</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button class="btn btn-primary" type="submit">Actualizar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Historial de Pagos -->
<div class="modal fade" id="modalHistorialPagos" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Historial de Pagos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>ID</th>
              <th class="text-end">Monto</th>
              <th>Fecha Pago</th>
              <th>Próximo Pago</th>
              <th>Estado</th>
            </tr>
          </thead>
          <tbody id="historialPagosBody">
            <!-- Aquí se cargará dinámicamente -->
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>   

<!-- Modal Horarios -->
<div class="modal fade" id="modalHorariosCliente" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Días y horarios</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <div class="modal-body">
        <div class="mb-2">
          <strong>Cliente:</strong> <span id="horariosClienteNombre">—</span>
        </div>

        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Día</th>
                <th>Hora inicio</th>
                <th>Hora fin</th>
              </tr>
            </thead>
            <tbody id="horariosClienteBody">
              <tr><td colspan="3">Sin horarios</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


<!-- Modal Ver Horarios Cliente -->
<div class="modal fade" id="modalVerHorariosCliente" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Horarios de <span id="horarioClienteNombre"></span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>Día</th>
              <th>Hora</th>
            </tr>
          </thead>
          <tbody id="horariosClienteBody">
            <tr>
              <td colspan="2" class="text-center text-muted">
                Sin horarios
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal: Días y horarios desde PAGOS -->
<div class="modal fade" id="modalHorariosPago" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
          Días y horarios
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <div class="modal-body">
        <p><strong>Cliente:</strong> <span id="horariosPagoClienteNombre"></span></p>

        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Día</th>
                <th>Hora inicio</th>
              </tr>
            </thead>
            <tbody id="horariosPagoBody">
              <tr>
                <td colspan="3" class="text-center text-muted">Sin horarios</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>

    </div>
  </div>
</div>


<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
  // Tabla principal de pagos: paginada, con scroll interno.
  // El buscador y el filtro de estado propios de la vista la filtran (app.part2.js).
  YamsTabla.init('#tablaPagos', { buscador: false });
  if (typeof prepararFiltrosPagos === 'function') prepararFiltrosPagos();

});
</script>

<style>
.estado-actualizado {
  background-color: #d4edda !important;
  transition: background-color 1s ease;
}
</style>
