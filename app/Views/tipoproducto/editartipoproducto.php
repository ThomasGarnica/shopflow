<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Editar categoria</h1>

            <form id="form-editar-categoria" method="POST" action="<?php echo base_url();?>/tipoproducto/actualizar" autocomplete="off">
                <input type="hidden" value="<?php echo $modificartipoproducto['id_tipo_producto'] ?>" name="id_tipo_producto" />

                <div class="form-group">
                    <div class="row">
                        <div class="card-body">
                            <!-- Nombre -->
                            <div class="col-12 col-sm-6">
                                <label for="nombre">Nombre</label>
                                <input class="form-control" id="nombre" name="tip_nombre" type="text" value="<?php echo $modificartipoproducto['tip_nombre']; ?>" />
                                <small class="text-danger" id="nombreError"></small>
                            </div>
                        </div>
                    </div>
                </div>
<br></br>
                <!-- Botones de acción -->
                <div class="form-group">
                    <a href="<?php echo base_url('tipoproducto/modificartipoproducto'); ?>" class="btn btn-primary">Regresar</a>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </form>
        </div>
    </main>

<!-- Script de validación -->
<script>
    document.getElementById('form-editar-categoria').addEventListener('submit', function(event) {
        let valid = true;

        // Limpiar errores previos
        document.querySelectorAll('.text-danger').forEach(function(error) {
            error.textContent = '';
        });

        // Validar Nombre
        const nombre = document.getElementById('nombre').value;
        if (nombre.trim() === '') {
            valid = false;
            document.getElementById('nombreError').textContent = 'Ingrese una categoria';
        }

        // Si hay algún error, no enviar el formulario
        if (!valid) {
            event.preventDefault();
        }
    });
</script>

