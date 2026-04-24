<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Lista de proveedores</h1>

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
                    <a href="<?php echo base_url(); ?>proveedor/nuevoproveedor" class="btn btn-info">Agregar</a>
                    <button class="btn btn-warning" onclick="exportarTabla()">Exportar</button>
                </p>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Modificar proveedor
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Rut</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Direccion</th>
                                <th>Telefono</th>
                                <th>Email</th>
                                <th>Giro</th>
                                <th>Ciudad</th>
                                <th>Editar</th>
                                <th>Ver</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datosproveedor as $modificar): ?>
                                <tr>
                                    <td><?php echo $modificar['pro_rut']; ?></td>
                                    <td><?php echo $modificar['pro_nombre']; ?></td>
                                    <td><?php echo $modificar['pro_apellido']; ?></td>
                                    <td><?php echo $modificar['pro_direccion']; ?></td>
                                    <td><?php echo $modificar['pro_telefono']; ?></td>
                                    <td><?php echo $modificar['pro_email']; ?></td>
                                    <td><?php echo $modificar['pro_giro']; ?></td>
                                    <td><?php echo $modificar['ciu_nombre']; ?></td>
                                    <td>
                                        <a href="<?php echo base_url().'/proveedor/editarproveedor/'.$modificar['id_proveedor']; ?>" class="btn btn-warning">
                                            <i class="fa-solid fa-pencil"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <button class="btn btn-info" onclick="mostrarProveedor(<?php echo $modificar['id_proveedor']; ?>)">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <a href="javascript:void(0);" class="btn btn-danger" onclick="confirmDelete('<?php echo base_url().'proveedor/eliminar/'.$modificar['id_proveedor']; ?>')">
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

<!-- Modal para Confirmar Eliminación -->
<div class="modal fade" id="modal-confirma" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Confirmar Eliminación</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                ¿Estás seguro de que deseas eliminar este proveedor?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a id="confirmarEliminar" class="btn btn-danger" href="#">Eliminar</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Ver los Detalles del Proveedor -->
<?php foreach ($datosproveedor as $modificar) { ?>
    <div class="modal fade" id="proveedorModal<?php echo $modificar['id_proveedor']; ?>" tabindex="-1" aria-labelledby="proveedorModalLabel<?php echo $modificar['id_proveedor']; ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="proveedorModalLabel<?php echo $modificar['id_proveedor']; ?>">Detalles del Proveedor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Rut:</strong> <?php echo $modificar['pro_rut']; ?></p>
                    <p><strong>Nombre:</strong> <?php echo $modificar['pro_nombre']; ?></p>
                    <p><strong>Apellido:</strong> <?php echo $modificar['pro_apellido']; ?></p>
                    <p><strong>Dirección:</strong> <?php echo $modificar['pro_direccion']; ?></p>
                    <p><strong>Teléfono:</strong> <?php echo $modificar['pro_telefono']; ?></p>
                    <p><strong>Email:</strong> <?php echo $modificar['pro_email']; ?></p>
                    <p><strong>Giro:</strong> <?php echo $modificar['pro_giro']; ?></p>
                    <p><strong>Ciudad:</strong> <?php echo $modificar['CIUDAD_id_ciudad']; ?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button class="btn btn-warning" onclick="exportarProveedor(<?php echo $modificar['id_proveedor']; ?>)">Exportar</button>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<script>
let proveedorSeleccionado = null;

function confirmDelete(url) {
    var modal = new bootstrap.Modal(document.getElementById('modal-confirma'));
    modal.show();
    document.getElementById('confirmarEliminar').href = url;
}

function mostrarProveedor(id_proveedor) {
    var modal = new bootstrap.Modal(document.getElementById('proveedorModal' + id_proveedor));
    modal.show();
}

// Función para exportar los detalles de un proveedor
function exportarProveedor(id_proveedor) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    // Obtener los datos del proveedor a partir del id_proveedor
    const proveedor = obtenerProveedorPorId(id_proveedor);

    if (!proveedor) {
        alert('Proveedor no encontrado');
        return;
    }

    doc.setFontSize(18);
    doc.text('Detalles del Proveedor', 10, 10);

    doc.setFontSize(12);
    doc.text(`Rut: ${proveedor.pro_rut}`, 10, 20);
    doc.text(`Nombre: ${proveedor.pro_nombre}`, 10, 30);
    doc.text(`Apellido: ${proveedor.pro_apellido}`, 10, 40);
    doc.text(`Dirección: ${proveedor.pro_direccion}`, 10, 50);
    doc.text(`Teléfono: ${proveedor.pro_telefono}`, 10, 60);
    doc.text(`Email: ${proveedor.pro_email}`, 10, 70);
    doc.text(`Giro: ${proveedor.pro_giro}`, 10, 80);
    doc.text(`Ciudad: ${proveedor.CIUDAD_id_ciudad}`, 10, 90);

    doc.save(`proveedor_${proveedor.pro_rut}.pdf`);
}

// Función para obtener los datos del proveedor por id
function obtenerProveedorPorId(id_proveedor) {
    const proveedores = <?php echo json_encode($datosproveedor); ?>;
    return proveedores.find(p => p.id_proveedor == id_proveedor);
}

// Función para exportar toda la tabla de proveedores
function exportarTabla() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.setFontSize(18);
    doc.text('Lista de Proveedores', 10, 10);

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
            doc.text('Lista de Proveedores', 10, 10);
        }
    });

    doc.save('proveedores_lista.pdf');
}
</script>

