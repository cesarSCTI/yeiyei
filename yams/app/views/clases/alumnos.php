<div class="card yams-panel">
  <div class="yams-panel-header">
    <h2 class="yams-panel-title"><i class="fas fa-users"></i>Alumnos en la Clase</h2>
    <button class="btn btn-primary btn-tabla-nuevo" onclick="showAddClaseAlumnoModal(<?= $clase_id ?>)">
      <i class="fas fa-plus"></i> Asignar Alumno
    </button>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <th>Alumno</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($alumnos as $a): ?>
        <tr>
          <td><?= $a["id"] ?></td>
          <td><?= $a["cliente"] ?></td>
          <td><?= $a["estado"] ?></td>
          <td>
            <?php if (yams_puede_modificar()): ?>
            <button class="btn btn-sm btn-tabla-accion btn-tabla-editar btn-edit-clasealumno" aria-label="Editar" data-id="<?= $a['id'] ?>"><i class="fa-solid fa-pen" aria-hidden="true"></i></button>
            <button class="btn btn-sm btn-tabla-accion btn-tabla-eliminar btn-delete-clasealumno" aria-label="Eliminar" data-id="<?= $a['id'] ?>"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Asignación -->
<div class="modal fade yams-modal-registro" id="modalClaseAlumno" tabindex="-1"
     aria-labelledby="modalClaseAlumnoTitulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formClaseAlumno">
        <div class="modal-header">
          <span class="yams-modal-icono" aria-hidden="true"><i class="fas fa-user-plus"></i></span>
          <h2 class="modal-title" id="modalClaseAlumnoTitulo" data-titulo-alta="Asignar alumno" data-titulo-edicion="Editar asignación">Asignar alumno</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="caId">
          <input type="hidden" name="clase_id" id="caClaseId" value="<?= $clase_id ?>">
          <div class="mb-3">
            <label for="caCliente">Alumno</label>
            <select name="cliente_id" id="caCliente" class="form-select">
              <?php foreach($clientes as $c): ?>
                <option value="<?= $c['id'] ?>"><?= $c['nombre'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="caEstado">Estado</label>
            <select name="estado" id="caEstado" class="form-select">
              <option value="Activo">Activo</option>
              <option value="Cancelado">Cancelado</option>
              <option value="Movido">Movido</option>
            </select>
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
