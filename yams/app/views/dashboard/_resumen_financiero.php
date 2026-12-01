<section id="resumenFinanciero" class="card yams-panel resumen-financiero" aria-labelledby="tituloResumenFinanciero">
    <header class="yams-panel-header">
        <div>
            <h2 class="yams-panel-title" id="tituloResumenFinanciero">Resumen financiero</h2>
            <span class="resumen-financiero-periodo" id="periodoResumenFinanciero">Hoy</span>
        </div>
        <div class="resumen-financiero-controles">
            <?php if (yams_puede_modificar()): ?>
                <form class="resumen-financiero-filtros" id="filtrosResumenFinanciero" autocomplete="off">
                    <div class="resumen-financiero-campo">
                        <label for="tipoPeriodoResumen">Periodo</label>
                        <select class="form-select form-select-sm" id="tipoPeriodoResumen">
                            <option value="hoy" selected>Hoy</option>
                            <option value="dia">Día</option>
                            <option value="mes">Mes</option>
                            <option value="rango">Rango de fechas</option>
                        </select>
                    </div>
                    <div class="resumen-financiero-campo" data-filtro-resumen="dia" hidden>
                        <label for="diaResumenFinanciero">Fecha</label>
                        <input type="date" class="form-control form-control-sm" id="diaResumenFinanciero" name="fecha"
                               min="1000-01-01" max="9999-12-31" required disabled>
                    </div>
                    <div class="resumen-financiero-campo" data-filtro-resumen="mes" hidden>
                        <label for="mesResumenFinanciero">Mes y año</label>
                        <input type="month" class="form-control form-control-sm" id="mesResumenFinanciero" name="mes"
                               min="1000-01" max="9999-12" pattern="[1-9][0-9]{3}-(0[1-9]|1[0-2])" placeholder="AAAA-MM" required disabled>
                    </div>
                    <fieldset class="resumen-financiero-filtros" data-filtro-resumen="rango" aria-label="Rango de fechas" hidden>
                        <div class="resumen-financiero-campo">
                            <label for="desdeResumenFinanciero">Desde</label>
                            <input type="date" class="form-control form-control-sm" id="desdeResumenFinanciero" name="desde"
                                   min="1000-01-01" max="9999-12-31" required disabled>
                        </div>
                        <div class="resumen-financiero-campo">
                            <label for="hastaResumenFinanciero">Hasta</label>
                            <input type="date" class="form-control form-control-sm" id="hastaResumenFinanciero" name="hasta"
                                   min="1000-01-01" max="9999-12-31" required disabled>
                        </div>
                    </fieldset>
                    <button type="submit" class="btn btn-sm btn-outline-primary resumen-financiero-actualizar" id="aplicarFiltroResumen" hidden>
                        Aplicar
                    </button>
                </form>
            <?php endif; ?>
            <button type="button" class="btn btn-sm btn-outline-primary resumen-financiero-actualizar" id="actualizarTotalesFinancieros">
                <i class="fas fa-rotate me-1" aria-hidden="true"></i>Actualizar totales
            </button>
        </div>
    </header>
    <dl class="resumen-financiero-cifras">
        <div class="resumen-financiero-balance">
            <dt>Balance</dt>
            <dd id="balanceTotal">—</dd>
        </div>
        <div>
            <dt>Ingresos totales</dt>
            <dd id="ingresoTotal">—</dd>
        </div>
        <div>
            <dt>Egresos</dt>
            <dd id="egresosTotal">—</dd>
        </div>
    </dl>
    <div class="resumen-financiero-desglose">
        <div class="table-responsive">
            <table class="table table-sm table-hover caption-top mb-0">
                <caption>Desglose de ingresos</caption>
                <thead>
                    <tr>
                        <th scope="col">Forma de pago</th>
                        <th scope="col" class="text-end">Pagos</th>
                        <th scope="col" class="text-end">Extras</th>
                        <th scope="col" class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (['efectivo' => 'Efectivo', 'tarjeta' => 'Tarjeta', 'transferencia' => 'Transferencia'] as $forma => $nombreForma): ?>
                    <tr data-forma-resumen="<?= $forma ?>">
                        <th scope="row"><span class="badge yams-forma yams-forma-<?= $forma ?>"><?= $nombreForma ?></span></th>
                        <td class="text-end">—</td>
                        <td class="text-end">—</td>
                        <td class="text-end">—</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th scope="row">Totales</th>
                        <td class="text-end" id="pagosTotal">—</td>
                        <td class="text-end" id="extraTotal">—</td>
                        <td class="text-end" id="ingresoDesgloseTotal">—</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <p id="estadoResumenFinanciero" class="resumen-financiero-estado visually-hidden" role="status"></p>
</section>
