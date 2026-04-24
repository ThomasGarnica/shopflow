<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Lista de Productos</h1>

            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.17/jspdf.plugin.autotable.min.js"></script>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <div>
                <p>
                    <a href="<?php echo base_url(); ?>producto/nuevoproducto" class="btn btn-info">Agregar</a>
                    <button class="btn btn-warning" onclick="exportarTabla()">Exportar</button>
                </p>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Modificar productos
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th>Stock</th>
                                <th>Descripción</th>
                                <th>Tipo producto</th>
                                <th>Bodega</th>
                                <th>Editar</th>
                                <th>Ver</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datosproducto as $modificarproducto): ?>
                                <tr>
                                    <td><?php echo $modificarproducto['pro_nombre']; ?></td>
                                    <td><?php echo $modificarproducto['pro_precio']; ?></td>
                                    <td><?php echo $modificarproducto['pro_cantidad']; ?></td>
                                    <td><?php echo $modificarproducto['pro_stock']; ?></td>
                                    <td><?php echo $modificarproducto['pro_descripcion']; ?></td>
                                    <td><?php echo $modificarproducto['tipo_producto']; ?></td> 
                                    <td><?php echo $modificarproducto['bodega']; ?></td>
                                    <td>
                                        <a href="<?php echo base_url().'/productos/editarproducto/'.$modificarproducto['id_producto']; ?>" class="btn btn-warning">
                                            <i class="fa-solid fa-pencil"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#productoModal<?php echo $modificarproducto['id_producto']; ?>" onclick="setProductoToExport('<?php echo $modificarproducto['id_producto']; ?>')">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <a href="javascript:void(0);" class="btn btn-danger" onclick="confirmDelete('<?php echo base_url().'productos/eliminar/'.$modificarproducto['id_producto']; ?>')">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                </div>
            </div>
        </div>
    </main>
    </table>

    <!-- Modal para Confirmar Eliminación -->
    <div class="modal fade" id="modal-confirma" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Confirmar Eliminación</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    ¿Estás seguro de que deseas eliminar este producto?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a id="confirmarEliminar" class="btn btn-danger" href="#">Eliminar</a>
                </div>
            </div>
        </div>
    </div>

    <?php foreach ($datosproducto as $modificarproducto) { ?>
        <!-- Modal para ver detalles del producto -->
        <div class="modal fade" id="productoModal<?php echo $modificarproducto['id_producto']; ?>" tabindex="-1" aria-labelledby="productoModalLabel<?php echo $modificarproducto['id_producto']; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="productoModalLabel<?php echo $modificarproducto['id_producto']; ?>">Detalles del Producto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Nombre:</strong> <?php echo $modificarproducto['pro_nombre']; ?></p>
                        <p><strong>Precio:</strong> <?php echo $modificarproducto['pro_precio']; ?></p>
                        <p><strong>Cantidad:</strong> <?php echo $modificarproducto['pro_cantidad']; ?></p>
                        <p><strong>Stock:</strong> <?php echo $modificarproducto['pro_stock']; ?></p>
                        <p><strong>Descripción:</strong> <?php echo $modificarproducto['pro_descripcion']; ?></p>
                        <p><strong>Tipo de Producto:</strong> <?php echo $modificarproducto['tipo_producto']; ?></p>
                        <p><strong>Bodega:</strong> <?php echo $modificarproducto['bodega']; ?></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <!-- Botón para exportar solo este producto -->
                        <button class="btn btn-warning" onclick="exportarProducto('<?php echo $modificarproducto['id_producto']; ?>')">Exportar</button>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>


<script>

    

let productoSeleccionado = null;

function confirmDelete(url) {
            var modal = new bootstrap.Modal(document.getElementById('modal-confirma'));
            modal.show();
            document.getElementById('confirmarEliminar').href = url;
        }

// Función para establecer el producto que se está viendo en el modal
function setProductoToExport(id_producto) {
    productoSeleccionado = id_producto;
}

// Función para exportar solo el registro del producto mostrado en el modal
function exportarProducto(id_producto) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    // Obtener los datos del producto a partir del id_producto
    const producto = obtenerProductoPorId(id_producto);

    if (!producto) {
        alert('Producto no encontrado');
        return;
    }

    doc.setFontSize(18);
    doc.text('Detalles del Producto', 10, 10);

    doc.setFontSize(12);
    doc.text(`Nombre: ${producto.pro_nombre}`, 10, 20);
    doc.text(`Precio: ${producto.pro_precio}`, 10, 30);
    doc.text(`Cantidad: ${producto.pro_cantidad}`, 10, 40);
    doc.text(`Stock: ${producto.pro_stock}`, 10, 50);
    doc.text(`Descripción: ${producto.pro_descripcion}`, 10, 60);
    doc.text(`Tipo de Producto: ${producto.TIPO_PRODUCTO_id_tipo_producto}`, 10, 70);
    doc.text(`Bodega: ${producto.BODEGA_id_bodega}`, 10, 80);

    doc.save('producto_detalles.pdf');
}

// Función para obtener el producto por su ID
function obtenerProductoPorId(id_producto) {
    // Aquí, estamos buscando el producto en el array de productos
    // En un escenario real, deberías obtener los datos desde la base de datos o API

    const productos = <?php echo json_encode($datosproducto); ?>;
    return productos.find(producto => producto.id_producto == id_producto);
}

// Exportar toda la tabla
function exportarTabla() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.setFontSize(18);
    doc.text('Lista de Productos', 10, 10);

    const tabla = document.getElementById('datatablesSimple');
    const filas = tabla.getElementsByTagName('tr');

    let encabezados = [];
    let columnas = filas[0].getElementsByTagName('th');
    for (let i = 0; i < columnas.length; i++) {
        encabezados.push(columnas[i].innerText.trim());
    }

    let datos = [];
    for (let i = 1; i < filas.length; i++) {
        let celdas = filas[i].getElementsByTagName('td');
        let fila = [];
        for (let j = 0; j < celdas.length; j++) {
            fila.push(celdas[j].innerText.trim());
        }
        datos.push(fila);
    }

    doc.autoTable({
        head: [encabezados],
        body: datos,
        startY: 20,
        theme: 'grid',
        margin: { top: 20 },
        didDrawPage: function (data) {
            doc.text('Lista de Productos', 10, 10);
        }
    });

    doc.save('productos_lista.pdf');
}


</script>





