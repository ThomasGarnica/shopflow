<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Agregar producto</h1>
            <form id="form-agregar-producto" method="POST" action="<?php echo base_url();?>/producto/insertar" autocomplete="off">

                <div class="form-group">
                    <div class="row">
                        <div class="card-body">
                            <!-- Nombre -->
                            <div class="col-6 col-sm-6">
                                <label>Nombre</label>
                                <input class="form-control" id="nombre" name="pro_nombre" type="text" />
                                <small class="text-danger" id="nombreError"></small>
                            </div>

                            <!-- Precio -->
                            <div class="col-6 col-sm-6">
                                <label>Precio</label>
                                <input class="form-control" id="precio" name="pro_precio" type="text" />
                                <small class="text-danger" id="precioError"></small>
                            </div>

                            <!-- Cantidad -->
                            <div class="col-6 col-sm-6">
                                <label>Cantidad</label>
                                <input class="form-control" id="cantidad" name="pro_cantidad" type="text" />
                                <small class="text-danger" id="cantidadError"></small>
                            </div>

                            <!-- Stock (readonly) -->
                            <div class="col-6 col-sm-6">
                                <label>Stock</label>
                                <input class="form-control" id="stock" name="pro_stock" type="text" readonly style="background-color: #e9ecef; color: #6c757d;" />
                            </div>

                            <!-- Descripción -->
                            <div class="col-6 col-sm-6">
                                <label>Descripción</label>
                                <input class="form-control" id="descripcion" name="pro_descripcion" type="text" />
                                <small class="text-danger" id="descripcionError"></small>
                            </div>

                            <!-- Categoría -->
                            <div class="col-6 col-sm-6">
                                <label for="TIPO_PRODUCTO_id_tipo_producto">Categoría</label>
                                <div class="input-group">
                                    <select class="form-control" name="TIPO_PRODUCTO_id_tipo_producto" id="TIPO_PRODUCTO_id_tipo_producto">
                                        <option value="">Seleccione una categoría</option>
                                        <?php foreach ($producto as $productos): ?>
                                            <option value="<?= $productos['id_tipo_producto'] ?>"><?= $productos['tip_nombre'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="input-group-text">
                                        <i class="fa-solid fa-arrow-down"></i>
                                    </span>
                                </div>
                                <small class="text-danger" id="categoriaError"></small>
                            </div>

                            <!-- Bodega -->
                            <div class="col-6 col-sm-6">
                                <label for="BODEGA_id_bodega">Bodega</label>
                                <div class="input-group">
                                    <select class="form-control" name="BODEGA_id_bodega" id="BODEGA_id_bodega">
                                        <option value="">Seleccione una bodega</option>
                                        <?php foreach ($bodega as $bodegaItem): ?>
                                            <option value="<?= $bodegaItem['id_bodega'] ?>"><?= $bodegaItem['bod_nombre'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="input-group-text">
                                        <i class="fa-solid fa-arrow-down"></i>
                                    </span>
                                </div>
                                <small class="text-danger" id="bodegaError"></small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones de acción -->
                <br>
                <a href="<?php echo base_url();?>/producto" class="btn btn-primary">Regresar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </main>

    <!-- Script de validación -->
    <script>
            const form = document.getElementById('form-agregar-producto');

            form.addEventListener('submit', async (event) => {
                let valid = true;

                // Limpiar mensajes de error y clases de error
                document.querySelectorAll('.text-danger').forEach(error => error.textContent = '');
                document.querySelectorAll('.is-invalid').forEach(input => input.classList.remove('is-invalid'));

                // Validar Nombre
                const nombre = document.getElementById('nombre').value;
                if (nombre.trim() === '') {
                    valid = false;
                    document.getElementById('nombreError').textContent = 'Ingrese el nombre del producto.';
                    document.getElementById('nombre').classList.add('is-invalid');
                }

                // Validar Precio
                const precio = document.getElementById('precio').value;
                if (precio === '' || isNaN(precio) || parseFloat(precio) <= 0) {
                    valid = false;
                    document.getElementById('precioError').textContent = 'Ingrese un precio válido.';
                    document.getElementById('precio').classList.add('is-invalid');
                }

                // Validar Cantidad
                const cantidad = document.getElementById('cantidad').value;
                if (cantidad === '' || isNaN(cantidad) || parseInt(cantidad) < 0) {
                    valid = false;
                    document.getElementById('cantidadError').textContent = 'Ingrese una cantidad válida.';
                    document.getElementById('cantidad').classList.add('is-invalid');
                }

                // Validar Descripción
                const descripcion = document.getElementById('descripcion').value;
                if (descripcion.trim() === '') {
                    valid = false;
                    document.getElementById('descripcionError').textContent = 'Ingrese una descripción para el producto.';
                    document.getElementById('descripcion').classList.add('is-invalid');
                }

                // Validar Categoría
                const tipoProducto = document.getElementById('TIPO_PRODUCTO_id_tipo_producto').value;
                if (tipoProducto === '') {
                    valid = false;
                    document.getElementById('categoriaError').textContent = 'Seleccione una categoría válida.';
                    document.getElementById('TIPO_PRODUCTO_id_tipo_producto').classList.add('is-invalid');
                }

            if (valid) {
                // Verificar si la bodega tiene suficiente capacidad
                const response = await fetch(`/producto/obtenerProductosEnBodega/${bodegaId}`);
                const productosEnBodega = await response.json();
                const totalProductos = productosEnBodega.sumProCantidad || 0;
                const bodegaResponse = await fetch(`/producto/obtenerBodega/${bodegaId}`);
                const bodega = await bodegaResponse.json();

                if (totalProductos + parseInt(cantidad) > bodega.bod_capacidad) {
                    event.preventDefault();
                    alert('La capacidad de la bodega se excede.');
                }
            }

            if (!valid) {
                event.preventDefault(); // Evitar el envío del formulario si hay errores
            }
        });
    </script>
</div>
