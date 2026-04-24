<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Editar cliente</h1>
            <form method="POST" action="<?php echo base_url();?>/cliente/actualizar" autocomplete="off" id="form-editar-cliente">

            <input type="hidden" name="id_cliente" value="<?php echo $clienteeditar['id_cliente']; ?>" />

                <div class="form-group">
                    <div class="row">
                        <div class="card-body">
                            <div class="col-6 col-sm-6">
                                <label>Rut</label>
                                <input class="form-control" id="rut" name="cli_rut" type="text" value="<?php echo $clienteeditar['cli_rut'] ?? ''; ?>" />
                                <div id="rutError" class="text-danger"></div>
                            </div>
                            <div class="col-6 col-sm-6">
                                <label>Nombre</label>
                                <input class="form-control" id="nombre" name="cli_nombre" type="text" value="<?php echo $clienteeditar['cli_nombre'] ?? ''; ?>" />
                                <div id="nombreError" class="text-danger"></div>
                            </div>
                            <div class="col-6 col-sm-6">
                                <label>Apellido</label>
                                <input class="form-control" id="apellido" name="cli_apellido" type="text" value="<?php echo $clienteeditar['cli_apellido'] ?? ''; ?>" />
                                <div id="apellidoError" class="text-danger"></div>
                            </div>
                            <div class="col-6 col-sm-6">
                                <label>Dirección</label>
                                <input class="form-control" id="direccion" name="cli_direccion" type="text" value="<?php echo $clienteeditar['cli_direccion'] ?? ''; ?>" />
                                <div id="direccionError" class="text-danger"></div>
                            </div>
                            <div class="col-6 col-sm-6">
                                <label>Teléfono +56</label>
                                <input class="form-control" id="telefono" name="cli_telefono" type="text" value="<?php echo $clienteeditar['cli_telefono'] ?? ''; ?>" />
                                <div id="telefonoError" class="text-danger"></div>
                            </div>
                            <div class="mb-6 row">
                                <label for="estado" class="col-sm-1 form-label d-flex align-items-center" style="line-height: 3;">Estado</label>
                                <div class="col-sm-6 d-flex align-items-center">
                                    <div class="d-inline me-3">
                                        <label for="activo">
                                            <input type="radio" name="cli_estado" value="1" id="activo" <?php echo ($clienteeditar['cli_estado'] ?? '') == '1' ? 'checked' : ''; ?>>
                                            Activo
                                        </label>
                                    </div>
                                    <div class="d-inline">
                                        <label for="inactivo">
                                            <input type="radio" name="cli_estado" value="2" id="inactivo" <?php echo ($clienteeditar['cli_estado'] ?? '') == '2' ? 'checked' : ''; ?>>
                                            Inactivo
                                        </label>
                                    </div>
                                </div>
                                <div id="estadoError" class="text-danger"></div>
                            </div>
                            <div class="col-6 col-sm-6">
                                <label>Número</label>
                                <input class="form-control" id="numero" name="cli_numero" type="text" value="<?php echo $clienteeditar['cli_numero'] ?? ''; ?>" />
                                <div id="numeroError" class="text-danger"></div>
                            </div>
                            <div class="col-6 col-sm-6">
                                <label for="ciudad" style="line-height: 1;">Ciudad</label>
                                <div class="input-group">
                                    <select class="form-control" name="CIUDAD_id_ciudad" id="CIUDAD_id_ciudad" >
                                        <option value="">Seleccione una ciudad</option>
                                        <?php foreach ($ciudades as $ciudad_item): ?>
                                            <option value="<?= $ciudad_item['id_ciudad']; ?>" <?= ($ciudad_item['id_ciudad'] == $clienteeditar['CIUDAD_id_ciudad']) ? 'selected' : ''; ?>>
                                                <?= $ciudad_item['ciu_nombre']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    </div>
                        </div>
                    </div>
                </div>
                <br><br>
                <a href="<?php echo base_url();?>/modificarcliente" class="btn btn-primary">Regresar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </main>

<script>

let isRutValid = true;  // Variable global para almacenar el estado de validación del RUT
let isRutChecking = false; // Variable para verificar si la consulta del RUT está en progreso

