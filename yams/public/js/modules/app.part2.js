
    // ===========================================================
    // INGRESOS EXTRAS
    // ===========================================================

    // Renderiza la tabla de ingresos extras
    function renderIngresosExtras(lista) {
    const tbody = document.getElementById("tablaIngresosExtras");
    if (!tbody) return;

    // Se guarda la lista para llenar el modal al editar (ajuste 19)
    extrasPorId = {};
    (lista || []).forEach(item => { extrasPorId[item.id] = item; });

    // Editar y eliminar solo para el Administrador (ajustes 14, 15 y 19)
    const puedeModificar = window.YAMS_PUEDE_MODIFICAR === true;

    // Se arma el HTML completo y se entrega a la tabla paginada (YamsTabla)
    let html = "";
    (lista || []).forEach(item => {
        const id = parseInt(item.id, 10);
        const forma = String(item.forma_pago ?? "");
        const formaNormalizada = forma.trim().toLowerCase();
        const claseForma = ["efectivo", "transferencia", "tarjeta"].includes(formaNormalizada)
            ? " yams-forma-" + formaNormalizada
            : "";
        const acciones = puedeModificar
            ? `<button type="button" class="btn btn-sm btn-tabla-accion btn-tabla-editar btn-edit-extra" data-id="${id}" title="Editar" aria-label="Editar"><i class="fa-solid fa-pen" aria-hidden="true"></i></button> ` +
              `<button type="button" class="btn btn-sm btn-tabla-accion btn-tabla-eliminar btn-delete-extra" data-id="${id}" title="Eliminar" aria-label="Eliminar"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>`
            : `<span class="text-muted">—</span>`;
        html += `<tr><td>${escaparHtml(item.evento)}</td><td>${escaparHtml(item.fecha)}</td>` +
            `<td data-monto="${parseFloat(item.costo) || 0}">$${parseFloat(item.costo).toFixed(2)}</td>` +
            `<td><span class="badge yams-forma${claseForma}">${escaparHtml(forma)}</span></td><td class="text-center text-nowrap">${acciones}</td></tr>`;
    });

    YamsTabla.reemplazarFilas(tbody.closest("table"), html, { buscador: false });
    prepararFiltrosExtras();
    }

    let extrasPorId = {};

    function escaparHtml(v) {
    return String(v ?? "").replace(/[&<>"']/g, c => (
        { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]
    ));
    }

    // Carga la lista desde el servidor
    function cargarIngresosExtras() {
    fetch("index.php?route=finanzas/extrasList")
        .then(r => r.json())
        .then(res => {
        if (!res.ok) {
            console.error("Error al cargar ingresos extras:", res);
            return;
        }
        renderIngresosExtras(res.data || []);
        })
        .catch(err => {
        console.error("Error de red al cargar ingresos extras:", err);
        });
    }

    // Alta de ingreso extra
    document.addEventListener("submit", function (e) {
    const form = e.target.closest("#formIngresoExtra");
    if (!form) return;

    e.preventDefault();
    const data = new FormData(form);
    const esEdicion = !!data.get("id"); // ajuste 19

    fetch(esEdicion ? "index.php?route=finanzas/extrasUpdate" : "index.php?route=finanzas/extrasStore", {
        method: "POST",
        body: data
    })
        .then(r => r.json())
        .then(res => {
        if (!res.ok) {
            alert(res.msg || "Error al guardar ingreso extra ❌");
            return;
        }

        // Cerrar modal
        const modalEl = document.getElementById("modalIngresoExtra");
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        // Limpiar formulario
        form.reset();

        // Recargar tabla y resumen
        cargarIngresosExtras();
        if (typeof actualizarResumenFinanzas === "function") actualizarResumenFinanzas();

        alert(esEdicion ? "Ingreso extra actualizado ✅" : "Ingreso extra guardado ✅");
        })
        .catch(err => {
        console.error("Error de red al guardar ingreso extra:", err);
        alert("Error de conexión al guardar ingreso extra ❌");
        });
    });

    // Eliminar ingreso extra
    document.addEventListener("click", function (e) {
    const btn = e.target.closest(".btn-delete-extra");
    if (!btn) return;

    const id = btn.dataset.id;
    if (!id) return;

    if (!confirm("¿Eliminar este ingreso extra?")) return;

    const body = new URLSearchParams({ id });

    fetch("index.php?route=finanzas/extrasDelete", {
        method: "POST",
        body
    })
        .then(r => r.json())
        .then(res => {
        if (!res.ok) {
            alert(res.msg || "No se pudo eliminar el ingreso extra ❌");
            return;
        }

        // Recargar tabla y resumen
        cargarIngresosExtras();
        if (typeof actualizarResumenFinanzas === "function") actualizarResumenFinanzas();

        alert("Ingreso extra eliminado ✅");
        })
        .catch(err => {
        console.error("Error de red al eliminar ingreso extra:", err);
        alert("Error de conexión al eliminar ingreso extra ❌");
        });
    });

    // Editar ingreso extra desde Administración (ajuste 19): reutiliza el modal de alta
    document.addEventListener("click", function (e) {
    const btn = e.target.closest(".btn-edit-extra");
    if (!btn) return;

    const item = extrasPorId[btn.dataset.id];
    const modalEl = document.getElementById("modalIngresoExtra");
    const form = document.getElementById("formIngresoExtra");
    if (!item || !modalEl || !form || !form.elements.id) return;

    form.reset();
    form.elements.id.value = item.id;
    form.elements.evento.value = item.evento || "";
    form.elements.fecha.value = (item.fecha || "").slice(0, 10);
    form.elements.costo.value = item.costo;
    form.elements.forma_pago.value = item.forma_pago || "Efectivo";

    bootstrap.Modal.getOrCreateInstance(modalEl).show();
    });

    // Al cerrar el modal vuelve a quedar como "Nuevo" (sin id)
    document.addEventListener("hidden.bs.modal", function (e) {
    if (e.target.id !== "modalIngresoExtra") return;
    const form = document.getElementById("formIngresoExtra");
    if (form) {
        form.reset();
        if (form.elements.id) form.elements.id.value = "";
    }
    });

    // Cargar ingresos extras al entrar al dashboard (una sola vez)
    document.addEventListener("DOMContentLoaded", function () {
    if (document.getElementById("tablaIngresosExtras")) {
        cargarIngresosExtras();
    }
    });



