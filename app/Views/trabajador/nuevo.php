<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Agregar trabajador</h1>
            <form id="form-agregar-trabajador" method="POST" action="<?php echo base_url();?>/trabajador/insertar" autocomplete="off">

                <div class="form-group">
                    <div class="row">
                        <div class="card-body">

                            <!-- Nombre -->
                            <div class="col-6 col-sm-6">
                                <label>Nombre</label>
                                <input class="form-control" id="nombre" name="tra_nombre" type="text" />
                                <small class="text-danger" id="nombreError"></small>
                            </div>

                            <!-- Apellido -->
                            <div class="col-6 col-sm-6">
                                <label>Apellido</label>
                                <input class="form-control" id="apellido" name="tra_apellido" type="text" />
                                <small class="text-danger" id="apellidoError"></small>
                            </div>

                            <!-- Rut -->
                            <div class="col-6 col-sm-6">
                                <label>Rut</label>
                                <input class="form-control" id="rut" name="tra_rut" type="text" />
                                <small class="text-danger" id="rutError"></small>
                            </div>

                            <!-- Dirección -->
                            <div class="col-6 col-sm-6">
                                <label>Dirección</label>
                                <input class="form-control" id="direccion" name="tra_direccion" type="text" />
                                <small class="text-danger" id="direccionError"></small>
                            </div>

                            <!-- Teléfono -->
                            <div class="col-6 col-sm-6">
                                <label>Teléfono +56</label>
                                <input class="form-control" id="telefono" name="tra_telefono" type="text" />
                                <small class="text-danger" id="telefonoError"></small>
                            </div>

                            <!-- Fecha de nacimiento -->
                            <div class="col-sm-6 form-date">
                                <label>Fecha de nacimiento</label>
                                <input class="form-control" id="fechanacimiento" name="tra_fecha_nacimiento" type="date" />
                                <small class="text-danger" id="fechaError"></small>
                            </div>

                            <!-- Correo -->
                            <div class="col-6 col-sm-6">
                                <label>Correo</label>
                                <input class="form-control" id="correo" name="tra_correo" type="text" />
                                <small class="text-danger" id="correoError"></small>
                            </div>

                            <!-- Cargo -->
                            <div class="col-6 col-sm-6">
                                <label for="cargo" class="form-label">Cargo</label>
                                <div class="input-group">
                                    <div class="d-inline me-3">
                                        <label for="cargo">
                                            <input type="radio" name="tra_cargo" value="1" id="cargo1">
                                            Administrador
                                        </label>
                                    </div>
                                    <div class="d-inline">
                                        <label for="cargo">
                                            <input type="radio" name="tra_cargo" value="2" id="cargo2">
                                            Vendedor
                                        </label>
                                    </div>
                                    <div class="d-inline">
                                        <label for="cargo">
                                            <input type="radio" name="tra_cargo" value="3" id="cargo3">
                                            Reponedor
                                        </label>
                                    </div>
                                    <small class="text-danger" id="cargoError"></small>
                                </div>
                            </div>

                            <!-- Ciudad -->
                            <div class="col-6 col-sm-6">
                                <label for="CIUDAD_id_ciudad" style="line-height: 2;">Ciudad</label>
                                <div class="input-group">
                                <select class="form-control" name="CIUDAD_id_ciudad" id="CIUDAD_id_ciudad">
                                <option value="">Seleccione una ciudad</option>
                                <?php foreach ($ciudades as $ciudad): ?>
                                    <option value="<?= $ciudad['id_ciudad'] ?>"><?= $ciudad['ciu_nombre'] ?></option>
                                <?php endforeach; ?>
                            </select>

                                    <span class="input-group-text">
                                        <i class="fa-solid fa-arrow-down"></i>
                                    </span>
                                </div>
                                <small class="text-danger" id="ciudadError"></small>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Botones de acción -->
                <br>
                <a href="<?php echo base_url();?>/modificartrabajador" class="btn btn-primary">Regresar</a>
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
        fetch('<?php echo base_url('trabajador/verificarRut'); ?>?rut=' + rut)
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
    }
});