// Verificación del RUT cuando el campo pierde el foco
document.getElementById('rut').addEventListener('blur', function() {
    let rut = this.value;

    if (rut) {
        isRutChecking = true; // Marcar que se está verificando el RUT

        // Realizar la consulta AJAX para verificar si el RUT ya existe
        fetch('<?php echo base_url('cliente/verificarRut'); ?>?rut=' + rut)
            .then(response => response.json())
            .then(data => {
                // Si el RUT ya existe, mostramos el mensaje de error
                if (data.exists) {
                    document.getElementById('rutError').textContent = 'El RUT ingresado ya existe.';
                    document.getElementById('rut').classList.add('is-invalid');
                    isRutValid = false; // Marcar como inválido
                } else {
                    document.getElementById('rutError').textContent = '';
                    document.getElementById('rut').classList.remove('is-invalid');
                    isRutValid = true; // Marcar como válido
                }
                isRutChecking = false; // Finaliza la verificación
            })
            .catch(error => {
                console.error('Error al verificar el RUT:', error);
                isRutValid = false;  // En caso de error, no permitir el envío
                isRutChecking = false; // Finaliza la verificación
            });
    }
});

// Validación del formulario al hacer submit
document.getElementById('form-editar-cliente').addEventListener('submit', function(event) {
    let valid = true;

    // Limpiar errores previos
    document.querySelectorAll('.text-danger').forEach(function(error) {
        error.textContent = '';
    });

    // Comprobar si la verificación del RUT está en curso, si es así, prevenir el envío
    if (isRutChecking) {
        event.preventDefault(); // Detener el envío
        alert('Por favor, espere mientras se verifica el RUT.');
        return;
    }

    // Validar Rut (esto ahora depende de la variable isRutValid)
    const rut = document.getElementById('rut').value;
    if (!isRutValid) {  // Si el RUT es inválido o la consulta no ha sido realizada
        valid = false;
        document.getElementById('rutError').textContent = 'El RUT no es válido o la verificación falló.';
    } else if (rut.trim() === '') {
        valid = false;
        document.getElementById('rutError').textContent = 'Ingrese un rut.';
    } else if (rut.length !== 10) {
        valid = false;
        document.getElementById('rutError').textContent = 'El rut debe tener 10 dígitos, incluyendo el dígito verificador.';
    } else {
        const rutSinGuion = rut.replace('-', '').replace(/\./g, ''); // Eliminar el guion y los puntos
        const rutNumerico = rutSinGuion.slice(0, -1);  // Parte numérica del rut (sin el dígito verificador)
        const rutDigitoVerificador = rutSinGuion.slice(-1);  // El dígito verificador

        // Comprobar si el RUT tiene todos los dígitos repetidos
        const esRUTValido = !(/(\d)\1{7}/.test(rutNumerico));  // Expresión regular para detectar números repetidos

        if (rutNumerico === '00000000') {
            valid = false;
            document.getElementById('rutError').textContent = 'El RUT 00000000-0 no es válido.';
        } else if (!esRUTValido) {
            valid = false;
            document.getElementById('rutError').textContent = 'El RUT no puede tener números repetidos.';
        }
    }

    // Validar otros campos (Nombre, Apellido, Dirección, Teléfono, etc.)
    const nombre = document.getElementById('nombre').value;
    if (nombre.trim() === '') {
        valid = false;
        document.getElementById('nombreError').textContent = 'Ingrese el nombre del cliente.';
    }

    const apellido = document.getElementById('apellido').value;
    if (apellido.trim() === '') {
        valid = false;
        document.getElementById('apellidoError').textContent = 'Ingrese el apellido del cliente.';
    }

    const direccion = document.getElementById('direccion').value;
    if (direccion.trim() === '') {
        valid = false;
        document.getElementById('direccionError').textContent = 'Ingrese la dirección del cliente.';
    }

    const telefono = document.getElementById('telefono').value;
    if (telefono.trim() === '') {
        valid = false;
        document.getElementById('telefonoError').textContent = 'Ingrese un teléfono.';
    } else if (telefono.length !== 9) {
        valid = false;
        document.getElementById('telefonoError').textContent = 'El teléfono debe tener 9 dígitos.';
    }

    const estado = document.querySelector('input[name="cli_estado"]:checked');
    if (!estado) {
        valid = false;
        document.getElementById('estadoError').textContent = 'Seleccione un estado.';
    }

    const numero = document.getElementById('numero').value;
    if (numero.trim() === '') {
        valid = false;
        document.getElementById('numeroError').textContent = 'Ingrese un número de cliente.';
    }

    const ciudad = document.getElementById('CIUDAD_id_ciudad').value;
    if (ciudad.trim() === '') {
        valid = false;
        document.getElementById('ciudadError').textContent = 'Seleccione una ciudad.';
    }

    // Si hay algún error, no enviar el formulario
    if (!valid) {
        event.preventDefault();
    }
});



</script>


