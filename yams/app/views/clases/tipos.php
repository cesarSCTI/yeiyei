<?php $puedeModificar = yams_puede_modificar(); ?>

<!--  Panel Tipos de Clase  -->
<div class="card yams-panel">
  <div class="yams-panel-header">
    <h2 class="yams-panel-title"><i class="fas fa-list"></i>Tipos de Clase</h2>
    <button class="btn btn-primary btn-tabla-nuevo" onclick="showAddTipoClaseModal()">
      <i class="fas fa-plus me-1"></i> Nuevo Tipo de Clase
    </button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($tipos ?? [] as $t): ?>
        <tr>
          <td><?= $t["id"] ?></td>
          <td><?= $t["nombre"] ?></td>
          <td><?= $t["descripcion"] ?></td>
          <td>
            <?php if ($puedeModificar): ?>
            <button class="btn btn-sm btn-tabla-accion btn-tabla-editar btn-edit-tipoclase" aria-label="Editar" data-id="<?= $t['id'] ?>"><i class="fa-solid fa-pen" aria-hidden="true"></i></button>
            <button class="btn btn-sm btn-tabla-accion btn-tabla-eliminar btn-delete-tipoclase" aria-label="Eliminar" data-id="<?= $t['id'] ?>"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
</div>

<!-- Modal Tipo de Clase -->
<div class="modal fade yams-modal-registro" id="modalTipoClase" tabindex="-1"
     aria-labelledby="modalTipoClaseTitulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formTipoClase">
        <div class="modal-header">
          <span class="yams-modal-icono" aria-hidden="true"><i class="fas fa-layer-group"></i></span>
          <h2 class="modal-title" id="modalTipoClaseTitulo" data-titulo-alta="Agregar tipo de clase" data-titulo-edicion="Editar tipo de clase">Agregar tipo de clase</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="tipoClaseId">
          <div class="mb-3">
            <label for="tipoClaseNombre">Nombre</label>
            <input type="text" name="nombre" id="tipoClaseNombre" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="tipoClaseDescripcion">Descripción</label>
            <textarea name="descripcion" id="tipoClaseDescripcion" class="form-control"></textarea>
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
