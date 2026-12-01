<div class="card yams-panel">
  <div class="yams-panel-header">
    <h2 class="yams-panel-title"><i class="fas fa-users-cog"></i>Usuarios</h2>
    <button class="btn btn-primary btn-tabla-nuevo" onclick="showAddUserModal()">
      <i class="fas fa-plus me-1"></i> Nuevo Usuario
    </button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <th>Usuario</th>
          <th>Nombre</th>
          <th>Rol</th>
          <th>Creado</th>
          <th>Acciones</th>
        </tr>
      </thead>
        <tbody>
          <?php $users = $users ?? []; ?>
          <?php if (!empty($users)): ?>
            <?php foreach($users as $u): ?>
              <tr>
                <td><?= $u["id"] ?></td>
                <td><?= htmlspecialchars($u["username"]) ?></td>
                <td><?= htmlspecialchars($u["name"]) ?></td>
                <td><?= htmlspecialchars($u["role"]) ?></td>
                <td><?= $u["created_at"] ?></td>
                <td>
                  <button class="btn btn-sm btn-tabla-accion btn-tabla-editar btn-edit-user" aria-label="Editar" data-id="<?= $u['id'] ?>"><i class="fa-solid fa-pen" aria-hidden="true"></i></button>
                  <button class="btn btn-sm btn-tabla-accion btn-tabla-eliminar btn-delete-user" aria-label="Eliminar" data-id="<?= $u['id'] ?>"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center">No hay usuarios</td>
            </tr>
          <?php endif; ?>
        </tbody>

    </table>
    </div>
  </div>
</div>

<!-- Modal Usuario -->
<div class="modal fade yams-modal-registro" id="modalUser" tabindex="-1"
     aria-labelledby="modalUserTitulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formUser">
        <div class="modal-header">
          <span class="yams-modal-icono" aria-hidden="true"><i class="fas fa-user-gear"></i></span>
          <h2 class="modal-title" id="modalUserTitulo" data-titulo-alta="Agregar usuario" data-titulo-edicion="Editar usuario">Agregar usuario</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="userId">
          <div class="mb-3">
            <label for="userUsername">Usuario</label>
            <input type="text" name="username" id="userUsername" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="userPassword">Contraseña</label>
            <input type="password" name="password" id="userPassword" class="form-control">
          </div>
          <div class="mb-3">
            <label for="userName">Nombre</label>
            <input type="text" name="name" id="userName" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="userRole">Rol</label>
            <select name="role" id="userRole" class="form-select">
              <option value="Operador">Operador</option>
              <option value="Administrador">Administrador</option>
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