document.querySelector('#form-agregar-trabajador').addEventListener('submit', function(event) {
    let valid = true;

    // Limpiar errores previos
    document.querySelectorAll('.text-danger').forEach(function(error) {
        error.style.display = 'none'; // Ocultar todos los errores
        error.textContent = ''; // Limpiar texto de errores
    });

    // Validar Nombre
    const nombre = document.getElementById('nombre').value;
    if (nombre.trim() === '') {
        valid = false;
        document.getElementById('nombreError').textContent = 'Ingrese un nombre.';
        document.getElementById('nombreError').style.display = 'block';
        document.getElementById('nombre').classList.add('is-invalid');
    }

    // Validar Apellido
    const apellido = document.getElementById('apellido').value;
    if (apellido.trim() === '') {
        valid = false;
        document.getElementById('apellidoError').textContent = 'Ingrese un apellido.';
        document.getElementById('apellidoError').style.display = 'block';
        document.getElementById('apellido').classList.add('is-invalid');
    }

    // Validar Rut
    const rut = document.getElementById('rut').value;
    if (rut.trim() === '') {
        valid = false;
        document.getElementById('rutError').textContent = 'Ingrese un rut.';
        document.getElementById('rutError').style.display = 'block';
        document.getElementById('rut').classList.add('is-invalid');
    } else if (rut.length !== 10) {
        valid = false;
        document.getElementById('rutError').textContent = 'El rut debe tener 10 dígitos, incluyendo el dígito verificador.';
        document.getElementById('rutError').style.display = 'block';
        document.getElementById('rut').classList.add('is-invalid');
    } else {
        const rutSinGuion = rut.replace('-', '').replace(/\./g, ''); 
        const rutNumerico = rutSinGuion.slice(0, -1);
        const rutDigitoVerificador = rutSinGuion.slice(-1);

        const esRUTValido = !(/(\d)\1{7}/.test(rutNumerico));

        if (rutNumerico === '00000000') {
            valid = false;
            document.getElementById('rutError').textContent = 'El RUT 00000000-0 no es válido.';
            document.getElementById('rutError').style.display = 'block';
            document.getElementById('rut').classList.add('is-invalid');
        } else if (!esRUTValido) {
            valid = false;
            document.getElementById('rutError').textContent = 'El RUT no puede tener números repetidos.';
            document.getElementById('rutError').style.display = 'block';
            document.getElementById('rut').classList.add('is-invalid');
        }
        else if (/(\d)(?=\d\1)(?=\d{2,})/.test(rutNumerico)) {
        valid = false;
        document.getElementById('rutError').textContent = 'El RUT no puede contener secuencias numéricas consecutivas.';
        document.getElementById('rutError').style.display = 'block';
        document.getElementById('rut').classList.add('is-invalid');
    }

    }


    // Validar Dirección
    const direccion = document.getElementById('direccion').value;
    if (direccion.trim() === '') {
        valid = false;
        document.getElementById('direccionError').textContent = 'Ingrese una dirección.';
        document.getElementById('direccionError').style.display = 'block';
        document.getElementById('direccion').classList.add('is-invalid');
    }

    // Validar Teléfono
    const telefono = document.getElementById('telefono').value;
    if (telefono.trim() === '') {
        valid = false;
        document.getElementById('telefonoError').textContent = 'Ingrese un teléfono.';
        document.getElementById('telefonoError').style.display = 'block';
        document.getElementById('telefono').classList.add('is-invalid');
    } else if (telefono.length !== 9) {
        valid = false;
        document.getElementById('telefonoError').textContent = 'El teléfono debe tener 9 dígitos.';
        document.getElementById('telefonoError').style.display = 'block';
        document.getElementById('telefono').classList.add('is-invalid');
    }

    // Validar Correo
    const correo = document.getElementById('correo').value;
    const correoRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    if (correo.trim() === '') {
        valid = false;
        document.getElementById('correoError').textContent = 'Ingrese un correo.';
        document.getElementById('correoError').style.display = 'block';
        document.getElementById('correo').classList.add('is-invalid');
    } else if (!correoRegex.test(correo)) {
        valid = false;
        document.getElementById('correoError').textContent = 'El correo no tiene un formato válido.';
        document.getElementById('correoError').style.display = 'block';
        document.getElementById('correo').classList.add('is-invalid');
    }

    // Validar Fecha de Nacimiento (Mayor de 18 años)
    const fechaNacimiento = document.getElementById('fechanacimiento').value;
    const fecha = new Date(fechaNacimiento);
    const hoy = new Date();
    const edad = hoy.getFullYear() - fecha.getFullYear();
    if (hoy.getMonth() < fecha.getMonth() || (hoy.getMonth() === fecha.getMonth() && hoy.getDate() < fecha.getDate())) {
        edad--;
    }

    if (edad < 18) {
        document.getElementById('fechaError').textContent = 'El trabajador debe tener al menos 18 años.';
        document.getElementById('fechaError').style.display = 'block';
    } else if (edad > 60) {
        document.getElementById('fechaError').textContent = 'El trabajador no puede tener más de 60 años.';
        document.getElementById('fechaError').style.display = 'block';
    } else {
        document.getElementById('fechaError').textContent = '';
        document.getElementById('fechaError').style.display = 'none';
    }

    // Validar Ciudad
    const ciudad = document.getElementById('CIUDAD_id_ciudad').value;
    if (ciudad === '') {
        valid = false;
        document.getElementById('ciudadError').textContent = 'Seleccione una ciudad.';
        document.getElementById('ciudadError').style.display = 'block';
        document.getElementById('CIUDAD_id_ciudad').classList.add('is-invalid');
    }

    // Validar Cargo
    const cargo = document.querySelector('input[name="tra_cargo"]:checked');
    if (!cargo) {
        valid = false;
        document.getElementById('cargoError').textContent = 'Seleccione un cargo.';
        document.getElementById('cargoError').style.display = 'block';
    }

    // Si hay algún error, no enviar el formulario
    if (!valid || !isRutValid) {
        event.preventDefault();
    }
});

</script>
