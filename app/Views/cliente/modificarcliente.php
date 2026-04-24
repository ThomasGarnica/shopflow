<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">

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
            
            <h1 class="mt-4">Cliente</h1>
            
            <div>
                <p>
                    <a href="<?php echo base_url();?>nuevocliente" class="btn btn-info">Agregar</a>
                    <button class="btn btn-warning" onclick="exportarTabla()">Exportar</button>
                </p>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Modificar cliente
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Rut</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Dirección</th>
                                <th>Teléfono</th>
                                <th>Estado</th>
                                <th>Número</th>
                                <th>Ciudad</th>
                                <th>Editar</th>
                                <th>Ver</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($datosmodificarcliente as $modificarcliente): ?>
                                <tr>
                                    <td><?php echo $modificarcliente['cli_rut']; ?></td>
                                    <td><?php echo $modificarcliente['cli_nombre']; ?></td>
                                    <td><?php echo $modificarcliente['cli_apellido']; ?></td>
                                    <td><?php echo $modificarcliente['cli_direccion']; ?></td>
                                    <td><?php echo $modificarcliente['cli_telefono']; ?></td>
                                    <td><?php echo $modificarcliente['cli_estado']; ?></td>
                                    <td><?php echo $modificarcliente['cli_numero']; ?></td>
                                    <td><?php echo $modificarcliente['ciu_nombre']; ?></td>
                                    <td>
                                        <a href="<?php echo base_url().'/cliente/editarcliente/'.$modificarcliente['id_cliente']; ?>"
                                        class="btn btn-warning">
                                        <i class="fa-solid fa-pencil"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#clienteModal<?php echo $modificarcliente['id_cliente']; ?>" onclick="setClienteToExport('<?php echo $modificarcliente['id_cliente']; ?>')">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <a href="javascript:void(0);" 
                                        class="btn btn-danger" 
                                        onclick="confirmDelete('<?php echo base_url().'cliente/eliminar/'.$modificarcliente['id_cliente']; ?>')">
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
</div>
</table>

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
                ¿Estás seguro de que deseas eliminar este cliente?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a id="confirmarEliminar" class="btn btn-danger" href="#">Eliminar</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Ver los Detalles del Cliente -->
<?php foreach ($datosmodificarcliente as $modificarcliente) { ?>
    <div class="modal fade" id="clienteModal<?php echo $modificarcliente['id_cliente']; ?>" tabindex="-1" aria-labelledby="clienteModalLabel<?php echo $modificarcliente['id_cliente']; ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="clienteModalLabel<?php echo $modificarcliente['id_cliente']; ?>">Detalles del Cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Rut:</strong> <?php echo $modificarcliente['cli_rut']; ?></p>
                    <p><strong>Nombre:</strong> <?php echo $modificarcliente['cli_nombre']; ?></p>
                    <p><strong>Apellido:</strong> <?php echo $modificarcliente['cli_apellido']; ?></p>
                    <p><strong>Dirección:</strong> <?php echo $modificarcliente['cli_direccion']; ?></p>
                    <p><strong>Teléfono:</strong> <?php echo $modificarcliente['cli_telefono']; ?></p>
                    <p><strong>Estado:</strong> <?php echo $modificarcliente['cli_estado']; ?></p>
                    <p><strong>Número:</strong> <?php echo $modificarcliente['cli_numero']; ?></p>
                    <p><strong>Ciudad:</strong> <?php echo $modificarcliente['ciu_nombre']; ?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button class="btn btn-warning" onclick="exportarCliente('<?php echo $modificarcliente['id_cliente']; ?>')">Exportar</button>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

</div>

<script>

let clienteSeleccionado = null;

// Función de confirmación de eliminación para cliente
function confirmDelete(url) {
    var modal = new bootstrap.Modal(document.getElementById('modal-confirma'));
    modal.show();
    document.getElementById('confirmarEliminar').href = url;
}

// Función para establecer el cliente que se está viendo en el modal
function setClienteToExport(id_cliente) {
    clienteSeleccionado = id_cliente;
}

// Función para exportar los detalles de un cliente
function exportarCliente(id_cliente) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    // Obtener los datos del cliente a partir del id_cliente
    const cliente = obtenerClientePorId(id_cliente);

    if (!cliente) {
        alert('Cliente no encontrado');
        return;
    }

    doc.setFontSize(18);
    doc.text('Detalles del Cliente', 10, 10);

    doc.setFontSize(12);
    doc.text(`Rut: ${cliente.cli_rut}`, 10, 20);
    doc.text(`Nombre: ${cliente.cli_nombre}`, 10, 30);
    doc.text(`Apellido: ${cliente.cli_apellido}`, 10, 40);
    doc.text(`Dirección: ${cliente.cli_direccion}`, 10, 50);
    doc.text(`Teléfono: ${cliente.cli_telefono}`, 10, 60);
    doc.text(`Estado: ${cliente.cli_estado}`, 10, 70);
    doc.text(`Número: ${cliente.cli_numero}`, 10, 80);
    doc.text(`Ciudad: ${cliente.ciu_nombre}`, 10, 90);

    doc.save(`cliente_${cliente.cli_rut}.pdf`);
}

// Función para obtener los datos del cliente por id
function obtenerClientePorId(id_cliente) {
    const clientes = <?php echo json_encode($datosmodificarcliente); ?>;
    return clientes.find(c => c.id_cliente == id_cliente);
}

// Función para exportar toda la tabla de clientes
function exportarTabla() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.setFontSize(18);
    doc.text('Lista de Clientes', 10, 10);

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
            doc.text('Lista de Clientes', 10, 10);
        }
    });

    doc.save('clientes_lista.pdf');
}

</script>
