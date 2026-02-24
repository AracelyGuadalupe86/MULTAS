<div class="container-fluid">

	<!-- Page Heading -->
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">
			<i class="fas fa-books"></i> <?= $titulo_seccion ?>
		</h1>
		<button class="d-none d-sm-inline-block btn btn-primary shadow-sm" 
				data-toggle="modal" data-target="#inventarioModal" onclick="clear_inputs();">
			<i class="fas fa-plus fa-sm text-white-50"></i> Agregar Material
		</button>
	</div>

	<!-- Statistics Cards -->
	<div class="row mb-4">
		<!-- Card 1: Total Materials -->
		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-primary shadow h-100 py-2">
				<div class="card-body">
					<div class="row no-gutters align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Materiales</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800" id="totalMateriales"><?= $total_inventarios ?></div>
						</div>
						<div class="col-auto">
							<i class="fas fa-books fa-2x text-gray-300"></i>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Card 2: Available Materials -->
		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-success shadow h-100 py-2">
				<div class="card-body">
					<div class="row no-gutters align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-success text-uppercase mb-1">Disponibles</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800" id="availableCount"><?= $total_inventarios ?></div>
						</div>
						<div class="col-auto">
							<i class="fas fa-check-circle fa-2x text-gray-300"></i>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Card 3: Categories -->
		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-info shadow h-100 py-2">
				<div class="card-body">
					<div class="row no-gutters align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-info text-uppercase mb-1">Editoriales</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800" id="publisherCount">0</div>
						</div>
						<div class="col-auto">
							<i class="fas fa-building fa-2x text-gray-300"></i>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Card 4: Last Updated -->
		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-warning shadow h-100 py-2">
				<div class="card-body">
					<div class="row no-gutters align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Actualizado</div>
							<div class="h6 mb-0 font-weight-bold text-gray-800" id="lastUpdate">Ahora</div>
						</div>
						<div class="col-auto">
							<i class="fas fa-clock fa-2x text-gray-300"></i>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Filters and Actions Panel -->
	<div class="card shadow mb-4">
		<div class="card-header py-3 bg-gradient-primary">
			<h6 class="m-0 font-weight-bold text-white">
				<i class="fas fa-filter"></i> Filtros y Acciones
			</h6>
		</div>
		<div class="card-body">
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<label for="globalSearch"><i class="fas fa-search"></i> Búsqueda Global</label>
						<input type="text" class="form-control" id="globalSearch" 
							   placeholder="Buscar por título, autor, editorial, ISBN..." autocomplete="off">
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<label for="filterPublisher"><i class="fas fa-building"></i> Editorial</label>
						<select class="form-control" id="filterPublisher">
							<option value="">Todas las editoriales</option>
						</select>
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<label>&nbsp;</label>
						<div class="btn-group w-100" role="group">
							<button class="btn btn-success" id="btnExport">
								<i class="fas fa-file-excel"></i> Excel
							</button>
							<button class="btn btn-info" id="btnRefresh">
								<i class="fas fa-sync-alt"></i> Actualizar
							</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Data Table -->
	<div class="card shadow">
		<div class="card-header py-3 d-flex justify-content-between align-items-center">
			<h6 class="m-0 font-weight-bold text-primary">
				<i class="fas fa-table"></i> Catálogo de Materiales
			</h6>
			<div class="d-flex align-items-center">
				<span class="text-muted mr-2">Mostrando:</span>
				<span class="badge badge-primary" id="showingCount">0</span>
				<span class="text-muted ml-2 mr-2">de</span>
				<span class="badge badge-secondary" id="totalCount">0</span>
			</div>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table id="tablaInventario" class="table table-hover table-striped table-bordered" style="width:100%">
					<thead class="thead-dark">
						<tr>
							<th class="text-center" style="width: 80px;">
								<i class="fas fa-hashtag"></i> No. Inv
							</th>
							<th>
								<i class="fas fa-book"></i> Título
							</th>
							<th>
								<i class="fas fa-pen-fancy"></i> Autor
							</th>
							<th>
								<i class="fas fa-building"></i> Editorial
							</th>
							<th class="text-center" style="width: 100px;">
								<i class="fas fa-calendar"></i> Edición
							</th>
							<th class="text-center" style="width: 120px;">
								<i class="fas fa-barcode"></i> ISBN
							</th>
							<th class="text-center" style="width: 120px;">
								<i class="fas fa-cogs"></i> Acciones
							</th>
						</tr>
					</thead>
					<tbody id="cuerpo">
					</tbody>
				</table>
			</div>
		</div>
	</div>

</div>

