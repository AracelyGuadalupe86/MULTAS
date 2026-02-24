<div class="container-fluid">

	<!-- Page Heading -->
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">
			<i class="fas fa-chart-line"></i> <?= $titulo_seccion ?>
		</h1>
		<div class="btn-group">
			<button class="btn btn-success" id="btnExportExcel" style="display: none;">
				<i class="fas fa-file-excel"></i> Exportar Excel
			</button>
			<button class="btn btn-info" id="btnPrint" style="display: none;">
				<i class="fas fa-print"></i> Imprimir
			</button>
		</div>
	</div>

	<!-- Statistics Cards -->
	<div class="row mb-4" id="statsCards" style="display: none;">
		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-primary shadow h-100 py-2">
				<div class="card-body">
					<div class="row no-gutters align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Multas</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800" id="totalMultas">0</div>
						</div>
						<div class="col-auto">
							<i class="fas fa-file-invoice fa-2x text-gray-300"></i>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-success shadow h-100 py-2">
				<div class="card-body">
					<div class="row no-gutters align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-success text-uppercase mb-1">Pagadas</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800" id="pagadasCount">0</div>
						</div>
						<div class="col-auto">
							<i class="fas fa-check-circle fa-2x text-gray-300"></i>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-danger shadow h-100 py-2">
				<div class="card-body">
					<div class="row no-gutters align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-danger text-uppercase mb-1">No Pagadas</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800" id="noPagadasCount">0</div>
						</div>
						<div class="col-auto">
							<i class="fas fa-times-circle fa-2x text-gray-300"></i>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-warning shadow h-100 py-2">
				<div class="card-body">
					<div class="row no-gutters align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Recaudado</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800" id="totalRecaudado">$0</div>
						</div>
						<div class="col-auto">
							<i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Date Range Filter -->
	<div class="card shadow mb-4">
		<div class="card-header py-3 bg-gradient-primary">
			<h6 class="m-0 font-weight-bold text-white">
				<i class="fas fa-calendar-alt"></i> Selección de Rango de Fechas
			</h6>
		</div>
		<div class="card-body">
			<form action="<?= base_url('informe') ?>" method="post" id="dateRangeForm">
				<div class="row align-items-end">
					<!-- Fecha Inicio -->
					<div class="col-md-3">
						<div class="form-group">
							<label for="yearOne">
								<i class="fas fa-calendar"></i> Año Inicio
							</label>
							<select name="yearOne" id="yearOne" class="form-control" required>
								<option value="">Seleccionar año</option>
								<?php 
								$currentYear = date('Y');
								for($year = $currentYear - 5; $year <= $currentYear + 2; $year++) {
									echo "<option value='$year'".($year == $currentYear ? ' selected' : '').">$year</option>";
								}
								?>
							</select>
						</div>
					</div>

					<div class="col-md-3">
						<div class="form-group">
							<label for="mesOne">
								<i class="fas fa-calendar-day"></i> Mes Inicio
							</label>
							<select name="mesOne" id="mesOne" class="form-control" required>
								<option value="">Seleccionar mes</option>
								<option value="1">Enero</option>
								<option value="2">Febrero</option>
								<option value="3">Marzo</option>
								<option value="4">Abril</option>
								<option value="5">Mayo</option>
								<option value="6">Junio</option>
								<option value="7">Julio</option>
								<option value="8">Agosto</option>
								<option value="9">Septiembre</option>
								<option value="10">Octubre</option>
								<option value="11">Noviembre</option>
								<option value="12">Diciembre</option>
							</select>
						</div>
					</div>

					<!-- Fecha Fin -->
					<div class="col-md-3">
						<div class="form-group">
							<label for="yearTwo">
								<i class="fas fa-calendar"></i> Año Fin
							</label>
							<select name="yearTwo" id="yearTwo" class="form-control" required>
								<option value="">Seleccionar año</option>
								<?php 
								for($year = $currentYear - 5; $year <= $currentYear + 2; $year++) {
									echo "<option value='$year'".($year == $currentYear ? ' selected' : '').">$year</option>";
								}
								?>
							</select>
						</div>
					</div>

					<div class="col-md-3">
						<div class="form-group">
							<label for="mesTwo">
								<i class="fas fa-calendar-day"></i> Mes Fin
							</label>
							<select name="mesTwo" id="mesTwo" class="form-control" required>
								<option value="">Seleccionar mes</option>
								<option value="1">Enero</option>
								<option value="2">Febrero</option>
								<option value="3">Marzo</option>
								<option value="4">Abril</option>
								<option value="5">Mayo</option>
								<option value="6">Junio</option>
								<option value="7">Julio</option>
								<option value="8">Agosto</option>
								<option value="9">Septiembre</option>
								<option value="10">Octubre</option>
								<option value="11">Noviembre</option>
								<option value="12">Diciembre</option>
							</select>
						</div>
					</div>
				</div>

				<div class="row mt-3">
					<div class="col-md-6">
						<div class="btn-group" role="group">
							<button type="submit" class="btn btn-primary">
								<i class="fas fa-search"></i> Generar Informe
							</button>
							<button type="button" class="btn btn-secondary" id="btnReset">
								<i class="fas fa-redo"></i> Limpiar
							</button>
						</div>
					</div>
					<div class="col-md-6 text-right">
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="checkbox" id="quickRange1">
							<label class="form-check-label" for="quickRange1">Último mes</label>
						</div>
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="checkbox" id="quickRange3">
							<label class="form-check-label" for="quickRange3">Últimos 3 meses</label>
						</div>
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="checkbox" id="quickRange6">
							<label class="form-check-label" for="quickRange6">Últimos 6 meses</label>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>

	<!-- Results Table -->
	<div class="card shadow" id="resultsCard" style="display: none;">
		<div class="card-header py-3 d-flex justify-content-between align-items-center">
			<h6 class="m-0 font-weight-bold text-primary">
				<i class="fas fa-table"></i> Resultados del Informe
			</h6>
			<div class="d-flex align-items-center">
				<span class="text-muted mr-2">Período:</span>
				<span class="badge badge-info" id="periodRange">-</span>
			</div>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table id="informeTable" class="table table-hover table-striped table-bordered" style="width:100%">
					<thead class="thead-dark">
						<tr>
							<th class="text-center" style="width: 80px;">
								<i class="fas fa-hashtag"></i> Folio
							</th>
							<th>
								<i class="fas fa-calendar"></i> Fecha
							</th>
							<th class="text-right" style="width: 100px;">
								<i class="fas fa-dollar-sign"></i> Monto
							</th>
							<th>
								<i class="fas fa-user"></i> Nombre
							</th>
							<th class="text-center" style="width: 100px;">
								<i class="fas fa-info-circle"></i> Status
							</th>
							<th>
								<i class="fas fa-user-tie"></i> Atendido por
							</th>
						</tr>
					</thead>
					<tbody>
						<?php if ($tabla && !empty($tabla)): ?>
							<?php 
							$totalMonto = 0;
							$totalPagadas = 0;
							$totalNoPagadas = 0;
							foreach ($tabla as $item): 
								$totalMonto += $item->monto;
								if ($item->status === 'pagada') {
									$totalPagadas++;
								} else {
									$totalNoPagadas++;
								}
							?>
								<tr>
									<td class="text-center font-weight-bold"><?= $item->folio ?></td>
									<td><?= date("d/m/Y", strtotime($item->fecha_creada)) ?></td>
									<td class="text-right font-weight-bold">$<?= number_format($item->monto, 2) ?></td>
									<td><?= htmlspecialchars($item->nombre) ?></td>
									<td class="text-center">
										<?php if ($item->status === 'pagada'): ?>
											<span class="badge badge-success">
												<i class="fas fa-check"></i> Pagada
											</span>
										<?php else: ?>
											<span class="badge badge-danger">
												<i class="fas fa-times"></i> No Pagada
											</span>
										<?php endif; ?>
									</td>
									<td><?= $item->atendido ?: '<span class="text-muted">Sin asignar</span>' ?></td>
								</tr>
							<?php endforeach; ?>
						<?php else: ?>
							<tr>
								<td colspan="6" class="text-center text-muted">
									<i class="fas fa-info-circle"></i> No hay datos para mostrar
								</td>
							</tr>
						<?php endif; ?>
					</tbody>
					<?php if ($tabla && !empty($tabla)): ?>
					<tfoot class="bg-light">
						<tr class="font-weight-bold">
							<th colspan="2" class="text-right">TOTALES:</th>
							<th class="text-right">$<?= number_format($totalMonto, 2) ?></th>
							<th><?= count($tabla) ?> multas</th>
							<th colspan="2">
								<span class="badge badge-success mr-1"><?= $totalPagadas ?> pagadas</span>
								<span class="badge badge-danger"><?= $totalNoPagadas ?> no pagadas</span>
							</th>
						</tr>
					</tfoot>
					<?php endif; ?>
				</table>
			</div>
		</div>
	</div>

