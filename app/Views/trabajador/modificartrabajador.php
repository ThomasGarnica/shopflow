<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Lista de Trabajadores</h1>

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
                    <a href="<?php echo base_url(); ?>trabajador/nuevo" class="btn btn-info">Agregar</a>
                    <button class="btn btn-warning" onclick="exportarTabla()">Exportar</button>
                </p>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Modificar trabajadores
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Rut</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Dirección</th>
                                <th>Teléfono</th>
                                <th>Fecha de nacimiento</th>
                                <th>Correo</th>
                                <th>Cargo</th>
                                <th>Ciudad</th>
                                <th>Editar</th>
                                <th>Ver</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datosmodificar as $modificar): ?>
                                <tr>
                                    <td><?php echo $modificar['tra_rut']; ?></td>
                                    <td><?php echo $modificar['tra_nombre']; ?></td>
                                    <td><?php echo $modificar['tra_apellido']; ?></td>
                                    <td><?php echo $modificar['tra_direccion']; ?></td>
                                    <td><?php echo $modificar['tra_telefono']; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($modificar['tra_fecha_nacimiento'])); ?></td>
                                    <td><?php echo $modificar['tra_correo']; ?></td>
                                    <td><?php echo $modificar['tra_cargo']; ?></td>
                                    <td><?php echo $modificar['ciu_nombre']; ?></td>
                                    <td>
                                        <a href="<?php echo base_url() . '/trabajador/editar/' . $modificar['id_trabajador']; ?>" class="btn btn-warning">
                                            <i class="fa-solid fa-pencil"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#trabajadorModal<?php echo $modificar['id_trabajador']; ?>" onclick="setTrabajadorToExport('<?php echo $modificar['id_trabajador']; ?>')">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <a href="javascript:void(0);" class="btn btn-danger" onclick="confirmDelete('<?php echo base_url() . '/trabajador/eliminar/' . $modificar['id_trabajador']; ?>')">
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
                    ¿Estás seguro de que deseas eliminar este trabajador?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a id="confirmarEliminar" class="btn btn-danger" href="#">Eliminar</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Ver los Detalles del Trabajador -->
    <?php foreach ($datosmodificar as $modificar) { ?>
        <div class="modal fade" id="trabajadorModal<?php echo $modificar['id_trabajador']; ?>" tabindex="-1" aria-labelledby="trabajadorModalLabel<?php echo $modificar['id_trabajador']; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="trabajadorModalLabel<?php echo $modificar['id_trabajador']; ?>">Detalles del Trabajador</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Rut:</strong> <?php echo $modificar['tra_rut']; ?></p>
                        <p><strong>Nombre:</strong> <?php echo $modificar['tra_nombre']; ?></p>
                        <p><strong>Apellido:</strong> <?php echo $modificar['tra_apellido']; ?></p>
                        <p><strong>Dirección:</strong> <?php echo $modificar['tra_direccion']; ?></p>
                        <p><strong>Teléfono:</strong> <?php echo $modificar['tra_telefono']; ?></p>
                        <p><strong>Fecha de nacimiento:</strong> <?php echo $modificar['tra_fecha_nacimiento']; ?></p>
                        <p><strong>Correo:</strong> <?php echo $modificar['tra_correo']; ?></p>
                        <p><strong>Cargo:</strong> <?php echo $modificar['tra_cargo']; ?></p>
                        <p><strong>Ciudad:</strong> <?php echo $modificar['ciu_nombre']; ?></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button class="btn btn-warning" onclick="exportarTrabajador('<?php echo $modificar['id_trabajador']; ?>')">Exportar</button>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

</div>

<script>

let trabajadorSeleccionado = null;

function confirmDelete(url) {
    var modal = new bootstrap.Modal(document.getElementById('modal-confirma'));
    modal.show();
    document.getElementById('confirmarEliminar').href = url;
}

// Función para establecer el trabajador que se está viendo en el modal
function setTrabajadorToExport(id_trabajador) {
    trabajadorSeleccionado = id_trabajador;
}

// Función para exportar los detalles de un trabajador
function exportarTrabajador(id_trabajador) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    // Obtener los datos del trabajador a partir del id_trabajador
    const trabajador = obtenerTrabajadorPorId(id_trabajador);

    if (!trabajador) {
        alert('Trabajador no encontrado');
        return;
    }

    doc.setFontSize(18);
    doc.text('Detalles del Trabajador', 10, 10);

    doc.setFontSize(12);
    doc.text(`Rut: ${trabajador.tra_rut}`, 10, 20);
    doc.text(`Nombre: ${trabajador.tra_nombre}`, 10, 30);
    doc.text(`Apellido: ${trabajador.tra_apellido}`, 10, 40);
    doc.text(`Dirección: ${trabajador.tra_direccion}`, 10, 50);
    doc.text(`Teléfono: ${trabajador.tra_telefono}`, 10, 60);
    doc.text(`Fecha de nacimiento: ${trabajador.tra_fecha_nacimiento}`, 10, 70);
    doc.text(`Correo: ${trabajador.tra_correo}`, 10, 80);
    doc.text(`Cargo: ${trabajador.tra_cargo}`, 10, 90);
    doc.text(`Ciudad: ${trabajador.ciu_nombre}`, 10, 100);

    doc.save(`trabajador_${trabajador.tra_rut}.pdf`);
}

// Función para obtener los datos del trabajador por id
function obtenerTrabajadorPorId(id_trabajador) {
    const trabajadores = <?php echo json_encode($datosmodificar); ?>;
    return trabajadores.find(t => t.id_trabajador == id_trabajador);
}

// Función para exportar toda la tabla de trabajadores
function exportarTabla() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.setFontSize(18);
    doc.text('Lista de Trabajadores', 10, 10);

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
            doc.text('Lista de Trabajadores', 10, 10);
        }
    });

    doc.save('trabajadores_lista.pdf');
}

</script>

