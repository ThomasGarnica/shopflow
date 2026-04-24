<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Nueva Venta</h1>

            <!-- Mensajes de éxito o error -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <!-- Card para el formulario -->
            <div class="card mb-1">
                <div class="card-header">
                    <i class="fas fa-shopping-cart me-1"></i> Formulario de Venta
                </div>
                <div class="card-body">
                    <!-- Formulario de Venta -->
                    <form action="<?= base_url('venta/guardar'); ?>" method="POST">

                    <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <label for="fecha" class="form-label">Fecha</label>
                                    <input type="date" id="fecha" class="form-control" name="ven_fecha">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <label for="trabajador" class="form-label">Cliente:</label>
                                    <select class="form-control" id="trabajador" name="TRABAJADOR_id_trabajador" required>
                                        <option value="">Seleccione un trabajador</option>
                                        <?php foreach ($trabajadores as $trabajador): ?>
                                            <option value="<?= $trabajador['id_trabajador']; ?>">
                                                <?= $trabajador['tra_nombre'] . ' ' . $trabajador['tra_apellido']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                        <!-- Selección de Cliente -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <label for="id_cliente" class="form-label">Cliente:</label>
                                    <select name="CLIENTE_id_cliente" id="id_cliente" class="form-select">
                                        <option value="" disabled selected>Seleccione un cliente</option>
                                        <?php foreach ($clientes as $cliente): ?>
                                            <option value="<?= $cliente['id_cliente']; ?>"><?= $cliente['cli_nombre'] . ' ' . $cliente['cli_apellido']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Mostrar los datos del cliente seleccionado en 3 filas -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <label for="cli_rut" class="form-label">Rut</label>
                                    <input type="text" id="cli_rut" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <label for="cli_nombre" class="form-label">Nombre</label>
                                    <input type="text" id="cli_nombre" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <label for="cli_apellido" class="form-label">Apellido</label>
                                    <input type="text" id="cli_apellido" class="form-control" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <label for="cli_direccion" class="form-label">Dirección</label>
                                    <input type="text" id="cli_direccion" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <label for="cli_numero" class="form-label">Número del Cliente</label>
                                    <input type="text" id="cli_numero" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <label for="ciudad" class="form-label">Ciudad</label>
                                    <input type="text" id="ciudad" class="form-control" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Tipo de pago y comprobante -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <label for="id_tipo_pago" class="form-label">Tipo de Pago:</label>
                                    <select name="TIPO_PAGO_id_tipo_pago" id="id_tipo_pago" class="form-select">
                                        <option value="" disabled selected>Seleccione un metodo de pago</option>
                                        <?php foreach ($tipos_pago as $tipo): ?>
                                            <option value="<?= $tipo['id_tipo_pago']; ?>"><?= $tipo['ti_pag_nombre']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <label for="id_tipo_pago" class="form-label">Tipo pago:</label>
                                    <select name="TIPO_COMPROBANTE_id_tipo_comprobante" id="id_tipo_comprobante" class="form-select">
                                        <option value="" disabled selected>Seleccione un tipo de pago</option>
                                        <?php foreach ($tipos_comprobante as $comprobante): ?>
                                            <option value="<?= $comprobante['id_tipo_comprobante']; ?>"><?= $comprobante['id_tipo_comprobante']?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        </div>

                        <!-- Productos: Tabla y cálculos -->
                        <div id="productos-container" class="mb-4">
                            <h3>Productos</h3>
                            <!-- Contenedor para mostrar los productos filtrados -->
                            <div id="product-list-container" style="display: none;">
                                <ul id="product-list" class="list-group"></ul>
                            </div>

                            <!-- Tabla de productos -->
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th>Cantidad</th>
                                            <th>Precio</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody id="productos-list">
                                        <!-- Productos se agregarán dinámicamente aquí -->
                                    </tbody>
                                </table>
                            </div>

                            <button type="button" id="add-product" class="btn btn-primary">Agregar Producto</button>
                        </div>

                        <!-- Subtotales y totales -->
                        <div class="row mt-4">
                            <div class="col-md-4 mb-3">
                                <label for="subtotal_total" class="form-label">Subtotal:</label>
                                <input type="int" name="ven_subtotal" id="ven_subtotal" class="form-control" readonly>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="iva" class="form-label">IVA:</label>
                                <input type="int" name="ven_iva" id="ven_iva" class="form-control" readonly>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="total_venta" class="form-label">Total:</label>
                                <input type="int" name="ven_total" id="ven_total" class="form-control" readonly>
                            </div>
                        </div>

                        <!-- Botón para guardar la venta -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-success">Guardar Venta</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>

let productosDB = [];  // Definimos una variable global para los productos

