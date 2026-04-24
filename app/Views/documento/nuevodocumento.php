<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Agregar documento</h1>
            <form id="form-agregar-documento" method="POST" action="<?php echo base_url();?>/documento/insertar" autocomplete="off" onsubmit="return validateForm()" enctype="multipart/form-data">
                
                <div class="form-group">
                    <div class="row">
                        <div class="card-body">
                            <div class="col-6 col-sm-6">
                                <label>Fecha del documento</label>
                                <input class="form-control" id="fecha" name="doc_fecha" type="date" />
                                <div id="fechaError" class="text-danger"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Campo para subir archivo de egreso -->
                <div class="form-group">
                    <div class="row">
                        <div class="col-6 col-sm-6">
                            <label>Subir documento egreso</label>
                            <input class="form-control" id="doc_egreso" name="DOCUMENTO_EGRESO_id_doc_egreso" type="file" />
                            <div id="docEgresoError" class="text-danger"></div>
                        </div>
                    </div>
                </div>

                <!-- Campo para subir archivo de ingreso -->
                <div class="form-group">
                    <div class="row">
                        <div class="col-6 col-sm-6">
                            <label>Subir documento ingreso</label>
                            <input class="form-control" id="doc_ingreso" name="DOCUMENTO_INGRESO_id_doc_ingreso" type="file" />
                            <div id="docIngresoError" class="text-danger"></div>
                        </div>
                    </div>
                </div>

                <br></b>
                <a href="<?php echo base_url();?>/modificardocumento" class="btn btn-primary">Regresar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
            <br></br>
        </div>
    </main>

    <script>
        document.getElementById('form-agregar-documento').addEventListener('submit', function(event) {
            let valid = true;

            // Limpiar errores previos
            document.querySelectorAll('.text-danger').forEach(function(error) {
                error.textContent = '';
            });

            // Validar Fecha del Documento
            const fecha = document.getElementById('fecha').value;
            if (fecha.trim() === '') {
                valid = false;
                document.getElementById('fechaError').textContent = 'La fecha del documento es obligatoria.';
            }

            // Validar Documento Egreso (opcional)
            const docEgreso = document.getElementById('doc_egreso').files.length;
            if (docEgreso > 0) {
                const fileEgreso = document.getElementById('doc_egreso').files[0];
                const fileTypeEgreso = fileEgreso.type.split('/')[0];
                if (fileTypeEgreso !== "application") { // Validar que sea un archivo tipo documento
                    valid = false;
                    document.getElementById('docEgresoError').textContent = 'El archivo de egreso debe ser un documento válido.';
                }
            }

            // Validar Documento Ingreso (opcional)
            const docIngreso = document.getElementById('doc_ingreso').files.length;
            if (docIngreso > 0) {
                const fileIngreso = document.getElementById('doc_ingreso').files[0];
                const fileTypeIngreso = fileIngreso.type.split('/')[0];
                if (fileTypeIngreso !== "application") { // Validar que sea un archivo tipo documento
                    valid = false;
                    document.getElementById('docIngresoError').textContent = 'El archivo de ingreso debe ser un documento válido.';
                }
            }

            // Si hay algún error, no enviar el formulario
            if (!valid) {
                event.preventDefault();
            }
        });
    </script>
