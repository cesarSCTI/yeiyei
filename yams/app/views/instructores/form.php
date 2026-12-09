<!-- Modal Instructor -->
<div class="modal fade yams-modal-registro" id="instructorModal" tabindex="-1"
     aria-labelledby="instructorModalTitulo" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <span class="yams-modal-icono" aria-hidden="true"><i class="fas fa-chalkboard-user"></i></span>
        <h2 class="modal-title" id="instructorModalTitulo" data-titulo-alta="Agregar instructor" data-titulo-edicion="Editar instructor">Agregar instructor</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <form id="formAddInstructor">
        <div class="modal-body">
          <!-- Campo oculto para ID (solo en edición) -->
          <input type="hidden" id="instructorId" name="id">

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="nombreInstructor" class="form-label">Nombre</label>
              <input type="text" class="form-control" id="nombreInstructor" name="nombre" required>
            </div>
            <div class="col-md-6">
              <label for="telefonoInstructor" class="form-label">Teléfono</label>
              <input type="text" class="form-control" id="telefonoInstructor" name="telefono" required>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="especialidadInstructor">Especialidad</label>
              <select class="form-select" id="especialidadInstructor" name="especialidad" required>
                  <option value="">-- Selecciona una especialidad --</option>
                  <?php foreach ($especialidades as $esp): ?>
                      <option value="<?= htmlspecialchars($esp['nombre']) ?>">
                          <?= htmlspecialchars($esp['nombre']) ?>
                      </option>
                  <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label for="estadoInstructor" class="form-label">Estado</label>
              <select class="form-select" id="estadoInstructor" name="estado" required>
                <option value="Activo">Activo</option>
                <option value="Suspendido">Suspendido</option>
              </select>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="fechaRegistroInstructor" class="form-label">Fecha de registro</label>
              <input type="date" class="form-control" id="fechaRegistroInstructor" name="fecha_registro">
              <div class="form-text">Si se deja vacía al agregar, se usa la fecha de hoy.</div>
            </div>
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