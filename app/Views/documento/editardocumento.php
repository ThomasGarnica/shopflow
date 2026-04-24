<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4" style="margin-top: 10px;">Editar documento</h1>
            
            <form id="form-editar-bodega" method="POST" action="<?php echo base_url();?>/documento/actualizar" autocomplete="off" enctype="multipart/form-data">
                <input type="hidden" value="<?php echo $datosdocumento['id_documento'] ?>" name="id_documento" />
                
                <div class="form-group">
                    <div class="row">
                        <div class="card-body">
                            <!-- Nombre -->
                            <div class="col-12 col-sm-6">
                                <label>Fecha</label>
                                <input class="form-control" id="fecha" name="doc_fecha" type="date" value="<?php echo $datosdocumento['doc_fecha'] ?>" />
                                <small class="text-danger" id="bodegaError"></small>
                            </div>

                            <!-- Capacidad -->
                            <div class="form-group">
                    <div class="row">
                        <div class="col-6 col-sm-6">
                            <label>Documento egreso</label>
                            <input class="form-control" id="doc_egreso" name="DOCUMENTO_EGRESO_id_doc_egreso" type="file" value="<?php echo $datosdocumento['DOCUMENTO_EGRESO_id_doc_egreso'] ?>"/>
                            <div id="docEgresoError" class="text-danger"></div>
                        </div>
                    </div>
                </div>

                <!-- Campo para subir archivo de ingreso -->
                <div class="form-group">
                    <div class="row">
                        <div class="col-6 col-sm-6">
                            <label>Documento ingreso</label>
                            <input class="form-control" id="doc_ingreso" name="DOCUMENTO_INGRESO_id_doc_ingreso" type="file" value="<?php echo $datosdocumento['DOCUMENTO_INGRESO_id_doc_ingreso'] ?>" />
                            <div id="docIngresoError" class="text-danger"></div>
                        </div>
                    </div>
                </div>

                <!-- Botones de acción -->
                <br>
                <div class="form-group">
                    <a href="<?php echo base_url('documento/modificardocumento'); ?>" class="btn btn-primary">Regresar</a>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </form>
        </div>
    </main>

