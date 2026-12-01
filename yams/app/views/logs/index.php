<div class="container-fluid p-3">
  <div class="card yams-panel">
    <div class="yams-panel-header">
      <h2 class="yams-panel-title"><i class="fas fa-history"></i>Bitácora de Movimientos</h2>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Acción</th>
            <th>Entidad</th>
            <th>ID Entidad</th>
            <th>Descripción</th>
            <th>Fecha</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($logs as $log): ?>
          <tr>
            <td><?= $log["id"] ?></td>
            <td><?= $log["username"] ?> (<?= $log["name"] ?>)</td>
            <td><?= $log["accion"] ?></td>
            <td><?= $log["entidad"] ?></td>
            <td><?= $log["entidad_id"] ?></td>
            <td><?= htmlspecialchars($log["descripcion"]) ?></td>
            <td><?= $log["created_at"] ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
