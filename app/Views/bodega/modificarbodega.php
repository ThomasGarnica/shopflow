<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.17/jspdf.plugin.autotable.min.js"></script>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

            <h1 class="mt-4">Modificar Bodega</h1>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <div>
                <p>
                    <a href="<?php echo base_url('bodega/nuevabodega'); ?>" class="btn btn-info">Agregar</a>
                    <button class="btn btn-warning" onclick="exportarTabla()">Exportar</button>
                </p>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Modificar Bodega
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Capacidad</th>
                                <th>Ubicación</th>
                                <th>Editar</th>
                                <th>Ver</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($modificarbodega as $modificar): ?>
                                <tr>
                                    <td><?php echo esc($modificar['bod_nombre']); ?></td>
                                    <td><?php echo esc($modificar['bod_capacidad']); ?></td>
                                    <td><?php echo esc($modificar['bod_ubicacion']); ?></td>
                                    <td>
                                        <a href="<?php echo base_url('bodega/editarbodega/'.$modificar['id_bodega']); ?>" class="btn btn-warning">
                                            <i class="fa-solid fa-pencil"></i>
                                        </a>
                                    </td>
                                    <td>
    <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#bodegaModal<?php echo $modificar['id_bodega']; ?>" onclick="setBodegaToExport('<?php echo $modificar['id_bodega']; ?>')">
        <i class="fa-solid fa-eye"></i>
    </button>
</td>
                                    <td>
                                        <a href="javascript:void(0);" class="btn btn-danger" onclick="confirmDelete('<?php echo base_url().'/bodega/eliminar/'.$modificar['id_bodega']; ?>')">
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

<!-- Modal de confirmación de eliminación -->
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
                ¿Estás seguro de que deseas eliminar esta bodega?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a id="confirmarEliminar" class="btn btn-danger" href="#">Eliminar</a>
            </div>
        </div>
    </div>
</div>

<!-- Modales para ver detalles de cada bodega -->
<?php foreach ($modificarbodega as $modificar): ?>
    <div class="modal fade" id="bodegaModal<?php echo $modificar['id_bodega']; ?>" tabindex="-1" aria-labelledby="bodegaModalLabel<?php echo $modificar['id_bodega']; ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bodegaModalLabel<?php echo $modificar['id_bodega']; ?>">Detalles de la Bodega</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Nombre:</strong> <?php echo $modificar['bod_nombre']; ?></p>
                    <p><strong>Capacidad:</strong> <?php echo $modificar['bod_capacidad']; ?></p>
                    <p><strong>Ubicación:</strong> <?php echo $modificar['bod_ubicacion']; ?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button class="btn btn-warning" onclick="exportarBodega('<?php echo $modificar['id_bodega']; ?>')">Exportar</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<!-- Scripts de funcionalidad -->
<script>
let bodegaSeleccionada = null;

function confirmDelete(url) {
    var modal = new bootstrap.Modal(document.getElementById('modal-confirma'));
    modal.show();
    document.getElementById('confirmarEliminar').href = url;
}

// Función para establecer la bodega que se está viendo en el modal
function setBodegaToExport(id_bodega) {
    bodegaSeleccionada = id_bodega;
}

// Función para exportar solo el registro de la bodega mostrada en el modal
function exportarBodega(id_bodega) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    // Obtener los datos de la bodega a partir del id_bodega
    const bodega = obtenerBodegaPorId(id_bodega);

    if (!bodega) {
        alert('Bodega no encontrada');
        return;
    }

    doc.setFontSize(18);
    doc.text('Detalles de la Bodega', 10, 10);

    doc.setFontSize(12);
    doc.text(`Nombre: ${bodega.bod_nombre}`, 10, 20);
    doc.text(`Capacidad: ${bodega.bod_capacidad}`, 10, 30);
    doc.text(`Ubicación: ${bodega.bod_ubicacion}`, 10, 40);

    doc.save('bodega_detalles.pdf');
}

// Función para obtener la bodega por su ID
function obtenerBodegaPorId(id_bodega) {
    const bodegas = <?php echo json_encode($modificarbodega); ?>;
    return bodegas.find(bodega => bodega.id_bodega == id_bodega);
}

// Exportar toda la tabla de bodegas
function exportarTabla() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.setFontSize(18);
    doc.text('Lista de Bodegas', 10, 10);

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
            doc.text('Lista de Bodegas', 10, 10);
        }
    });

    doc.save('bodegas_lista.pdf');
}
</script>
