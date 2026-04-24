<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Listado de Ventas</h1>

            <!-- Mensajes de éxito o error -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <div>
                <p>
                    <a href="<?php echo base_url(); ?>venta/nuevaventa" class="btn btn-info">Agregar</a>
                    <button class="btn btn-warning" onclick="exportarTabla()">Exportar</button>
                </p>
            </div>

            <div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i> Ventas
    </div>
    <div class="card-body">
        <table id="datatablesSimple" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <!--<th>Folio</th>-->
                    <th>Subtotal</th>
                    <th>IVA</th>
                    <th>Total</th>
                    <th>Cliente</th>
                    <th>Tipo de Pago</th>
                    <th>Tipo de Comprobante</th>
                    <th>Trabajador</th>
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventas as $venta): ?>
                    <tr>
                    <td><?= date("d/m/Y", strtotime($venta['ven_fecha'])); ?></td>
                    <!--<td><?= $venta['ven_folio']; ?></td>-->
                    <td><?= $venta['ven_subtotal']; ?></td>
                    <td><?= $venta['ven_iva']; ?></td>
                    <td><?= $venta['ven_total']; ?></td>
                    <td><?= $venta['cliente']; ?></td>
                    <td><?= $venta['tipo_pago']; ?></td>
                    <td><?= $venta['tipo_comprobante']; ?></td>
                    <td><?= $venta['trabajador']; ?></td>
                    <td>
                        <a href="javascript:void(0);" class="btn btn-danger" onclick="confirmDelete('<?php echo base_url() . '/venta/eliminar/' . $venta['id_venta']; ?>')">
                            <i class="fa-solid fa-trash-can"></i>
                        </a>
                    </td>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modal-confirma" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Confirmar eliminación de venta</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                ¿Estás seguro de que deseas eliminar esta venta?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a id="confirmDelete" class="btn btn-danger" href="#">Eliminar</a>
            </div>
        </div>
    </div>
</div>


<script>v
function confirmDelete(url) {
    var modal = new bootstrap.Modal(document.getElementById('modal-confirma'));
    modal.show();
    
    // Actualizar el enlace para la eliminación
    document.getElementById('confirmDelete').href = url;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

