<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-chart-area text-primary"></i> <?= $titulo_seccion ?>
        </h1>
        <div class="d-flex align-items-center">
            <span class="badge badge-info mr-2">
                <i class="fas fa-filter"></i> Reporte por Área
            </span>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()" title="Imprimir reporte">
                <i class="fas fa-print"></i> Imprimir
            </button>
        </div>
    </div>

  <div class="content">
    <div class="row">
      <div class="col-xs-12 col-lg-6">
        <div class="card shadow-lg border-left-primary animated fadeIn" style="border-left: 0.25rem solid #4e73df !important;">
          <div class="card-header bg-gradient-primary text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-filter"></i> Filtros de Búsqueda
            </h6>
          </div>
          <form action="<?= base_url('informe-area') ?>" method="POST" id="formReporteArea">
            <div class="card-body">
              <div class="row">
                <div class="col-12">
                  <label for="tipo_personal" class="font-weight-bold">
                    <i class="fas fa-user-tag text-info"></i> Tipo de Personal <span class="text-danger">*</span>
                  </label>
                  <select name="tipo_personal" id="tipo_personal" class="form-control select2" onchange="get_areas()" required>
                    <option disabled selected value="">-- Seleccionar tipo --</option>
                    <option value="profesor">👨‍🏫 Profesor</option>
                    <option value="alumno">👨‍🎓 Alumno</option>
                    <option value="administrativo">💼 Administrativo</option>
                  </select>
                </div>
              </div>

              <div class="d-none" id="docente">
                <div class="form-group">
                  <label for="id_division_maestro" class="font-weight-bold">
                    <i class="fas fa-sitemap text-warning"></i> Divisiones <span class="text-danger">*</span>
                  </label>
                  <select class="select2 form-control" name="id_division_maestro" id="id_division_maestro" style="width:100%;" required>
                    <option disabled selected value="">-- Seleccionar división --</option>
                    <?php foreach($areas as $key => $value){
                      echo "<option value='$value->nombre'>$value->nombre</option>";
                    }?>
                  </select>
                </div>
              </div>


              <div class="d-none" id="sadministrativo">
                <div class="form-group">
                  <label for="id_division_maestro" class="font-weight-bold">
                    <i class="fas fa-building text-success"></i> &Aacute;rea <span class="text-danger">*</span>
                  </label>
                  <select class="select2 form-control" name="id_division_maestro" id="id_division_maestro" style="width:100%;" required>
                    <option disabled selected value="">-- Seleccionar área --</option>
                    <?php foreach($areas as $key => $data){
                      echo "<option value='$data->nombre'>$data->nombre</option>";
                    }?>
                  </select>
                </div>
              </div>

              <div class="d-none" id="alumnos">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="id_division" class="font-weight-bold">
                        <i class="fas fa-sitemap text-info"></i> Divisiones <span class="text-danger">*</span>
                      </label>
                      <select class="select2 form-control" name="id_division" id="id_division" style="width:100%;" required>
                        <option disabled selected value="">-- Seleccionar división --</option>
                        <?php foreach($divisiones as $key => $data){
                          echo "<option value='$data->nombre'>$data->nombre</option>";
                        }?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="id_programa" class="font-weight-bold">
                        <i class="fas fa-graduation-cap text-primary"></i> Programa Educativo <span class="text-danger">*</span>
                      </label>
                      <select class="select2 form-control" name="id_programa" id="id_programa" style="width:100%;" required>
                        <option disabled selected value="">-- Seleccionar programa --</option>
                        <?php foreach($programas as $key => $data){
                          echo "<option value='$data->nombre'>$data->nombre</option>";
                        }?>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

            </div>
              <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="small text-muted">
                    <i class="fas fa-info-circle"></i> Los campos marcados con <span class="text-danger">*</span> son obligatorios
                  </div>
                  <div>
                    <button type="button" class="btn btn-outline-secondary btn-sm mr-2" onclick="limpiarFormulario()" title="Limpiar filtros">
                      <i class="fas fa-eraser"></i> Limpiar
                    </button>
                    <button type="submit" class="btn btn-primary btn-lg" title="Generar reporte">
                      <i class="fas fa-search"></i> Buscar
                    </button>
                  </div>
                </div>
              </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <?php
  if($tabla){
    $class = "row";
  }else{
    $class ="row d-none";
  }
  ?>
  <div class="<?=$class?>">
    <div class="col-12">
      <div class="card shadow-lg border-left-success animated fadeIn" style="border-left: 0.25rem solid #1cc88a !important;">
        <div class="card-header bg-gradient-success text-white d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold">
            <i class="fas fa-table"></i> Resultados del Reporte por &Aacute;rea
          </h6>
          <span class="badge badge-light text-dark">
            <i class="fas fa-chart-bar"></i> <?= isset($tabla) ? count($tabla) : 0 ?> registros
          </span>
        </div>
        <div class="card-body">
          <div class="table-responsive">
          <?php
            if(isset($t_usuario)){
              switch($t_usuario){
                case '':
                break;
                case 'alumno':
                  $html = 
                  "
                  <table id='ejemplo' class='table table-striped table-bordered table-hover' style='width:100%'>
                    <thead class='bg-light text-dark'>
                      <tr>
                        <th class='text-center'><i class=\"fas fa-hashtag\"></i> Folio</th>
                        <th class='text-center'><i class=\"fas fa-calendar\"></i> Prestamo</th>
                        <th class='text-center'><i class=\"fas fa-dollar-sign\"></i> Costo</th>
                        <th class='text-center'><i class=\"fas fa-user-tag\"></i> Personal</th>
                        <th class='text-center'><i class=\"fas fa-id-badge\"></i> Multado</th>
                        <th class='text-center'><i class=\"fas fa-user\"></i> Nombre</th>
                        <th class='text-center'><i class=\"fas fa-sitemap\"></i> &Aacute;rea</th>
                        <th class='text-center'><i class=\"fas fa-graduation-cap\"></i> Programa</th>
                        <th class='text-center'><i class=\"fas fa-barcode\"></i> No.</th>
                        <th class='text-center'><i class=\"fas fa-book\"></i> T&iacute;tulo</th>
                        <th class='text-center'><i class=\"fas fa-user-edit\"></i> Autor</th>
                        <th class='text-center'><i class=\"fas fa-building\"></i> Editorial</th>
                        <th class='text-center'><i class=\"fas fa-tag\"></i> Etiqueta</th>
                        <th class='text-center'><i class=\"fas fa-user-check\"></i> Atendio</th>
                      </tr>
                    </thead>
                    <tbody>";
                      foreach($tabla as $key => $value){
                        $html .=
                        "
                          <tr class='hover-row'>
                            <td class='text-center font-weight-bold'>$value->folio</td>
                            <td class='text-center'>$value->fecha_prestamo</td>
                            <td class='text-center text-success font-weight-bold'>$value->precio</td>
                            <td class='text-center'><span class='badge badge-info'>$value->personal</span></td>
                            <td class='text-center'>$value->id_multado</td>
                            <td class='text-center'>$value->nombre_multado</td>
                            <td class='text-center'><span class='badge badge-secondary'>$value->area</span></td>
                            <td class='text-center'><span class='badge badge-primary'>$value->programa</span></td>
                            <td class='text-center'>$value->no_inventario</td>
                            <td class='text-center'>$value->titulo</td>
                            <td class='text-center'>$value->autor</td>
                            <td class='text-center'>$value->editorial</td>
                            <td class='text-center'><span class='badge badge-warning'>$value->etiqueta</span></td>
                            <td class='text-center'><span class='badge badge-success'>$value->atendido</span></td>
                          </tr>
                        ";
                      }
            $html.= "</tbody>
                    <tfoot>
                      <tr>
                        <th class='text-center'><i class=\"fas fa-hashtag\"></i> Folio</th>
                        <th class='text-center'><i class=\"fas fa-calendar\"></i> Prestamo</th>
                        <th class='text-center'><i class=\"fas fa-dollar-sign\"></i> Costo</th>
                        <th class='text-center'><i class=\"fas fa-user-tag\"></i> Personal</th>
                        <th class='text-center'><i class=\"fas fa-id-badge\"></i> Multado</th>
                        <th class='text-center'><i class=\"fas fa-user\"></i> Nombre</th>
                        <th class='text-center'><i class=\"fas fa-sitemap\"></i> &Aacute;rea</th>
                        <th class='text-center' colspan='5'><i class=\"fas fa-info-circle\"></i> Acerca del prestamos</th>
                        <th class='text-center'><i class=\"fas fa-user-check\"></i> Atendio</th>
                      </tr>
                  </tfoot>
                </table>
                  ";
                echo $html;
                break;
                case 'profesor':
                  $html = 
                  "
                  <table id='ejemplo' class='table table-striped table-bordered table-hover' style='width:100%'>
                    <thead class='bg-light text-dark'>
                      <tr>
                        <th class='text-center'><i class=\"fas fa-hashtag\"></i> Folio</th>
                        <th class='text-center'><i class=\"fas fa-calendar\"></i> Prestamo</th>
                        <th class='text-center'><i class=\"fas fa-dollar-sign\"></i> Costo</th>
                        <th class='text-center'><i class=\"fas fa-user-tag\"></i> Personal</th>
                        <th class='text-center'><i class=\"fas fa-id-badge\"></i> Multado</th>
                        <th class='text-center'><i class=\"fas fa-user\"></i> Nombre</th>
                        <th class='text-center'><i class=\"fas fa-sitemap\"></i> Area</th>
                        <th class='text-center'><i class=\"fas fa-barcode\"></i> No.</th>
                        <th class='text-center'><i class=\"fas fa-book\"></i> T&iacute;tulo</th>
                        <th class='text-center'><i class=\"fas fa-user-edit\"></i> Autor</th>
                        <th class='text-center'><i class=\"fas fa-building\"></i> Editorial</th>
                        <th class='text-center'><i class=\"fas fa-tag\"></i> Etiqueta</th>
                        <th class='text-center'><i class=\"fas fa-user-check\"></i> Atendio</th>
                      </tr>
                    </thead>
                    <tbody>";
                      foreach($tabla as $key => $value){
                        $html .=
                        "
                          <tr class='hover-row'>
                            <td class='text-center font-weight-bold'>$value->folio</td>
                            <td class='text-center'>" . date("d/m/Y", strtotime($value->fecha_prestamo)) . "</td>
                            <td class='text-center text-success font-weight-bold'>$value->precio</td>
                            <td class='text-center'><span class='badge badge-info'>$value->personal</span></td>
                            <td class='text-center'>$value->id_multado</td>
                            <td class='text-center'>$value->nombre_multado</td>
                            <td class='text-center'><span class='badge badge-secondary'>$value->area</span></td>
                            <td class='text-center'>$value->no_inventario</td>
                            <td class='text-center'>$value->titulo</td>
                            <td class='text-center'>$value->autor</td>
                            <td class='text-center'>$value->editorial</td>
                            <td class='text-center'><span class='badge badge-warning'>$value->etiqueta</span></td>
                            <td class='text-center'><span class='badge badge-success'>$value->atendido</span></td>
                          </tr>
                        ";
                      }
            $html.= "</tbody>
                    <tfoot>
                      <tr>
                        <th class='text-center'><i class=\"fas fa-hashtag\"></i> Folio</th>
                        <th class='text-center'><i class=\"fas fa-calendar\"></i> Prestamo</th>
                        <th class='text-center'><i class=\"fas fa-dollar-sign\"></i> Costo</th>
                        <th class='text-center'><i class=\"fas fa-user-tag\"></i> Personal</th>
                        <th class='text-center'><i class=\"fas fa-id-badge\"></i> Multado</th>
                        <th class='text-center'><i class=\"fas fa-user\"></i> Nombre</th>
                        <th class='text-center'><i class=\"fas fa-sitemap\"></i> Area</th>
                        <th class='text-center' colspan='5'><i class=\"fas fa-info-circle\"></i> Acerca del prestamos</th>
                        <th class='text-center'><i class=\"fas fa-user-check\"></i> Atendio</th>
                      </tr>
                  </tfoot>
                </table>
                  ";
                echo $html;
                break;
                case 'administrativo':
                  $html = 
                  "
                  <table id='ejemplo' class='table table-striped table-bordered table-hover' style='width:100%'>
                    <thead class='bg-light text-dark'>
                      <tr>
                        <th class='text-center'><i class=\"fas fa-hashtag\"></i> Folio</th>
                        <th class='text-center'><i class=\"fas fa-calendar\"></i> Prestamo</th>
                        <th class='text-center'><i class=\"fas fa-dollar-sign\"></i> Costo</th>
                        <th class='text-center'><i class=\"fas fa-user-tag\"></i> Personal</th>
                        <th class='text-center'><i class=\"fas fa-id-badge\"></i> Multado</th>
                        <th class='text-center'><i class=\"fas fa-user\"></i> Nombre</th>
                        <th class='text-center'><i class=\"fas fa-sitemap\"></i> Area</th>
                        <th class='text-center'><i class=\"fas fa-barcode\"></i> No.</th>
                        <th class='text-center'><i class=\"fas fa-book\"></i> T&iacute;tulo</th>
                        <th class='text-center'><i class=\"fas fa-user-edit\"></i> Autor</th>
                        <th class='text-center'><i class=\"fas fa-building\"></i> Editorial</th>
                        <th class='text-center'><i class=\"fas fa-tag\"></i> Etiqueta</th>
                        <th class='text-center'><i class=\"fas fa-user-check\"></i> Atendio</th>
                      </tr>
                    </thead>
                    <tbody>";
                      foreach($tabla as $key => $value){
                        $html .=
                        "
                          <tr class='hover-row'>
                            <td class='text-center font-weight-bold'>$value->folio</td>
                            <td class='text-center'>" . date("d/m/Y", strtotime($value->fecha_prestamo)) . "</td>
                            <td class='text-center text-success font-weight-bold'>$value->precio</td>
                            <td class='text-center'><span class='badge badge-info'>$value->personal</span></td>
                            <td class='text-center'>$value->id_multado</td>
                            <td class='text-center'>$value->nombre_multado</td>
                            <td class='text-center'><span class='badge badge-secondary'>$value->area</span></td>
                            <td class='text-center'>$value->no_inventario</td>
                            <td class='text-center'>$value->titulo</td>
                            <td class='text-center'>$value->autor</td>
                            <td class='text-center'>$value->editorial</td>
                            <td class='text-center'><span class='badge badge-warning'>$value->etiqueta</span></td>
                            <td class='text-center'><span class='badge badge-success'>$value->atendido</span></td>
                          </tr>
                        ";
                      }
            $html.= "</tbody>
                    <tfoot>
                      <tr>
                        <th class='text-center'><i class=\"fas fa-hashtag\"></i> Folio</th>
                        <th class='text-center'><i class=\"fas fa-calendar\"></i> Prestamo</th>
                        <th class='text-center'><i class=\"fas fa-dollar-sign\"></i> Costo</th>
                        <th class='text-center'><i class=\"fas fa-user-tag\"></i> Personal</th>
                        <th class='text-center'><i class=\"fas fa-id-badge\"></i> Multado</th>
                        <th class='text-center'><i class=\"fas fa-user\"></i> Nombre</th>
                        <th class='text-center'><i class=\"fas fa-sitemap\"></i> Area</th>
                        <th class='text-center' colspan='5'><i class=\"fas fa-info-circle\"></i> Acerca del prestamos</th>
                        <th class='text-center'><i class=\"fas fa-user-check\"></i> Atendio</th>
                      </tr>
                  </tfoot>
                </table>
                  ";
                echo $html;
                break;
              }
            }
          ?>

          </div>
        </div>
      </div>
    </div>
  </div>