// =========================    
// ESPECIALIDADES (CRUD)
// =========================
window.showAddEspecialidadModal = function () {
    const form = document.getElementById("formEspecialidad");
    if (form) form.reset();
    qs("#especialidadId").value = "";
    new bootstrap.Modal(document.getElementById("modalEspecialidad")).show();
};

function recargarEspecialidades() {
    if (qs("#especialidadesContent")) {
        localStorage.setItem("lastSection", "especialidades");
    }
    location.reload();
}

const formEspecialidad = document.getElementById("formEspecialidad");
if (formEspecialidad) {
    formEspecialidad.addEventListener("submit", function (e) {
        e.preventDefault();
        const data = new FormData(this);
        const url = data.get("id") ? "index.php?route=especialidad/update" : "index.php?route=especialidad/store";

        fetch(url, { method: "POST", body: data })
        .then(r => r.json())
        .then(res => {
            if (res.ok) {
                bootstrap.Modal.getInstance(document.getElementById("modalEspecialidad")).hide();
                recargarEspecialidades();
            } else {
                alert("Error al guardar especialidad");
            }
        });
    });
}

document.addEventListener("click", function(e) {
    if (e.target.closest(".btn-edit-especialidad")) {
        const id = e.target.closest(".btn-edit-especialidad").dataset.id;
        fetch("index.php?route=especialidad/find", {
            method: "POST", body: new URLSearchParams({ id })
        })
        .then(r => r.json())
        .then(data => {
            qs("#especialidadId").value = data.id;
            qs("#especialidadNombre").value = data.nombre;
            qs("#especialidadDescripcion").value = data.descripcion;
            new bootstrap.Modal(document.getElementById("modalEspecialidad")).show();
        });
    }

    if (e.target.closest(".btn-delete-especialidad")) {
        const id = e.target.closest(".btn-delete-especialidad").dataset.id;
        if (confirm("¿Eliminar especialidad #" + id + "?")) {
            fetch("index.php?route=especialidad/delete", {
                method: "POST", body: new URLSearchParams({ id })
            })
            .then(r => r.json())
            .then(res => res.ok ? recargarEspecialidades() : alert("Error al eliminar especialidad"));
        }
    }
});

// =========================
// USUARIOS (CRUD)
// =========================
window.showAddUserModal = function () {
    const form = document.getElementById("formUser");
    if (form) form.reset();
    qs("#userId").value = "";
    new bootstrap.Modal(document.getElementById("modalUser")).show();
};

const formUser = document.getElementById("formUser");
if (formUser) {
    formUser.addEventListener("submit", function (e) {
        e.preventDefault();
        const data = new FormData(this);
        const url = data.get("id") ? "index.php?route=user/update" : "index.php?route=user/store";

        fetch(url, { method: "POST", body: data })
        .then(r => r.json())
        .then(res => {
            if (res.ok) {
                bootstrap.Modal.getInstance(document.getElementById("modalUser")).hide();
                localStorage.setItem("lastSection", "usuarios"); location.reload();
            } else {
                alert("Error al guardar usuario ❌");
            }
        })
        .catch(err => console.error("Error usuario:", err));
    });
}

