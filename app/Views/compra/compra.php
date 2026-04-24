<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Compras</h1>

            <!-- Mensajes flash -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>
            <div>
                <p>
                    <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalAgregarCompra">Agregar compra</button>
                </p>
            </div>

            <!-- Tabla de compras -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Lista de Compras
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Folio</th>
                                <th>Fecha</th>
                                <th>Subtotal</th>
                                <th>IVA</th>
                                <th>Total</th>
                                <th>Proveedor</th>
                                <th>Tipo de Pago</th>
                                <th>Trabajador</th>
                                <th>Documento</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                                <?php foreach ($datoscompra as $compra): ?>
                                    <tr>
                                        <td><?= $compra['com_folio'] ?></td>
                                        <td><?= date('d-m-Y', strtotime($compra['com_fecha'])) ?></td>
                                        <td><?= $compra['com_subtotal'] ?></td>
                                        <td><?= $compra['com_iva'] ?></td>
                                        <td><?= $compra['com_total'] ?></td>
                                        <td><?= $compra['proveedor_nombre'] ?></td>
                                        <td><?= $compra['tipo_pago_nombre'] ?></td>
                                        <td><?= $compra['trabajador_nombre_completo'] ?></td>
                                            <td>
                                                <a href="<?= base_url($compra['documento_ingre_ruta']) ?>" class="btn btn-success" download="<?= $compra['documento_ingre_nombre'] ?>">
                                                <i class="fa-solid fa-download"></i> </a>
                                            </td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-danger" onclick="confirmDelete('<?php echo base_url() . '/compra/eliminar/' . $compra['id_compra']; ?>')">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </a>
                                        </td> 
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>


<script>
    // Función para confirmar la eliminación
    function confirmDelete(url) {
        if (confirm('¿Estás seguro de eliminar esta compra?')) {
            window.location.href = url;
        }
    }
</script>

    <!-- Modal para agregar una nueva compra -->
    <div class="modal fade" id="modalAgregarCompra" tabindex="-1" aria-labelledby="modalAgregarCompraLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAgregarCompraLabel">Nueva Compra</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formAgregarCompra" action="<?= base_url('compra/insertar'); ?>" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="com_folio" class="form-label">Folio</label>
                            <input type="text" class="form-control" id="com_folio" name="com_folio" required>
                        </div>
                        <div class="mb-3">
                            <label for="com_fecha" class="form-label">Fecha</label>
                            <input type="date" class="form-control" id="com_fecha" name="com_fecha" required>
                        </div>
                        <div class="mb-3">
                            <label for="com_subtotal" class="form-label">Subtotal</label>
                            <input type="number" class="form-control" id="com_subtotal" name="com_subtotal" required>
                        </div>
                        <div class="mb-3">
                            <label for="com_iva" class="form-label">IVA</label>
                            <input type="number" class="form-control" id="com_iva" name="com_iva" required readonly>
                        </div>
                        <div class="mb-3">
                            <label for="com_total" class="form-label">Total</label>
                            <input type="number" class="form-control" id="com_total" name="com_total" required readonly>
                        </div>
                        <div class="mb-3">
                            <label for="proveedor" class="form-label">Proveedor</label>
                            <select class="form-control" id="proveedor" name="PROVEEDOR_id_proveedor" required>
                                <option value="">Selecciona un proveedor</option>
                                <?php foreach ($proveedores as $proveedor): ?>
                                    <option value="<?php echo $proveedor['id_proveedor']; ?>"><?php echo $proveedor['pro_nombre']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="tipo_pago" class="form-label">Tipo de Pago</label>
                            <select class="form-control" id="tipo_pago" name="TIPO_PAGO_id_tipo_pago" required>
                                <option value="">Selecciona un tipo de pago</option>
                                <?php foreach ($datostipopago as $tipo_pago): ?>
                                    <option value="<?php echo $tipo_pago['id_tipo_pago']; ?>"><?php echo $tipo_pago['ti_pag_nombre']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="trabajador" class="form-label">Trabajador</label>
                            <select class="form-control" id="trabajador" name="TRABAJADOR_id_trabajador" required>
                                <option value="">Selecciona un trabajador</option>
                                <?php foreach ($datostrabajadores as $trabajador): ?>
                                    <option value="<?php echo $trabajador['id_trabajador']; ?>"><?php echo $trabajador['tra_nombre'] . ' ' . $trabajador['tra_apellido']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="documento_ingreso">Documento de Ingreso:</label>
                            <input type="file" name="documento_ingreso" id="documento_ingreso" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Compra</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para confirmar la eliminación -->
    <div class="modal fade" id="modal-confirma" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Confirmar eliminación</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    ¿Estás seguro de que deseas eliminar el registro?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a id="confirmarDelete" class="btn btn-danger" href="#">Eliminar</a>
                </div>
            </div>
        </div>
    </div>

<script>
    document.getElementById('com_subtotal').addEventListener('input', function() {
        // Obtener el valor del subtotal
        let subtotal = parseFloat(document.getElementById('com_subtotal').value) || 0;
        
        // Calcular el IVA (19% de subtotal)
        let iva = subtotal * 0.19;  // 19% de IVA

        // Calcular el total (Subtotal + IVA)
        let total = subtotal + iva;

        // Asignar el valor del IVA y el Total a los campos correspondientes
        document.getElementById('com_iva').value = iva.toFixed(2);  // Limitar a 2 decimales
        document.getElementById('com_total').value = total.toFixed(2);  // Limitar a 2 decimales
    });

    function confirmDelete(url) {
        // Mostrar modal de confirmación
        var modal = new bootstrap.Modal(document.getElementById('modal-confirma'));
        modal.show();

        // Redirigir a la URL de eliminación al hacer clic en "Eliminar"
        document.getElementById('confirmarDelete').href = url;
    }
</script>
