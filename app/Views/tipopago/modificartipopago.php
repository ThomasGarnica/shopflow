<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Tipo pago</h1>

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
                    <a href="<?php echo base_url('tipopago/nuevotipopago'); ?>" class="btn btn-info">Agregar</a>
                    <button class="btn btn-warning" onclick="exportarTabla()">Exportar</button>
                </p>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Modificar tipo pago
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Editar</th>
                                <th>Ver</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datostipopago as $modificar): ?>
                                <tr>
                                    <td><?php echo esc($modificar['ti_pag_nombre']); ?></td>
                                    <td>
                                        <a href="<?php echo base_url('tipopago/editartipopago/'.$modificar['id_tipo_pago']); ?>" class="btn btn-warning">
                                            <i class="fa-solid fa-pencil"></i> Editar
                                        </a>
                                    </td>
                                    <td>
                                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#tipoPagoModal<?php echo $modificar['id_tipo_pago']; ?>" onclick="setTipoPagoToExport('<?php echo $modificar['id_tipo_pago']; ?>')">
                                            <i class="fa-solid fa-eye"></i> Ver
                                        </button>
                                    </td>
                                    <td>
                                        <a href="javascript:void(0);" class="btn btn-danger" onclick="confirmDelete('<?php echo base_url('tipopago/eliminar/'.$modificar['id_tipo_pago']); ?>')">
                                            <i class="fa-solid fa-trash-can"></i> Eliminar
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
                ¿Estás seguro de que deseas eliminar este tipo de pago?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a id="confirmarEliminar" class="btn btn-danger">Eliminar</a>
            </div>
        </div>
    </div>
</div>

<!-- Modales para ver detalles de cada tipo de pago -->
<?php foreach ($datostipopago as $modificar): ?>
    <div class="modal fade" id="tipoPagoModal<?php echo $modificar['id_tipo_pago']; ?>" tabindex="-1" aria-labelledby="tipoPagoModalLabel<?php echo $modificar['id_tipo_pago']; ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tipoPagoModalLabel<?php echo $modificar['id_tipo_pago']; ?>">Detalles del Tipo de Pago</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Nombre:</strong> <?php echo $modificar['ti_pag_nombre']; ?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<!-- Scripts de funcionalidad -->
<script>
    function confirmDelete(url) {
        var modal = new bootstrap.Modal(document.getElementById('modal-confirma'));
        modal.show();
        document.getElementById('confirmarEliminar').href = url;
    }

    // Exportar toda la tabla de tipos de pago
    function exportarTabla() {
    const { jsPDF } = window.jspdf;  // Usar jsPDF desde el módulo
    const doc = new jsPDF();

    // Establecer título del documento
    doc.setFontSize(18);
    doc.text('Lista de Tipos de Pago', 10, 10);

    // Obtener la tabla
    const tabla = document.getElementById('datatablesSimple');
    const filas = tabla.getElementsByTagName('tr');

    // Obtener encabezados de la tabla
    let encabezados = [];
    let columnas = filas[0].getElementsByTagName('th');
    for (let i = 0; i < columnas.length; i++) {
        encabezados.push(columnas[i].innerText.trim());
    }

    // Obtener el cuerpo de la tabla
    let datos = [];
    for (let i = 1; i < filas.length; i++) {
        let celdas = filas[i].getElementsByTagName('td');
        let fila = [];
        for (let j = 0; j < celdas.length; j++) {
            fila.push(celdas[j].innerText.trim());
        }
        datos.push(fila);
    }

    // Usar autoTable para crear la tabla en el PDF
    doc.autoTable({
        head: [encabezados],  // Encabezados de la tabla
        body: datos,  // Cuerpo de la tabla
        startY: 20,  // Comienza a escribir debajo del título
        theme: 'grid',
        margin: { top: 20 },
        didDrawPage: function (data) {
            doc.text('Lista de Tipos de Pago', 10, 10);  // Añadir título en cada página si es necesario
        }
    });

    // Guardar el archivo PDF
    doc.save('tipos_pago_lista.pdf');
}

</script>