document.addEventListener("click", function (e) {
    // Editar usuario
    if (e.target.closest(".btn-edit-user")) {
        const id = e.target.closest(".btn-edit-user").dataset.id;
        fetch("index.php?route=user/find", { 
            method: "POST", 
            body: new URLSearchParams({ id }) 
        })
        .then(r => r.json())
        .then(data => {
            qs("#userId").value = data.id;
            qs("#userUsername").value = data.username;
            qs("#userName").value = data.name;
            qs("#userRole").value = data.role;
            qs("#userPassword").value = ""; // vacío al editar
            new bootstrap.Modal(document.getElementById("modalUser")).show();
        });
    }

    // Eliminar usuario
    if (e.target.closest(".btn-delete-user")) {
        const id = e.target.closest(".btn-delete-user").dataset.id;
        if (confirm("¿Eliminar usuario #" + id + "?")) {
            fetch("index.php?route=user/delete", { 
                method: "POST", 
                body: new URLSearchParams({ id }) 
            })
            .then(r => r.json())
            .then(res => res.ok ? (localStorage.setItem("lastSection", "usuarios"), location.reload()) : alert("Error al eliminar usuario ❌"));
        }
    }
});

// =========================
// CLASES (CRUD)
// =========================
window.showAddClaseModal = function() {
    const form = document.getElementById("formClase");
    if (form) form.reset();
    const id = document.getElementById("claseId");
    if (id) id.value = "";
    new bootstrap.Modal(document.getElementById("modalClase")).show();
};

const formClase = document.getElementById("formClase");
if (formClase) {
    formClase.addEventListener("submit", function (e) {
        e.preventDefault();
        const data = new FormData(this);
        const url = data.get("id") ? "index.php?route=clase/update" : "index.php?route=clase/store";
        fetch(url, { method: "POST", body: data })
        .then(r => r.json())
        .then(res => {
            if (res.ok) {
                bootstrap.Modal.getInstance(document.getElementById("modalClase")).hide();
                localStorage.setItem("lastSection", "clases"); location.reload();
            } else {
                alert("Error al guardar la clase ❌");
            }
        });
    });
}

document.addEventListener("click", function(e){
    const claseArea = document.getElementById("clasesContent");
    if (!claseArea) return;

    // =====================================================
    // 🟢 EDITAR CLASE
    // =====================================================
    const btnEdit = e.target.closest(".btn-edit-clase");
    if (btnEdit) {
        const id = btnEdit.dataset.id;

        fetch("index.php?route=clase/find", { 
            method: "POST", 
            body: new URLSearchParams({ id }) 
        })
        .then(r => r.json())
        .then(data => {
            // Campos base
            qs("#claseId").value        = data.id;
            qs("#claseNombre").value    = data.nombre;
            qs("#claseCategoria").value = data.categoria;
            qs("#claseInstructor").value= data.instructor_id;
            qs("#claseInicio").value    = data.hora_inicio;
            qs("#claseFin").value       = data.hora_fin;
            qs("#claseEstado").value    = data.estado;

            // ✅ Marcar los días según lo guardado en la BD
            document.querySelectorAll('input[name="dias[]"]').forEach(chk => chk.checked = false);
            if (data.dias) {
                const diasSeleccionados = data.dias.split(",");
                document.querySelectorAll('input[name="dias[]"]').forEach(chk => {
                    if (diasSeleccionados.includes(chk.value)) chk.checked = true;
                });
            }

            // Mostrar modal
            new bootstrap.Modal(document.getElementById("modalClase")).show();
        })
        .catch(err => {
            console.error("Error al cargar clase:", err);
            alert("❌ Error al cargar los datos de la clase");
        });
    }

    // =====================================================
    // 🔴 ELIMINAR CLASE
    // =====================================================
    const btnDel = e.target.closest(".btn-delete-clase");
    if (btnDel) {
        const id = btnDel.dataset.id;
        if (confirm("¿Eliminar clase #" + id + "?")) {
            fetch("index.php?route=clase/delete", { 
                method: "POST", 
                body: new URLSearchParams({ id }) 
            })
            .then(r => r.json())
            .then(res => res.ok ? (localStorage.setItem("lastSection", "clases"), location.reload()) : alert("❌ Error al eliminar clase"))
            .catch(err => console.error("Error al eliminar clase:", err));
        }
    }
});


// =========================
// CLASE - ALUMNOS (Asignación)
// =========================
window.showAddClaseAlumnoModal = function(claseId) {
    const form = document.getElementById("formClaseAlumno");
    if (form) form.reset();
    qs("#caId").value = "";
    qs("#caClaseId").value = claseId;
    new bootstrap.Modal(document.getElementById("modalClaseAlumno")).show();
};

