<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Editar bodega</h1>
            
            <form id="form-editar-bodega" method="POST" action="<?php echo base_url();?>/bodega/actualizar" autocomplete="off">
                <input type="hidden" value="<?php echo $bodegaeditar['id_bodega'] ?>" name="id_bodega" />
                
                <div class="form-group">
                    <div class="row">
                        <div class="card-body">
                            <!-- Nombre -->
                            <div class="col-12 col-sm-6">
                                <label>Nombre</label>
                                <input class="form-control" id="bodega" name="bod_nombre" type="text" value="<?php echo $bodegaeditar['bod_nombre'] ?>" />
                                <small class="text-danger" id="bodegaError"></small>
                            </div>

                            <!-- Capacidad -->
                            <div class="col-12 col-sm-6">
                                <label>Capacidad</label>
                                <input class="form-control" id="capacidad" name="bod_capacidad" type="text" value="<?php echo $bodegaeditar['bod_capacidad'] ?>" />
                                <small class="text-danger" id="capacidadError"></small>
                            </div>

                            <!-- Ubicación -->
                            <div class="col-12 col-sm-6">
                                <label>Ubicación</label>
                                <input class="form-control" id="ubicacion" name="bod_ubicacion" type="text" value="<?php echo $bodegaeditar['bod_ubicacion'] ?>" />
                                <small class="text-danger" id="ubicacionError"></small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones de acción -->
                <br>
                <div class="form-group">
                    <a href="<?php echo base_url('bodega/modificarbodega'); ?>" class="btn btn-primary">Regresar</a>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </form>
        </div>
    </main>

<!-- Script de validación -->
<script>
    document.getElementById('form-editar-bodega').addEventListener('submit', function(event) {
        let valid = true;

        // Limpiar errores previos
        document.querySelectorAll('.text-danger').forEach(function(error) {
            error.textContent = '';
        });

        // Validar Nombre
        const bodega = document.getElementById('bodega').value;
        if (bodega.trim() === '') {
            valid = false;
            document.getElementById('bodegaError').textContent = 'Ingrese un nombre.';
        }

        // Validar Capacidad
        const capacidad = document.getElementById('capacidad').value;
        if (capacidad.trim() === '') {
            valid = false;
            document.getElementById('capacidadError').textContent = 'Ingrese la capacidad.';
        } else if (isNaN(capacidad) || parseFloat(capacidad) <= 0) {
            valid = false;
            document.getElementById('capacidadError').textContent = 'La capacidad debe ser un número mayor a 0.';
        }

        // Validar Ubicación
        const ubicacion = document.getElementById('ubicacion').value;
        if (ubicacion.trim() === '') {
            valid = false;
            document.getElementById('ubicacionError').textContent = 'Ingrese una ubicación.';
        }

        // Si hay algún error, no enviar el formulario
        if (!valid) {
            event.preventDefault();
        }
    });
</script>