document.getElementById('id_cliente').addEventListener('change', function() {
    const clienteId = this.value;

    if (clienteId) {
        fetch(`<?= base_url('VentaController/obtenerCliente/') ?>${clienteId}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert(data.error);
                } else {
                    document.getElementById('cli_rut').value = data.cli_rut || '';
                    document.getElementById('cli_nombre').value = data.cli_nombre || '';
                    document.getElementById('cli_apellido').value = data.cli_apellido || '';
                    document.getElementById('cli_direccion').value = data.cli_direccion || '';
                    document.getElementById('cli_numero').value = data.cli_numero || '';
                    document.getElementById('ciudad').value = data.CIUDAD_id_ciudad || '';
                }
            })
            .catch(error => {
                console.error("Error fetching client data:", error);
                alert('Hubo un error al obtener los datos del cliente.');
            });
    }
});

// Función para actualizar el subtotal, IVA y total
function updateSubtotal() {
    let subtotal = 0;
    const rows = document.querySelectorAll('#productos-list tr');

    rows.forEach(row => {
        const cantidad = parseFloat(row.querySelector('[name="ven_cantidad[]"]').value) || 0;
        const precio = parseFloat(row.querySelector('[name="pro_precio[]"]').value) || 0;
        const subtotalProducto = cantidad * precio;

        row.querySelector('[name="ven_subtotal[]"]').value = subtotalProducto.toFixed(2);
        subtotal += subtotalProducto;
    });

    // Calcular IVA 
    const iva = subtotal * 0.19;
    const total = subtotal + iva;

    // Actualizar los valores en los inputs de resumen
    document.getElementById('ven_subtotal').value = subtotal.toFixed(2);
    document.getElementById('ven_iva').value = iva.toFixed(2);
    document.getElementById('ven_total').value = total.toFixed(2);
}

// Función para agregar un producto a la tabla
function addProductToTable(id_producto, pro_nombre, pro_precio) {
    const tableBody = document.getElementById('productos-list');
    const row = document.createElement('tr');

    row.innerHTML = `
        <td>${pro_nombre}</td>
        <td><input type="number" name="pro_cantidad[]" value="1" class="form-control" oninput="updateSubtotal()"></td>
        <td><input type="number" name="pro_precio[]" value="${pro_precio}" class="form-control" oninput="updateSubtotal()"></td>
        <td><input type="number" name="ven_subtotal[]" value="${pro_precio}" class="form-control" readonly></td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeProductRow(this)">Eliminar</button></td>
    `;

    tableBody.appendChild(row);

    // Agregar el producto a la variable productosDB
    productosDB.push({
        id_producto: id_producto,
        pro_nombre: pro_nombre,
        pro_precio: pro_precio,
        pro_cantidad: 1  // El valor inicial puede ser 1, luego se actualizará
    });

    // Llamar a la función que actualiza los totales
    updateSubtotal();
}

// Función para eliminar una fila del producto
function removeProductRow(button) {
    const row = button.closest('tr');
    const id_producto = row.querySelector('[name="id_producto[]"]').value;
    productosDB = productosDB.filter(producto => producto.id_producto !== id_producto);
    row.remove();
    updateSubtotal();  // Actualizar el subtotal después de eliminar un producto
}

// Función para filtrar los productos por búsqueda
function filterProducts() {
    const searchTerm = document.getElementById('search-product').value.trim().toLowerCase();

    if (searchTerm.length < 3) {
        document.getElementById('product-list-container').style.display = 'none';
        return;
    }

    fetch(`<?= base_url('VentaController/buscarProductos') ?>?q=${searchTerm}`)
        .then(response => response.json())
        .then(data => {
            displayProductList(data);
        })
        .catch(error => {
            alert("Hubo un error al obtener los productos.");
        });
}

function displayProductList(products) {
    const productListContainer = document.getElementById('product-list-container');
    const productList = document.getElementById('product-list');

    productList.innerHTML = '';

    if (products.length > 0) {
        productListContainer.style.display = 'block';
        products.forEach(product => {
            const li = document.createElement('li');
            li.classList.add('list-group-item');
            li.innerHTML = `${product.pro_nombre} - $${product.pro_precio} 
                <button class="btn btn-sm btn-primary" onclick="addProductToTable(${product.id_producto}, '${product.pro_nombre}', ${product.pro_precio})">Agregar</button>`;
            productList.appendChild(li);
        });
    } else {
        productListContainer.style.display = 'none';
    }
}

// Obtener los productos desde PHP y convertirlos a un objeto de JavaScript
var productos = <?php echo $productos; ?>;

document.getElementById('add-product').addEventListener('click', function() {
    // Este evento es para agregar productos manualmente
    var row = document.createElement('tr');
    
    // Crear el contenido HTML para la nueva fila
    var productOptions = productos.map(function(producto) {
        return `<option value="${producto.id_producto}" data-price="${producto.pro_precio}">${producto.pro_nombre}</option>`;
    }).join('');
    
    row.innerHTML = `
        <td>
            <select name="id_producto[]" class="form-control" onchange="updatePrice(this)">
                <option value="" disabled selected>Seleccione un producto</option>
                ${productOptions}
            </select>
        </td>
        <td><input type="number" name="ven_cantidad[]" class="form-control" min="1" value="1" oninput="updateSubtotal()"></td>
        <td><input type="number" name="pro_precio[]" class="form-control" min="0" value="0" oninput="updateSubtotal()" readonly></td>
        <td><input type="number" name="ven_subtotal[]" class="form-control" readonly></td>
        <td><button type="button" class="btn btn-danger" onclick="removeProduct(this)">Eliminar</button></td>
    `;

    document.getElementById('productos-list').appendChild(row);
});

function updatePrice(selectElement) {
    // Obtener el id del producto seleccionado
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    const productPrice = selectedOption.getAttribute('data-price');

    // Encontrar el campo de precio correspondiente en la fila
    const row = selectElement.closest('tr');
    const priceInput = row.querySelector('[name="pro_precio[]"]');

    // Actualizar el precio en el campo correspondiente
    if (priceInput) {
        priceInput.value = productPrice;
    }

    // Llamar a la función que actualiza el subtotal
    updateSubtotal();
}

document.querySelector('form').addEventListener('submit', function(e) {
        const productos = document.querySelectorAll('[name="id_producto[]"]');
        if (productos.length === 0 || Array.from(productos).some(p => p.value === '')) {
            e.preventDefault();
        }
    });

    </script>