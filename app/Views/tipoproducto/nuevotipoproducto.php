<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Agregar categoria</h1>
            <form id="form-agregar-categoria" method="POST" action="<?php echo base_url();?>tipoproducto/insertar" autocomplete="off">
                
            <div class="form-group">
                    <div class="row">
                        <div class="card-body">
                            <div class="col-6 col-sm-6">
                                <label for="nombre">Nombre</label>
                                <input class="form-control" id="nombre" name="tip_nombre" type="text" />
                                <small class="text-danger" id="nombreError"></small>
                            </div>
                        </div>
                    </div>
            </div>
                
            <br></br>
            <a href="<?php echo base_url();?>/modificartipoproducto" class="btn btn-primary">Regresar</a>
            <button type="submit" class="btn btn-success">Guardar</button>
            </form>
            <br></br>
        </div>
    </main>

<!-- Script de validación -->
<script>
    document.getElementById('form-agregar-categoria').addEventListener('submit', function(event) {
        let valid = true;

        // Limpiar errores previos
        document.querySelectorAll('.text-danger').forEach(function(error) {
            error.textContent = '';
        });

        // Validar Nombre
        const nombre = document.getElementById('nombre').value;
        if (nombre.trim() === '') {
            valid = false;
            document.getElementById('nombreError').textContent = 'Ingrese un nombre para la categoría.';
        }

        // Si hay algún error, no enviar el formulario
        if (!valid) {
            event.preventDefault();
        }
    });
</script>