const formClaseAlumno = document.getElementById("formClaseAlumno");
if (formClaseAlumno) {
    formClaseAlumno.addEventListener("submit", function (e) {
        e.preventDefault();
        const data = new FormData(this);
        const url = data.get("id") ? "index.php?route=clasealumno/update" : "index.php?route=clasealumno/assign";
        fetch(url, { method: "POST", body: data })
        .then(r=>r.json())
        .then(res=>{
            if (res.ok) {
                bootstrap.Modal.getInstance(document.getElementById("modalClaseAlumno")).hide();
                localStorage.setItem("lastSection", "claseAlumnos"); location.reload();
            } else {
                alert("Error al asignar alumno ❌");
            }
        });
    });
}

document.addEventListener("click", function(e){
    const area = document.getElementById("claseAlumnosContent");
    if (!area) return;

    // Editar asignación
    const btnEdit = e.target.closest(".btn-edit-clasealumno");
    if (btnEdit) {
        const id = btnEdit.dataset.id;
        fetch("index.php?route=clasealumno/find", { method:"POST", body:new URLSearchParams({id}) })
        .then(r=>r.json())
        .then(data=>{
            qs("#caId").value      = data.id;
            qs("#caClaseId").value = data.clase_id;
            qs("#caCliente").value = data.cliente_id;
            qs("#caEstado").value  = data.estado;
            new bootstrap.Modal(document.getElementById("modalClaseAlumno")).show();
        });
    }

    // Eliminar asignación
    const btnDel = e.target.closest(".btn-delete-clasealumno");
    if (btnDel) {
        const id = btnDel.dataset.id;
        if (confirm("¿Quitar alumno asignado #" + id + "?")) {
            fetch("index.php?route=clasealumno/delete", { method:"POST", body:new URLSearchParams({id}) })
            .then(r=>r.json())
            .then(res => res.ok ? (localStorage.setItem("lastSection", "claseAlumnos"), location.reload()) : alert("Error al eliminar asignación ❌"));
        }
    }
});

// =========================
// TIPOS DE CLASE (CRUD)
// =========================
window.showAddTipoClaseModal = function() {
    const form = document.getElementById("formTipoClase");
    if (form) form.reset();
    qs("#tipoClaseId").value = "";
    new bootstrap.Modal(document.getElementById("modalTipoClase")).show();
};

const formTipoClase = document.getElementById("formTipoClase");
if (formTipoClase) {
    formTipoClase.addEventListener("submit", function (e) {
        e.preventDefault();
        const data = new FormData(this);
        const url = data.get("id")
            ? "index.php?route=tipoclase/update"
            : "index.php?route=tipoclase/store";

        fetch(url, { method: "POST", body: data })
            .then(r => r.text()) // ⬅️ primero como texto
            .then(texto => {
                console.log("Respuesta cruda tipoclase:", texto);

                let res;
                try {
                    res = JSON.parse(texto);
                } catch (err) {
                    alert("Error en la respuesta del servidor (tipos de clase). Revisa la consola.");
                    console.error("Error al parsear JSON tipoclase:", err);
                    return;
                }

                if (res.ok) {
                    const modal = bootstrap.Modal.getInstance(
                        document.getElementById("modalTipoClase")
                    );
                    if (modal) modal.hide();

                    localStorage.setItem('lastSection', 'tipoClases');
                    location.reload();
                } else {
                    alert("Error al guardar tipo de clase ❌");
                }
            })
            .catch(err => {
                console.error("Error en fetch tipoclase:", err);
                alert("Error de conexión con el servidor ❌");
            });
    });
}


document.addEventListener("click", function(e) {
    if (e.target.closest(".btn-edit-tipoclase")) {
        const id = e.target.closest(".btn-edit-tipoclase").dataset.id;
        fetch("index.php?route=tipoclase/find", {
            method: "POST",
            body: new URLSearchParams({ id })
        })
        .then(r => r.json())
        .then(data => {
            qs("#tipoClaseId").value = data.id;
            qs("#tipoClaseNombre").value = data.nombre;
            qs("#tipoClaseDescripcion").value = data.descripcion;

            const estadoEl = qs("#tipoClaseEstado");
            if (estadoEl) estadoEl.value = data.estado || "Activo";            
            new bootstrap.Modal(document.getElementById("modalTipoClase")).show();
        })
        .catch(err => {
            console.error("Error al cargar Tipo de Clase", err);
            alert("Error al cargar Tipo de Clase ❌");
        });
    }

    if (e.target.closest(".btn-delete-tipoclase")) {
        const id = e.target.closest(".btn-delete-tipoclase").dataset.id;
        if (confirm("¿Eliminar tipo de clase #" + id + "?")) {
            fetch("index.php?route=tipoclase/delete", {
                method: "POST",
                body: new URLSearchParams({ id })
            })
            .then(r => r.json())
            .then(res => {
                if (res.ok) {
                    localStorage.setItem('lastSection', 'tipoClases');
                    location.reload();
                } else {
                    alert("Error al eliminar tipo de clase ❌");
                }
            });
        }
    }
});

