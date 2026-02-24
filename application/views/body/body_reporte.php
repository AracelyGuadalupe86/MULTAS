<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-chart-bar"></i> Reporte General de Multas</h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" onclick="exportarReporte()">
            <i class="fas fa-download fa-sm text-white-50"></i> Descargar Reporte
        </a>
    </div>

    <!-- Resumen de Estadísticas -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-primary font-weight-bold text-uppercase mb-1">Total de Multas</div>
                    <div class="h3 mb-0 text-gray-800" id="totalMultas">--</div>
                    <small class="text-gray-600"><i class="fas fa-list"></i> Registradas en sistema</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-success font-weight-bold text-uppercase mb-1">Multas Pagadas</div>
                    <div class="h3 mb-0 text-gray-800" id="multasPagadas">--</div>
                    <small class="text-gray-600"><i class="fas fa-check-circle"></i> Cobradas</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-warning font-weight-bold text-uppercase mb-1">Multas Pendientes</div>
                    <div class="h3 mb-0 text-gray-800" id="multasPendientes">--</div>
                    <small class="text-gray-600"><i class="fas fa-hourglass-end"></i> Sin pagar</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-info font-weight-bold text-uppercase mb-1">Porcentaje Cobro</div>
                    <div class="h3 mb-0 text-gray-800" id="porcentajeCobro">--</div>
                    <small class="text-gray-600"><i class="fas fa-percentage"></i> Efectividad</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros de Búsqueda -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-primary">
            <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-search"></i> Filtros de Búsqueda</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="filtroFolio" class="form-label font-weight-bold">Folio</label>
                    <input type="text" class="form-control" id="filtroFolio" placeholder="Buscar por folio...">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="filtroPersona" class="form-label font-weight-bold">Persona</label>
                    <input type="text" class="form-control" id="filtroPersona" placeholder="Buscar por nombre...">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="filtroEtiqueta" class="form-label font-weight-bold">Etiqueta</label>
                    <select class="form-control" id="filtroEtiqueta">
                        <option value="">-- Todas las etiquetas --</option>
                        <?php foreach ($etiquetas as $etiqueta): ?>
                            <option value="<?= $etiqueta->nombre ?>"><?= $etiqueta->nombre ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="filtroEstado" class="form-label font-weight-bold">Estado</label>
                    <select class="form-control" id="filtroEstado">
                        <option value="">-- Todos los estados --</option>
                        <option value="Pagada">Pagada</option>
                        <option value="No pagada">No pagada</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="filtroFechaInicio" class="form-label font-weight-bold">Fecha Inicio</label>
                    <input type="date" class="form-control" id="filtroFechaInicio">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="filtroFechaFin" class="form-label font-weight-bold">Fecha Fin</label>
                    <input type="date" class="form-control" id="filtroFechaFin">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold d-block">&nbsp;</label>
                    <button class="btn btn-primary btn-block" onclick="aplicarFiltros()">
                        <i class="fas fa-filter"></i> Aplicar Filtros
                    </button>
                    <button class="btn btn-secondary btn-block mt-2" onclick="limpiarFiltros()">
                        <i class="fas fa-redo"></i> Limpiar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Multas -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-primary">
            <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-table"></i> Listado de Multas</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="ejemplo" class="table table-hover table-bordered" style="width:100%">
                    <thead class="bg-light">
                        <tr>
                            <th><i class="fas fa-hashtag"></i> Folio</th>
                            <th><i class="fas fa-calendar"></i> Fecha Creada</th>
                            <th><i class="fas fa-calendar-times"></i> Vencimiento</th>
                            <th><i class="fas fa-tag"></i> Etiqueta</th>
                            <th><i class="fas fa-book"></i> Janium</th>
                            <th><i class="fas fa-users"></i> Personal</th>
                            <th><i class="fas fa-id-card"></i> Identificador</th>
                            <th><i class="fas fa-user"></i> Nombre</th>
                            <th><i class="fas fa-building"></i> Área</th>
                            <th><i class="fas fa-money-bill"></i> Estado</th>
                            <th><i class="fas fa-user-tie"></i> Atendido por</th>
                            <th><i class="fas fa-cogs"></i> Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if (!empty($list)) {
                                foreach ($list as $key => $value) {
                                    // Determinar badge de estado
                                    $estadoBadge = $value->cobrado == 'Pagada' 
                                        ? '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Pagada</span>'
                                        : '<span class="badge badge-warning"><i class="fas fa-clock"></i> Pendiente</span>';
                                    
                                    // Determinar color de etiqueta
                                    $colorEtiqueta = '';
                                    if ($value->etiqueta == 'Blanca') $colorEtiqueta = 'bg-light text-dark border';
                                    elseif ($value->etiqueta == 'Amarilla') $colorEtiqueta = 'bg-warning text-dark';
                                    elseif ($value->etiqueta == 'Roja') $colorEtiqueta = 'bg-danger text-white';
                                    elseif ($value->etiqueta == 'Verde') $colorEtiqueta = 'bg-success text-white';
                                    
                                    echo "
                                        <tr>
                                            <td class='font-weight-bold text-primary'>{$value->folio}</td>
                                            <td class='text-center'>" . date('d/m/Y', strtotime($value->fecha_creada)) . "</td>
                                            <td class='text-center'>" . date('d/m/Y', strtotime($value->fecha_vencido)) . "</td>
                                            <td class='text-center'>
                                                <span class='badge {$colorEtiqueta}'>{$value->etiqueta}</span>
                                            </td>
                                            <td class='text-center'>
                                                " . ($value->etiqueta == 'Blanca' 
                                                    ? "<i class='fas fa-check-circle text-success'></i>" 
                                                    : "-") . "
                                            </td>
                                            <td class='text-center'>{$value->personal}</td>
                                            <td class='text-center'>{$value->id_multado}</td>
                                            <td>{$value->nombre_multado}</td>
                                            <td class='text-center'>{$value->area}</td>
                                            <td class='text-center'>{$estadoBadge}</td>
                                            <td class='text-center'>{$value->atendido}</td>
                                            <td class='text-center'>
                                                <button class='btn btn-info btn-sm' data-folio='{$value->folio}' 
                                                    data-fecha='" . date('Y-m-d', strtotime($value->fecha_vencido)) . "' 
                                                    data-etiqueta='{$value->id_etiqueta}' 
                                                    data-personal='{$value->personal}' 
                                                    data-cobrado='{$value->cobrado}' 
                                                    onclick='editarMulta(this)' 
                                                    title='Editar'>
                                                    <i class='fas fa-edit'></i>
                                                </button>
                                                <button class='btn btn-danger btn-sm' 
                                                    onclick='confirmarEliminar(\"{$value->folio}\")' 
                                                    title='Eliminar'>
                                                    <i class='fas fa-trash'></i>
                                                </button>
                                            </td>
                                        </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='12' class='text-center text-gray-600'><i class='fas fa-inbox'></i> No hay multas registradas</td></tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal para editar multa -->
    <div class="modal fade" id="editarModal" tabindex="-1" role="dialog" aria-labelledby="editarModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                    <h5 class="modal-title" id="editarModalLabel">
                        <i class="fas fa-edit"></i> Editar Multa
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="formEditar">
                        <input type="hidden" id="editFolio" name="folio">
                        
                        <div class="form-group">
                            <label for="editFechaLimite" class="font-weight-bold">
                                <i class="fas fa-calendar"></i> Fecha de Vencimiento
                            </label>
                            <input type="date" class="form-control" id="editFechaLimite" name="fecha_limite" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="editEtiqueta" class="font-weight-bold">
                                    <i class="fas fa-tag"></i> Etiqueta
                                </label>
                                <select class="form-control" id="editEtiqueta" name="etiqueta" required>
                                    <?php foreach ($etiquetas as $etiqueta): ?>
                                        <option value="<?= $etiqueta->id_etiqueta ?>"><?= $etiqueta->nombre ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="editPersonal" class="font-weight-bold">
                                    <i class="fas fa-users"></i> Tipo de Personal
                                </label>
                                <select class="form-control" id="editPersonal" name="tipo_personal" required>
                                    <option value="alumno">Alumno</option>
                                    <option value="profesor">Profesor</option>
                                    <option value="administrativo">Administrativo</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="editTotal" class="font-weight-bold">
                                <i class="fas fa-money-bill-alt"></i> Total a Cobrar
                            </label>
                            <input type="text" class="form-control" id="editTotal" name="total" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="button" class="btn btn-primary" id="btnGuardarEdicion">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->