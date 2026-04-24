<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        .bg-custom {
            background-color: #f8f9fa;
            height: 100vh;
            color: #333;
        }

        .card {
            border-radius: 10px;
        }

        .form-group label {
            font-weight: 600;
        }
    </style>
</head>

<body class="bg-custom">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-5">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">Iniciar sesión</h3>
                                </div>
                                <div class="card-body">
                                    <!-- Mostrar mensaje de error si las credenciales son incorrectas -->
                                    <?php if (session()->getFlashdata('error')): ?>
                                    <div class="alert alert-danger">
                                        <?= session()->getFlashdata('error') ?>
                                    </div>
                                    <?php endif; ?>

                                    <form method="POST" action="<?= base_url('login/validar'); ?>">
                                        <!-- CSRF Token para seguridad -->
                                        <?= csrf_field(); ?>

                                        <div class="form-group">
                                            <label for="usuario" class="small mb-1">Usuario</label>
                                            <input class="form-control py-4" id="usuario" name='usu_nombre' type="text" placeholder="Ingrese usuario" />
                                        </div>
                                        <div class="form-group">
                                            <label for="password" class="small mb-1">Contraseña</label>
                                            <input class="form-control py-4" id="password" name='usu_password' type="password" placeholder="Ingrese contraseña" />
                                        </div>
                                        <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                                            <button class="btn btn-primary" type="submit">Ingresar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>


