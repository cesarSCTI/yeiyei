<div class="card yams-panel">
  <div class="yams-panel-header">
    <h2 class="yams-panel-title"><i class="fas fa-list"></i>Especialidades</h2>
    <button class="btn btn-primary btn-tabla-nuevo" onclick="showAddEspecialidadModal()">
      <i class="fas fa-plus me-1"></i> Agregar Especialidad
    </button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($especialidades)): ?>
          <?php foreach($especialidades as $esp): ?>
            <tr>
              <td><?= htmlspecialchars($esp['nombre']) ?></td>
              <td><?= htmlspecialchars($esp['descripcion'] ?? '') ?></td>
              <td>
                <?php if (yams_puede_modificar()): // ajustes 14 y 15 ?>
                <button class="btn btn-sm btn-tabla-accion btn-tabla-editar btn-edit-especialidad" aria-label="Editar" data-id="<?= $esp['id'] ?>"><i class="fa-solid fa-pen" aria-hidden="true"></i></button>
                <button class="btn btn-sm btn-tabla-accion btn-tabla-eliminar btn-delete-especialidad" aria-label="Eliminar" data-id="<?= $esp['id'] ?>"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="3" class="text-center">No hay especialidades</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
  </div>
</div>

<!-- Modal Especialidad -->
<div class="modal fade yams-modal-registro" id="modalEspecialidad" tabindex="-1"
     aria-labelledby="modalEspecialidadTitulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formEspecialidad">
        <div class="modal-header">
          <span class="yams-modal-icono" aria-hidden="true"><i class="fas fa-list"></i></span>
          <h2 class="modal-title" id="modalEspecialidadTitulo" data-titulo-alta="Agregar especialidad" data-titulo-edicion="Editar especialidad">Agregar especialidad</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="especialidadId">
          <div class="mb-3">
            <label for="especialidadNombre">Nombre</label>
            <input name="nombre" id="especialidadNombre" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="especialidadDescripcion">Descripción</label>
            <textarea name="descripcion" id="especialidadDescripcion" class="form-control"></textarea>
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
