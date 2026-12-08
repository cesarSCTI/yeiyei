<div class="card yams-panel">
    <div class="yams-panel-header">
        <h2 class="yams-panel-title"><i class="fas fa-id-badge"></i>Instructores</h2>
        <button class="btn btn-primary btn-tabla-nuevo" onclick="showAddInstructorModal()">
            <i class="fas fa-plus me-2"></i>Nuevo Instructor
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Especialidad</th>
                        <th>Fecha Registro</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                    <tbody>
                        <?php if (!empty($instructores)): ?>
                            <?php foreach($instructores as $i): ?>
                            <tr>
                                <td><?= $i["id"] ?></td>
                                <td><?= $i["nombre"] ?></td>
                                <td><?= $i["telefono"] ?></td>
                                <td><?= $i["especialidad"] ?></td>
                                <td><?= $i["fecha_registro"] ?></td>
                                <td>
                                    <span class="badge yams-estado" data-estado-visual="<?= htmlspecialchars($i["estado"]) ?>">
                                        <?= $i["estado"] ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (yams_puede_editar_instructores()): ?>
                                    <button class="btn btn-sm btn-tabla-accion btn-tabla-editar btn-edit-instructor" aria-label="Editar" data-id="<?= $i["id"] ?>">
                                        <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                    </button>
                                    <?php endif; ?>
                                    <?php if (yams_puede_modificar()): // ajustes 14 y 15 ?>
                                    <button class="btn btn-sm btn-tabla-accion btn-tabla-eliminar btn-delete-instructor" aria-label="Eliminar" data-id="<?= $i["id"] ?>">
                                        <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                    </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No hay instructores registrados</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "app/views/instructores/form.php"; ?>
