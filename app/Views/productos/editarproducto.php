<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Editar Producto</h1>

            <form id="form-editar-producto" method="POST" action="<?php echo base_url();?>/producto/actualizar" autocomplete="off">
                <input type="hidden" value="<?php echo $productoeditar['id_producto'] ?>" name="id_producto" />

                <div class="form-group">
                    <div class="row">
                        <div class="card-body">
                            <!-- Nombre -->
                            <div class="col-12 col-sm-6">
                                <label for="nombre">Nombre</label>
                                <input class="form-control" id="nombre" name="pro_nombre" type="text" value="<?php echo $productoeditar['pro_nombre']; ?>" />
                                <small class="text-danger" id="nombreError"></small>
                            </div>

                            <!-- Precio -->
                            <div class="col-12 col-sm-6">
                                <label for="precio">Precio</label>
                                <input class="form-control" id="precio" name="pro_precio" type="text" value="<?php echo $productoeditar['pro_precio']; ?>" />
                                <small class="text-danger" id="precioError"></small>
                            </div>

                            <!-- Cantidad -->
                            <div class="col-12 col-sm-6">
                                <label for="cantidad">Cantidad</label>
                                <input class="form-control" id="cantidad" name="pro_cantidad" type="text" value="<?php echo $productoeditar['pro_cantidad']; ?>" />
                                <small class="text-danger" id="cantidadError"></small>
                            </div>

                            <!-- Stock (readonly) -->
                            <div class="col-12 col-sm-6">
                                <label for="stock">Stock</label>
                                <input class="form-control" id="stock" name="pro_stock" type="text" value="<?php echo $productoeditar['pro_stock']; ?>" readonly style="background-color: #e9ecef; color: #6c757d;" />
                            </div>

                            <!-- Descripción -->
                            <div class="col-12 col-sm-6">
                                <label for="descripcion">Descripción</label>
                                <input class="form-control" id="descripcion" name="pro_descripcion" type="text" value="<?php echo $productoeditar['pro_descripcion']; ?>" />
                                <small class="text-danger" id="descripcionError"></small>
                            </div>

                            <!-- Categoría -->
                            <div class="col-12 col-sm-6">
                                <label for="TIPO_PRODUCTO_id_tipo_producto">Categoría</label>
                                <div class="input-group">
                                    <select class="form-control" name="TIPO_PRODUCTO_id_tipo_producto" id="TIPO_PRODUCTO_id_tipo_producto">
                                        <option value="">Seleccione una categoría</option>
                                        <?php foreach ($tiposProducto as $productos): ?>
                                            <option value="<?= $productos['id_tipo_producto'] ?>" <?= ($productos['id_tipo_producto'] == $productoeditar['TIPO_PRODUCTO_id_tipo_producto']) ? 'selected' : ''; ?>>
                                                <?= $productos['tip_nombre'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="text-danger" id="categoriaError"></small>
                                </div>
                            </div>

                            <!-- Bodega -->
                            <div class="col-12 col-sm-6">
                                <label for="BODEGA_id_bodega">Bodega</label>
                                <div class="input-group">
                                    <select class="form-control" name="BODEGA_id_bodega" id="BODEGA_id_bodega">
                                        <option value="">Seleccione una bodega</option>
                                        <?php foreach ($bodega as $bodega_item): ?>
                                            <option value="<?= $bodega_item['id_bodega']; ?>" <?= ($bodega_item['id_bodega'] == $productoeditar['BODEGA_id_bodega']) ? 'selected' : ''; ?>>
                                                <?= $bodega_item['bod_nombre']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="text-danger" id="bodegaError"></small>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Botones de acción -->
                <div class="form-group">
                    <a href="<?php echo base_url('producto'); ?>" class="btn btn-primary">Regresar</a>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </form>
        </div>
    </main>

<!-- Script de validación -->
<script>
    document.getElementById('form-editar-producto').addEventListener('submit', function(event) {
        let valid = true;

        // Limpiar errores previos
        document.querySelectorAll('.text-danger').forEach(function(error) {
            error.textContent = '';
        });

        // Validar Nombre
        const nombre = document.getElementById('nombre').value;
        if (nombre.trim() === '') {
            valid = false;
            document.getElementById('nombreError').textContent = 'Ingrese un nombre';
        }

        // Validar Precio
        const precio = document.getElementById('precio').value;
        if (precio.trim() === '' || isNaN(precio) || parseFloat(precio) <= 0) {
            valid = false;
            document.getElementById('precioError').textContent = 'El precio debe ser un número mayor a 0.';
        }

        // Validar Cantidad
        const cantidad = document.getElementById('cantidad').value;
        if (cantidad.trim() === '' || isNaN(cantidad) || parseInt(cantidad) <= 0) {
            valid = false;
            document.getElementById('cantidadError').textContent = 'La cantidad debe ser un número mayor a 0.';
        }

        // Validar Descripción
        const descripcion = document.getElementById('descripcion').value;
        if (descripcion.trim() === '') {
            valid = false;
            document.getElementById('descripcionError').textContent = 'Ingrese una descripción.';
        }

        // Validar Categoría
        const categoria = document.getElementById('TIPO_PRODUCTO_id_tipo_producto').value;
        if (categoria === '') {
            valid = false;
            document.getElementById('categoriaError').textContent = 'Seleccione una categoría.';
        }

        // Validar Bodega
        const bodega = document.getElementById('BODEGA_id_bodega').value;
        if (bodega === '') {
            valid = false;
            document.getElementById('bodegaError').textContent = 'Seleccione una bodega.';
        }

        // Si hay algún error, no enviar el formulario
        if (!valid) {
            event.preventDefault();
        }
    });
</script>







