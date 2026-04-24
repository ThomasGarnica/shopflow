<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Editar trabajador</h1>
            <form method="POST" action="<?php echo base_url();?>/trabajador/actualizar" autocomplete="off" id="form-editar-trabajador">
                <input type="hidden" value="<?php echo $trabajadoreditar['id_trabajador'] ?>" name="id_trabajador" />

                <div class="form-group">
                    <div class="row">
                        <div class="card-body">

                            <!-- Rut -->
                            <div class="col-6 col-sm-6">
                                <label>Rut</label>
                                <input class="form-control" id="rut" name="tra_rut" type="text" value="<?php echo $trabajadoreditar['tra_rut'] ?>" />
                                <small class="text-danger" id="rutError"></small>
                            </div>

                            <!-- Nombre -->
                            <div class="col-6 col-sm-6">
                                <label>Nombre</label>
                                <input class="form-control" id="nombre" name="tra_nombre" type="text" value="<?php echo $trabajadoreditar['tra_nombre'] ?>" />
                                <small class="text-danger" id="nombreError"></small>
                            </div>

                            <!-- Apellido -->
                            <div class="col-6 col-sm-6">
                                <label>Apellido</label>
                                <input class="form-control" id="apellido" name="tra_apellido" type="text" value="<?php echo $trabajadoreditar['tra_apellido'] ?>" />
                                <small class="text-danger" id="apellidoError"></small>
                            </div>

                            <!-- Dirección -->
                            <div class="col-6 col-sm-6">
                                <label>Dirección</label>
                                <input class="form-control" id="direccion" name="tra_direccion" type="text" value="<?php echo $trabajadoreditar['tra_direccion'] ?>" />
                                <small class="text-danger" id="direccionError"></small>
                            </div>

                            <!-- Teléfono -->
                            <div class="col-6 col-sm-6">
                                <label>Teléfono +56</label>
                                <input class="form-control" id="telefono" name="tra_telefono" type="text" value="<?php echo $trabajadoreditar['tra_telefono'] ?>" />
                                <small class="text-danger" id="telefonoError"></small>
                            </div>

                            <!-- Fecha de Nacimiento -->
                            <div class="col-sm-6 form-date">
                                <label for="fechanacimiento">Fecha de nacimiento</label>
                                <input class="form-control" id="fechanacimiento" type="date" value="<?php echo $trabajadoreditar['tra_fecha_nacimiento'] ?>" />
                                <input type="hidden" name="tra_fecha_nacimiento" value="<?php echo $trabajadoreditar['tra_fecha_nacimiento'] ?>" />
                            </div>

                            <!-- Correo -->
                            <div class="col-6 col-sm-6">
                                <label>Correo</label>
                                <input class="form-control" id="correo" type="text" value="<?php echo $trabajadoreditar['tra_correo']; ?>" />
                                <small class="text-danger" id="correoError"></small>
                            </div>
                            

                            <!-- Cargo -->
                            <div class="col-6 col-sm-6">
                                <label for="cargo" style="line-height: 1;">Cargo</label>
                                <div class="input-group">
                                    <select class="form-control" name="tra_cargo" id="tra_cargo" >
                                        <option value="">Seleccione un cargo</option>
                                        <option value="1" <?= ($trabajadoreditar['tra_cargo'] == 1) ? 'selected' : ''; ?>>Administrador</option>
                                        <option value="2" <?= ($trabajadoreditar['tra_cargo'] == 2) ? 'selected' : ''; ?>>Vendedor</option>
                                        <option value="3" <?= ($trabajadoreditar['tra_cargo'] == 3) ? 'selected' : ''; ?>>Reponedor</option>
                                    </select>
                                    <span class="input-group-text">
                                        <i class="fa-solid fa-arrow-down"></i>
                                    </span>
                                </div>
                                <small class="text-danger" id="cargoError"></small>
                            </div>

                            <!-- Ciudad -->
                            <div class="col-6 col-sm-6">
                                <label for="ciudad" style="line-height: 1;">Ciudad</label>
                                <div class="input-group">
                                    <select class="form-control" name="CIUDAD_id_ciudad" id="CIUDAD_id_ciudad" >
                                        <option value="">Seleccione una ciudad</option>
                                        <?php foreach ($ciudades as $ciudad_item): ?>
                                            <option value="<?= $ciudad_item['id_ciudad']; ?>" <?= ($ciudad_item['id_ciudad'] == $trabajadoreditar['CIUDAD_id_ciudad']) ? 'selected' : ''; ?>>
                                                <?= $ciudad_item['ciu_nombre']; ?>
                                            </option>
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
                <br></br>

                <!-- Botones -->
                <div class="form-group">
                    <a href="<?php echo base_url();?>/modificartrabajador" class="btn btn-primary">Regresar</a>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </form>
        </div>
    </main>
</div>

<script>

// Declarar una variable global para controlar el estado de validación del RUT
let isRutValid = true;

document.getElementById('rut').addEventListener('blur', function() {
    let rut = this.value;

    if (rut) {
        isRutValid = true; // Marcar que se está verificando el RUT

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
            })
    }
});

document.getElementById('form-editar-trabajador').addEventListener('submit', function(event) {
    let valid = true;

    // Limpiar errores previos
    document.querySelectorAll('.text-danger').forEach(function(error) {
        error.textContent = '';
    });

    // Validar Rut
    const rut = document.getElementById('rut').value;
    if (rut.trim() === '') {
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

    // Validar Nombre
    const nombre = document.getElementById('nombre').value;
    if (nombre.trim() === '') {
        valid = false;
        document.getElementById('nombreError').textContent = 'Ingrese el nombre del trabajador';
    }

    // Validar Apellido
    const apellido = document.getElementById('apellido').value;
    if (apellido.trim() === '') {
        valid = false;
        document.getElementById('apellidoError').textContent = 'Ingrese el apellido del trabajador';
    }

    // Validar Dirección
    const direccion = document.getElementById('direccion').value;
    if (direccion.trim() === '') {
        valid = false;
        document.getElementById('direccionError').textContent = 'Ingrese la dirección del trabajador';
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

    // Validar Fecha de Nacimiento
    const fechaNacimiento = document.getElementById('fechanacimiento').value;
    if (fechaNacimiento) {
        const fecha = new Date(fechaNacimiento);
        const hoy = new Date();
        const edad = hoy.getFullYear() - fecha.getFullYear();
        if (hoy.getMonth() < fecha.getMonth() || (hoy.getMonth() === fecha.getMonth() && hoy.getDate() < fecha.getDate())) {
            edad--;
        }
        if (edad < 18) {
            valid = false;
            document.getElementById('fechaError').textContent = 'El trabajador debe tener al menos 18 años.';
        }
    }

    // Validar Cargo
    const cargo = document.getElementById('tra_cargo').value;
    if (cargo === '') {
        valid = false;
        document.getElementById('cargoError').textContent = 'Seleccione el cargo del trabajador';
    }

    // Validar Ciudad
    const ciudad = document.getElementById('CIUDAD_id_ciudad').value;
    if (ciudad === '') {
        valid = false;
        document.getElementById('ciudadError').textContent = 'Seleccione una ciudad';
    }

    // Si hay algún error o el RUT no es válido, no enviar el formulario
    if (!valid || !isRutValid) {
        event.preventDefault();
    }
});
</script>