</div>

<!-- Enhanced JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const currentYear = new Date().getFullYear();
    const currentMonth = new Date().getMonth() + 1;
    
    // Quick range selectors
    document.getElementById('quickRange1').addEventListener('change', function() {
        if (this.checked) {
            setQuickRange(1);
            document.querySelectorAll('[id^="quickRange"]').forEach(cb => {
                if (cb.id !== 'quickRange1') cb.checked = false;
            });
        }
    });

    document.getElementById('quickRange3').addEventListener('change', function() {
        if (this.checked) {
            setQuickRange(3);
            document.querySelectorAll('[id^="quickRange"]').forEach(cb => {
                if (cb.id !== 'quickRange3') cb.checked = false;
            });
        }
    });

    document.getElementById('quickRange6').addEventListener('change', function() {
        if (this.checked) {
            setQuickRange(6);
            document.querySelectorAll('[id^="quickRange"]').forEach(cb => {
                if (cb.id !== 'quickRange6') cb.checked = false;
            });
        }
    });

    function setQuickRange(months) {
        let startMonth = currentMonth - months + 1;
        let startYear = currentYear;
        
        if (startMonth <= 0) {
            startMonth += 12;
            startYear--;
        }
        
        document.getElementById('yearOne').value = startYear;
        document.getElementById('mesOne').value = startMonth;
        document.getElementById('yearTwo').value = currentYear;
        document.getElementById('mesTwo').value = currentMonth;
    }

    // Reset button
    document.getElementById('btnReset').addEventListener('click', function() {
        document.getElementById('dateRangeForm').reset();
        document.querySelectorAll('[id^="quickRange"]').forEach(cb => cb.checked = false);
    });

    // Show results and stats if data exists
    <?php if ($tabla && !empty($tabla)): ?>
        document.getElementById('resultsCard').style.display = 'block';
        document.getElementById('statsCards').style.display = 'flex';
        document.getElementById('btnExportExcel').style.display = 'inline-block';
        document.getElementById('btnPrint').style.display = 'inline-block';
        
        // Update stats
        const totalMultas = <?= count($tabla) ?>;
        const pagadas = <?= $totalPagadas ?>;
        const noPagadas = <?= $totalNoPagadas ?>;
        const totalMonto = <?= $totalMonto ?>;
        
        document.getElementById('totalMultas').textContent = totalMultas;
        document.getElementById('pagadasCount').textContent = pagadas;
        document.getElementById('noPagadasCount').textContent = noPagadas;
        document.getElementById('totalRecaudado').textContent = '$' + totalMonto.toFixed(2);
        
        // Set period range
        const yearOne = <?= $this->input->post('yearOne') ?>;
        const mesOne = <?= $this->input->post('mesOne') ?>;
        const yearTwo = <?= $this->input->post('yearTwo') ?>;
        const mesTwo = <?= $this->input->post('mesTwo') ?>;
        
        const monthNames = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 
                           'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        
        document.getElementById('periodRange').textContent = 
            `${monthNames[mesOne-1]} ${yearOne} - ${monthNames[mesTwo-1]} ${yearTwo}`;
    <?php endif; ?>

    // Export to Excel
    document.getElementById('btnExportExcel').addEventListener('click', function() {
        exportTableToExcel('informeTable', 'informe_multas');
    });

    // Print functionality
    document.getElementById('btnPrint').addEventListener('click', function() {
        window.print();
    });
});

function exportTableToExcel(tableId, fileName) {
    let table = document.getElementById(tableId);
    let htmlContent = table.outerHTML;
    
    // Create a temporary blob
    let blob = new Blob([htmlContent], { type: 'application/vnd.ms-excel' });
    let url = URL.createObjectURL(blob);
    
    // Create download link
    let a = document.createElement('a');
    a.href = url;
    a.download = fileName + '.xls';
    a.click();
    
    // Clean up
    URL.revokeObjectURL(url);
}
</script>

<style>
@media print {
    .no-print {
        display: none !important;
    }
    
    .card {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
    }
    
    .btn-group {
        display: none !important;
    }
}
</style>