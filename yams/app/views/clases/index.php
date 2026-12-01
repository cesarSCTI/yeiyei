<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<style>
  #calendar {
    max-width: 100%;
    margin: 0 auto;
  }

  /* Asegura que el contenedor del calendario crezca con el viewport */
  .fc {
    font-size: 0.9rem;
  }

  /* Ajuste en pantallas pequeñas */
  @media (max-width: 768px) {
    .fc-toolbar-title {
      font-size: 1rem !important;
    }
    .fc .fc-daygrid-event {
      font-size: 0.75rem;
      padding: 2px;
    }
  }
</style>


<div class="card mb-4">
  <div class="card-header bg-primary text-white">
    <i class="fas fa-calendar-alt me-2"></i> Calendario de Clases
  </div>
  <div class="card-body">
    <div id="calendar"></div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const calendarEl = document.getElementById('calendar');
  const calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'listWeek',
    locale: 'es',
    height: 'auto',
    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,listWeek'
    },
    events: [
      <?php foreach($clases as $c): ?>
      {
        id: "<?= $c['id'] ?>",
        title: "<?= $c['nombre'] ?> (<?= $c['categoria'] ?>)",
        startTime: "<?= $c['hora_inicio'] ?>",
        endTime: "<?= $c['hora_fin'] ?>",
        daysOfWeek: [<?= implode(',', array_map(fn($d) => 
            ['Domingo'=>0,'Lunes'=>1,'Martes'=>2,'Miércoles'=>3,'Jueves'=>4,'Viernes'=>5,'Sábado'=>6][$d] ?? 0, 
            explode(',', $c['dias'])
        )) ?>],
        color: "<?= $c['estado']=='Activa' ? '#28a745' : ($c['estado']=='Cancelada' ? '#dc3545' : '#ffc107') ?>"
      },
      <?php endforeach; ?>
    ],
    eventClick: function(info) {
      const claseId = info.event.id;
      fetch('index.php?route=clasealumno/getByClase', {
        method: 'POST',
        body: new URLSearchParams({ clase_id: claseId })
      })
      .then(r => r.json())
      .then(data => {
        let alumnosHtml = data.length ? 
          data.map(a => `<li>${a.cliente}</li>`).join('') : '<li>No hay alumnos asignados</li>';
        document.getElementById('modalClaseAlumnosBody').innerHTML = `<ul>${alumnosHtml}</ul>`;
        new bootstrap.Modal(document.getElementById('modalClaseAlumnos')).show();
      });
    }
  });
  calendar.render();
  return calendar;
  window.addEventListener('resize', () => {
    calendar.updateSize();
  });
});
</script>

<!-- Modal para alumnos de clase -->
<div class="modal fade" id="modalClaseAlumnos" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Alumnos Asignados</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="modalClaseAlumnosBody"></div>
    </div>
  </div>
</div>


<div class="card yams-panel">
  <div class="yams-panel-header">
    <h2 class="yams-panel-title"><i class="fas fa-swimming-pool"></i>Clases</h2>
    <button class="btn btn-primary btn-tabla-nuevo" onclick="showAddClaseModal()">
      <i class="fas fa-plus"></i> Nueva Clase
    </button>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Categoría</th>
          <th>Instructor</th>
          <th>Días</th>
          <th>Horario</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($clases as $c): ?>
        <tr>
          <td><?= $c["id"] ?></td>
          <td><?= $c["nombre"] ?></td>
          <td><?= $c["categoria"] ?></td>
          <td><?= $c["instructor"] ?></td>
          <td><?= $c["dias"] ?></td>
          <td><?= $c["hora_inicio"] ?> - <?= $c["hora_fin"] ?></td>
          <td><?= $c["estado"] ?></td>
          <td>
            <?php if (yams_puede_modificar()): ?>
            <button class="btn btn-sm btn-tabla-accion btn-tabla-editar btn-edit-clase" aria-label="Editar" data-id="<?= $c['id'] ?>"><i class="fa-solid fa-pen" aria-hidden="true"></i></button>
            <button class="btn btn-sm btn-tabla-accion btn-tabla-eliminar btn-delete-clase" aria-label="Eliminar" data-id="<?= $c['id'] ?>"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
            <?php endif; ?>
            <a href="index.php?route=clasealumno/index&clase_id=<?= $c['id'] ?>" class="btn btn-sm btn-tabla-accion btn-tabla-alumnos"><i class="fas fa-users"></i> Alumnos</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Clase -->