// ===========================================================
// SELECCIONAR CLIENTE PARA CLASES
// ===========================================================
document.addEventListener("click", function (e) {
  const btn = e.target.closest(".seleccionar-cliente-clase");
  if (!btn) return;

  const clienteId = btn.dataset.id;
  const clienteNombre = btn.dataset.nombre;

  // Obtener referencia al modal de búsqueda de cliente para clases
  const modalBuscarClaseEl = document.getElementById("modalBuscarClienteClase");
  const modalBuscarClase = bootstrap.Modal.getInstance(modalBuscarClaseEl);

  // Cerrar el modal y volver al modal de clase
  modalBuscarClaseEl.addEventListener("hidden.bs.modal", function handleClose() {
    modalBuscarClaseEl.removeEventListener("hidden.bs.modal", handleClose);

    // Llenar los campos del modal de clase
    document.getElementById("claseClienteId").value = clienteId;
    document.getElementById("claseClienteNombre").value = clienteNombre;
    document.getElementById("claseNombre").value = clienteNombre;

    // Reabrir el modal de clase
    bootstrap.Modal.getOrCreateInstance(document.getElementById("modalClase")).show();

    // Efecto visual breve
    const field = document.getElementById("claseClienteNombre");
    field.classList.add("highlight-green");
    setTimeout(() => field.classList.remove("highlight-green"), 1200);
  });

  modalBuscarClase.hide();
});

// ===========================================================
// BÚSQUEDA EN VIVO DE CLIENTES EN MODAL DE CLASES
// ===========================================================
document.addEventListener("keyup", function (e) {
  const input = e.target.closest("#buscarClienteClaseInput");
  if (!input) return;

  const filter = input.value.toLowerCase();
  const filas = document.querySelectorAll("#clientesClaseBody tr");

  filas.forEach(row => {
    const texto = row.textContent.toLowerCase(); // textContent: no recalcula diseño (ajuste 21)
    row.style.display = texto.includes(filter) ? "" : "none";
  });
});

// =========================================
// SELECCIONAR CLIENTE PARA CLASES
// =========================================
document.addEventListener("click", function (e) {
  const btn = e.target.closest(".seleccionar-cliente-clase");
  if (!btn) return;

  const clienteId = btn.dataset.id;
  const clienteNombre = btn.dataset.nombre;

  // Cerrar el modal de búsqueda de cliente
  const modalBuscar = bootstrap.Modal.getInstance(document.getElementById("modalBuscarClienteClase"));
  modalBuscar.hide();

  // Pequeño delay para esperar que el modal de búsqueda termine su animación
  setTimeout(() => {
    // Asignar datos al modal de clase
    document.getElementById("claseClienteId").value = clienteId;
    document.getElementById("claseNombre").value = clienteNombre;

    // Reabrir el modal de clase
    const modalClase = bootstrap.Modal.getOrCreateInstance(document.getElementById("modalClase"));
    modalClase.show();

    // Efecto visual rápido
    const field = document.getElementById("claseNombre");
    field.classList.add("highlight-green");
    setTimeout(() => field.classList.remove("highlight-green"), 1000);
  }, 400); // Delay suficiente para que el modal anterior se cierre visualmente  
});

// =========================================
// INGRESOS DIARIOS DEL MES
// ===========================================

async function cargarIngresosDiariosMesActual() {
  try {
    const resDia  = await fetch("index.php?route=finanzas/ingresosDiarios");
    const dataDia = await resDia.json();
    if (dataDia && dataDia.ok) {
      renderIngresosDiarios(dataDia);
    }
  } catch (e) {
    console.error("Error al cargar ingresos diarios:", e);
  }
}

