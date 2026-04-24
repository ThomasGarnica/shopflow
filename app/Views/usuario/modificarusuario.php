<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Modificar Usuario</h1>

            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.17/jspdf.plugin.autotable.min.js"></script>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <div>
                <p>
                    <a href="<?php echo base_url(); ?>nuevousuario" class="btn btn-info">Agregar</a>
                    <button class="btn btn-warning" onclick="exportarTablaUsuarios()">Exportar</button>
                </p>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Modificar Usuario
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <!--<th>Password</th>-->
                                <th>Trabajador</th>
                                <th>Editar</th>
                                <th>Ver</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datosusuario as $datos): ?>
                                <tr>
                                    <td><?php echo esc($datos['usu_nombre']); ?></td>
                                    <!--<td><?php echo esc($datos['usu_password']); ?></td>-->
                                    <td><?php echo esc($datos['nombre_completo']); ?></td>
                                    <td>
                                        <a href="<?php echo base_url() . '/usuario/editar/' . $datos['id_usuario']; ?>" class="btn btn-warning">
                                            <i class="fa-solid fa-pencil"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#usuarioModal<?php echo $datos['id_usuario']; ?>" onclick="setUsuarioToExport('<?php echo $datos['id_usuario']; ?>')">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <a href="javascript:void(0);" class="btn btn-danger" onclick="confirmDelete('<?php echo base_url() . '/usuario/eliminar/' . $datos['id_usuario']; ?>')">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                </div>
            </div>
        </div>
    </main>
</div>
</table>

<!-- Modal para Confirmar Eliminación de Usuario -->
<div class="modal fade" id="modal-confirma" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Confirmar Eliminación de Usuario</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                ¿Estás seguro de que deseas eliminar este usuario?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a id="confirmarEliminar" class="btn btn-danger" href="#">Eliminar</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Ver los Detalles del Usuario -->
<?php foreach ($datosusuario as $datos): ?>
    <div class="modal fade" id="usuarioModal<?php echo $datos['id_usuario']; ?>" tabindex="-1" aria-labelledby="usuarioModalLabel<?php echo $datos['id_usuario']; ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="usuarioModalLabel<?php echo $datos['id_usuario']; ?>">Detalles del Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Usuario:</strong> <?php echo $datos['usu_nombre']; ?></p>
                    <p><strong>Password:</strong> <?php echo $datos['usu_password']; ?></p>
                    <p><strong>Trabajador:</strong> <?php echo $datos['nombre_completo']; ?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button class="btn btn-warning" onclick="exportarUsuario('<?php echo $datos['id_usuario']; ?>')">Exportar</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>


<script>
let usuarioSeleccionado = null;

function confirmDelete(url) {
    var modal = new bootstrap.Modal(document.getElementById('modal-confirma'));
    modal.show();
    document.getElementById('confirmarEliminar').href = url;
}

// Función para establecer el usuario que se está viendo en el modal
function setUsuarioToExport(id_usuario) {
    usuarioSeleccionado = id_usuario;
}

// Función para exportar los detalles de un usuario
function exportarUsuario(id_usuario) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    // Obtener los datos del usuario a partir del id_usuario
    const usuario = obtenerUsuarioPorId(id_usuario);

    if (!usuario) {
        alert('Usuario no encontrado');
        return;
    }

    doc.setFontSize(18);
    doc.text('Detalles del Usuario', 10, 10);

    doc.setFontSize(12);
    doc.text(`Usuario: ${usuario.usu_nombre}`, 10, 20);
    doc.text(`Password: ${usuario.usu_password}`, 10, 30);
    doc.text(`Trabajador: ${usuario.TRABAJADOR_id_trabajador}`, 10, 40);

    doc.save(`usuario_${usuario.usu_nombre}.pdf`);
}

// Función para obtener los datos del usuario por id
function obtenerUsuarioPorId(id_usuario) {
    const usuarios = <?php echo json_encode($datosusuario); ?>;
    return usuarios.find(u => u.id_usuario == id_usuario);
}

// Función para exportar toda la tabla de usuarios
function exportarTablaUsuarios() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.setFontSize(18);
    doc.text('Lista de Usuarios', 10, 10);

    const tabla = document.getElementById('datatablesSimple');
    const filas = tabla.getElementsByTagName('tr');

    let encabezados = [];
    let columnas = filas[0].getElementsByTagName('th');
    for (let i = 0; i < columnas.length; i++) {
        encabezados.push(columnas[i].innerText.trim());
    }

    let datos = [];
    for (let i = 1; i < filas.length; i++) {
        let celdas = filas[i].getElementsByTagName('td');
        let fila = [];
        for (let j = 0; j < celdas.length; j++) {
            fila.push(celdas[j].innerText.trim());
        }
        datos.push(fila);
    }

    doc.autoTable({
        head: [encabezados],
        body: datos,
        startY: 20,
        theme: 'grid',
        margin: { top: 20 },
        didDrawPage: function (data) {
            doc.text('Lista de Usuarios', 10, 10);
        }
    });

    doc.save('usuarios_lista.pdf');
}
</script>

