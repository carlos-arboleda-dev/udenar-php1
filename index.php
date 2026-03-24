<!DOCTYPE html>
<html>
<head>
    <title>CRUD Clientes </title>
    <link rel="stylesheet" href="Styles/stylesIndex.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container">
        <h1>Gestión de Clientes</h1>

        
        <div id="mensaje" class="mensaje"></div>

        <div class="top-bar">
            <div class="search-box">
                <input type="text" id="buscarInput" placeholder="Buscar por nombre, email, teléfono...">
                <button onclick="buscarClientes()">🔍 Buscar</button>
                <button onclick="cargarClientes()">⟲ Todos</button>
            </div>
            
            <button onclick="abrirModalAgregar()" class="btn-agregar">➕ Agregar Cliente</button>
        </div>
        
        <div id="tabla-container">
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-body">
                    <tr>
                        <td colspan="6" style="text-align: center;">Cargando datos...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    
    
    <div id="modalCliente" class="modal">
        <div class="modal-content">
            <div class="modal-header" id="modalHeader">
                <h2 id="modalTitulo">Agregar Cliente</h2>
                <span class="close" onclick="cerrarModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="formCliente">
                    <input type="hidden" id="clienteId" name="id">
                    
                    <!-- TUS CAMPOS ORIGINALES con los IDs que ya tenías -->
                    <div class="form-group">
                        <label for="id">ID:</label>
                        <input type="number" id="id" name="id" required>
                    </div>

                    <div class="form-group">
                        <label for="name">Nombre:</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Teléfono:</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Dirección:</label>
                        <textarea id="address" name="address" rows="3"></textarea>
                    </div>
                    
                    <div class="button-group">
                        <button type="button" onclick="guardarCliente()" class="btn-guardar">💾 Guardar</button>
                        <button type="button" onclick="cerrarModal()" class="btn-cancelar">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>

</body>
</html>