function renderIngresosDiarios(data) {
  try {
    marcarColumnaHoyIngresosDiarios();    
    const tbody = document.getElementById("tablaIngresosDiariosBody");
    if (!tbody) return;

    const dias = data.dias || [];

    // Etiqueta con el mes y año
    const label = document.getElementById("labelMesIngresosDiarios");
    if (label) {
      const refDate = new Date(data.year, (data.month || 1) - 1, 1);
      let textoMes = refDate.toLocaleString("es-MX", {
        month: "long",
        year: "numeric"
      });
      textoMes = textoMes.charAt(0).toUpperCase() + textoMes.slice(1);
      label.textContent = textoMes;
    }

    if (!dias.length) {
      tbody.innerHTML = `
        <tr>
          <td colspan="8" class="text-center text-muted sin-datos">
            No hay datos para el mes actual.
          </td>
        </tr>`;
      return;
    }

    // Ordenar días por fecha
    const sorted = dias.slice().sort((a, b) => a.fecha.localeCompare(b.fecha));

    // Agrupar en semanas (Semana 1, 2, 3...) con columnas L–D
    let weeks = [];
    let currentWeek = null;
    let currentWeekNum = 1;
    let lastCol = 0;

    sorted.forEach(item => {
      const fecha = item.fecha;
      const total = parseFloat(item.total) || 0;

      const jsDate = new Date(fecha + "T00:00:00");
      let dow = jsDate.getDay();       // 0=Dom ... 6=Sab
      let col = (dow === 0) ? 7 : dow; // 1=Lun ... 7=Dom

      if (!currentWeek) {
        currentWeek = { num: currentWeekNum, dias: {} };
        weeks.push(currentWeek);
      } else if (col < lastCol) {
        // Cuando cambiamos de semana (de Domingo → Lunes)
        currentWeekNum++;
        currentWeek = { num: currentWeekNum, dias: {} };
        weeks.push(currentWeek);
      }

      currentWeek.dias[col] = { fecha, total };
      lastCol = col;
    });

    const hoyStr = new Date().toISOString().slice(0, 10);

    // Pintar tabla
    tbody.innerHTML = "";
    weeks.forEach(week => {
      const tr = document.createElement("tr");

      // Columna "Semana"
      const tdSemana = document.createElement("td");
      tdSemana.textContent = week.num;
      tdSemana.classList.add("fw-bold", "text-center", "col-semana");
      tr.appendChild(tdSemana);

      // Columnas Lunes–Domingo
      for (let col = 1; col <= 7; col++) {
        const td = document.createElement("td");
        td.classList.add("text-center", "align-middle");

        const info = week.dias[col];
        if (info) {
          const dia = info.fecha.substring(8, 10);
          const mes = info.fecha.substring(5, 7);
          const monto = parseFloat(info.total) || 0;

          // 🔹 AQUI conectamos con tu CSS: td[data-monto]
          td.setAttribute("data-monto", monto.toFixed(2));
          aplicarEstiloMontoCelda(td, monto);

          td.innerHTML = `
            <div class="fecha-dia fw-semibold">${dia}/${mes}</div>
            <div class="monto-dia">$${monto.toFixed(2)}</div>
          `;

          // Si es hoy, resaltamos (usa tu clase td-hoy si la definiste)
          if (info.fecha === hoyStr) {
            td.classList.add("td-hoy");
          }
        } else {
          td.innerHTML = `<span class="text-muted">-</span>`;
        }

        tr.appendChild(td);
      }

      tbody.appendChild(tr);
    });
    activarTooltips();
  } catch (e) {
    console.error("Error al renderizar ingresos diarios:", e);
  }
}


// Actualizar la tabla visible en Ingresos de Administrador.
document.addEventListener("DOMContentLoaded", () => {
  const finanzasSection = document.getElementById("finanzasContent");
  if (!finanzasSection) return;

  const pestanaDiarios = document.getElementById("ingresosDiariosTab");
  const pestanaExtras = document.getElementById("ingresosExtrasTab");
  const actualizarTablaVisible = () => {
    if (finanzasSection.style.display === "none") return;
    if (pestanaDiarios.classList.contains("active")) cargarIngresosDiariosMesActual();
    if (pestanaExtras.classList.contains("active") && window.jQuery?.fn?.DataTable?.isDataTable("#tablaExtras")) {
      $("#tablaExtras").DataTable().columns.adjust();
    }
  };

  pestanaDiarios.addEventListener("shown.bs.tab", actualizarTablaVisible);
  pestanaExtras.addEventListener("shown.bs.tab", actualizarTablaVisible);
  const observer = new MutationObserver(actualizarTablaVisible);
  observer.observe(finanzasSection, { attributes: true, attributeFilter: ["style"] });
  actualizarTablaVisible();
});

// =========================
// BUSCADOR POR NOMBRE EN PAGOS
// =========================
document.addEventListener("keyup", function (e) {
  const input = e.target.closest("#buscarPagoInput");
  if (!input) return;

  aplicarFiltrosPagos();
});

// =========================
// FILTRO POR ESTADO EN PAGOS
// =========================
document.addEventListener("change", function (e) {
  const control = e.target.closest("#filtroEstadoPago, #filtroFormaPago, #pagoDesde, #pagoHasta");
  if (!control) return;

  aplicarFiltrosPagos();
});

document.addEventListener("click", function (e) {
  if (!e.target.closest("#limpiarFiltrosPagos")) return;
  ["buscarPagoInput", "filtroEstadoPago", "filtroFormaPago", "pagoDesde", "pagoHasta"].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.value = "";
  });
  aplicarFiltrosPagos();
});