<!-- Modal for Add/Edit -->
<div class="modal fade" id="inventarioModal" tabindex="-1" role="dialog" aria-labelledby="inventarioModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header bg-gradient-primary text-white">
				<h5 class="modal-title" id="inventarioModalLabel">
					<i class="fas fa-books"></i> <span id="modalTitle">Agregar Material</span>
				</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<input type="hidden" id="inventario_id_edit" name="inventario_id_edit">
				
				<form id="inventarioForm">
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="no_inventario"><strong><i class="fas fa-hashtag"></i> No. Inventario *</strong></label>
								<input class="form-control" name="no_inventario" id="no_inventario" 
									   placeholder="INV-2026-001" required>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label for="edicion"><strong><i class="fas fa-calendar"></i> Edición</strong></label>
								<input type="text" name="edicion" id="edicion" class="form-control" 
									   placeholder="Primera, Segunda...">
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label for="isbn"><strong><i class="fas fa-barcode"></i> ISBN</strong></label>
								<input type="text" name="isbn" id="isbn" class="form-control" 
									   placeholder="978-0-00-000000-0">
							</div>
						</div>
					</div>

					<div class="form-group">
						<label for="titulo"><strong><i class="fas fa-book"></i> Título *</strong></label>
						<input type="text" name="titulo" id="titulo" class="form-control" 
							   placeholder="Nombre del libro o material" required>
					</div>

					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label for="autor"><strong><i class="fas fa-pen"></i> Autor *</strong></label>
								<input type="text" name="autor" id="autor" class="form-control" 
									   placeholder="Nombre del autor" required>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label for="editorial"><strong><i class="fas fa-building"></i> Editorial *</strong></label>
								<input type="text" name="editorial" id="editorial" class="form-control" 
									   placeholder="Nombre de la editorial" required>
							</div>
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="clear_inputs();">
					<i class="fas fa-times"></i> Cancelar
				</button>
				<button type="button" class="btn btn-primary" id="btn_inventario_action" onclick="guardarInventario(event)">
					<i class="fas fa-save"></i> <span id="saveButtonText">Guardar Material</span>
				</button>
			</div>
		</div>
	</div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header bg-danger text-white">
				<h5 class="modal-title">
					<i class="fas fa-exclamation-triangle"></i> Confirmar Eliminación
				</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Está seguro que desea eliminar este material del inventario?</p>
				<p><strong>No. Inventario:</strong> <span id="deleteNoInv"></span></p>
				<p><strong>Título:</strong> <span id="deleteTitle"></span></p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">
					<i class="fas fa-times"></i> Cancelar
				</button>
				<button type="button" class="btn btn-danger" id="confirmDelete">
					<i class="fas fa-trash"></i> Eliminar
				</button>
			</div>
		</div>
	</div>
</div>

<!-- Enhanced Script for DataTables -->
<script>
var tablaInventario;
var base_url = '<?= base_url() ?>';

