<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Documento</h1>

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
                    <a href="<?php echo base_url('documento/nuevodocumento'); ?>" class="btn btn-info">Agregar</a>
                    <button class="btn btn-warning" onclick="exportarTabla()">Exportar</button>
                </p>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Modificar documento
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Documento egreso</th>
                                <th>Documento ingreso</th>
                                <th>Editar</th>
                                <th>Ver</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datosdocumento as $modificar): ?>
                                <tr>
                                    <td><?php echo esc($modificar['doc_fecha']); ?></td>
                                    <td><?php echo esc($modificar['DOCUMENTO_EGRESO_id_doc_egreso']); ?></td>
                                    <td><?php echo esc($modificar['DOCUMENTO_INGRESO_id_doc_ingreso']); ?></td>
                                    <td>
                                        <a href="<?php echo base_url('documento/editardocumento/'.$modificar['id_documento']); ?>" class="btn btn-warning">
                                            <i class="fa-solid fa-pencil"></i> 
                                        </a>
                                    </td>
                                    <td>
                                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#documentoModal<?php echo $modificar['id_documento']; ?>" onclick="setDocumentoToExport('<?php echo $modificar['id_documento']; ?>')">
                                            <i class="fa-solid fa-eye"></i> 
                                        </button>
                                    </td>
                                    <td>
                                        <a href="javascript:void(0);" class="btn btn-danger" onclick="confirmDelete('<?php echo base_url('documento/eliminar/'.$modificar['id_documento']); ?>')">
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

<div class="modal fade" id="documentoModal<?php echo $modificar['id_documento']; ?>" tabindex="-1" aria-labelledby="documentoModalLabel<?php echo $modificar['id_documento']; ?>" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="documentoModalLabel<?php echo $modificar['id_documento']; ?>">Detalles del Documento</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Fecha:</strong> <?php echo $modificar['doc_fecha']; ?></p>
                                                <p><strong>Documento Egreso:</strong> <?php echo $modificar['DOCUMENTO_EGRESO_id_doc_egreso']; ?></p>
                                                <p><strong>Documento Ingreso:</strong> <?php echo $modificar['DOCUMENTO_INGRESO_id_doc_ingreso']; ?></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                <button class="btn btn-warning" onclick="exportarDocumento('<?php echo $modificar['id_documento']; ?>')">Exportar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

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
                ¿Estás seguro de que deseas eliminar este documento?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a id="confirmarEliminar" class="btn btn-danger" href="#">Eliminar</a>
            </div>
        </div>
    </div>
</div>

<!-- Scripts de funcionalidad -->
<script>
let documentoSeleccionado = null;

function confirmDelete(url) {
    var modal = new bootstrap.Modal(document.getElementById('modal-confirma'));
    modal.show();
    document.getElementById('confirmarEliminar').href = url;
}

// Función para establecer el documento que se está viendo en el modal
function setDocumentoToExport(id_documento) {
    documentoSeleccionado = id_documento;
}

// Función para exportar solo el registro del documento mostrado en el modal
function exportarDocumento(id_documento) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    // Obtener los datos del documento a partir del id_documento
    const documento = obtenerDocumentoPorId(id_documento);

    if (!documento) {
        alert('Documento no encontrado');
        return;
    }

    doc.setFontSize(18);
    doc.text('Detalles del Documento', 10, 10);

    doc.setFontSize(12);
    doc.text(`Fecha: ${documento.doc_fecha}`, 10, 20);
    doc.text(`Documento Egreso: ${documento.DOCUMENTO_EGRESO_id_doc_egreso}`, 10, 30);
    doc.text(`Documento Ingreso: ${documento.DOCUMENTO_INGRESO_id_doc_ingreso}`, 10, 40);

    doc.save('documento_detalles.pdf');
}

// Función para obtener el documento por su ID
function obtenerDocumentoPorId(id_documento) {
    const documentos = <?php echo json_encode($datosdocumento); ?>;
    return documentos.find(documento => documento.id_documento == id_documento);
}

// Exportar toda la tabla de documentos
function exportarTabla() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.setFontSize(18);
    doc.text('Lista de Documentos', 10, 10);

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
            doc.text('Lista de Documentos', 10, 10);
        }
    });

    doc.save('documentos_lista.pdf');
}
</script>