// =========================
// FUNCIÓN CENTRAL DE FILTROS (nombre + estado)
// La tabla de pagos está paginada: se filtra con DataTables para
// buscar en todos los registros y no solo en la página visible.
// =========================
function aplicarFiltrosPagos() {
  const tabla = document.getElementById("tablaPagos");
  if (!tabla || !window.jQuery || !$.fn.DataTable.isDataTable(tabla)) return;

  const texto = document.getElementById("buscarPagoInput")?.value || "";
  const estado = document.getElementById("filtroEstadoPago")?.value || "";
  const forma = document.getElementById("filtroFormaPago")?.value || "";

  const dt = $(tabla).DataTable();
  dt.column(0).search(texto, false, true);
  YamsTabla.buscarExacto(dt, 4, estado);
  YamsTabla.buscarExacto(dt, 6, forma);
  dt.draw(); // el rango de fechas (columna 2) se evalúa en cada dibujado
}

// =========================
// PAGOS: TOTALES POR FORMA DE PAGO (ajuste 06)
// Suma los pagos que pasan los filtros, en todas las páginas.
// =========================
const FORMAS_PAGO = ["Efectivo", "Tarjeta", "Transferencia"];

function formatoMonedaMx(n) {
  return Number(n || 0).toLocaleString("es-MX", { style: "currency", currency: "MXN" });
}

function pintarTotales(contenedorId, filas, colMonto, colForma, etiqueta) {
  const cont = document.getElementById(contenedorId);
  if (!cont) return;

  const sumas = { Efectivo: 0, Tarjeta: 0, Transferencia: 0, Otra: 0 };
  let total = 0;
  filas.forEach(tr => {
    const monto = parseFloat(tr.cells[colMonto]?.dataset.monto || "0") || 0;
    if (colForma !== null && colForma !== undefined) {
      const forma = (tr.cells[colForma]?.textContent || "").trim();
      sumas[FORMAS_PAGO.includes(forma) ? forma : "Otra"] += monto;
    }
    total += monto;
  });

  const chip = (clase, nombre, valor) =>
    `<span class="yams-total yams-total-${clase}"><small>${nombre}</small><strong>${formatoMonedaMx(valor)}</strong></span>`;

  // Tablas sin forma de pago (egresos): solo el total del resultado
  if (colForma === null || colForma === undefined) {
    cont.innerHTML = chip("total", `Total · ${filas.length.toLocaleString("es-MX")} ${etiqueta}`, total);
    return;
  }

  cont.innerHTML =
    chip("efectivo", "Efectivo", sumas.Efectivo) +
    chip("tarjeta", "Tarjeta", sumas.Tarjeta) +
    chip("transferencia", "Transferencia", sumas.Transferencia) +
    (sumas.Otra ? chip("otra", "Sin forma", sumas.Otra) : "") +
    chip("total", `Total · ${filas.length.toLocaleString("es-MX")} ${etiqueta}`, total);
}

function actualizarTotalesPagos() {
  pintarTotales("totalesPagos", YamsTabla.filasFiltradas("#tablaPagos"), 1, 6, "pagos");
}

window.prepararFiltrosPagos = function () {
  const tabla = document.getElementById("tablaPagos");
  if (!tabla || !window.jQuery || !$.fn.DataTable.isDataTable(tabla)) return;
  YamsTabla.rangoFechas(tabla, 2, "#pagoDesde", "#pagoHasta");
  $(tabla).on("draw.dt", actualizarTotalesPagos);
  actualizarTotalesPagos();
};


function marcarColumnaHoyIngresosDiarios() {
  const table = document.querySelector(".tabla-ingresos-diarios");
  if (!table) return;

  // JS: 0=Dom,1=Lun,...6=Sab -> lo convertimos a 1..7 (Lun..Dom)
  const d = new Date();
  const jsDay = d.getDay();
  const colIndex = jsDay === 0 ? 7 : jsDay; // Dom=7, Lun=1...

  // Encabezado
  const th = table.querySelector(`thead th:nth-child(${colIndex + 1})`); 
  // +1 porque la primera columna es "Semana"
  if (th) th.classList.add("col-hoy");

  // Celdas del body
  table.querySelectorAll(`tbody tr`).forEach(tr => {
    const td = tr.querySelector(`td:nth-child(${colIndex + 1})`);
    if (td) td.classList.add("col-hoy");
  });
}

/* =========================
   HELPERS VISUALES
========================= */

function aplicarEstiloMontoCelda(td, monto) {
  td.classList.remove("monto-cero", "monto-ok");
  if (!monto || Number(monto) <= 0) {
    td.classList.add("monto-cero");
  } else {
    td.classList.add("monto-ok");
  }
}

function activarTooltips() {
  const els = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
  );
  els.forEach(el => new bootstrap.Tooltip(el));
}