<div class="modal fade yams-modal-registro" id="modalClase" tabindex="-1"
     aria-labelledby="modalClaseTitulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formClase">
        <div class="modal-header">
          <span class="yams-modal-icono" aria-hidden="true"><i class="fas fa-calendar-days"></i></span>
          <h2 class="modal-title" id="modalClaseTitulo" data-titulo-alta="Agregar clase" data-titulo-edicion="Editar clase">Agregar clase</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="claseId">
          <div class="mb-3">
            <label for="claseNombre">Cliente (Alumno)</label>
            <div class="input-group">
              <input type="hidden" name="cliente_id" id="claseClienteId">
              <input type="text" id="claseNombre" name="nombre" class="form-control" placeholder="Selecciona un cliente..." readonly required>
              <button type="button" id="btnBuscarClienteClase" aria-label="Buscar cliente" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalBuscarClienteClase">
                <i class="fas fa-search" aria-hidden="true"></i>
              </button>
            </div>
          </div>

          <div class="mb-3">
            <label for="claseCategoria">Categoría</label>
            <select name="categoria" id="claseCategoria" class="form-select">
              <option value="Adulto">Adulto</option>
              <option value="Adolescente">Adolescente</option>
              <option value="Niño">Niño</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="claseInstructor">Instructor</label>
            <select name="instructor_id" id="claseInstructor" class="form-select">
              <?php foreach($instructores as $i): ?>
                <option value="<?= $i['id'] ?>"><?= $i['nombre'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <!-- ✅ Nuevo bloque de selección de días -->
          <div class="mb-3">
            <div class="yams-modal-subtitulo" id="claseDiasTitulo">Días</div>
            <div id="diasCheckboxes" class="yams-modal-dias" role="group" aria-labelledby="claseDiasTitulo">
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="dias[]" value="Lunes" id="diaLunes">
                <label class="form-check-label" for="diaLunes">Lunes</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="dias[]" value="Martes" id="diaMartes">
                <label class="form-check-label" for="diaMartes">Martes</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="dias[]" value="Miércoles" id="diaMiercoles">
                <label class="form-check-label" for="diaMiercoles">Miércoles</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="dias[]" value="Jueves" id="diaJueves">
                <label class="form-check-label" for="diaJueves">Jueves</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="dias[]" value="Viernes" id="diaViernes">
                <label class="form-check-label" for="diaViernes">Viernes</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="dias[]" value="Sábado" id="diaSabado">
                <label class="form-check-label" for="diaSabado">Sábado</label>
              </div>
            </div>
          </div>

          <div class="mb-3" role="group" aria-labelledby="claseHorarioTitulo">
            <h3 class="yams-modal-subtitulo" id="claseHorarioTitulo">Horario por día (opcional)</h3>
            <small class="form-text text-muted d-block mb-2">
              Si llenas estos campos, cada día tendrá su propio horario.
              Si los dejas vacíos, se utilizará el horario general.
            </small>

            <?php
              $diasSemana = ['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'];
            ?>

            <div class="yams-modal-horario yams-modal-horario-encabezado" aria-hidden="true">
              <span>Día</span>
              <span>Inicio</span>
              <span>Fin</span>
            </div>
            <?php foreach ($diasSemana as $dia): ?>
              <div class="yams-modal-horario">
                <div>
                  <span><?= $dia ?></span>
                </div>
                <div>
                  <input
                    type="time"
                    class="form-control form-control-sm"
                    name="hora_inicio[<?= $dia ?>]"
                    placeholder="Inicio" aria-label="Inicio del <?= $dia ?>">
                </div>
                <div>
                  <input
                    type="time"
                    class="form-control form-control-sm"
                    name="hora_fin[<?= $dia ?>]"
                    placeholder="Fin" aria-label="Fin del <?= $dia ?>">
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="mb-3">
            <label for="claseInicio">Hora de inicio</label>
            <input type="time" name="hora_inicio" id="claseInicio" class="form-control">
          </div>
          <div class="mb-3">
            <label for="claseFin">Hora de fin</label>
            <input type="time" name="hora_fin" id="claseFin" class="form-control">
          </div>
          <div class="mb-3">
            <label for="claseEstado">Estado</label>
            <select name="estado" id="claseEstado" class="form-select">
              <option value="Activa">Activa</option>
              <option value="Cancelada">Cancelada</option>
              <option value="Reprogramada">Reprogramada</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Buscar Cliente para Clases -->
<div class="modal fade" id="modalBuscarClienteClase" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Seleccionar Cliente para Clase</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <input type="text" id="buscarClienteClaseInput" class="form-control" placeholder="Buscar por nombre o teléfono...">
        </div>

        <div class="table-responsive">
        <table class="table table-hover" id="tablaClientesClase">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Teléfono</th>
              <th>Tipo de Clase</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody id="clientesClaseBody">
            <?php foreach ($clientes as $c): $nombre = htmlspecialchars($c['nombre'] ?? ''); // filas compactas (ajuste 21) ?>
<tr><td><?= (int)$c['id'] ?></td><td><?= $nombre ?></td><td><?= htmlspecialchars($c['telefono'] ?? '') ?></td><td><?= htmlspecialchars($c['tipo_clase'] ?? '') ?></td><td><button type="button" class="btn btn-sm btn-tabla-accion btn-tabla-seleccionar seleccionar-cliente-clase" data-id="<?= (int)$c['id'] ?>" data-nombre="<?= $nombre ?>"><i class="fas fa-check"></i> Seleccionar</button></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// ============================================
// Convierte los checkboxes a texto CSV antes de guardar
// ============================================
document.getElementById('formClase').addEventListener('submit', function (e) {
  const seleccionados = Array.from(document.querySelectorAll('input[name="dias[]"]:checked'))
    .map(chk => chk.value)
    .join(',');

  // Si ya existe el campo oculto, lo actualizamos
  let hidden = document.getElementById('hiddenDias');
  if (!hidden) {
    hidden = document.createElement('input');
    hidden.type = 'hidden';
    hidden.name = 'dias';
    hidden.id = 'hiddenDias';
    this.appendChild(hidden);
  }
  hidden.value = seleccionados;
});

// ============================================
// Al abrir el modal para editar, marcar los días guardados
// ============================================
function marcarDiasSeleccionados(diasGuardados) {
  document.querySelectorAll('input[name="dias[]"]').forEach(chk => {
    chk.checked = diasGuardados.includes(chk.value);
  });
}
</script>
