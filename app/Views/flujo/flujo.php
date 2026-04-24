<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Flujo de Caja</h1>

            <!-- Mensajes de éxito o error -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Resumen de flujo de caja
                </div>
                <div class="card-body">
                    <!-- Tabla de resumen del flujo de caja -->
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <!-- <th>Saldo inicial</th> -->
                                <th>Total ingresos</th>
                                <th>Total egresos</th>
                                <th>Total ventas</th>
                                <th>Total compras</th>
                                <th>Saldo actual</th>
                                <!-- <th>Eliminar</th> -->
                            </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td><?php echo date('d-m-Y', strtotime($flujo['fecha'])); ?></td>
                            <!-- <td><?php echo ($flujo['saldo_inicial']); ?></td> -->
                            <td><?php echo ($totalIngreso); ?></td> <!-- Monto de Ingreso -->
                            <td><?php echo ($totalEgreso); ?></td> <!-- Monto de Egreso -->
                            <td><?php echo ($flujo['totalVenta'] ); ?></td>
                            <td><?php echo ($flujo['totalCompra'] ); ?></td>
                            <td><?php echo ($flujo['saldo_actual'] ); ?></td>
                            <!--<td>
                                    <a href="javascript:void(0);" class="btn btn-danger" onclick="confirmDelete('<?php echo base_url().'flujo/eliminar/'.$flujo['id_caja']; ?>')">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </td> -->
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

</div><!-- Modal de confirmación para eliminar flujo -->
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
                ¿Estás seguro de que deseas eliminar este registro?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a id="confirmarDelete" class="btn btn-danger">Eliminar</a>
            </div>
        </div>
    </div>
    </div>
    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function confirmDelete(url) {
        // Mostrar modal de confirmación
        var modal = new bootstrap.Modal(document.getElementById('modal-confirma'));
        modal.show();

        // Redirigir a la URL de eliminación al hacer clic en "Eliminar"
        document.getElementById('confirmarDelete').href = url;
    }
</script>