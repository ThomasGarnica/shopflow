<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4" style="margin-top: 10px;">Agregar cliente</h1>
        <form method="POST" action="<?php echo base_url();?>/cliente/insertar" autocomplete="off" id="clientForm">

            <div class="form-group">
                <div class="row">
                    <div class="card-body">
                        <div class="col-6 col-sm-6">
                            <label>Rut</label>
                            <input class="form-control" id="rut" name="cli_rut" type="text"/>
                            <div id="rutError" class="text-danger" style="display:none;"></div> <!-- Error de Rut -->
                        </div>
                        <div class="col-6 col-sm-6">
                            <label>Nombre</label>
                            <input class="form-control" id="nombre" name="cli_nombre" type="text"/>
                            <div id="nombreError" class="text-danger" style="display:none;"></div> <!-- Error de Nombre -->
                        </div>
                        <div class="col-6 col-sm-6">
                            <label>Apellido</label>
                            <input class="form-control" id="apellido" name="cli_apellido" type="text"/>
                            <div id="apellidoError" class="text-danger" style="display:none;"></div> <!-- Error de Apellido -->
                        </div>
                        <div class="col-6 col-sm-6">
                            <label>Dirección</label>
                            <input class="form-control" id="dirección" name="cli_direccion" type="text"/>
                            <div id="direccionError" class="text-danger" style="display:none;"></div> <!-- Error de Dirección -->
                        </div>
                        <div class="col-6 col-sm-6">
                            <label>Telefono +56</label>
                            <input class="form-control" id="telefono" name="cli_telefono" type="text"/>
                            <div class="mb-6 row">
    <label for="estado" class="col-sm-1 form-label d-flex align-items-center" style="line-height: 3;">Estado</label>
    <div class="col-sm-6 d-flex align-items-center">
        <div class="form-check me-3">
            <input type="radio" name="cli_estado" value="1" id="activo" class="form-check-input">
            <label for="activo" class="form-check-label">Activo</label>
        </div>
        <div class="form-check">
            <input type="radio" name="cli_estado" value="2" id="inactivo" class="form-check-input">
            <label for="inactivo" class="form-check-label">Inactivo</label>
        </div>
    </div>
    <div id="estadoError" class="text-danger mt-2" style="display: none;">
    </div>
</div>
                            <div id="estadoError" class="text-danger" style="display:none;"></div> <!-- Error de Estado -->
                        </div>
                        <div class="col-6 col-sm-6">
                            <label>Número</label>
                            <input class="form-control" id="numero" name="cli_numero" type="text"/>
                            <div id="numeroError" class="text-danger" style="display:none;"></div> <!-- Error de Número -->
                        </div>
                        <div class="col-6 col-sm-6">
                            <label for="CIUDAD_id_ciudad" style="line-height: 1;">Ciudad:</label>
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
                            <div id="ciudadError" class="text-danger" style="display:none;"></div> <!-- Error de Ciudad -->
                        </div>
                    </div>
                </div>
                <br>
                <a href="<?php echo base_url();?>/modificarcliente" class="btn btn-primary">Regresar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </div>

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

document.querySelector('#clientForm').addEventListener('submit', function(event) {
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

    // Validación de números repetidos
    const esRUTValido = !(/(\d)\1{7}/.test(rutNumerico));  // Detecta números repetidos

    if (!esRUTValido) {
        valid = false;
        document.getElementById('rutError').textContent = 'El RUT no puede tener números repetidos.';
        document.getElementById('rutError').style.display = 'block';
        document.getElementById('rut').classList.add('is-invalid');
    }
    // Validación de secuencias numéricas consecutivas (ascendente o descendente)
    else if (/(\d)(?=\d\1)(?=\d{2,})/.test(rutNumerico)) {
        valid = false;
        document.getElementById('rutError').textContent = 'El RUT no puede contener secuencias numéricas consecutivas.';
        document.getElementById('rutError').style.display = 'block';
        document.getElementById('rut').classList.add('is-invalid');
    }
}

    // Validar Dirección
    const direccion = document.getElementById('dirección').value;
    if (direccion.trim() === '') {
        valid = false;
        document.getElementById('direccionError').textContent = 'Ingrese una dirección.';
        document.getElementById('direccionError').style.display = 'block';
        document.getElementById('dirección').classList.add('is-invalid');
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

    // Validar Número
    const numero = document.getElementById('numero').value;
    if (numero.trim() === '') {
        valid = false;
        document.getElementById('numeroError').textContent = 'Ingrese un número de cliente.';
        document.getElementById('numeroError').style.display = 'block';
        document.getElementById('numero').classList.add('is-invalid');
    }

    // Validar Estado (Activo/Inactivo)
    const estadoActivo = document.getElementById('activo').checked;
    const estadoInactivo = document.getElementById('inactivo').checked;
    if (!estadoActivo && !estadoInactivo) {
        valid = false;
        document.getElementById('estadoError').textContent = 'Seleccione el estado del cliente.';
        document.getElementById('estadoError').style.display = 'block';
        document.getElementById('estado').classList.add('is-invalid');
    }

    // Validar Ciudad
    const ciudad = document.getElementById('CIUDAD_id_ciudad').value;
    if (ciudad === '') {
        valid = false;
        document.getElementById('ciudadError').textContent = 'Seleccione una ciudad.';
        document.getElementById('ciudadError').style.display = 'block';
        document.getElementById('CIUDAD_id_ciudad').classList.add('is-invalid');
    }

    // Si hay algún error, no enviar el formulario
    if (!valid || !isRutValid) {
        event.preventDefault();
    }
});


</script>