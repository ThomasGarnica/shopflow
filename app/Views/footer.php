<footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Sistema de ventas &copy; <?php echo date ('Y') ?> </div>
                        </div>
                    </div>

</footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="<?php echo base_url();?>/js/scripts.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="<?php echo base_url();?>js/datatables-simple-demo.js"></script>
    </body>
</html>

<script>

document.addEventListener('DOMContentLoaded', () => {
    const modalConfirma = document.getElementById('modal-confirma');
    let hrefEliminar = ''; // Variable para almacenar el href

    modalConfirma.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget; // El botón que disparó el modal
        hrefEliminar = button.getAttribute('data-bs-href'); // Obtenemos el data-bs-href
        console.log('Href recibido:', hrefEliminar); // Verificamos que el href esté correcto
    });

    // Capturamos el evento de clic en el botón "Aceptar"
    const confirmButton = modalConfirma.querySelector('.btn-ok');
    confirmButton.addEventListener('click', function() {
        if (hrefEliminar) {
            // Redirigimos a la URL de eliminación
            window.location.href = hrefEliminar; // Esto debería llevar al usuario a la URL que ejecutará la eliminación
        }
    });
});


