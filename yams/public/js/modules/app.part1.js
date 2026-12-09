    document.addEventListener("DOMContentLoaded", function () {

    // Evita que Bootstrap mantenga el "fade" bloqueado al cerrar un modal dentro de otro
    document.addEventListener("hidden.bs.modal", function () {
    document.body.classList.remove("modal-open");
    document.querySelectorAll(".modal-backdrop").forEach(b => b.remove());
    });


    // =========================
    // Utilidades
    // =========================
    window.qs = function(sel, root = document) { return root.querySelector(sel); };
    window.qsa = function(sel, root = document) { return Array.from(root.querySelectorAll(sel)); };

    // === LOGIN ===
    const loginForm = document.getElementById("loginForm");
    if (loginForm) {
        loginForm.addEventListener("submit", function (e) {
            e.preventDefault();
            const data = new FormData(this);

            fetch("index.php?route=auth/signin", {
                method: "POST",
                body: data
            })
            .then(r => r.json())
            .then(res => {
                if (res.ok) {
                    window.location.href = res.redirect;
                } else {
                    alert(res.message || "Usuario o contraseña incorrectos");
                }
            })
            .catch(err => {
                console.error("Error en login:", err);
                alert("Error de conexión con el servidor.");
            });
        });
    }

    // =========================
    // CAMBIO SECCIÓN PRINCIPAL
    // =========================
    let calendarInstance = null;

    window.showSection = function(section, el = null) {
    const sections = [
        "dashboardContent", "clientesContent", "instructoresContent",
        "pagosContent", "finanzasContent", "ingresosContent", "egresosContent",
        "usuariosContent", "clasesContent", "claseAlumnosContent",
        "tipoClasesContent", "especialidadesContent"
    ];

    // Ocultar todas las secciones
    sections.forEach(id => {
        const div = document.getElementById(id);
        if (div) div.style.display = "none";
    });

    // Mostrar solo la sección seleccionada
    const active = document.getElementById(section + "Content");
    if (active) active.style.display = "block";
    if (section === "dashboard" && typeof refrescarPanelPrincipal === "function") {
        refrescarPanelPrincipal();
    }

    // Marcar enlace activo
    qsa(".sidebar .nav-link").forEach(link => link.classList.remove("active"));
    if (el) el.classList.add("active");

    const submenu = qs("#instructoresSubmenu");
    if (submenu) {
        const expanded = section === "instructores" || section === "especialidades";
        submenu.hidden = !expanded;
        qs("#instructoresNav").setAttribute("aria-expanded", String(expanded));
    }

    // Celular: desplazar la opción activa y su submenú dentro de la fila.
    if (el && window.innerWidth < 768) {
        const navItem = el.closest(".sidebar-nav-group") || el;
        navItem.scrollIntoView({ block: "nearest", inline: "center" });
        window.scrollTo(0, 0);
    }

    // Inicializar calendario si estamos en Clases
    if (section === "clases") {
        setTimeout(() => {
        if (typeof initCalendar === "function") {
            if (!calendarInstance) {
            calendarInstance = initCalendar();
            } else {
            calendarInstance.render();
            }
        }
        }, 300);
    } else {
        if (calendarInstance) {
        calendarInstance.destroy();
        calendarInstance = null;
        }
    }

    // (Se quitó el registro de 'shown.bs.modal' que se repetía en cada cambio de
    // sección y acumulaba listeners; Bootstrap ya pone modal-open por sí mismo.)
    };

    // =========================
    // Restaurar última sección activa (post-guardado)
    // =========================
    const lastSection = localStorage.getItem('lastSection');
    if (lastSection) {
        // Algunos enlaces del menú solo tienen onclick (Usuarios, Ingresos, Egresos)
        const navLink = qs(`.sidebar .nav-link[data-section="${CSS.escape(lastSection)}"]`)
            || qs(`.sidebar .nav-link[onclick*="'${CSS.escape(lastSection)}'"]`);
        showSection(lastSection, navLink);
        localStorage.removeItem('lastSection');
    }


    // =========================
    // ANIMACIONES
    // =========================

    function animateNumbers() {
        qsa(".animate-number").forEach(num => {
            const finalNumber = num.textContent;
            num.textContent = "0";
            setTimeout(() => { num.textContent = finalNumber; }, 500);
        });
    }

    // =========================
    // CLIENTES (CRUD)
    // =========================
    window.showAddClientModal = function() {
        const form = document.getElementById("formAddClient");
        if (form) form.reset();
        const id = document.getElementById("clientId");
        if (id) id.value = "";
        const modalEl = document.getElementById("clientModal");
        if (modalEl) new bootstrap.Modal(modalEl).show();
    };

    const formAddClient = document.getElementById("formAddClient");
    if (formAddClient) {
    formAddClient.addEventListener("submit", function (e) {
        e.preventDefault();

        // construimos JSON y lo dejamos en el hidden
        prepararHorariosCliente();

        const data = new FormData(this);
        const url = data.get("id")
        ? "index.php?route=cliente/update"
        : "index.php?route=cliente/store";

        fetch(url, { method: "POST", body: data })
        .then((r) => r.json())
        .then((res) => {
            if (res.ok) {
            // ✅ Cerrar modal correctamente
            const modalEl = document.getElementById("clientModal");
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();

            // ✅ Limpiar backdrop y restaurar scroll
            document.querySelectorAll(".modal-backdrop").forEach((b) => b.remove());
            document.body.classList.remove("modal-open");
            document.body.style.overflow = "auto";

            // ✅ Resetear formulario
            formAddClient.reset();

            // Recordar que estábamos en Clientes
            localStorage.setItem('lastSection', 'clientes');

            // ✅ Recargar lista sin forzar reload total (más suave)
            setTimeout(() => location.reload(), 200);
            } else {
            alert("Error al guardar cliente ❌");
            }
        })
        .catch((err) => {
            console.error("Error al guardar cliente:", err);
            alert("Error de conexión con el servidor ❌");
        });
    });
    }

    document.addEventListener("click", function(e){
        const clientesArea = document.getElementById("clientesContent");
        if (!clientesArea) return;

        // =========================
        // EDITAR CLIENTE (ya existía)
        // =========================
        if (clientesArea.contains(e.target) && e.target.closest(".btn-edit")) {
            const id = e.target.closest(".btn-edit").dataset.id;

            fetch("index.php?route=cliente/find", {
                method: "POST",
                body: new URLSearchParams({ id })
            })
            .then(r => r.json())
            .then(data => {
                // Datos generales
                qs("#clientId").value    = data.id;
                qs("#nombre").value      = data.nombre;
                qs("#telefono").value    = data.telefono;
                qs("#tipo_clase").value  = data.tipo_clase;
                qs("#estado").value      = data.estado;

                // Fecha de registro
                const fechaInput = qs("#fecha_registro");
                if (fechaInput) {
                    if (data.fecha_registro) {
                        const soloFecha = data.fecha_registro.split(" ")[0]; // "YYYY-MM-DD"
                        fechaInput.value = soloFecha;
                    } else {
                        fechaInput.value = "";
                    }
                }

                // === DÍAS Y HORAS (para el modal de edición) ===
                const cont = document.getElementById("diasHorarios");
                if (cont) {
                    // Limpiar
                    cont.querySelectorAll(".dia-check").forEach(chk => chk.checked = false);
                    cont.querySelectorAll(".hora-dia").forEach(input => {
                        input.disabled = true;
                        input.value = "";
                    });

                    // Pintar desde backend
                    if (Array.isArray(data.horarios)) {
                        data.horarios.forEach(h => {
                            const dia    = h.dia;
                            const horaBD = h.hora || ""; // 'HH:MM:SS'

                            const horaInput = cont.querySelector(`.hora-dia[data-dia="${dia}"]`);
                            if (!horaInput) return;

                            horaInput.disabled = false;
                            horaInput.value = horaBD.substring(0, 5);

                            const col = horaInput.closest(".col-md-6, .col-12");
                            if (!col) return;
                            const chk = col.querySelector(".dia-check");
                            if (chk) chk.checked = true;
                        });
                    }
                }

                // Mostrar modal de edición
                new bootstrap.Modal(document.getElementById("clientModal")).show();
            });
            return;
        }

        // =========================
        // 🔵 NUEVO: VER DÍAS Y HORARIOS (solo lectura)
        // =========================
        if (clientesArea.contains(e.target) && e.target.closest(".btn-horarios")) {
            const id = e.target.closest(".btn-horarios").dataset.id;

            fetch("index.php?route=cliente/find", {
                method: "POST",
                body: new URLSearchParams({ id })
            })
            .then(r => r.json())
            .then(data => {
                // Nombre en el título del modal
                const nombreEl = document.getElementById("horarioClienteNombre");
                if (nombreEl) nombreEl.textContent = data.nombre || "";

                // Cuerpo de la tabla
                const tbody = document.getElementById("horariosClienteBody");
                if (!tbody) return;

                tbody.innerHTML = "";

                if (Array.isArray(data.horarios) && data.horarios.length) {
                    data.horarios.forEach(h => {
                        const dia  = h.dia || "";
                        const hora = (h.hora || "").substring(0, 5); // HH:MM

                        const tr = document.createElement("tr");
                        tr.innerHTML = `
                            <td>${dia}</td>
                            <td>${hora}</td>
                        `;
                        tbody.appendChild(tr);
                    });
                } else {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="2" class="text-center text-muted">
                                Sin horarios asignados
                            </td>
                        </tr>
                    `;
                }

                // Mostrar modal de solo lectura
                const modalEl = document.getElementById("modalVerHorariosCliente");
                if (modalEl) {
                    new bootstrap.Modal(modalEl).show();
                }
            })
            .catch(err => {
                console.error("Error al cargar horarios del cliente:", err);
                alert("Error al cargar los horarios del cliente ❌");
            });

            return;
        }

        // =========================
        // ELIMINAR CLIENTE (ya existía)
        // =========================
        if (clientesArea.contains(e.target) && e.target.closest(".btn-delete")) {
            const id = e.target.closest(".btn-delete").dataset.id;
            if (confirm("¿Eliminar cliente #" + id + "?")) {
                fetch("index.php?route=cliente/delete", {
                    method: "POST",
                    body: new URLSearchParams({ id })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.ok) {
                        localStorage.setItem('lastSection', 'clientes');
                        location.reload();
                    } else {
                        alert("Error al eliminar cliente");
                    }
                });
            }
        }
    });




    // ====================================================================
    // CLIENTES – Días y Horarios de Asistencia
    // ====================================================================
    function initClienteDiasHorarios() {
    const contenedor = document.getElementById('diasHorarios');
    if (!contenedor) return; // por si el modal aún no existe en el DOM

    contenedor.querySelectorAll('.dia-check').forEach(chk => {
        chk.addEventListener('change', function () {
        const col = this.closest('.col-md-6');
        if (!col) return;
        const horaInput = col.querySelector('.hora-dia');
        if (!horaInput) return;

        horaInput.disabled = !this.checked;
        if (!this.checked) {
            horaInput.value = '';
        }
        });
    });
    }

    //==========================================
    //Armar el JSON de horarios antes de guardar
    //==========================================
    function prepararHorariosCliente() {
    const horarios = [];
    const contenedor = document.getElementById('diasHorarios');
    if (!contenedor) return;

    contenedor.querySelectorAll('.hora-dia').forEach(input => {
        if (!input.disabled && input.value) {
        horarios.push({
            dia: input.dataset.dia,
            hora: input.value
        });
        }
    });

    const hidden = document.getElementById('horarios');
    if (hidden) {
        hidden.value = JSON.stringify(horarios);
    }
    }

    // ===============================
    // CLIENTES - Días y Horarios
    // Activar/desactivar input hora
    // ===============================
    document.addEventListener('change', function (e) {
    // Solo nos interesa cuando cambia un checkbox de día
    if (!e.target.classList.contains('dia-check')) return;

    // Buscamos el contenedor donde está también el input hora
    const contenedor = e.target.closest('.col-md-6, .col-12');
    if (!contenedor) return;

    const horaInput = contenedor.querySelector('.hora-dia');
    if (!horaInput) return;

    // Si el checkbox está marcado, habilitamos la hora
    horaInput.disabled = !e.target.checked;

    // Si se desmarca, limpiamos el valor
    if (!e.target.checked) {
        horaInput.value = '';
    }
    });


    // =========================
    // INSTRUCTORES (CRUD)
    // =========================
    window.showAddInstructorModal = function() {
        const form = document.getElementById("formAddInstructor");
        if (form) form.reset();
        const id = document.getElementById("instructorId");
        if (id) id.value = "";
        const modalEl = document.getElementById("instructorModal");
        if (modalEl) new bootstrap.Modal(modalEl).show();
    };

    const formAddInstructor = document.getElementById("formAddInstructor");
    if (formAddInstructor) {
        formAddInstructor.addEventListener("submit", function (e) {
            e.preventDefault();
            const data = new FormData(this);
            const url = data.get("id") ? "index.php?route=instructor/update" : "index.php?route=instructor/store";
            fetch(url, { method: "POST", body: data })
            .then(r => r.json())
            .then(res => {
                if (!res.ok) return alert(res.msg || "Error al guardar instructor");
                // Al recargar se vuelve a Instructores en lugar del inicio
                localStorage.setItem("lastSection", "instructores");
                location.reload();
            });
        });
    }

    document.addEventListener("click", function(e){
        const instArea = document.getElementById("instructoresContent");

        const btnEditInst = e.target.closest(".btn-edit-instructor") || e.target.closest("#instructoresContent .btn-edit");
        if (instArea && instArea.contains(e.target) && btnEditInst) {
            const id = btnEditInst.dataset.id;
            fetch("index.php?route=instructor/find", { method: "POST", body: new URLSearchParams({id}) })
            .then(r=>r.json())
            .then(data => {
                qs("#instructorId").value = data.id;
                qs("#nombreInstructor").value = data.nombre;
                qs("#telefonoInstructor").value = data.telefono;
                (qs("#especialidadInstructor") || qs("#especialidad")).value = data.especialidad;
                qs("#estadoInstructor").value = data.estado;
                const fechaInst = qs("#fechaRegistroInstructor");
                if (fechaInst) fechaInst.value = String(data.fecha_registro || "").slice(0, 10);
                new bootstrap.Modal(document.getElementById("instructorModal")).show();
            });
        }

        const btnDelInst = e.target.closest(".btn-delete-instructor") || e.target.closest("#instructoresContent .btn-delete");
        if (instArea && instArea.contains(e.target) && btnDelInst) {
            const id = btnDelInst.dataset.id;
            const row = btnDelInst.closest("tr");

            if (confirm("¿Desactivar instructor #" + id + "?")) {
                btnDelInst.disabled = true;

                fetch("index.php?route=instructor/delete", {
                    method: "POST",
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    },
                    body: new URLSearchParams({ id })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.ok) {
                        if (row) row.remove();

                        const tbody = instArea.querySelector("table tbody");
                        if (tbody && tbody.querySelectorAll("tr").length === 0) {
                            tbody.innerHTML = `
                                <tr>
                                    <td colspan="7" class="text-center">No hay instructores registrados</td>
                                </tr>
                            `;
                        }
                    } else {
                        btnDelInst.disabled = false;
                        alert(res.msg || "Error al desactivar instructor");
                    }
                })
                .catch(err => {
                    console.error("Error al desactivar instructor:", err);
                    btnDelInst.disabled = false;
                    alert("Error de conexión al desactivar instructor");
                });
            }
        }
    });

    // =========================
    // PAGOS (CRUD + Historial + WhatsApp)
    // =========================

    function etiquetaEstadoPago(estado) {
        const etiqueta = document.createElement("span");
        etiqueta.className = "badge yams-estado";
        etiqueta.dataset.estadoVisual = estado ?? "";
        etiqueta.textContent = estado ?? "";
        return etiqueta;
    }

    document.querySelectorAll("[data-selector-cliente-pago]").forEach(selector => {
        const form = selector.closest("form");
        const buscador = selector.querySelector("input[type=search]");
        const clienteId = selector.querySelector("[name=cliente_id]");
        const resultados = selector.querySelector("[data-resultados-clientes]");
        const estado = selector.querySelector("[data-estado-busqueda]");
        let espera;
        let consulta;

        function limpiarBusqueda() {
            clearTimeout(espera);
            consulta?.abort();
            resultados.replaceChildren();
            resultados.hidden = true;
            estado.textContent = "";
        }

        buscador.addEventListener("input", () => {
            limpiarBusqueda();
            clienteId.value = "";
            const busqueda = buscador.value.trim();
            buscador.setCustomValidity(busqueda ? "Selecciona un cliente de los resultados." : "");
            if (busqueda.length < 2) return;

            consulta = new AbortController();
            const { signal } = consulta;
            estado.textContent = "Buscando…";

            espera = setTimeout(async () => {
                try {
                    const respuesta = await fetch("index.php?route=pago/buscarClientes", {
                        method: "POST",
                        body: new URLSearchParams({ busqueda }),
                        signal
                    });
                    if (!respuesta.ok) throw new Error("Error al buscar clientes");
                    const clientes = await respuesta.json();
                    if (signal.aborted) return;

                    for (const cliente of clientes) {
                        const opcion = document.createElement("button");
                        opcion.type = "button";
                        opcion.className = "list-group-item list-group-item-action";
                        opcion.textContent = cliente.telefono
                            ? cliente.nombre + " · " + cliente.telefono
                            : cliente.nombre;
                        opcion.addEventListener("click", () => {
                            clienteId.value = cliente.id;
                            buscador.value = cliente.nombre;
                            buscador.setCustomValidity("");
                            limpiarBusqueda();
                            buscador.focus();
                        });
                        resultados.append(opcion);
                    }

                    resultados.hidden = clientes.length === 0;
                    estado.textContent = clientes.length === 0
                        ? "No se encontraron clientes."
                        : clientes.length + " resultados. Selecciona uno.";
                } catch {
                    if (!signal.aborted) estado.textContent = "No se pudo completar la búsqueda.";
                }
            }, 250);
        });

        selector.closest(".modal").addEventListener("hidden.bs.modal", () => {
            limpiarBusqueda();
            buscador.setCustomValidity("");
            clienteId.value = "";
            form.reset();
        });
    });

    // Editar Pago
    document.addEventListener("click", function(e) {
    const btn = e.target.closest(".btn-edit-pago");
    if (!btn) return;

    const id = btn.dataset.id;
    fetch("index.php?route=pago/find", { 
        method: "POST", 
        body: new URLSearchParams({ id }) 
    })
    .then(r => r.json())
    .then(data => {
        qs("#editPagoId").value            = data.id;
        qs("#formEditPago [name=cliente_id]").value = data.cliente_id;
        qs("#editPagoClienteNombre").value = data.cliente || "";
        qs("#editPagoMonto").value         = data.monto;

        const selectForma = qs("#editPagoFormaPago");
        const forma = (data.forma_pago || "").trim().toLowerCase();

        if (forma === "efectivo") selectForma.value = "Efectivo";
        else if (forma === "transferencia") selectForma.value = "Transferencia";
        else if (forma === "tarjeta") selectForma.value = "Tarjeta";
        else selectForma.value = "";

        qs("#editPagoFecha").value         = data.fecha_pago;
        qs("#editPagoProximo").value       = data.proximo_pago;
        qs("#editPagoEstado").value       = data.estado;

        bootstrap.Modal.getOrCreateInstance(qs("#modalEditPago")).show();
    })
    .catch(err => {
        console.error("Error al obtener pago:", err);
        alert("No se pudo cargar la información del pago ❌");
    });
    });


    // =========================
    // NUEVO PAGO
    // =========================
    const formAddPago = document.getElementById("formAddPago");
    if (formAddPago) {
        formAddPago.addEventListener("submit", function(e) {
            e.preventDefault();
            const guardar = this.querySelector("[type=submit]");
            if (guardar.disabled) return;
            guardar.disabled = true;
            const data = new FormData(this);

            fetch("index.php?route=pago/store", { method: "POST", body: data })
            .then(r => r.json())
            .then(res => {
                if (res.ok) {
                    // cerrar modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById("modalAddPago"));
                    if (modal) modal.hide();
                    
                    // refrescar tabla pagos
                    reloadPagos();

                    // actualizar resumen finanzas
                    actualizarResumenFinanzas();

                    alert("Pago registrado ✅");
                } else {
                    alert("Error al registrar pago ❌");
                }
            })
            .catch(err => {
                console.error("Error en pago:", err);
                alert("Error de conexión al registrar pago ❌");
            })
            .finally(() => { guardar.disabled = false; });
        });
    }

    // Función para recargar tabla de pagos
    function reloadPagos() {
        fetch("index.php?route=pago/index")
        .then(r => r.text())
        .then(html => {
            const doc = new DOMParser().parseFromString(html, "text/html");
            const newBody = doc.querySelector("#tablaPagos tbody");
            if (newBody) {
                YamsTabla.reemplazarFilas("#tablaPagos", newBody.innerHTML, { buscador: false });
                if (typeof aplicarFiltrosPagos === "function") aplicarFiltrosPagos();
            }
        });
    }

    // Guardar edición de pago (actualiza solo la fila)
    const formEditPago = document.getElementById("formEditPago");
    if (formEditPago) {
    formEditPago.addEventListener("submit", function (e) {
        e.preventDefault();
        const data = new FormData(this);

        fetch("index.php?route=pago/update", { method: "POST", body: data })
        .then((r) => r.json())
        .then((res) => {
            if (!res.ok) return alert("Error al actualizar el pago ❌");

            const pago = res.pago;

            // Buscar la fila correspondiente
            const row = document.querySelector(
            `button.btn-edit-pago[data-id="${pago.id}"]`
            )?.closest("tr");

            if (row) {
            // Días restantes calculados por el servidor (misma regla que la tabla)
            const dias = parseInt(pago.dias_restantes, 10);
            row.classList.remove("payment-expired", "payment-due-soon", "payment-current");
            if (!isNaN(dias)) {
                row.classList.add(dias < 0 ? "payment-expired" : dias <= 3 ? "payment-due-soon" : "payment-current");
            }

            // ✅ Mostrar solo la fecha (sin hora)
            const fechaSolo = pago.fecha_pago.split(" ")[0];

            // Actualizamos las celdas (Cliente, Monto, Fecha, Próximo Pago, Estado, Días)
            row.querySelector("td:nth-child(1)").textContent = pago.cliente;
            row.querySelector("td:nth-child(2)").textContent =
                "$" + parseFloat(pago.monto).toFixed(2);
            row.querySelector("td:nth-child(2)").dataset.monto = parseFloat(pago.monto) || 0;
            row.querySelector("td:nth-child(3)").textContent = fechaSolo;
            row.querySelector("td:nth-child(4)").textContent = pago.proximo_pago;
            row.cells[4].replaceChildren(etiquetaEstadoPago(pago.estado));
            const celdaDias = row.cells[5];
            celdaDias.textContent = isNaN(dias) ? "--" : (dias === 0 ? "Hoy vence" : `${dias} días`);
            celdaDias.dataset.estadoVisual = isNaN(dias) ? "" : dias < 0 ? "Vencido" : dias <= 3 ? "Por Vencer" : "Pagado";

            // 🔥 Regeneramos la celda de acciones según el estado
            let accionesHTML = `
                <button class="btn btn-sm btn-tabla-accion btn-tabla-editar btn-edit-pago"
                        data-id="${pago.id}" 
                        title="Editar / Marcar como Pagado" aria-label="Editar / Marcar como pagado">
                <i class="fa-solid fa-pen" aria-hidden="true"></i>
                </button>
            `;

            if (pago.estado === "Por Vencer" || pago.estado === "Vencido") {
                accionesHTML += `
                <button type="button" class="btn btn-sm btn-tabla-accion btn-tabla-whatsapp btn-reminder"
                        data-id="${pago.id}"
                        data-telefono="${pago.telefono || ""}"
                        data-estado="${pago.estado}"
                        data-cliente="${pago.cliente}"
                        title="Enviar recordatorio por WhatsApp" aria-label="Enviar recordatorio por WhatsApp">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                </button>
                `;
            }

            if (pago.estado === "Pagado") {
                accionesHTML += `
                <button type="button" class="btn btn-sm btn-tabla-accion btn-tabla-historial btn-historial"
                        data-cliente="${pago.cliente_id}" 
                        title="Ver historial de pagos" aria-label="Ver historial de pagos">
                    <i class="fa-regular fa-file-lines" aria-hidden="true"></i>
                </button>
                `;
            }

            accionesHTML += `
            <button type="button" class="btn btn-sm btn-tabla-accion btn-tabla-horarios btn-horarios-pago"
                    title="Ver días y horarios" aria-label="Ver días y horarios"
                    data-cliente="${pago.cliente_id}">
                <i class="fa-regular fa-clock" aria-hidden="true"></i>
            </button>
            `;

            // Forma de pago (ajuste 06)
            const forma = pago.forma_pago || "";
            const celdaForma = row.querySelector("td:nth-child(7)");
            celdaForma.dataset.search = forma;
            celdaForma.innerHTML = "";
            const badgeForma = document.createElement("span");
            badgeForma.className = "badge yams-forma yams-forma-" + forma.toLowerCase();
            badgeForma.textContent = forma || "—";
            celdaForma.appendChild(badgeForma);

            row.querySelector("td:nth-child(8)").innerHTML = accionesHTML;

            // La tabla está paginada: avisar a DataTables del cambio en la fila
            YamsTabla.refrescar("#tablaPagos", row);
            }

            // Cerrar modal
            bootstrap.Modal.getInstance(document.getElementById("modalEditPago")).hide();
            actualizarResumenFinanzas();
            alert("Pago actualizado ✅");
            if (typeof aplicarFiltrosPagos === "function") aplicarFiltrosPagos();
        })
        .catch((err) => {
            console.error("Error en update pago:", err);
            alert("Error de conexión al actualizar pago ❌");
        });
    });
    }
    // Historial de Pagos (botón azul)
    document.addEventListener("click", function (e) {
        const btn = e.target.closest(".btn-historial");
        if (!btn) return;

        let clienteId = btn.dataset.cliente;
        if (!clienteId) {
            return alert("No se pudo identificar el cliente para historial.");
        }

        fetch("index.php?route=pago/historial", {
            method: "POST",
            body: new URLSearchParams({ cliente_id: clienteId })
        })
        .then(r => r.json())
        .then(historial => {
            const tbody = document.getElementById("historialPagosBody");
            tbody.innerHTML = "";
            if (historial.length) {
                historial.forEach(p => {
                    tbody.innerHTML += `
                        <tr>
                            <td>${p.id}</td>
                            <td data-monto="${Number(p.monto)}">$${parseFloat(p.monto).toFixed(2)}</td>
                            <td>${p.fecha_pago}</td>
                            <td>${p.proximo_pago}</td>
                            <td>${etiquetaEstadoPago(p.estado).outerHTML}</td>
                        </tr>
                    `;
                });
            } else {
                tbody.innerHTML = `<tr><td colspan="5" class="text-center">Sin historial</td></tr>`;
            }
            new bootstrap.Modal(document.getElementById("modalHistorialPagos")).show();
        });
    });

    // Recordatorio por WhatsApp
    const modalWhatsApp = qs("#modalWhatsApp");
    if (modalWhatsApp) {
        const formulario = qs("#formMensajeWhatsApp", modalWhatsApp);
        const campoMensaje = qs("#mensajeWhatsApp", formulario);
        let destinatario = "";

        document.addEventListener("click", function (e) {
            const btn = e.target.closest(".btn-reminder");
            if (!btn) return;

            const telefono = (btn.dataset.telefono || "").replace(/\D/g, "");
            if (!telefono) {
                alert("Este cliente no tiene número de teléfono registrado.");
                return;
            }
            destinatario = telefono.startsWith("52") ? telefono : "52" + telefono;

            const cliente = btn.dataset.cliente?.trim() || "Cliente";
            const estado = (btn.dataset.estado || "").normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "").trim().toLowerCase();
            let mensaje;
            if (estado.includes("por vencer")) {
                mensaje = `Hola ${cliente}, te recordamos que tu pago está *próximo a vencer*. Te invitamos a realizar tu pago lo antes posible para evitar algún contratiempo.`;
            } else if (estado.includes("vencido")) {
                mensaje = `Hola ${cliente}, tu pago se encuentra *vencido*. Te invitamos a regularizarlo lo antes posible.`;
            } else {
                mensaje = `Hola ${cliente}, este es un mensaje de seguimiento respecto a tu pago.`;
            }

            campoMensaje.setCustomValidity("");
            campoMensaje.value = mensaje.replace(/\s+/g, " ").trim();
            bootstrap.Modal.getOrCreateInstance(modalWhatsApp).show(btn);
        });

        campoMensaje.addEventListener("input", () => campoMensaje.setCustomValidity(""));
        formulario.addEventListener("submit", function (e) {
            e.preventDefault();
            const mensaje = campoMensaje.value.trim();
            if (!mensaje) {
                campoMensaje.setCustomValidity("Escribe un mensaje para enviar.");
                campoMensaje.reportValidity();
                return;
            }
            if (!destinatario) return;

            const enlace = `https://wa.me/${destinatario}?text=${encodeURIComponent(mensaje)}`;
            window.open(enlace, "_blank", "noopener,noreferrer");
            bootstrap.Modal.getInstance(modalWhatsApp).hide();
        });

        modalWhatsApp.addEventListener("hidden.bs.modal", function () {
            destinatario = "";
            formulario.reset();
            campoMensaje.setCustomValidity("");
        });
    }

    // =========================
    // EGRESOS (CRUD con un solo modal)
    // =========================
    window.showAddEgresoModal = function () {
        const form = document.getElementById("formEgreso");
        if (form) form.reset();
        qs("#egresoId").value = "";
        new bootstrap.Modal(document.getElementById("modalEgreso")).show();
    };

    const formEgreso = document.getElementById("formEgreso");
    if (formEgreso) {
        formEgreso.addEventListener("submit", function (e) {
            e.preventDefault();
            const data = new FormData(this);
            const url = data.get("id") ? "index.php?route=egreso/update" : "index.php?route=egreso/store";

            fetch(url, { method: "POST", body: data })
            .then(r => r.json())
            .then(res => {
                if (res.ok) {
                    const modal = bootstrap.Modal.getInstance(document.getElementById("modalEgreso"));
                    if (modal) modal.hide();

                    reloadEgresos();
                    actualizarResumenFinanzas();

                    alert(data.get("id") ? "Egreso actualizado ✅" : "Egreso registrado ✅");
                } else {
                    alert("Error al guardar egreso ❌");
                }
            })
            .catch(err => {
                console.error("Error en egreso:", err);
                alert("Error en la conexión con el servidor ❌");
            });
        });
    }


    document.addEventListener("click", function(e) {
        const egresoArea = document.getElementById("egresosContent");
        if (!egresoArea) return;

        if (egresoArea.contains(e.target) && e.target.closest(".btn-edit-egreso")) {
            const id = e.target.closest(".btn-edit-egreso").dataset.id;
            fetch("index.php?route=egreso/find", { method: "POST", body: new URLSearchParams({id}) })
            .then(r=>r.json())
            .then(data => {
                qs("#egresoId").value       = data.id;
                qs("#egresoConcepto").value = data.concepto;
                qs("#egresoMonto").value    = data.monto;
                if (qs("#egresoFormaPago")) {
                    qs("#egresoFormaPago").value = data.forma_pago || "Efectivo";
                }                
                qs("#egresoFecha").value    = data.fecha;
                new bootstrap.Modal(document.getElementById("modalEgreso")).show();
            });
        }

        if (egresoArea.contains(e.target) && e.target.closest(".btn-delete-egreso")) {
            const id = e.target.closest(".btn-delete-egreso").dataset.id;
            if (confirm("¿Eliminar egreso #" + id + "?")) {
                fetch("index.php?route=egreso/delete", { method: "POST", body: new URLSearchParams({ id }) })
                .then(r => r.json())
                .then(res => {
                    if (res.ok) {
                        reloadEgresos();
                        actualizarResumenFinanzas();
                    } else {
                        alert("Error al eliminar egreso");
                    }
                });
            }
        }
    });

    function reloadEgresos() {
        fetch("index.php?route=egreso/index")
        .then(r => r.text())
        .then(html => {
            const doc = new DOMParser().parseFromString(html, "text/html");
            const newBody = doc.querySelector("#tablaEgresos tbody");
            if (newBody) YamsTabla.reemplazarFilas("#tablaEgresos", newBody.innerHTML, { buscador: false });
            if (typeof prepararFiltrosEgresos === "function") prepararFiltrosEgresos();
        });
    }

    // Refrescar EGRESOS al entrar a la sección (importante para Operador)
    const egresosSection = document.getElementById("egresosContent");
    if (egresosSection) {
    const obsEgr = new MutationObserver(() => {
        if (egresosSection.style.display !== "none") {
        reloadEgresos();
        }
    });
    obsEgr.observe(egresosSection, { attributes: true, attributeFilter: ["style"] });

    // Si por alguna razón inicia visible, también refrescamos
    if (egresosSection.style.display !== "none") {
        reloadEgresos();
    }
    }

    // =========================
    // FINANZAS
    // =========================
    const resumenFinanciero = qs("#resumenFinanciero");
    const botonResumen = qs("#actualizarTotalesFinancieros");
    const estadoResumen = qs("#estadoResumenFinanciero");
    const periodoResumen = qs("#periodoResumenFinanciero");
    const formFiltroResumen = qs("#filtrosResumenFinanciero");
    const formatoMesResumen = new Intl.DateTimeFormat("es-MX", { month: "long", year: "numeric", timeZone: "UTC" });
    const formatoDiaResumen = new Intl.DateTimeFormat("es-MX", { dateStyle: "medium", timeZone: "UTC" });
    let filtroResumen = { scope: "day" };
    let solicitudResumen;

    function etiquetaPeriodoResumen(periodo) {
        if (periodo.mes) return formatoMesResumen.format(new Date(periodo.mes + "-01T00:00:00Z"));

        const fecha = periodo.fecha || periodo.desde;
        if (!fecha) return "Hoy";
        const desde = formatoDiaResumen.format(new Date(fecha + "T00:00:00Z"));
        if (!periodo.hasta || periodo.hasta === fecha) return desde;
        return desde + " – " + formatoDiaResumen.format(new Date(periodo.hasta + "T00:00:00Z"));
    }

    function updateFinanzasDom(datos) {
        let pagosTotal = 0;
        for (const fila of qsa("[data-forma-resumen]", resumenFinanciero)) {
            const forma = fila.dataset.formaResumen;
            const pagos = Number(datos[forma]);
            const extras = Number(datos["extra_" + forma]);
            pagosTotal += pagos;
            fila.cells[1].textContent = formatoMonedaMx(pagos);
            fila.cells[2].textContent = formatoMonedaMx(extras);
            fila.cells[3].textContent = formatoMonedaMx(pagos + extras);
        }

        qs("#balanceTotal", resumenFinanciero).textContent = formatoMonedaMx(datos.balance);
        qs("#ingresoTotal", resumenFinanciero).textContent = formatoMonedaMx(datos.ingresos);
        qs("#egresosTotal", resumenFinanciero).textContent = formatoMonedaMx(datos.egresos);
        qs("#pagosTotal", resumenFinanciero).textContent = formatoMonedaMx(pagosTotal);
        qs("#extraTotal", resumenFinanciero).textContent = formatoMonedaMx(datos.extra_total);
        qs("#ingresoDesgloseTotal", resumenFinanciero).textContent = formatoMonedaMx(datos.ingresos);
    }

    async function actualizarResumenFinanzas() {
        if (!resumenFinanciero) return;

        const periodo = filtroResumen;
        const consulta = new URLSearchParams(periodo);

        solicitudResumen?.abort();
        const solicitud = new AbortController();
        solicitudResumen = solicitud;
        botonResumen.disabled = true;
        estadoResumen.classList.add("visually-hidden");
        estadoResumen.textContent = "";

        try {
            const respuesta = await fetch("index.php?route=finanzas/resumen&" + consulta, { signal: solicitud.signal });
            if (!respuesta.ok) throw new Error("Respuesta HTTP " + respuesta.status);

            const datos = await respuesta.json();
            if (!datos.ok) throw new Error(datos.msg || "Resumen sin datos");
            if (solicitud.signal.aborted) return;

            updateFinanzasDom(datos);
            periodoResumen.textContent = etiquetaPeriodoResumen(periodo);
            estadoResumen.textContent = "Totales actualizados.";
        } catch (error) {
            if (solicitud.signal.aborted) return;
            estadoResumen.classList.remove("visually-hidden");
            estadoResumen.textContent = "No se pudieron actualizar los totales del periodo seleccionado.";
            console.error("Error al actualizar finanzas:", error);
        } finally {
            if (solicitudResumen === solicitud) {
                solicitudResumen = null;
                botonResumen.disabled = false;
            }
        }
    }

    window.actualizarResumenFinanzas = actualizarResumenFinanzas;

    if (resumenFinanciero) {
        const seccion = resumenFinanciero.closest("#finanzasContent, #ingresosContent");
        const pestanaResumen = qs("#resumenFinanzasTab", seccion);
        const cargarAlMostrar = () => {
            if (seccion.style.display === "none") return;
            if (!pestanaResumen || pestanaResumen.classList.contains("active")) actualizarResumenFinanzas();
        };
        pestanaResumen?.addEventListener("shown.bs.tab", cargarAlMostrar);
        const observadorResumen = new MutationObserver(cargarAlMostrar);
        observadorResumen.observe(seccion, { attributes: true, attributeFilter: ["style"] });
        botonResumen.addEventListener("click", actualizarResumenFinanzas);
        if (formFiltroResumen) {
            const tipoPeriodo = qs("#tipoPeriodoResumen", formFiltroResumen);
            const camposPeriodo = qsa("[data-filtro-resumen]", formFiltroResumen);
            const botonAplicar = qs("#aplicarFiltroResumen", formFiltroResumen);
            const desde = qs("#desdeResumenFinanciero", formFiltroResumen);
            const hasta = qs("#hastaResumenFinanciero", formFiltroResumen);

            const mostrarCamposPeriodo = () => {
                for (const grupo of camposPeriodo) {
                    grupo.hidden = grupo.dataset.filtroResumen !== tipoPeriodo.value;
                    qsa("input", grupo).forEach(campo => { campo.disabled = grupo.hidden; });
                }
                botonAplicar.hidden = tipoPeriodo.value === "hoy";
            };

            formFiltroResumen.reset();
            mostrarCamposPeriodo();
            tipoPeriodo.addEventListener("change", () => {
                mostrarCamposPeriodo();
                if (tipoPeriodo.value === "hoy") {
                    filtroResumen = { scope: "day" };
                    actualizarResumenFinanzas();
                }
            });
            desde.addEventListener("input", () => {
                hasta.min = desde.value || "1000-01-01";
            });
            formFiltroResumen.addEventListener("submit", evento => {
                evento.preventDefault();
                if (tipoPeriodo.value === "hoy") return;
                filtroResumen = Object.fromEntries(new FormData(formFiltroResumen));
                actualizarResumenFinanzas();
            });
        }
        cargarAlMostrar();
    }

// ===========================================================
// PAGOS – Ver días y horarios del cliente
// ===========================================================
document.addEventListener("click", function (e) {
    const btn = e.target.closest(".btn-horarios-pago");
    if (!btn) return; // si no es el botón de pagos, ignorar

    const clienteId = btn.getAttribute("data-cliente");
    if (!clienteId) {
        alert("No se pudo identificar el cliente.");
        return;
    }

    fetch("index.php?route=cliente/find", {
        method: "POST",
        body: new URLSearchParams({ id: clienteId })
    })
    .then(r => r.json())
    .then(data => {
        // Nombre del cliente
        const nombreSpan = document.getElementById("horariosPagoClienteNombre");
        if (nombreSpan) {
            nombreSpan.textContent = data.nombre || "";
        }

        // Cuerpo de tabla
        const tbody = document.getElementById("horariosPagoBody");
        if (!tbody) return;

        tbody.innerHTML = "";

        if (Array.isArray(data.horarios) && data.horarios.length) {
            data.horarios.forEach(h => {
                const dia  = h.dia  || "";
                const hora = (h.hora || "").substring(0, 5); // HH:MM

                const tr = document.createElement("tr");
                tr.innerHTML = `
                    <td>${dia}</td>
                    <td>${hora}</td>
                    <td></td> <!-- Hora fin (por ahora vacía) -->
                `;
                tbody.appendChild(tr);
            });
        } else {
            tbody.innerHTML = `
                <tr>
                    <td colspan="3" class="text-center text-muted">
                        Sin horarios asignados
                    </td>
                </tr>
            `;
        }

        const modalEl = document.getElementById("modalHorariosPago");
        if (modalEl) {
            new bootstrap.Modal(modalEl).show();
        }
    })
    .catch(err => {
        console.error("Error al cargar horarios desde Pagos:", err);
        alert("Error al cargar los horarios del cliente ❌");
    });
});


}); // <- este cierre ya existía, respétalo
