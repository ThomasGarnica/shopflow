<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Lista de Categorías</h1>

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
                    <a href="<?php echo base_url(); ?>tipoproducto/nuevotipoproducto" class="btn btn-info">Agregar</a>
                    <button class="btn btn-warning" onclick="exportarTabla()">Exportar</button>
                </p>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Modificar Categorías
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Editar</th>
                                <th>Ver</th>
                                <!-- <th>Eliminar</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($modificartipoproducto as $modificar): ?>
                                <tr>
                                    <td><?php echo esc($modificar['tip_nombre']); ?></td>
                                    <td>
                                        <a href="<?php echo base_url('tipoproducto/editartipoproducto/'.$modificar['id_tipo_producto']); ?>" class="btn btn-warning">
                                            <i class="fa-solid fa-pencil"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#categoriaModal<?php echo $modificar['id_tipo_producto']; ?>">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </td>
                                    <!-- <td>
                                        <a href="javascript:void(0);" class="btn btn-danger" onclick="confirmDelete('<?php echo base_url('tipoproducto/eliminar/'.$modificar['id_tipo_producto']); ?>')">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </a>
                                    </td> -->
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
                    ¿Estás seguro de que deseas eliminar esta categoría?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a id="confirmarEliminar" class="btn btn-danger">Eliminar</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Ver Detalles de la Categoría -->
    <?php foreach ($modificartipoproducto as $modificar) { ?>
        <div class="modal fade" id="categoriaModal<?php echo $modificar['id_tipo_producto']; ?>" tabindex="-1" aria-labelledby="categoriaModalLabel<?php echo $modificar['id_tipo_producto']; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="categoriaModalLabel<?php echo $modificar['id_tipo_producto']; ?>">Detalles de la Categoría</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Nombre:</strong> <?php echo $modificar['tip_nombre']; ?></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

</div>

<script>
    let categoriaSeleccionada = null;

    function confirmDelete(url) {
        var modal = new bootstrap.Modal(document.getElementById('modal-confirma'));
        modal.show();
        document.getElementById('confirmarEliminar').href = url;
    }

    // Función para exportar toda la tabla de categorías
    function exportarTabla() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        doc.setFontSize(18);
        doc.text('Lista de Categorías', 10, 10);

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
                doc.text('Lista de Categorías', 10, 10);
            }
        });

        doc.save('categorias_lista.pdf');
    }
</script>
