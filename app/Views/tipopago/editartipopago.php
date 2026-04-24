<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Editar tipo de pago</h1>
            
            <form id="form-editar-tipopago" method="POST" action="<?php echo base_url();?>/tipopago/actualizar" autocomplete="off">
                <input type="hidden" value="<?php echo $editartipopago['id_tipo_pago'] ?>" name="id_tipo_pago" />
                
                <div class="form-group">
                    <div class="row">
                        <div class="card-body">
                            <!-- Nombre -->
                            <div class="col-12 col-sm-6">
                                <label>Nombre</label>
                                <input class="form-control" id="tipopago" name="ti_pag_nombre" type="text" value="<?php echo $editartipopago['ti_pag_nombre'] ?>" />
                                <small class="text-danger" id="tipopagoError"></small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones de acción -->
                <br>
                <div class="form-group">
                    <a href="<?php echo base_url('tipopago/modificartipopago'); ?>" class="btn btn-primary">Regresar</a>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </form>
        </div>
    </main>

    <!-- Script de validación -->
    <script>
        document.getElementById('form-editar-tipopago').addEventListener('submit', function(event) {
            let valid = true;

            // Limpiar errores previos
            document.querySelectorAll('.text-danger').forEach(function(error) {
                error.textContent = '';
            });

            // Validar Nombre
            const tipopago = document.getElementById('tipopago').value;
            if (tipopago.trim() === '') {
                valid = false;
                document.getElementById('tipopagoError').textContent = 'Ingrese un nombre para el tipo de pago.';
            }

            // Si hay algún error, no enviar el formulario
            if (!valid) {
                event.preventDefault();
            }
        });
    </script>
