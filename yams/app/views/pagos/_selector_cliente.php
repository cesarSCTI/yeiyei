<div class="yams-modal-ancho" data-selector-cliente-pago>
  <label for="<?= $clientePagoInput ?>">Cliente</label>
  <input type="hidden" name="cliente_id">
  <input type="search" id="<?= $clientePagoInput ?>" class="form-control"
         placeholder="Buscar por nombre o teléfono" autocomplete="off" required
         aria-describedby="<?= $clientePagoInput ?>Ayuda">
  <div id="<?= $clientePagoInput ?>Ayuda" class="form-text">Escribe al menos 2 caracteres y selecciona un resultado.</div>
  <div class="form-text" role="status" data-estado-busqueda></div>
  <div class="list-group mt-2 overflow-auto" style="max-height: 12rem" data-resultados-clientes hidden></div>
</div>
