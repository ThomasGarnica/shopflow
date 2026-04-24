<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Agregar bodega</h1>
            <form id="form-agregar-bodega" method="POST" action="<?php echo base_url();?>/bodega/insertar" autocomplete="off">

                <div class="form-group">
                    <div class="row">
                        <div class="card-body">
                            <!-- Nombre -->
                            <div class="col-6 col-sm-6">
                                <label>Nombre</label>
                                <input class="form-control" id="nombre" name="bod_nombre" type="text" />
                                <small class="text-danger" id="nombreError"></small>
                            </div>

                            <!-- Capacidad -->
                            <div class="col-6 col-sm-6">
                                <label>Capacidad</label>
                                <input class="form-control" id="capacidad" name="bod_capacidad" type="text" />
                                <small class="text-danger" id="capacidadError"></small>
                            </div>

                            <!-- Ubicación -->
                            <div class="col-6 col-sm-6">
                                <label>Ubicación</label>
                                <input class="form-control" id="ubicacion" name="bod_ubicacion" type="text" />
                                <small class="text-danger" id="ubicacionError"></small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones de acción -->
                <br>
                <a href="<?php echo base_url();?>/modificarbodega" class="btn btn-primary">Regresar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </main>

<!-- Script de validación -->
<script>
    document.getElementById('form-agregar-bodega').addEventListener('submit', function(event) {
        let valid = true;

        // Limpiar errores previos
        document.querySelectorAll('.text-danger').forEach(function(error) {
            error.textContent = '';
        });

        // Validar Nombre
        const nombre = document.getElementById('nombre').value;
        if (nombre.trim() === '') {
            valid = false;
            document.getElementById('nombreError').textContent = 'Ingrese un nombre.';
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






