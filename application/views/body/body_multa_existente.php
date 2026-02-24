<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><i class="fas fa-search"></i> <?= $titulo_seccion ?></h1>
    <div class="content">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <form onsubmit="busca_multa(event)" class="mb-4">
                    <div class="input-group">
                        <input type="text" id="folio" class="form-control" placeholder="Folio de la multa existente" required>
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="d-none" id="formato">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-file-invoice-dollar"></i> Datos de la multa</h6>
                    </div>
                    <div class="card-body">
                        <!-- row:1 -->
                        <div class="row mb-3 align-items-center">
                            <div class="col-12 col-sm-2 text-center mb-3 mb-sm-0">
                                <img src="<?= base_url('startbootstrap/img/utp.ico') ?>" class="img-fluid" alt="Logo UTP" style="max-width: 80px;">
                            </div>
                            <div class="col-12 col-sm-8 text-center mb-3 mb-sm-0">
                                <h5 class="text-primary">Universidad Tecnológica de Puebla</h5>
                                <h6 class="text-muted">Centro de Información</h6>
                                <h6 class="text-muted">"DR. Erique G. León López"</h6>
                            </div>
                            <div class="col-12 col-sm-2">
                                <div class="form-group">
                                    <label for="folioM" class="font-weight-bold"><i class="fas fa-hashtag"></i> Folio</label>
                                    <input type="text" id="folioM" class="form-control" disabled readonly>
                                </div>
                            </div>
                        </div>
                        <!-- .row:1 -->
                        <!-- row:2 -->
                        <div class="row mb-3">
                            <div class="col-12 col-md-4 form-group">
                                <label for="fecha_lim_dev" class="font-weight-bold"><i class="fas fa-calendar-alt"></i> Fecha de vencimiento</label>
                                <input type="date" name="fecha_lim_dev" id="fecha_lim_dev" class="form-control" onchange="diff_fechas()" required>
                                <div class="invalid-feedback">Seleccione una fecha válida.</div>
                            </div>
                            <div class="col-12 col-md-4 form-group">
                                <label for="fecha_dev" class="font-weight-bold"><i class="fas fa-calendar-check"></i> Fecha de devolución</label>
                                <input type="text" value="<?= $fecha ?>" name="fecha_dev" id="fecha_dev" class="form-control" disabled readonly>
                            </div>
                            <div class="col-12 col-md-4 form-group">
                                <label for="dias_retraso" class="font-weight-bold"><i class="fas fa-clock"></i> Días de atraso</label>
                                <input type="text" name="dias_retrso" id="dias_retraso" class="form-control" disabled readonly>
                            </div>
                        </div>
                        <!-- .row:2 -->
                        <!-- .row:3 -->
                        <div class="row mb-3">
                            <div class="col-12 col-md-4 form-group">
                                <label for="tipo_personal" class="font-weight-bold"><i class="fas fa-user-tag"></i> Tipo de personal</label>
                                <select name="tipo_personal" id="tipo_personal" class="form-control select2" onchange="calcularPrecio()" required>
                                    <option disabled selected value="">Seleccionar</option>
                                    <option value="alumno">Alumno</option>
                                    <option value="profesor">Profesor</option>
                                </select>
                                <div class="invalid-feedback">Seleccione el tipo de personal.</div>
                            </div>
                            <div class="col-12 col-md-4 form-group">
                                <label for="etiqueta" class="font-weight-bold"><i class="fas fa-tags"></i> Etiqueta</label>
                                <select name="etiqueta" id="etiqueta" class="form-control select2" required>
                                    <option disabled selected value="">Seleccionar</option>
                                    <?php foreach ($etiquetas as $etiqueta_item): ?>
                                        <option value="<?= $etiqueta_item->id_etiqueta ?>"><?= $etiqueta_item->nombre ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Seleccione una etiqueta.</div>
                            </div>
                            <div class="col-12 col-md-4 form-group">
                                <label for="total" class="font-weight-bold"><i class="fas fa-dollar-sign"></i> Total</label>
                                <input type="text" name="total" id="total" class="form-control" readonly>
                            </div>
                        </div>
                        <!-- .row:3 -->
                        <!-- row:4 -->
                        <div class="row mb-3">
                            <div class="col-12 col-md-4 form-group">
                                <label for="monto_numero" class="font-weight-bold"><i class="fas fa-dollar-sign"></i> Monto económico</label>
                                <input type="text" name="monto_numero" id="monto_numero" class="form-control" placeholder="00.00" disabled readonly />
                            </div>
                            <div class="col-12 col-md-8 form-group">
                                <label for="monto_texto" class="font-weight-bold"><i class="fas fa-font"></i> Monto en texto</label>
                                <input type="text" name="monto_texto" id="monto_texto" class="form-control" placeholder="Cantidad en texto" disabled readonly />
                            </div>
                        </div>
                        <!-- .row:4 -->

                        <!--contenedor con matricula y nombre de alumnos-->
                        <div class="row mb-3">
                            <div class="col-12 col-md-4 form-group">
                                <label for="identificador" class="font-weight-bold"><i class="fas fa-id-card"></i> ID/Matrícula</label>
                                <input type="text" id="identificador" class="form-control" disabled readonly />
                            </div>
                            <div class="col-12 col-md-8 form-group">
                                <label for="nombre" class="font-weight-bold"><i class="fas fa-user"></i> Nombre</label>
                                <input type="text" id="nombre" class="form-control" placeholder="Nombre" disabled readonly />
                            </div>
                        </div>
                        <!-- .row:5 -->
                        <!-- row:6 -->
                        <div class="row">
                            <div class="col-12">
                                <!-- DataTable -->
                                <div class="card shadow mb-4">
                                    <div class="card-header py-3">
                                        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-book"></i> Materiales entregados de manera extemporánea</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="agregar_material">
                                            <!-- Button trigger modal -->
                                            <div class="content">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <ul class="list-group" id="lista">
                                                            <li class="list-group-item text-center font-weight-bold">Listado de Materiales</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- .card-body -->
                                </div>
                                <!-- .DataTable -->
                            </div>
                        </div>
                        <!-- .row:6 -->
                    </div>
                    <div class="card-footer text-center">
                        <button class="btn btn-success btn-lg" onclick="renuevaMulta();">
                            <i class="fas fa-check"></i> Aceptar
                        </button>
                        <button class="btn btn-primary btn-lg ml-2" onclick="editarMulta();" title="Editar multa">
                            <i class="fas fa-edit"></i> Editar
                        </button>
                        <button class="btn btn-danger btn-lg ml-2" onclick="eliminarMulta();" title="Eliminar multa">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                        <button class="btn btn-warning btn-lg ml-2" onclick="cancelarMulta();">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

<script>
<?php if (isset($multa) && $multa): ?>
// Cargar datos de la multa para edición
document.addEventListener('DOMContentLoaded', function() {
    // Mostrar el formulario
    document.getElementById('formato').classList.remove('d-none');
    
    // Llenar campos
    document.getElementById('folioM').value = '<?= $multa->folio ?>';
    document.getElementById('fecha_lim_dev').value = '<?= date('Y-m-d', strtotime($multa->fecha_limite)) ?>';
    document.getElementById('etiqueta').value = '<?= $multa->etiqueta ?>';
    document.getElementById('total').value = '<?= $multa->precio ?>';
    
    // Aquí puedes agregar más campos si es necesario
});
<?php endif; ?>
</script>