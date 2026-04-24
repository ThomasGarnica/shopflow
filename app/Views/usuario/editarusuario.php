<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Actualizar usuario</h1>
            <form method="POST" action="<?php echo base_url(); ?>/usuario/actualizar" id="form-editar-usuario" autocomplete="off">
                <input type="hidden" name="id_usuario" value="<?php echo isset($datos['id_usuario']) ? $datos['id_usuario'] : ''; ?>" />
                
                <div class="form-group">
                    <div class="row">
                        <div class="card-body">
                            <div class="col-6 col-sm-6">
                                <label for="usuario">Usuario</label>
                                <input class="form-control" id="usuario" name="usu_nombre" type="text" value="<?php echo isset($datos['usu_nombre']) ? $datos['usu_nombre'] : ''; ?>" required readonly style="background-color: #e9ecef; color: #6c757d;" />
                            </div>
                            <div class="col-6 col-sm-6">
                                <label for="password">Password</label>
                                <input class="form-control" id="password" name="usu_password" type="password" value="" placeholder="**********" />
                                <div id="passwordError" class="text-danger"></div> 
                            </div>
                            <div class="col-6 col-sm-6">
                                <label for="repassword">Repite password</label>
                                <input class="form-control" id="repassword" name="repite_password" type="password" value="" placeholder="**********" />
                                <div id="repasswordError" class="text-danger"></div> 
                            </div>
                        </div>
                    </div>
                </div>

                <a href="<?php echo base_url();?>/usuario/modificarusuario" class="btn btn-primary">Regresar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </main>
</div>

<script>
document.getElementById('form-editar-usuario').addEventListener('submit', function(event) {
    let valid = true;

    // Limpiar errores previos
    document.querySelectorAll('.text-danger').forEach(function(error) {
        error.textContent = '';
    });

    // Obtener los valores de las contraseñas
    const password = document.getElementById('password').value;
    const repassword = document.getElementById('repassword').value;

    // Expresión regular para validar la contraseña (mínimo una letra, un número y un símbolo)
    const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).+$/;

    // Validar que las contraseñas no estén vacías
    if (password.trim() === '' && repassword.trim() !== '') {
        valid = false;
        document.getElementById('passwordError').textContent = 'La contraseña no puede estar vacía.';
    } else if (repassword.trim() === '' && password.trim() !== '') {
        valid = false;
        document.getElementById('repasswordError').textContent = 'La repetición de la contraseña no puede estar vacía.';
    }

    // Si las contraseñas no están vacías, validarlas
    if (password.trim() !== '' || repassword.trim() !== '') {
        // Validar que las contraseñas coincidan
        if (password !== repassword) {
            valid = false;
            document.getElementById('repasswordError').textContent = 'Las contraseñas no coinciden.';
        }
        // Validar la contraseña con la expresión regular
        else if (!passwordRegex.test(password)) {
            valid = false;
            document.getElementById('passwordError').textContent = 'La contraseña debe contener al menos una letra, un número y un símbolo.';
        }
    }

    // Si hay algún error, no enviar el formulario
    if (!valid) {
        event.preventDefault();
    }
});
</script>


