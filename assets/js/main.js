
//js dashboard.php

    /* ══════════════════════════════════════════
    ESTADO GLOBAL
    ══════════════════════════════════════════ */
    let todosLosClientes = [];
    let todosLosViajes   = [];
    let chartEstados = null;
    let chartDonut   = null;

    /* ─── Utilidades ─────────────────────── */
    function esc(t) {
        if (!t) return '';
        const d = document.createElement('div');
        d.textContent = t;
        return d.innerHTML;
    }

    function flash(msg, tipo = 'success') {
        const el = document.getElementById('flash');
        el.textContent = msg;
        el.className = tipo === 'success' ? 'flash-success' : 'flash-error';
        el.style.display = 'block';
        setTimeout(() => el.style.display = 'none', 3000);
    }

    /* ─── Navegación ─────────────────────── */
    function showSection(sec) {
        ['dashboard','clientes','viajes'].forEach(s =>
            document.getElementById('sec-' + s).style.display = s === sec ? '' : 'none'
        );
        document.querySelectorAll('.nav-sidebar .nav-link').forEach(a => a.classList.remove('active'));
        const idx = {dashboard:0, clientes:1, viajes:2}[sec] ?? 0;
        document.querySelectorAll('.nav-sidebar .nav-link')[idx]?.classList.add('active');

        const titulos = {dashboard:'Dashboard', clientes:'Gestión de Clientes', viajes:'Registro de Viajes'};
        document.getElementById('pageTitle').textContent        = titulos[sec];
        document.getElementById('breadcrumbActive').textContent = titulos[sec];

        if (sec === 'clientes')  cargarTablaClientes();
        if (sec === 'viajes')    cargarTablaViajes();
        if (sec === 'dashboard') actualizarDashboard();
    }

    /* ══════════════════════════════════════════
    CLIENTES  —  api.php (sin cambios)
    ══════════════════════════════════════════ */
    function fetchClientes() {
        return fetch('api.php')
            .then(r => r.json())
            .then(data => { todosLosClientes = data; return data; });
    }

    function cargarTablaClientes() {
        fetchClientes().then(data => renderTablaClientes(data));
    }

    function renderTablaClientes(data) {
        const tbody = document.getElementById('bodyClientes');
        if (!data.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3">Sin clientes registrados</td></tr>';
            return;
        }
        tbody.innerHTML = data.map(c => `
            <tr>
                <td><strong>${c.id}</strong></td>
                <td>${esc(c.name)}</td>
                <td>${esc(c.email)}</td>
                <td>${esc(c.phone_number || '')}</td>
                <td>${esc(c.address || '')}</td>
                <td>
                    <button class="btn-accion btn-editar mr-1" onclick="editarCliente(${c.id})">✏️ Editar</button>
                    <button class="btn-accion btn-eliminar"    onclick="eliminarCliente(${c.id})">🗑️ Eliminar</button>
                </td>
            </tr>`).join('');
    }

    function filtrarClientes() {
        const q = document.getElementById('buscarCliente').value.toLowerCase();
        renderTablaClientes(todosLosClientes.filter(c =>
            (c.name         || '').toLowerCase().includes(q) ||
            (c.email        || '').toLowerCase().includes(q) ||
            (c.phone_number || '').toLowerCase().includes(q) ||
            (c.address      || '').toLowerCase().includes(q)
        ));
    }

    function abrirModalCliente() {
        document.getElementById('tituloModalCliente').innerHTML = '<i class="fas fa-user-plus mr-2" style="color:#4f46e5"></i>Agregar Cliente';
        document.getElementById('clienteHiddenId').value = '';
        ['cId','cNombre','cEmail','cTelefono','cDireccion'].forEach(i => document.getElementById(i).value = '');
        document.getElementById('cId').disabled = false;
        document.getElementById('modalCliente').classList.add('active');
    }

    function editarCliente(id) {
        fetch(`api.php?id=${id}`).then(r => r.json()).then(c => {
            document.getElementById('tituloModalCliente').innerHTML = '<i class="fas fa-user-edit mr-2" style="color:#f59e0b"></i>Editar Cliente';
            document.getElementById('clienteHiddenId').value = c.id;
            document.getElementById('cId').value             = c.id;
            document.getElementById('cId').disabled          = true;
            document.getElementById('cNombre').value         = c.name;
            document.getElementById('cEmail').value          = c.email;
            document.getElementById('cTelefono').value       = c.phone_number || '';
            document.getElementById('cDireccion').value      = c.address || '';
            document.getElementById('modalCliente').classList.add('active');
        });
    }

    function cerrarModalCliente() {
        document.getElementById('modalCliente').classList.remove('active');
    }

    function guardarCliente() {
        const hiddenId = document.getElementById('clienteHiddenId').value;
        const id       = document.getElementById('cId').value;
        const nombre   = document.getElementById('cNombre').value.trim();
        const email    = document.getElementById('cEmail').value.trim();
        const telefono = document.getElementById('cTelefono').value.trim();
        const dir      = document.getElementById('cDireccion').value.trim();

        if (!nombre || !email) { flash('Nombre y email son obligatorios', 'error'); return; }

        if (hiddenId) {
            const body = new URLSearchParams({id:hiddenId, name:nombre, email, phone:telefono, address:dir});
            fetch(`api.php?id=${hiddenId}`, {
                method: 'PUT',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body
            }).then(r => r.json()).then(data => {
                if (data.success) { flash(data.success); cerrarModalCliente(); cargarTablaClientes(); actualizarDashboard(); }
                else flash(data.error, 'error');
            });
        } else {
            fetch('api.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id, name:nombre, email, phone:telefono, address:dir})
            }).then(r => r.json()).then(data => {
                if (data.success) { flash(data.success); cerrarModalCliente(); cargarTablaClientes(); actualizarDashboard(); }
                else flash(data.error, 'error');
            });
        }
    }

    function eliminarCliente(id) {
        Swal.fire({
            title: '¿Eliminar cliente?',
            text: `Se eliminará el cliente con ID ${id}`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor:  '#6b7280',
            confirmButtonText:  'Sí, eliminar',
            cancelButtonText:   'Cancelar'
        }).then(res => {
            if (res.isConfirmed) {
                fetch(`api.php?id=${id}`, {method:'DELETE'})
                .then(r => r.json()).then(data => {
                    if (data.success) {
                        Swal.fire({title:'Eliminado', text:data.success, icon:'success', timer:1800, showConfirmButton:false});
                        cargarTablaClientes();
                        actualizarDashboard();
                    } else Swal.fire('Error', data.error, 'error');
                });
            }
        });
    }

    /* ══════════════════════════════════════════
    VIAJES  —  api_viajes.php (tabla MySQL)
    ══════════════════════════════════════════ */
    function fetchViajes() {
        return fetch('api_viajes.php')
            .then(r => r.text())
            .then(text => {
                try {
                    const data = JSON.parse(text);
                    if (data.error) {
                        ['bodyViajes'].forEach(id => {
                            const el = document.getElementById(id);
                            if (el) el.innerHTML = `<tr><td colspan="7" class="text-center py-3" style="color:#dc2626;">⚠️ ${data.error}</td></tr>`;
                        });
                        return [];
                    }
                    todosLosViajes = data;
                    return data;
                } catch(e) {
                    ['bodyViajes'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el) el.innerHTML = `<tr><td colspan="7" class="text-center py-3" style="color:#dc2626;">⚠️ Error: ejecuta <strong>viajes.sql</strong> en phpMyAdmin y asegúrate que <strong>api_viajes.php</strong> está en la misma carpeta.</td></tr>`;
                    });
                    console.error('api_viajes.php devolvió HTML en vez de JSON:', text.substring(0, 300));
                    return [];
                }
            });
    }

    function cargarTablaViajes() {
        // Primero clientes (para el select), luego viajes
        fetchClientes().then(() => {
            poblarSelectClientes();
            fetchViajes().then(data => renderTablaViajes(data));
        });
    }

    function poblarSelectClientes() {
        const sel = document.getElementById('vClienteId');
        sel.innerHTML = todosLosClientes.length
            ? todosLosClientes.map(c => `<option value="${c.id}">${c.id} — ${esc(c.name)}</option>`).join('')
            : '<option value="">Sin clientes</option>';
    }

    function renderTablaViajes(data) {
        const tbody = document.getElementById('bodyViajes');
        if (!data.length) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center py-3">Sin viajes registrados</td></tr>';
            return;
        }
        tbody.innerHTML = data.map(v => {
            const badge = v.state === 'Activo'    ? 'badge-activo'
                        : v.state === 'Pendiente' ? 'badge-pendiente'
                        :                            'badge-cancelado';
            const precio = new Intl.NumberFormat('es-CO', {style:'currency', currency:'COP', maximumFractionDigits:0}).format(v.price);
            return `
            <tr>
                <td><strong>${v.id}</strong></td>
                <td>${esc(v.cliente_nombre || 'ID ' + v.client_id)}</td>
                <td><i class="fas fa-map-marker-alt mr-1" style="color:#0ea5e9"></i>${esc(v.destination)}</td>
                <td>${v.date}</td>
                <td>${precio}</td>
                <td><span class="${badge}">${v.state}</span></td>
                <td>
                    <button class="btn-accion btn-editar mr-1" onclick="editarViaje(${v.id})">✏️ Editar</button>
                    <button class="btn-accion btn-eliminar"    onclick="eliminarViaje(${v.id})">🗑️ Eliminar</button>
                </td>
            </tr>`;
        }).join('');
    }

    function filtrarViajes() {
        const q = document.getElementById('buscarViaje').value.toLowerCase();
        renderTablaViajes(todosLosViajes.filter(v =>
            (v.destination          || '').toLowerCase().includes(q) ||
            (v.state           || '').toLowerCase().includes(q) ||
            (v.cliente_nombre   || '').toLowerCase().includes(q)
        ));
    }

    function abrirModalViaje() {
        document.getElementById('tituloModalViaje').innerHTML = '<i class="fas fa-plane-departure mr-2" style="color:#0ea5e9"></i>Nuevo Viaje';
        document.getElementById('vHiddenId').value = '';
        ['vId','vDestino','vFecha','vPrecio'].forEach(i => document.getElementById(i).value = '');
        document.getElementById('vId').disabled = false;
        document.getElementById('vEstado').value = 'Activo';
        document.getElementById('modalViaje').classList.add('active');
    }

    function editarViaje(id) {
        fetch(`api_viajes.php?id=${id}`).then(r => r.json()).then(v => {
            document.getElementById('tituloModalViaje').innerHTML = '<i class="fas fa-edit mr-2" style="color:#f59e0b"></i>Editar Viaje';
            document.getElementById('vHiddenId').value    = v.id;
            document.getElementById('vId').value          = v.id;
            document.getElementById('vId').disabled       = true;
            document.getElementById('vClienteId').value   = v.client_id;
            document.getElementById('vDestino').value     = v.destination;
            document.getElementById('vFecha').value       = v.date;
            document.getElementById('vPrecio').value      = v.price;
            document.getElementById('vEstado').value      = v.state;
            document.getElementById('modalViaje').classList.add('active');
        });
    }

    function cerrarModalViaje() {
        document.getElementById('modalViaje').classList.remove('active');
    }

    function guardarViaje() {
        const hiddenId  = document.getElementById('vHiddenId').value;
        const id        = document.getElementById('vId').value;
        const clienteId = document.getElementById('vClienteId').value;
        const destino   = document.getElementById('vDestino').value.trim();
        const fecha     = document.getElementById('vFecha').value;
        const precio    = document.getElementById('vPrecio').value;
        const estado    = document.getElementById('vEstado').value;

        if (!destino || !fecha || !precio) { flash('Completa todos los campos del viaje', 'error'); return; }

        if (hiddenId) {
            // PUT
            const body = new URLSearchParams({id:hiddenId, cliente_id:clienteId, destino, fecha, precio, estado});
            fetch(`api_viajes.php?id=${hiddenId}`, {
                method: 'PUT',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body
            }).then(r => r.json()).then(data => {
                if (data.success) { flash(data.success); cerrarModalViaje(); cargarTablaViajes(); actualizarDashboard(); }
                else flash(data.error, 'error');
            });
        } else {
            // POST
            fetch('api_viajes.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id, cliente_id:clienteId, destino, fecha, precio, estado})
            }).then(r => r.json()).then(data => {
                if (data.success) { flash(data.success); cerrarModalViaje(); cargarTablaViajes(); actualizarDashboard(); }
                else flash(data.error, 'error');
            });
        }
    }

    function eliminarViaje(id) {
        Swal.fire({
            title: '¿Eliminar viaje?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor:  '#6b7280',
            confirmButtonText:  'Sí, eliminar',
            cancelButtonText:   'Cancelar'
        }).then(res => {
            if (res.isConfirmed) {
                fetch(`api_viajes.php?id=${id}`, {method:'DELETE'})
                .then(r => r.json()).then(data => {
                    if (data.success) {
                        Swal.fire({title:'Eliminado', icon:'success', timer:1600, showConfirmButton:false});
                        cargarTablaViajes();
                        actualizarDashboard();
                    } else Swal.fire('Error', data.error, 'error');
                });
            }
        });
    }

    /* ══════════════════════════════════════════
    DASHBOARD — estadísticas + gráficas
    ══════════════════════════════════════════ */
    function actualizarDashboard() {
        Promise.all([fetchClientes(), fetchViajes()]).then(([clientes, viajes]) => {

            // Tarjetas
            document.getElementById('statTotalClientes').textContent = clientes.length;
            document.getElementById('statTotalViajes').textContent   = viajes.length;
            document.getElementById('statDestinos').textContent      = [...new Set(viajes.map(v => v.destination))].length;
            document.getElementById('statPendientes').textContent    = viajes.filter(v => v.state === 'Pendiente').length;

            // Tabla resumen (últimos 5 clientes)
            const recientes = clientes.slice(-5).reverse();
            document.getElementById('bodyResumen').innerHTML = recientes.length
                ? recientes.map(c => `
                    <tr>
                        <td><strong>${c.id}</strong></td>
                        <td>${esc(c.name)}</td>
                        <td>${esc(c.email)}</td>
                        <td>${esc(c.phone_number || '—')}</td>
                    </tr>`).join('')
                : '<tr><td colspan="4" class="text-center py-3">Sin clientes</td></tr>';

            // Gráficas
            const estados = ['Activo','Pendiente','Cancelado'];
            const counts  = estados.map(e => viajes.filter(v => v.state === e).length);

            if (chartEstados) chartEstados.destroy();
            chartEstados = new Chart(document.getElementById('chartEstados'), {
                type: 'bar',
                data: {
                    labels: estados,
                    datasets: [{
                        label: 'Viajes',
                        data: counts,
                        backgroundColor: ['#4f46e5','#f59e0b','#ef4444'],
                        borderRadius: 10,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f0f2f9' } },
                        x: { grid: { display: false } }
                    }
                }
            });

            if (chartDonut) chartDonut.destroy();
            chartDonut = new Chart(document.getElementById('chartDonut'), {
                type: 'doughnut',
                data: {
                    labels: estados,
                    datasets: [{
                        data: counts,
                        backgroundColor: ['#4f46e5','#f59e0b','#ef4444'],
                        borderWidth: 3,
                        borderColor: '#fff',
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { padding: 16, font: { size: 12, family: 'Poppins' } } }
                    },
                    cutout: '65%'
                }
            });
        });
    }

    /* ─── Cerrar modales al clic fuera ──── */
    document.getElementById('modalCliente').addEventListener('click', function(e) { if (e.target===this) cerrarModalCliente(); });
    document.getElementById('modalViaje').addEventListener('click',   function(e) { if (e.target===this) cerrarModalViaje();   });

    /* ─── Init ──────────────────────────── */
    document.addEventListener('DOMContentLoaded', () => actualizarDashboard());
/////////////////////////////////////////////////////////////////////////////////


//js index.php

document.addEventListener('DOMContentLoaded', function() {
            cargarClientes();
        });

        
        function mostrarMensaje(texto, tipo) {
            const mensajeDiv = document.getElementById('mensaje');
            mensajeDiv.textContent = texto;
            mensajeDiv.className = 'mensaje mensaje-' + tipo;
            
            setTimeout(() => {
                mensajeDiv.style.display = 'none';
            }, 3000);
        }

        
        function cargarClientes() {
            fetch('api.php')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('tabla-body');
                    tbody.innerHTML = '';
                    
                    if (data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No hay clientes registrados</td></tr>';
                        return;
                    }
                    
                    data.forEach(cliente => {
                        const fila = `
                            <tr>
                                <td><strong>${cliente.id}</strong></td>
                                <td>${escapeHtml(cliente.name)}</td>
                                <td>${escapeHtml(cliente.email)}</td>
                                <td>${escapeHtml(cliente.phone_number || '')}</td>
                                <td>${escapeHtml(cliente.address || '')}</td>
                                <td>
                                    <button onclick="editarCliente(${cliente.id})" class="btn btn-editar">✏️ Editar</button>
                                    <button onclick="eliminarCliente(${cliente.id})" class="btn btn-eliminar">🗑️ Eliminar</button>
                                </td>
                            </tr>
                        `;
                        tbody.innerHTML += fila;
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    mostrarMensaje('Error al cargar clientes', 'error');
                });
        }

        
        function buscarClientes() {
            const busqueda = document.getElementById('buscarInput').value;
            
            if (!busqueda) {
                cargarClientes();
                return;
            }
            
            fetch('api.php')
                .then(response => response.json())
                .then(clientes => {
                    const filtrados = clientes.filter(cliente => 
                        cliente.name.toLowerCase().includes(busqueda.toLowerCase()) ||
                        (cliente.email && cliente.email.toLowerCase().includes(busqueda.toLowerCase())) ||
                        (cliente.phone_number && cliente.phone_number.includes(busqueda)) ||
                        (cliente.address && cliente.address.toLowerCase().includes(busqueda.toLowerCase()))
                    );
                    
                    const tbody = document.getElementById('tabla-body');
                    tbody.innerHTML = '';
                    
                    if (filtrados.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No se encontraron resultados</td></tr>';
                        return;
                    }
                    
                    filtrados.forEach(cliente => {
                        const fila = `
                            <tr>
                                <td><strong>${cliente.id}</strong></td>
                                <td>${escapeHtml(cliente.name)}</td>
                                <td>${escapeHtml(cliente.email)}</td>
                                <td>${escapeHtml(cliente.phone_number || '')}</td>
                                <td>${escapeHtml(cliente.address || '')}</td>
                                <td>
                                    <button onclick="editarCliente(${cliente.id})" class="btn btn-editar">✏️ Editar</button>
                                    <button onclick="eliminarCliente(${cliente.id})" class="btn btn-eliminar">🗑️ Eliminar</button>
                                </td>
                            </tr>
                        `;
                        tbody.innerHTML += fila;
                    });
                });
        }

        
        function abrirModalAgregar() {
            document.getElementById('modalTitulo').textContent = '➕ Agregar Cliente';
            document.getElementById('modalHeader').style.background = '#28a745';
            document.getElementById('formCliente').reset();
            document.getElementById('clienteId').value = '';
            document.getElementById('modalCliente').style.display = 'block';
        }

        
        function editarCliente(id) {
            fetch(`api.php?id=${id}`)
            .then(response => response.json())
            .then(cliente => {
                document.getElementById('modalTitulo').textContent = '✏️ Editar Cliente';
                document.getElementById('modalHeader').style.background = '#ffc107';
                document.getElementById('clienteId').value = cliente.id;  
                document.getElementById('id').value = cliente.id;         
                document.getElementById('name').value = cliente.name;     
                document.getElementById('email').value = cliente.email;   
                document.getElementById('phone').value = cliente.phone_number || '';  
                document.getElementById('address').value = cliente.address || '';     
                document.getElementById('modalCliente').style.display = 'block';
            });
        }

        
        function guardarCliente() {
            const id = document.getElementById('clienteId').value;  // hidden
            const idField = document.getElementById('id').value;    // TU campo
            const nombre = document.getElementById('name').value;   // TU campo
            const email = document.getElementById('email').value;   // TU campo
            const telefono = document.getElementById('phone').value; // TU campo
            const direccion = document.getElementById('address').value; // TU campo
            
            const datos = {
                id: idField,
                name: nombre,
                email: email,
                phone: telefono,
                address: direccion
            };
            
            let url = 'api.php';
            let metodo = 'POST';
            
            
            if (id) {
                url = `api.php?id=${id}`;
                metodo = 'PUT';
            }
            
            
            if (metodo === 'PUT') {
                const formData = new URLSearchParams();
                formData.append('id', idField);
                formData.append('name', nombre);
                formData.append('email', email);
                formData.append('phone', telefono);
                formData.append('address', direccion);
                
                fetch(url, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        mostrarMensaje(data.success, 'exito');
                        cerrarModal();
                        cargarClientes();
                    } else {
                        mostrarMensaje(data.error || 'Error al guardar', 'error');
                    }
                })
                .catch(error => {
                    mostrarMensaje('Error de conexión', 'error');
                });
            } else {
                
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(datos)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        mostrarMensaje(data.success, 'exito');
                        cerrarModal();
                        cargarClientes();
                    } else {
                        mostrarMensaje(data.error || 'Error al guardar', 'error');
                    }
                })
                .catch(error => {
                    mostrarMensaje('Error de conexión', 'error');
                });
            }
        }

        
        function eliminarCliente(id, nombre) {
        Swal.fire({
            title: '¡Cuidado!',
            text: `¿Eliminar a cliente con id ${id}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'No, cancelar',
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`api.php?id=${id}`, {
                    method: 'DELETE'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: '¡Eliminado!',
                            text: data.success,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false,
                            timerProgressBar: true
                        });
                        cargarClientes();
                    } else {
                        Swal.fire('Error', data.error, 'error');
                    }
                });
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                Swal.fire({
                    title: 'Cancelado',
                    text: 'El cliente no fue eliminado',
                    icon: 'info',
                    timer: 1500
                });
            }
        });
    }

       
        function cerrarModal() {
            document.getElementById('modalCliente').style.display = 'none';
        }

        
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        
        window.onclick = function(event) {
            const modal = document.getElementById('modalCliente');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }

/////////////////////////////////////////////////////////////////////////////////////

//js agregar.php

document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.success);
                    window.parent.cerrarModal();
                    window.parent.location.reload();
                } else {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => {
                alert('Error de conexión');
            });
        });