</div>

<style>
.hover-row:hover {
    background-color: #f8f9fc !important;
    transform: scale(1.01);
    transition: all 0.2s ease-in-out;
}

.table th {
    border-top: 2px solid #dee2e6 !important;
    font-weight: 600;
    font-size: 0.85rem;
}

.badge {
    font-size: 0.75rem;
    padding: 0.375rem 0.75rem;
}

@media print {
    .no-print {
        display: none !important;
    }
    
    .card-header {
        background-color: #f8f9fc !important;
        color: #5a5c69 !important;
        -webkit-print-color-adjust: exact;
    }
    
    .table {
        font-size: 0.8rem;
    }
    
    .badge {
        border: 1px solid #dee2e6;
        background-color: #f8f9fc !important;
        color: #5a5c69 !important;
        -webkit-print-color-adjust: exact;
    }
}
</style>

<script>
function limpiarFormulario() {
    document.getElementById('formReporteArea').reset();
    document.getElementById('tipo_personal').value = '';
    $('#tipo_personal').trigger('change');
    
    // Ocultar todas las secciones dinámicas
    document.getElementById('docente').classList.add('d-none');
    document.getElementById('sadministrativo').classList.add('d-none');
    document.getElementById('alumnos').classList.add('d-none');
}

// Inicializar select2
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
});
</script>
