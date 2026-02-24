<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><i class="fas fa-credit-card"></i> <?= $titulo_seccion ?></h1>
    <div class="content">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <form onsubmit="busca_multa_apagar(event)" class="mb-4">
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

                        <div class="row mb-3">
                            <div class="col-12 col-md-6 form-group">
                                <label for="tipo_personal" class="font-weight-bold"><i class="fas fa-user-tag"></i> Tipo de personal</label>
                                <select name="tipo_personal" id="tipo_personal" class="form-control select2" onchange="calcularPrecio()" disabled>
                                    <option disabled selected value="">Seleccionar</option>
                                    <option value="alumno">Alumno</option>
                                    <option value="profesor">Profesor</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-6 form-group">
                                <label for="etiqueta" class="font-weight-bold"><i class="fas fa-tags"></i> Material</label>
                                <input type="text" id="etiqueta" class="form-control" disabled readonly>
                            </div>
                        </div>

                        <!--contenedor con matricula y nombre de alumnos-->
                        <div class="row mb-3">
                            <div class="col-12 col-md-4 form-group">
                                <label for="identificador" class="font-weight-bold"><i class="fas fa-id-card"></i> ID/Matrícula</label>
                                <input type="text" id="identificador" class="form-control" disabled readonly>
                            </div>
                            <div class="col-12 col-md-8 form-group">
                                <label for="nombre" class="font-weight-bold"><i class="fas fa-user"></i> Nombre</label>
                                <input type="text" id="nombre" class="form-control" placeholder="Nombre" disabled readonly>
                            </div>
                        </div>
                        <!-- row:4 -->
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
                        <!-- .row:4 -->
                    </div>
                    <div class="card-footer text-center">
                        <button class="btn btn-success btn-lg" onclick="pagar()">
                            <i class="fas fa-credit-card"></i> Pagar multa
                        </button>
                        <button class="btn btn-warning btn-lg ml-2" onclick="cancelar()">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->