document.addEventListener('DOMContentLoaded', function() {
	// Inicializar DataTables con configuración mejorada
	tablaInventario = $('#tablaInventario').DataTable({
		processing: true,
		serverSide: true,
		ajax: {
			url: base_url + 'inventario/get_inventario_datatable',
			type: 'POST',
			error: function(xhr, error, code) {
				console.error('DataTables error:', xhr.responseText);
				$('#tablaInventario tbody').html(`
					<tr>
						<td colspan="7" class="text-center text-danger">
							<i class="fas fa-exclamation-triangle"></i> 
							Error al cargar datos: ${xhr.status} ${xhr.statusText}
							<br><small>Verifique que haya iniciado sesión</small>
						</td>
					</tr>
				`);
			}
		},
		columns: [
			{ 
				data: 'No_inventario',
				className: 'text-center font-weight-bold'
			},
			{ 
				data: 'Titulo',
				render: function(data, type, row) {
					return `<strong>${data}</strong>`;
				}
			},
			{ data: 'Autor' },
			{ data: 'Editorial' },
			{ 
				data: 'Edicion_Anio',
				className: 'text-center',
				render: function(data) {
					return data || '<span class="text-muted">N/A</span>';
				}
			},
			{ 
				data: 'ISBN',
				className: 'text-center',
				render: function(data) {
					return data || '<span class="text-muted">N/A</span>';
				}
			},
			{
				data: null,
				orderable: false,
				searchable: false,
				className: 'text-center',
				render: function(data, type, row) {
					return `<div class="btn-group" role="group">
						<button class="btn btn-sm btn-primary btn-editar" 
								data-inv="${row.No_inventario}" 
								data-title="${row.Titulo}"
								title="Editar" type="button">
							<i class="fas fa-edit"></i>
						</button>
						<button class="btn btn-sm btn-danger btn-eliminar" 
								data-inv="${row.No_inventario}"
								data-title="${row.Titulo}"
								title="Eliminar" type="button">
							<i class="fas fa-trash"></i>
						</button>
					</div>`;
				}
			}
		],
		order: [[0, 'asc']],
		pageLength: 25,
		lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
		responsive: true,
		dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
		language: {
			"sEmptyTable": "No hay datos disponibles en la tabla",
			"sInfo": "Mostrando _START_ a _END_ de _TOTAL_ materiales",
			"sInfoEmpty": "Mostrando 0 a 0 de 0 materiales",
			"sInfoFiltered": "(filtrado de _MAX_ materiales en total)",
			"sInfoPostFix": "",
			"sInfoThousands": ",",
			"sLengthMenu": "Mostrar _MENU_ materiales",
			"sLoadingRecords": '<i class="fas fa-spinner fa-spin"></i> Cargando...',
			"sProcessing": '<i class="fas fa-spinner fa-spin"></i> Procesando...',
			"sSearch": "Buscar:",
			"sZeroRecords": "No se encontraron resultados",
			"oPaginate": {
				"sFirst": "Primero",
				"sLast": "Último",
				"sNext": "Siguiente",
				"sPrevious": "Anterior"
			},
			"oAria": {
				"sSortAscending": ": Activar para ordenar la columna de manera ascendente",
				"sSortDescending": ": Activar para ordenar la columna de manera descendente"
			}
		},
		initComplete: function(settings, json) {
			// Actualizar contadores cuando se carga la tabla
			updateCounters();
		},
		drawCallback: function(settings) {
			// Actualizar contadores cuando se cambia de página o se filtra
			updateCounters();
		}
	});

	// Búsqueda global personalizada
	$('#globalSearch').on('keyup', function() {
		tablaInventario.search($(this).val()).draw();
	});

	// Botón de refrescar
	$('#btnRefresh').on('click', function() {
		tablaInventario.ajax.reload(null, false);
		updateLastUpdate();
	});

	// Botón de exportar
	$('#btnExport').on('click', function() {
		exportToExcel();
	});

	// Función para actualizar contadores
	function updateCounters() {
		var info = tablaInventario.page.info();
		$('#showingCount').text(info.recordsDisplay);
		$('#totalCount').text(info.recordsTotal);
		$('#totalMateriales').text(info.recordsTotal);
		$('#availableCount').text(info.recordsTotal);
	}

	// Función para actualizar última actualización
	function updateLastUpdate() {
		var now = new Date();
		$('#lastUpdate').text('Hace unos segundos');
	}

	// Función para exportar a Excel
	function exportToExcel() {
		window.location.href = base_url + 'inventario/export_to_excel';
	}
});

// Función para limpiar inputs
function clear_inputs() {
	$('#inventarioForm')[0].reset();
	$('#inventario_id_edit').val('');
	$('#modalTitle').text('Agregar Material');
	$('#saveButtonText').text('Guardar Material');
}

// Función para guardar inventario
function guardarInventario(event) {
	event.preventDefault();
	
	var formData = {
		no_inventario: $('#no_inventario').val(),
		titulo: $('#titulo').val(),
		autor: $('#autor').val(),
		editorial: $('#editorial').val(),
		edicion: $('#edicion').val(),
		isbn: $('#isbn').val()
	};

	var isEdit = $('#inventario_id_edit').val() !== '';
	var url = isEdit ? base_url + 'inventario/update' : base_url + 'inventario/inventario';
	
	$.ajax({
		url: url,
		type: 'POST',
		data: formData,
		dataType: 'json',
		success: function(response) {
			if (response.tipo === 'success') {
				$('#inventarioModal').modal('hide');
				tablaInventario.ajax.reload(null, false);
				showNotification(response.msg, 'success');
			} else {
				showNotification(response.msg, 'error');
			}
		},
		error: function() {
			showNotification('Error en la comunicación con el servidor', 'error');
		}
	});
}

// Función para mostrar notificaciones
function showNotification(message, type) {
	var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
	var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
	
	var notification = `
		<div class="alert ${alertClass} alert-dismissible fade show" role="alert">
			<i class="fas ${icon}"></i> ${message}
			<button type="button" class="close" data-dismiss="alert">
				<span>&times;</span>
			</button>
		</div>
	`;
	
	$('.container-fluid').prepend(notification);
	setTimeout(function() {
		$('.alert').alert('close');
	}, 5000);
}
</script>

<!-- Manejadores de eventos para botones de DataTables -->
<script src="<?= base_url('startbootstrap/js/ajax/inventario_datatable_handlers.js') ?>"></script>