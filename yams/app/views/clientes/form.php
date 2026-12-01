<!-- Modal Cliente -->
<div class="modal fade yams-modal-registro" id="clientModal" tabindex="-1"
     aria-labelledby="clientModalTitulo" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      
      <div class="modal-header">
        <span class="yams-modal-icono" aria-hidden="true"><i class="fas fa-users"></i></span>
        <h2 class="modal-title" id="clientModalTitulo" data-titulo-alta="Agregar cliente" data-titulo-edicion="Editar cliente">Agregar cliente</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <form id="formAddClient">
        <div class="modal-body">
          <!-- Campo oculto para ID (solo en edición) -->
          <input type="hidden" id="clientId" name="id">

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="nombre" class="form-label">Nombre</label>
              <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>
            <div class="col-md-6">
              <label for="telefono" class="form-label">Teléfono</label>
              <input type="text" class="form-control" id="telefono" name="telefono" required>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="tipo_clase" class="form-label">Tipo de Clase</label>
              <select name="tipo_clase" id="tipo_clase" class="form-select" required>
                <option value="">Seleccione tipo de clase</option>
                  <?php 
                    require_once "app/models/TipoClase.php";
                    $tiposClase = TipoClase::all();
                    foreach($tiposClase as $t): 
                  ?>
                    <option value="<?= htmlspecialchars($t['nombre']) ?>"><?= htmlspecialchars($t['nombre']) ?></option>
                  <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label for="estado" class="form-label">Estado</label>
              <select class="form-select" id="estado" name="estado" required>
                <option value="Activo">Activo</option>
                <option value="Suspendido">Suspendido</option>
              </select>
            </div>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="fecha_registro" class="form-label">Fecha de registro</label>
              <input type="date" class="form-control" id="fecha_registro" name="fecha_registro">
            </div>
          </div>
          <hr>
          <h3 class="yams-modal-subtitulo" id="horariosClienteTitulo">Días y horarios de asistencia</h3>

          <div class="row g-2" id="diasHorarios" role="group" aria-labelledby="horariosClienteTitulo">

            <!-- Lunes -->
            <div class="col-md-6 yams-horario-cliente">
              <div class="form-check me-2">
                <input class="form-check-input dia-check" type="checkbox" value="Lunes" id="clienteDiaLunes">
                <label class="form-check-label" for="clienteDiaLunes">Lunes</label>
              </div>
              <input type="time" class="form-control hora-dia" data-dia="Lunes" aria-label="Hora del Lunes" disabled>
            </div>

            <!-- Martes -->
            <div class="col-md-6 yams-horario-cliente">
              <div class="form-check me-2">
                <input class="form-check-input dia-check" type="checkbox" value="Martes" id="clienteDiaMartes">
                <label class="form-check-label" for="clienteDiaMartes">Martes</label>
              </div>
              <input type="time" class="form-control hora-dia" data-dia="Martes" aria-label="Hora del Martes" disabled>
            </div>

            <!-- Miercoles -->
            <div class="col-md-6 yams-horario-cliente">
              <div class="form-check me-2">
                <input class="form-check-input dia-check" type="checkbox" value="Miércoles" id="clienteDiaMiércoles">
                <label class="form-check-label" for="clienteDiaMiércoles">Miércoles</label>
              </div>
              <input type="time" class="form-control hora-dia" data-dia="Miércoles" aria-label="Hora del Miércoles" disabled>
            </div>

            <!-- Jueves -->
            <div class="col-md-6 yams-horario-cliente">
              <div class="form-check me-2">
                <input class="form-check-input dia-check" type="checkbox" value="Jueves" id="clienteDiaJueves">
                <label class="form-check-label" for="clienteDiaJueves">Jueves</label>
              </div>
              <input type="time" class="form-control hora-dia" data-dia="Jueves" aria-label="Hora del Jueves" disabled>
            </div>

            <!-- Viernes -->
            <div class="col-md-6 yams-horario-cliente">
              <div class="form-check me-2">
                <input class="form-check-input dia-check" type="checkbox" value="Viernes" id="clienteDiaViernes">
                <label class="form-check-label" for="clienteDiaViernes">Viernes</label>
              </div>
              <input type="time" class="form-control hora-dia" data-dia="Viernes" aria-label="Hora del Viernes" disabled>
            </div>            

            <!-- Sábado -->
            <div class="col-md-6 yams-horario-cliente">
              <div class="form-check me-2">
                <input class="form-check-input dia-check" type="checkbox" value="Sábado" id="clienteDiaSábado">
                <label class="form-check-label" for="clienteDiaSábado">Sábado</label>
              </div>
              <input type="time" class="form-control hora-dia" data-dia="Sábado" aria-label="Hora del Sábado" disabled>
            </div>  

          </div>

    </div>
        <!-- Modal Footer -->
        <input type="hidden" name="horarios" id="horarios">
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