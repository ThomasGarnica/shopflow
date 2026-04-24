<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Agregar tipo de pago</h1>
            <form method="POST" action="<?php echo base_url();?>/tipopago/insertar" autocomplete="off" onsubmit="return validateForm()">
                
                <div class="form-group">
                    <div class="row">
                        <div class="card-body">
                            <div class="col-6 col-sm-6">
                                <label>Nombre </label>
                                <input class="form-control" id="nombre" name="ti_pag_nombre" type="text" />
                                <small id="nombreError" class="form-text text-danger" style="display: none;">El nombre del tipo de pago es obligatorio.</small>
                            </div>
                        </div>
                    </div>
                </div>
                <br></b>
                <a href="<?php echo base_url();?>/modificartipopago" class="btn btn-primary">Regresar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
            <br></br>
        </div>
    </main>

<!-- Validación con JavaScript -->
<script>
    function validateForm() {
        // Obtener el valor del campo de nombre
        var nombre = document.getElementById("nombre").value.trim();
        var errorElement = document.getElementById("nombreError");

        // Verificar si el campo está vacío
        if (nombre === "") {
            // Mostrar el mensaje de error
            errorElement.style.display = "block";
            return false; // No enviar el formulario
        } else {
            // Ocultar el mensaje de error
            errorElement.style.display = "none";
            return true; // Enviar el formulario
        }
    }
</script>