// =========================
// BÚSQUEDA Y FILTROS DE CONSULTA (ingresos extra 07-08 y egresos 11-12)
// Un solo componente para las dos tablas: buscador de texto, forma de pago
// (opcional), rango de fechas, periodos rápidos, botón Limpiar y totales del
// resultado. Cada tabla pasa sus ids y el número de sus columnas.
// =========================
function crearFiltrosTabla(cfg) {
  const ids = [cfg.buscar, cfg.forma, cfg.desde, cfg.hasta, cfg.periodo].filter(Boolean);
  const valor = id => (id && document.getElementById(id)?.value) || "";
  const tablaLista = () => {
    const t = document.getElementById(cfg.tabla);
    return t && window.jQuery && $.fn.DataTable.isDataTable(t) ? t : null;
  };

  function actualizarTotales() {
    pintarTotales(cfg.totales, YamsTabla.filasFiltradas("#" + cfg.tabla), cfg.colMonto, cfg.colForma, cfg.etiqueta);
  }

  function aplicar() {
    const t = tablaLista();
    if (!t) return;
    const dt = $(t).DataTable();
    dt.column(cfg.colTexto).search(valor(cfg.buscar), false, true);
    if (cfg.forma) YamsTabla.buscarExacto(dt, cfg.colForma, valor(cfg.forma));
    dt.draw();
  }

  // Se llama cada vez que la tabla recibe filas; engancha los filtros una sola vez
  function preparar() {
    const t = tablaLista();
    if (!t || t._yamsFiltros) {
      actualizarTotales();
      return;
    }
    t._yamsFiltros = true;
    YamsTabla.rangoFechas(t, cfg.colFecha, "#" + cfg.desde, "#" + cfg.hasta);
    $(t).on("draw.dt", actualizarTotales);
    aplicar();
  }

  document.addEventListener("input", function (e) {
    if (cfg.buscar && e.target.id === cfg.buscar) aplicar();
  });

  document.addEventListener("change", function (e) {
    const id = e.target.id;
    if (!id || id === cfg.buscar || !ids.includes(id)) return;

    const periodo = cfg.periodo && document.getElementById(cfg.periodo);
    if (id === cfg.periodo) {
      const rango = rangoDePeriodo(e.target.value);
      if (rango) {
        document.getElementById(cfg.desde).value = fechaLocalIso(rango[0]);
        document.getElementById(cfg.hasta).value = fechaLocalIso(rango[1]);
      }
    } else if ((id === cfg.desde || id === cfg.hasta) && periodo) {
      periodo.value = ""; // fechas a mano = periodo personalizado
    }
    aplicar();
  });

  document.addEventListener("click", function (e) {
    if (!cfg.limpiar || !e.target.closest("#" + cfg.limpiar)) return;
    ids.forEach(id => {
      const el = document.getElementById(id);
      if (el) el.value = "";
    });
    aplicar();
  });

  return { preparar, aplicar };
}

// Fechas en hora local (AAAA-MM-DD), no en UTC
function fechaLocalIso(d) {
  const p = n => String(n).padStart(2, "0");
  return `${d.getFullYear()}-${p(d.getMonth() + 1)}-${p(d.getDate())}`;
}

function rangoDePeriodo(periodo) {
  const hoy = new Date();
  const y = hoy.getFullYear(), m = hoy.getMonth();
  switch (periodo) {
    case "hoy": return [hoy, hoy];
    case "semana": {
      const lunes = new Date(hoy);
      lunes.setDate(hoy.getDate() - ((hoy.getDay() + 6) % 7));
      const domingo = new Date(lunes);
      domingo.setDate(lunes.getDate() + 6);
      return [lunes, domingo];
    }
    case "mes": return [new Date(y, m, 1), new Date(y, m + 1, 0)];
    case "mesAnterior": return [new Date(y, m - 1, 1), new Date(y, m, 0)];
    case "anio": return [new Date(y, 0, 1), new Date(y, 11, 31)];
    default: return null;
  }
}

// Ingresos extras · columnas: 0 Evento · 1 Fecha · 2 Costo · 3 Forma de pago · 4 Acciones
const filtrosExtras = crearFiltrosTabla({
  tabla: "tablaExtras", totales: "totalesExtras", etiqueta: "registros",
  buscar: "buscarExtra", forma: "filtroFormaExtra", periodo: "extraPeriodo",
  desde: "extraDesde", hasta: "extraHasta", limpiar: "limpiarFiltrosExtras",
  colTexto: 0, colFecha: 1, colMonto: 2, colForma: 3
});
function prepararFiltrosExtras() { filtrosExtras.preparar(); }

// Egresos · columnas: 0 Concepto · 1 Monto · 2 Fecha · 3 Acciones (sin forma de pago:
// todos se registran en efectivo)
const filtrosEgresos = crearFiltrosTabla({
  tabla: "tablaEgresos", totales: "totalesEgresos", etiqueta: "egresos",
  buscar: "buscarEgreso", forma: null, periodo: "egresoPeriodo",
  desde: "egresoDesde", hasta: "egresoHasta", limpiar: "limpiarFiltrosEgresos",
  colTexto: 0, colFecha: 2, colMonto: 1, colForma: null
});
window.prepararFiltrosEgresos = function () { filtrosEgresos.preparar(); };
