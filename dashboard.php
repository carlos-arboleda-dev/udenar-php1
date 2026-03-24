<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Gestión de Viajes</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body, .content-wrapper, .main-header, .main-sidebar {
            font-family: 'Poppins', sans-serif;
        }

        /* ── Sidebar ─────────────────────────────────── */
        .main-sidebar { background: #1a1f36 !important; }
        .brand-link    { background: #141829 !important; border-bottom: 1px solid #2d3461 !important; }
        .brand-text    { color: #fff !important; font-weight: 700; letter-spacing: .5px; }
        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active {
            background: linear-gradient(135deg, #4f46e5, #7c3aed) !important;
            border-radius: 8px;
        }
        .nav-sidebar .nav-link { color: #a8b0d3 !important; border-radius: 8px; margin: 2px 8px; }
        .nav-sidebar .nav-link:hover { background: #2d3461 !important; color: #fff !important; }
        .nav-sidebar .nav-link i  { color: #7c83b8 !important; }
        .nav-sidebar .nav-link.active i { color: #fff !important; }

        /* ── Navbar ──────────────────────────────────── */
        .main-header.navbar { background: #fff; border-bottom: 1px solid #e8ecf4; box-shadow: 0 2px 12px rgba(0,0,0,.06); }

        /* ── Content wrapper ─────────────────────────── */
        .content-wrapper { background: #f0f2f9; }

        /* ── Page header ─────────────────────────────── */
        .content-header h1 { font-weight: 700; color: #1a1f36; font-size: 1.6rem; }
        .breadcrumb-item.active { color: #7c83b8; }

        /* ── Stat cards ──────────────────────────────── */
        .stat-card {
            border: none; border-radius: 16px; overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 30px rgba(0,0,0,.13); }
        .stat-card .inner h3 { font-size: 2.2rem; font-weight: 700; margin: 0; }
        .stat-card .inner p  { font-size: .85rem; font-weight: 600; margin: 0; opacity: .9; }
        .stat-card .icon     { font-size: 3.2rem; opacity: .25; }
        .card-clientes  { background: linear-gradient(135deg, #4f46e5, #7c3aed); color: #fff; }
        .card-viajes    { background: linear-gradient(135deg, #0ea5e9, #0284c7); color: #fff; }
        .card-destinos  { background: linear-gradient(135deg, #10b981, #059669); color: #fff; }
        .card-pendiente { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; }

        /* ── Section cards ───────────────────────────── */
        .section-card {
            border: none; border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,.07);
        }
        .section-card .card-header {
            background: #fff; border-bottom: 2px solid #f0f2f9;
            border-radius: 16px 16px 0 0 !important; padding: 1rem 1.4rem;
        }
        .section-card .card-header h3 { font-size: 1rem; font-weight: 700; color: #1a1f36; margin: 0; }
        .section-card .card-body { padding: 1rem 1.2rem; }

        /* ── Tables ──────────────────────────────────── */
        .table thead th {
            background: #f8f9ff; color: #6b7280;
            font-size: .75rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .5px;
            border-bottom: 2px solid #e8ecf4;
        }
        .table tbody tr { transition: background .15s; }
        .table tbody tr:hover { background: #f8f9ff; }
        .table td { vertical-align: middle; font-size: .875rem; color: #374151; }

        /* ── Badges ──────────────────────────────────── */
        .badge-activo    { background: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 20px; font-size: .75rem; font-weight: 600; }
        .badge-pendiente { background: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 20px; font-size: .75rem; font-weight: 600; }
        .badge-cancelado { background: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 20px; font-size: .75rem; font-weight: 600; }

        /* ── Action buttons ──────────────────────────── */
        .btn-accion {
            border: none; border-radius: 8px; padding: 5px 10px;
            font-size: .78rem; font-weight: 600; cursor: pointer;
            transition: opacity .15s, transform .1s;
        }
        .btn-accion:hover { opacity: .85; transform: scale(1.05); }
        .btn-editar   { background: #e0e7ff; color: #4f46e5; }
        .btn-eliminar { background: #fee2e2; color: #dc2626; }

        /* ── Modal ───────────────────────────────────── */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(26,31,54,.55); backdrop-filter: blur(4px);
            z-index: 9999; align-items: center; justify-content: center;
        }
        .modal-overlay.active { display: flex; }
        .modal-box {
            background: #fff; border-radius: 20px;
            padding: 2rem; width: 100%; max-width: 520px;
            box-shadow: 0 20px 60px rgba(0,0,0,.2);
            animation: slideUp .25s ease;
        }
        @keyframes slideUp { from{transform:translateY(30px);opacity:0} to{transform:translateY(0);opacity:1} }
        .modal-box h4 { font-weight: 700; color: #1a1f36; margin-bottom: 1.2rem; }
        .modal-box label { font-size: .8rem; font-weight: 600; color: #6b7280; display: block; margin-bottom: 3px; }
        .modal-box input, .modal-box textarea, .modal-box select {
            width: 100%; border: 1.5px solid #e5e7eb; border-radius: 10px;
            padding: 8px 12px; font-size: .875rem; margin-bottom: .9rem;
            transition: border-color .2s; font-family: 'Poppins', sans-serif;
        }
        .modal-box input:focus, .modal-box textarea:focus, .modal-box select:focus {
            outline: none; border-color: #4f46e5;
        }
        .modal-footer-btns { display: flex; gap: .75rem; justify-content: flex-end; margin-top: .5rem; }
        .btn-guardar  { background: linear-gradient(135deg,#4f46e5,#7c3aed); color:#fff; border:none; border-radius:10px; padding:9px 22px; font-weight:600; cursor:pointer; font-family:'Poppins',sans-serif; }
        .btn-cancelar { background: #f3f4f6; color: #374151; border:none; border-radius:10px; padding:9px 18px; font-weight:600; cursor:pointer; font-family:'Poppins',sans-serif; }

        /* ── Search ──────────────────────────────────── */
        .search-wrapper { position: relative; }
        .search-wrapper input {
            border: 1.5px solid #e5e7eb; border-radius: 10px;
            padding: 7px 14px 7px 36px; font-size: .85rem; width: 240px;
            font-family: 'Poppins', sans-serif;
        }
        .search-wrapper .fa-search { position:absolute; left:11px; top:50%; transform:translateY(-50%); color:#9ca3af; font-size:.8rem; }

        /* ── Chart container ─────────────────────────── */
        .chart-wrap { position: relative; height: 260px; }

        /* ── Flash message ───────────────────────────── */
        #flash { display:none; position:fixed; top:20px; right:20px; z-index:99999; padding:12px 22px; border-radius:12px; font-weight:600; font-size:.875rem; box-shadow:0 6px 24px rgba(0,0,0,.15); animation: fadeInRight .3s ease; }
        @keyframes fadeInRight { from{transform:translateX(30px);opacity:0} to{transform:translateX(0);opacity:1} }
        .flash-success { background:#d1fae5; color:#065f46; border-left:4px solid #10b981; }
        .flash-error   { background:#fee2e2; color:#991b1b; border-left:4px solid #ef4444; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- ══ NAVBAR ══ -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars" style="color:#4f46e5"></i>
                </a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <span class="nav-link" style="font-size:.85rem; color:#6b7280;">
                    <i class="fas fa-circle" style="color:#10b981; font-size:.5rem; margin-right:5px;"></i>
                    Sistema activo
                </span>
            </li>
        </ul>
    </nav>

    <!-- ══ SIDEBAR ══ -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="#" class="brand-link">
            <i class="fas fa-plane-departure ml-3" style="color:#7c3aed; font-size:1.2rem;"></i>
            <span class="brand-text ml-2">Viajes Admin</span>
        </a>
        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="#" class="nav-link active" onclick="showSection('dashboard'); return false;">
                            <i class="nav-icon fas fa-th-large"></i><p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('clientes'); return false;">
                            <i class="nav-icon fas fa-users"></i><p>Clientes</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('viajes'); return false;">
                            <i class="nav-icon fas fa-map-marked-alt"></i><p>Viajes</p>
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <a href="index.php" class="nav-link" target="_blank">
                            <i class="nav-icon fas fa-external-link-alt"></i><p>Vista clásica</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- ══ CONTENT ══ -->
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2 mt-2 align-items-center">
                    <div class="col-sm-6">
                        <h1 id="pageTitle">Dashboard</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                            <li class="breadcrumb-item active" id="breadcrumbActive">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                <!-- ══ DASHBOARD ══ -->
                <div id="sec-dashboard">
                    <!-- Tarjetas -->
                    <div class="row mb-4">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card stat-card card-clientes">
                                <div class="card-body d-flex justify-content-between align-items-center p-4">
                                    <div class="inner">
                                        <h3 id="statTotalClientes">—</h3>
                                        <p>Total Clientes</p>
                                    </div>
                                    <div class="icon"><i class="fas fa-users"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card stat-card card-viajes">
                                <div class="card-body d-flex justify-content-between align-items-center p-4">
                                    <div class="inner">
                                        <h3 id="statTotalViajes">—</h3>
                                        <p>Total Viajes</p>
                                    </div>
                                    <div class="icon"><i class="fas fa-plane"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card stat-card card-destinos">
                                <div class="card-body d-flex justify-content-between align-items-center p-4">
                                    <div class="inner">
                                        <h3 id="statDestinos">—</h3>
                                        <p>Destinos</p>
                                    </div>
                                    <div class="icon"><i class="fas fa-map-pin"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card stat-card card-pendiente">
                                <div class="card-body d-flex justify-content-between align-items-center p-4">
                                    <div class="inner">
                                        <h3 id="statPendientes">—</h3>
                                        <p>Pendientes</p>
                                    </div>
                                    <div class="icon"><i class="fas fa-clock"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gráficas -->
                    <div class="row mb-4">
                        <div class="col-lg-7 mb-3">
                            <div class="card section-card">
                                <div class="card-header">
                                    <h3><i class="fas fa-chart-bar mr-2" style="color:#4f46e5"></i>Viajes por Estado</h3>
                                </div>
                                <div class="card-body">
                                    <div class="chart-wrap"><canvas id="chartEstados"></canvas></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 mb-3">
                            <div class="card section-card">
                                <div class="card-header">
                                    <h3><i class="fas fa-chart-pie mr-2" style="color:#0ea5e9"></i>Distribución</h3>
                                </div>
                                <div class="card-body">
                                    <div class="chart-wrap"><canvas id="chartDonut"></canvas></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabla resumen -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card section-card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h3><i class="fas fa-users mr-2" style="color:#4f46e5"></i>Clientes Recientes</h3>
                                    <button onclick="showSection('clientes')" class="btn-accion btn-editar">Ver todos →</button>
                                </div>
                                <div class="card-body p-0">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Teléfono</th></tr>
                                        </thead>
                                        <tbody id="bodyResumen">
                                            <tr><td colspan="4" class="text-center py-3">Cargando...</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- /sec-dashboard -->

                <!-- ══ CLIENTES ══ -->
                <div id="sec-clientes" style="display:none">
                    <div class="card section-card">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:.75rem">
                            <h3><i class="fas fa-users mr-2" style="color:#4f46e5"></i>Gestión de Clientes</h3>
                            <div class="d-flex align-items-center" style="gap:.75rem">
                                <div class="search-wrapper">
                                    <i class="fas fa-search"></i>
                                    <input type="text" id="buscarCliente" placeholder="Buscar cliente..." oninput="filtrarClientes()">
                                </div>
                                <button onclick="abrirModalCliente()" class="btn-guardar" style="padding:7px 16px;font-size:.85rem;">
                                    <i class="fas fa-plus mr-1"></i> Agregar
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Teléfono</th><th>Dirección</th><th>Acciones</th></tr>
                                </thead>
                                <tbody id="bodyClientes">
                                    <tr><td colspan="6" class="text-center py-3">Cargando...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ══ VIAJES ══ -->
                <div id="sec-viajes" style="display:none">
                    <div class="card section-card">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:.75rem">
                            <h3><i class="fas fa-map-marked-alt mr-2" style="color:#0ea5e9"></i>Registro de Viajes</h3>
                            <div class="d-flex align-items-center" style="gap:.75rem">
                                <div class="search-wrapper">
                                    <i class="fas fa-search"></i>
                                    <input type="text" id="buscarViaje" placeholder="Buscar viaje..." oninput="filtrarViajes()">
                                </div>
                                <button onclick="abrirModalViaje()" class="btn-guardar" style="padding:7px 16px;font-size:.85rem;background:linear-gradient(135deg,#0ea5e9,#0284c7)">
                                    <i class="fas fa-plus mr-1"></i> Nuevo Viaje
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr><th>ID</th><th>Cliente</th><th>Destino</th><th>Fecha</th><th>Precio</th><th>Estado</th><th>Acciones</th></tr>
                                </thead>
                                <tbody id="bodyViajes">
                                    <tr><td colspan="7" class="text-center py-3">Cargando...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div><!-- /content-wrapper -->

    <footer class="main-footer" style="font-size:.8rem;color:#9ca3af;">
        <strong>Gestión de Viajes</strong> &copy; <?php echo date('Y'); ?> — Dashboard AdminLTE
    </footer>
</div>

<!-- ══ MODAL CLIENTE ══ -->
<div class="modal-overlay" id="modalCliente">
    <div class="modal-box">
        <h4 id="tituloModalCliente"><i class="fas fa-user-plus mr-2" style="color:#4f46e5"></i>Agregar Cliente</h4>
        <input type="hidden" id="clienteHiddenId">
        <label>ID</label>
        <input type="number" id="cId" placeholder="Ej: 101">
        <label>Nombre</label>
        <input type="text" id="cNombre" placeholder="Nombre completo">
        <label>Email</label>
        <input type="email" id="cEmail" placeholder="correo@ejemplo.com">
        <label>Teléfono</label>
        <input type="tel" id="cTelefono" placeholder="300 000 0000">
        <label>Dirección</label>
        <textarea id="cDireccion" rows="2" placeholder="Dirección..."></textarea>
        <div class="modal-footer-btns">
            <button class="btn-cancelar" onclick="cerrarModalCliente()">Cancelar</button>
            <button class="btn-guardar" onclick="guardarCliente()"><i class="fas fa-save mr-1"></i>Guardar</button>
        </div>
    </div>
</div>

<!-- ══ MODAL VIAJE ══ -->
<div class="modal-overlay" id="modalViaje">
    <div class="modal-box">
        <h4 id="tituloModalViaje"><i class="fas fa-plane-departure mr-2" style="color:#0ea5e9"></i>Nuevo Viaje</h4>
        <input type="hidden" id="vHiddenId">
        <label>ID Viaje</label>
        <input type="number" id="vId" placeholder="Ej: 201">
        <label>Cliente</label>
        <select id="vClienteId"></select>
        <label>Destino</label>
        <input type="text" id="vDestino" placeholder="Ej: Cartagena, Colombia">
        <label>Fecha de Viaje</label>
        <input type="date" id="vFecha">
        <label>Precio (COP)</label>
        <input type="number" id="vPrecio" placeholder="Ej: 850000">
        <label>Estado</label>
        <select id="vEstado">
            <option value="Activo">Activo</option>
            <option value="Pendiente">Pendiente</option>
            <option value="Cancelado">Cancelado</option>
        </select>
        <div class="modal-footer-btns">
            <button class="btn-cancelar" onclick="cerrarModalViaje()">Cancelar</button>
            <button class="btn-guardar" style="background:linear-gradient(135deg,#0ea5e9,#0284c7)" onclick="guardarViaje()">
                <i class="fas fa-save mr-1"></i>Guardar
            </button>
        </div>
    </div>
</div>

<div id="flash"></div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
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
</script>
</body>
</html>