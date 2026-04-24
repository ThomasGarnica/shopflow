<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Agregar usuario</h1>
            <form id="form-agregar-usuario" method="POST" action="<?php echo base_url(); ?>/usuario/insertar" autocomplete="off">
                <div class="form-group">
                    <div class="row">
                        <div class="card-body">
                            <div class="col-6 col-sm-6">
                                <label for="trabajador">Trabajador</label>
                                <div class="input-group">
                                    <select class="form-control" id="trabajador" name="TRABAJADOR_id_trabajador" required>
                                        <option value="">Seleccione un trabajador</option>
                                        <?php foreach ($trabajadores as $trabajador): ?>
                                            <option value="<?= $trabajador['id_trabajador']; ?>">
                                                <?= $trabajador['tra_nombre'] . ' ' . $trabajador['tra_apellido']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="input-group-text">
                                        <i class="fa-solid fa-arrow-down"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6">
                                <label>Usuario</label>
                                <input class="form-control" id="usuario" name="usu_nombre" type="text"  />
                                <small class="text-danger" id="usuarioError"></small>
                            </div>

                            <div class="col-6 col-sm-6">
                                <label>Password</label>
                                <input class="form-control" id="password" name="usu_password" type="password"  />
                                <small class="text-danger" id="passwordError"></small>
                            </div>

                            <div class="col-6 col-sm-6">
                                <label>Repite password</label>
                                <input class="form-control" id="repassword" name="repite_password" type="password"  />
                                <small class="text-danger" id="repasswordError"></small>
                            </div>
                        </div>
                    </div>
                </div>

                <br>
                <a href="<?php echo base_url(); ?>/modificarusuario" class="btn btn-primary">Regresar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </main>

    <!-- Script de validación -->
    <script>
        document.getElementById('form-agregar-usuario').addEventListener('submit', function(event) {
            let valid = true;

            // Limpiar errores previos
            document.querySelectorAll('.text-danger').forEach(function(error) {
                error.textContent = '';
            });

            // Validar Usuario
            const usuario = document.getElementById('usuario').value;
            if (usuario.trim() === '') {
                valid = false;
                document.getElementById('usuarioError').textContent = 'Ingrese un nombre de usuario.';
            } else {
                fetch(`<?php echo base_url(); ?>/usuario/verificar_usuario?usuario=${usuario}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.existe) {
                            valid = false;
                            document.getElementById('usuarioError').textContent = 'El nombre de usuario ya está en uso.';
                        }
                    });
            }

            // Validar Contraseñas
            const password = document.getElementById('password').value;
            const repassword = document.getElementById('repassword').value;

            // Expresión regular para validar la contraseña (mínimo una letra, un número y un símbolo)
            const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).+$/;

            if (password.trim() === '' || repassword.trim() === '') {
                valid = false;
                document.getElementById('passwordError').textContent = 'Las contraseñas no pueden estar vacías.';
            } else if (password !== repassword) {
                valid = false;
                document.getElementById('passwordError').textContent = 'Las contraseñas no coinciden.';
            } else if (!passwordRegex.test(password)) {
                valid = false;
                document.getElementById('passwordError').textContent = 'La contraseña debe contener al menos una letra, un número y un símbolo.';
            }

            // Si hay algún error, no enviar el formulario
            if (!valid) {
                event.preventDefault();
            }
        });
    </script>
</div>




