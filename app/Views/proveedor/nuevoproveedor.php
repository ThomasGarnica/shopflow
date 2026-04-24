<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Agregar proveedor</h1>
            <form id="form-agregar-proveedor" method="POST" action="<?php echo base_url();?>/proveedor/insertar" autocomplete="off">
                
                <div class="form-group">
                    <div class="row">
                        <div class="card-body">
                            <div class="col-6 col-sm-6">
                                <label>Rut</label>
                                <input class="form-control" id="rut" name="pro_rut" type="text" />
                                <span id="rutError" class="text-danger"></span> <!-- Mensaje de error -->
                            </div>
                            <div class="col-6 col-sm-6">
                                <label>Nombre</label>
                                <input class="form-control" id="nombre" name="pro_nombre" type="text" />
                                <span id="nombreError" class="text-danger"></span> <!-- Mensaje de error -->
                            </div>
                            <div class="col-6 col-sm-6">
                                <label>Apellido</label>
                                <input class="form-control" id="apellido" name="pro_apellido" type="text" />
                                <span id="apellidoError" class="text-danger"></span> <!-- Mensaje de error -->
                            </div>
                            <div class="col-6 col-sm-6">
                                <label>Dirección</label>
                                <input class="form-control" id="direccion" name="pro_direccion" type="text" />
                                <span id="direccionError" class="text-danger"></span> <!-- Mensaje de error -->
                            </div>
                            <div class="col-6 col-sm-6">
                                <label>Telefono +56 </label>
                                <input class="form-control" id="telefono" name="pro_telefono" type="text" />
                                <span id="telefonoError" class="text-danger"></span> <!-- Mensaje de error -->
                            </div>
                            <div class="col-6 col-sm-6">
                                <label>Email</label>
                                <input class="form-control" id="email" name="pro_email" type="text" />
                                <span id="correoError" class="text-danger"></span> <!-- Mensaje de error -->
                            </div>
                            <div class="col-6 col-sm-6">
                                <label>Giro</label>
                                <input class="form-control" id="giro" name="pro_giro" type="text" />
                                <span id="giroError" class="text-danger"></span> <!-- Mensaje de error -->
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-6 col-sm-6">
                                        <label for="CIUDAD_id_ciudad" style="line-height: 2;">Ciudad:</label>
                                        <div class="input-group">
                                            <select class="form-control" name="CIUDAD_id_ciudad" id="CIUDAD_id_ciudad">
                                                <option value="">Seleccione una ciudad</option>
                                                <?php foreach ($ciudad as $ciudad): ?>
                                                    <option value="<?= $ciudad['id_ciudad'] ?>"><?= $ciudad['ciu_nombre'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-arrow-down"></i>
                                            </span>
                                        </div>
                                        <span id="ciudadError" class="text-danger"></span> <!-- Mensaje de error -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br />
                    <a href="<?php echo base_url();?>/modificarproveedor" class="btn btn-primary">Regresar</a>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </form>
            </div>
        </main>

        <script>

let isRutValid = true;  // Variable global para almacenar el estado de validación del RUT
let isRutChecking = false; // Variable para verificar si la consulta del RUT está en progreso

document.getElementById('rut').addEventListener('blur', function() {
    let rut = this.value;
    let isRutValid = true;  // Variable para almacenar si el RUT es válido
    let isRutChecking = false;  // Variable para verificar si se está realizando la comprobación del RUT

    if (rut.trim() === '') {
        isRutValid = false;
        document.getElementById('rutError').textContent = 'Ingrese un rut.';
        document.getElementById('rutError').style.display = 'block';
        document.getElementById('rut').classList.add('is-invalid');
    } else if (rut.length !== 10) {
        isRutValid = false;
        document.getElementById('rutError').textContent = 'El rut debe tener 10 dígitos, incluyendo el dígito verificador.';
        document.getElementById('rutError').style.display = 'block';
        document.getElementById('rut').classList.add('is-invalid');
    } else {
        const rutSinGuion = rut.replace('-', '').replace(/\./g, ''); 
        const rutNumerico = rutSinGuion.slice(0, -1);
        const rutDigitoVerificador = rutSinGuion.slice(-1);

        const esRUTValido = !(/(\d)\1{7}/.test(rutNumerico)); // Validación de números repetidos

        // Validación de RUT '00000000'
        if (rutNumerico === '00000000') {
            isRutValid = false;
            document.getElementById('rutError').textContent = 'El RUT 00000000-0 no es válido.';
            document.getElementById('rutError').style.display = 'block';
            document.getElementById('rut').classList.add('is-invalid');
        }
        // Validación de números repetidos
        else if (!esRUTValido) {
            isRutValid = false;
            document.getElementById('rutError').textContent = 'El RUT no puede tener números repetidos.';
            document.getElementById('rutError').style.display = 'block';
            document.getElementById('rut').classList.add('is-invalid');
        }
        // Validación de secuencias numéricas consecutivas (ascendente o descendente)
        else if (/(\d)(?=\d\1)(?=\d{2,})/.test(rutNumerico)) {
            isRutValid = false;
            document.getElementById('rutError').textContent = 'El RUT no puede contener secuencias numéricas consecutivas.';
            document.getElementById('rutError').style.display = 'block';
            document.getElementById('rut').classList.add('is-invalid');
        } else {
            // Realizar la consulta AJAX para verificar si el RUT ya existe
            if (!isRutChecking) {
                isRutChecking = true; // Marcar que se está verificando el RUT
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
        }
    }

    // Puedes usar `isRutValid` para decidir si se debe enviar el formulario o no
});

document.getElementById('form-agregar-proveedor').addEventListener('submit', function(event) {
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

    // Validar Nombre
    const nombre = document.getElementById('nombre').value;
    if (nombre.trim() === '') {
        valid = false;
        document.getElementById('nombreError').textContent = 'Ingrese un nombre.';
    }

    // Validar Apellido
    const apellido = document.getElementById('apellido').value;
    if (apellido.trim() === '') {
        valid = false;
        document.getElementById('apellidoError').textContent = 'Ingrese un apellido.';
    }

    // Validar Rut
    const rut = document.getElementById('rut').value;
    if (rut.trim() === '') {
        valid = false;
        document.getElementById('rutError').textContent = 'Ingrese un rut.';
    } else if (rut.length !== 10) {
        valid = false;
        document.getElementById('rutError').textContent = 'El rut debe tener 10 dígitos, incluyendo el dígito verificador.';
    } else {
        // Validar que el RUT no sea `00000000-0` o cualquier RUT con números repetidos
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

    // Validar Dirección
    const direccion = document.getElementById('direccion').value;
    if (direccion.trim() === '') {
        valid = false;
        document.getElementById('direccionError').textContent = 'Ingrese una dirección.';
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
    const correo = document.getElementById('email').value;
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
        document.getElementById('giroError').textContent = 'Ingrese un giro.';
    }

    // Validar Ciudad
    const ciudad = document.getElementById('CIUDAD_id_ciudad').value;
    if (ciudad === '') {
        valid = false;
        document.getElementById('ciudadError').textContent = 'Seleccione una ciudad.';
    }

    // Si hay algún error o si el RUT es inválido, no enviar el formulario
    if (!valid || !isRutValid) {
        event.preventDefault();
    }
});
</script>
