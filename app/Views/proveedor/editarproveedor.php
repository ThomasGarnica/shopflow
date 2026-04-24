<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Editar proveedor</h1>
            <form id="form-editar-trabajador" method="POST" action="<?php echo base_url();?>/proveedor/actualizar" autocomplete="off">

                <input type="hidden" value="<?php echo $editarproveedor['id_proveedor'] ?>" name="id_proveedor" />

                <div class="form-group">
                    <div class="row">
                        <div class="card-body">

                            <!-- Rut -->
                            <div class="col-6 col-sm-6">
                                <label for="rut">Rut</label>
                                <input class="form-control" id="rut" name="pro_rut" type="text" value="<?php echo $editarproveedor['pro_rut'] ?>" />
                                <span id="rutError" class="text-danger"></span>
                            </div>

                            <!-- Nombre -->
                            <div class="col-6 col-sm-6">
                                <label for="nombre">Nombre</label>
                                <input class="form-control" id="nombre" name="pro_nombre" type="text" value="<?php echo $editarproveedor['pro_nombre'] ?>" />
                                <span id="nombreError" class="text-danger"></span>
                            </div>

                            <!-- Apellido -->
                            <div class="col-6 col-sm-6">
                                <label for="apellido">Apellido</label>
                                <input class="form-control" id="apellido" name="pro_apellido" type="text" value="<?php echo $editarproveedor['pro_apellido'] ?>" />
                                <span id="apellidoError" class="text-danger"></span>
                            </div>

                            <!-- Dirección -->
                            <div class="col-6 col-sm-6">
                                <label for="direccion">Dirección</label>
                                <input class="form-control" id="direccion" name="pro_direccion" type="text" value="<?php echo $editarproveedor['pro_direccion'] ?>" />
                                <span id="direccionError" class="text-danger"></span>
                            </div>

                            <!-- Teléfono -->
                            <div class="col-6 col-sm-6">
                                <label for="telefono">Teléfono +56</label>
                                <input class="form-control" id="telefono" name="pro_telefono" type="text" value="<?php echo $editarproveedor['pro_telefono'] ?>" />
                                <span id="telefonoError" class="text-danger"></span>
                            </div>

                            <!-- Email -->
                            <div class="col-6 col-sm-6">
                                <label for="email">Email</label>
                                <input class="form-control" id="correo" name="pro_email" type="text" value="<?php echo $editarproveedor['pro_email'] ?>" />
                                <span id="correoError" class="text-danger"></span>
                            </div>

                            <!-- Giro -->
                            <div class="col-6 col-sm-6">
                                <label for="giro">Giro</label>
                                <input class="form-control" id="giro" name="pro_giro" type="text" value="<?php echo $editarproveedor['pro_giro']; ?>" />
                                <span id="giroError" class="text-danger"></span>
                            </div>

                            <!-- Ciudad -->
                            <div class="col-6 col-sm-6">
                                <label for="ciudad" style="line-height: 1;">Ciudad</label>
                                <div class="input-group">
                                    <select class="form-control" name="CIUDAD_id_ciudad" id="CIUDAD_id_ciudad">
                                        <option value="">Seleccione una ciudad</option>
                                        <?php foreach ($ciudad as $ciudad_item): ?>
                                            <option value="<?= $ciudad_item['id_ciudad']; ?>" 
                                                    <?= ($ciudad_item['id_ciudad'] == $editarproveedor['CIUDAD_id_ciudad']) ? 'selected' : ''; ?>>
                                                <?= $ciudad_item['ciu_nombre']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="input-group-text">
                                        <i class="fa-solid fa-arrow-down"></i>
                                    </span>
                                </div>
                                <span id="ciudadError" class="text-danger"></span>
                            </div>

                        </div>
                    </div>
                </div>

                <br><br>

                <!-- Botones -->
                <div class="form-group">
                    <a href="<?php echo base_url();?>/modificarproveedor" class="btn btn-primary">Regresar</a>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>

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
        fetch('<?php echo base_url('proveedor/verificarRut'); ?>?rut=' + rut)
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
document.getElementById('form-editar-trabajador').addEventListener('submit', function(event) {
    let valid = true;

    // Limpiar errores previos
    document.querySelectorAll('.text-danger').forEach(function(error) {
        error.textContent = '';
    });

    // Verificar que la consulta del RUT no esté en progreso
    if (isRutChecking) {
        event.preventDefault(); // Detener el envío
        alert('Por favor, espere mientras se verifica el RUT.');
        return;
    }

    // Validar Rut
    const rut = document.getElementById('rut').value;
    if (rut.trim() === '') {
        valid = false;
        document.getElementById('rutError').textContent = 'Ingrese un RUT.';
    } else if (rut.length !== 10) {
        valid = false;
        document.getElementById('rutError').textContent = 'El RUT debe tener 10 dígitos, incluyendo el dígito verificador.';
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

    // Validar Nombre
    const nombre = document.getElementById('nombre').value;
    if (nombre.trim() === '') {
        valid = false;
        document.getElementById('nombreError').textContent = 'Ingrese el nombre del proveedor.';
    }

    // Validar Apellido
    const apellido = document.getElementById('apellido').value;
    if (apellido.trim() === '') {
        valid = false;
        document.getElementById('apellidoError').textContent = 'Ingrese el apellido del proveedor.';
    }

    // Validar Dirección
    const direccion = document.getElementById('direccion').value;
    if (direccion.trim() === '') {
        valid = false;
        document.getElementById('direccionError').textContent = 'Ingrese la dirección del proveedor.';
    }

    // Validar Teléfono
    const telefono = document.getElementById('telefono').value;
    if (telefono.trim() === '') {
        valid = false;
        document.getElementById('telefonoError').textContent = 'Ingrese un teléfono.';
    } else if (telefono.length !== 9) {
        valid = false;
        document.getElementById('telefonoError').textContent = 'El teléfono debe tener 9 dígitos.';
    }

    // Validar Correo
    const correo = document.getElementById('correo').value;
    const correoRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    if (correo.trim() === '') {
        valid = false;
        document.getElementById('correoError').textContent = 'Ingrese un correo.';
    } else if (!correoRegex.test(correo)) {
        valid = false;
        document.getElementById('correoError').textContent = 'El correo no tiene un formato válido.';
    }

    // Validar Giro
    const giro = document.getElementById('giro').value;
    if (giro.trim() === '') {
        valid = false;
        document.getElementById('giroError').textContent = 'Ingrese el giro del proveedor.';
    }

    // Validar Ciudad
    const ciudad = document.getElementById('CIUDAD_id_ciudad').value;
    if (ciudad === '') {
        valid = false;
        document.getElementById('ciudadError').textContent = 'Seleccione una ciudad.';
    }

    // Si hay algún error, no enviar el formulario
    if (!valid) {
        event.preventDefault();  // Evita que el formulario se envíe
    }
});
</script>
