<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-plus-circle text-primary"></i> <?= $titulo_seccion ?>
        </h1>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-left-primary animated fadeIn" style="border-left: 0.25rem solid #4e73df !important;">
                    <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-file-invoice-dollar"></i> Información de la Multa
                        </h6>
                        <span class="badge badge-light text-dark">
                            <i class="fas fa-info-circle"></i> Completa todos los campos obligatorios
                        </span>
                    </div>
                    <form id="multasform" method="post" novalidate>
                        <div class="card-body">
                            <!-- Encabezado del Documento -->
                            <div class="row mb-4 pb-4 border-bottom">
                                <div class="col-md-2 text-center">
                                    <img src="<?= base_url('startbootstrap/img/utp.ico') ?>" class="img-fluid rounded shadow-sm" alt="Logo UTP" style="max-width: 80px;">
                                </div>
                                <div class="col-md-8 text-center">
                                    <h5 class="text-primary font-weight-bold mb-0">Universidad Tecnológica de Puebla</h5>
                                    <h6 class="text-muted mb-1">Departamento de Servicios Bibliotecarios</h6>
                                    <h6 class="text-muted mb-0">"Dr. Enrique G. León López"</h6>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="folio" class="font-weight-bold small">
                                            <i class="fas fa-hashtag text-danger"></i> No. de Folio
                                        </label>
                                        <input type="text" name="folio" id="folio" placeholder="Automático" class="form-control form-control-sm font-weight-bold" readonly>
                                        <input type="hidden" value="<?= $id ?>" name="idUsuario" id="idUsuario">
                                    </div>
                                </div>
                            </div>

                            <!-- SECCIÓN 1: FECHAS Y TIPO DE PERSONAL -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="text-primary font-weight-bold mb-3">
                                        <i class="fas fa-calendar"></i> 1. Información de Fechas
                                    </h5>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="fecha_lim_dev" class="font-weight-bold">
                                        <i class="fas fa-calendar-alt text-warning"></i> Fecha de Vencimiento <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="fecha_lim_dev" id="fecha_lim_dev" class="form-control" onchange="diff_fechas()" required>
                                    <div class="invalid-feedback">Seleccione una fecha de vencimiento.</div>
                                </div>
                                <div class="col-md-4 form-group">
									<label for="fecha_dev" class="font-weight-bold">
										<i class="fas fa-calendar-check text-primary"></i> Fecha de Devolución
                                    </label>
                                    <input type="text" value="<?= $fecha ?>" name="fecha_dev" id="fecha_dev" class="form-control bg-light" disabled>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="dias_retraso" class="font-weight-bold">
                                        <i class="fas fa-hourglass-end text-info"></i> Días de Atraso
                                    </label>
                                    <input type="text" name="dias_retraso" id="dias_retraso" class="form-control bg-light font-weight-bold" disabled />
                                </div>
                            </div>

                            <!-- SECCIÓN 2: TIPO DE PERSONAL Y MATERIAL -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="text-primary font-weight-bold mb-3">
                                        <i class="fas fa-user-check"></i> 2. Tipo de Personal y Material
                                    </h5>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="tipo_personal" class="font-weight-bold">
                                        <i class="fas fa-user-tag text-info"></i> Tipo de Personal <span class="text-danger">*</span>
                                    </label>
                                    <select name="tipo_personal" id="tipo_personal" class="form-control select2" onchange="calcularPrecio()" required>
                                        <option disabled selected value="">-- Seleccionar tipo --</option>
                                        <option value="alumno">👨‍🎓 Alumno</option>
                                        <option value="profesor">👨‍🏫 Profesor</option>
                                        <option value="administrativo">💼 Administrativo</option>
                                    </select>
                                    <div class="invalid-feedback">Seleccione el tipo de personal.</div>
                                </div>
                                <div class="col-md-6 form-group">
									<label for="etiqueta" class="font-weight-bold">
										<i class="fas fa-book text-primary"></i> Tipo de Material <span class="text-danger">*</span>
                                    </label>
                                    <select name="etiqueta" id="etiqueta" class="form-control select2" required>
                                        <option disabled selected value="">-- Seleccionar material --</option>
                                        <?php
                                        foreach ($etiquetas as $key => $value) {
                                            echo "<option value='" . $value->id_etiqueta . "'>📚 " . $value->nombre . "</option>";
                                        }
                                        ?>
                                    </select>
                                    <div class="invalid-feedback">Seleccione el tipo de material.</div>
                                </div>
                            </div>

                            <!-- SECCIÓN 3: MONTO -->
                            <div class="row mb-4 p-3 bg-light rounded">
                                <div class="col-12">
                                    <h5 class="text-primary font-weight-bold mb-3">
                                        <i class="fas fa-dollar-sign"></i> 3. Monto Económico
                                    </h5>
                                </div>
                                <div class="col-md-3 form-group">
									<label for="monto_numero" class="font-weight-bold">
										<i class="fas fa-money-bill-alt text-primary"></i> Monto Numérico
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">$</span>
                                        </div>
                                        <input type="text" name="monto_numero" id="monto_numero" class="form-control font-weight-bold text-right" placeholder="0.00" disabled readonly>
                                    </div>
                                </div>
                                <div class="col-md-9 form-group">
                                    <label for="monto_texto" class="font-weight-bold">
                                        <i class="fas fa-font"></i> Monto en Palabras
                                    </label>
                                    <input type="text" name="monto_texto" id="monto_texto" class="form-control" placeholder="Cantidad en texto..." disabled readonly>
                                </div>
                            </div>

							<!-- SECCIÓN 4: DATOS DEL USUARIO -->
							<div class="row mb-4" id="seccion_usuario">
								<!-- Datos del Alumno -->
								<div class="col-12 d-none" id="alumno">
									<div class="card border-left-primary mb-4">
										<div class="card-header bg-light border-left border-left-primary">
											<h6 class="m-0 font-weight-bold text-primary">
												<i class="fas fa-user-graduate"></i> 4. Datos del Estudiante
											</h6>
										</div>
										<div class="card-body">
											<div class="row">
												<div class="col-md-4 form-group">
													<label for="matricula" class="font-weight-bold">
														<i class="fas fa-id-card"></i> Matrícula <span class="text-danger">*</span>
													</label>
													<input type="text" name="matricula" id="matricula" class="form-control" placeholder="Ej: 123456789" pattern="[0-9]{9}" maxlength="9" oninput="get_nombre_alumno()">
													<div class="invalid-feedback">Ingrese una matrícula válida (9 dígitos).</div>
												</div>
												<div class="col-md-4 form-group">
													<label for="alumno_division" class="font-weight-bold">
														<i class="fas fa-sitemap"></i> División <span class="text-danger">*</span>
													</label>
													<select class="select2 form-control" name="alumno_division" id="alumno_division" required>
														<option disabled selected value="">-- Seleccionar división --</option>
														<?php foreach ($divisiones as $key => $valor) {
															echo "<option value='" . $valor->id_division . "'>" . $valor->nombre . "</option>";
														} ?>
													</select>
												</div>
												<div class="col-md-4 form-group">
													<label for="alumno_programa" class="font-weight-bold">
														<i class="fas fa-graduation-cap"></i> Programa Educativo
													</label>
													<select class="select2 form-control" name="alumno_programa" id="alumno_programa">
														<option disabled selected>-- Seleccionar programa --</option>
														<?php foreach ($programas as $key => $valor) {
															echo "<option value='" . $valor->id_programa . "'>" . $valor->nombre . "</option>";
														} ?>
													</select>
												</div>
											</div>
											<div class="row">
												<div class="col-md-4 form-group">
													<label for="app_alumno" class="font-weight-bold">
														<i class="fas fa-user"></i> Apellido Paterno
													</label>
													<input type="text" name="app_alumno" id="app_alumno" class="form-control" placeholder="Apellido Paterno" />
												</div>
												<div class="col-md-4 form-group">
													<label for="apm_alumno" class="font-weight-bold">
														<i class="fas fa-user"></i> Apellido Materno
													</label>
													<input type="text" name="apm_alumno" id="apm_alumno" class="form-control" placeholder="Apellido Materno" />
												</div>
												<div class="col-md-4 form-group">
													<label for="name_alumno" class="font-weight-bold">
														<i class="fas fa-user"></i> Nombre(s)
													</label>
													<input type="text" name="name_alumno" id="name_alumno" class="form-control" placeholder="Nombre(s)" />
												</div>
											</div>
										</div>
									</div>
								</div>

								<!-- Datos del Maestro -->
								<div class="col-12 d-none" id="maestro">
									<div class="card border-left-warning mb-4">
										<div class="card-header bg-light border-left border-left-warning">
											<h6 class="m-0 font-weight-bold text-warning">
												<i class="fas fa-chalkboard-teacher"></i> 4. Datos del Docente
											</h6>
										</div>
										<div class="card-body">
											<div class="row">
												<div class="col-md-4 form-group">
													<label for="id_maestro" class="font-weight-bold">
														<i class="fas fa-hashtag"></i> ID del Docente
													</label>
													<input type="number" name="id_maestro" id="id_maestro" class="form-control" placeholder="ID del docente" />
												</div>
												<div class="col-md-8 form-group">
													<label for="docente_division" class="font-weight-bold">
														<i class="fas fa-sitemap"></i> División
													</label>
													<select class="form-control select2" name="docente_division" id="docente_division">
														<option disabled selected>-- Seleccionar división --</option>
														<?php foreach ($areas as $key => $valor) {
															echo "<option value='" . $valor->id_area . "'>" . $valor->nombre . "</option>";
														} ?>
													</select>
												</div>
											</div>
											<div class="row">
												<div class="col-md-4 form-group">
													<label for="ape_pat_maestro" class="font-weight-bold">
														<i class="fas fa-user"></i> Apellido Paterno
													</label>
													<input type="text" name="ape_pat_maestro" id="ape_pat_maestro" class="form-control" placeholder="Apellido Paterno" />
												</div>
												<div class="col-md-4 form-group">
													<label for="ape_mat_maestro" class="font-weight-bold">
														<i class="fas fa-user"></i> Apellido Materno
													</label>
													<input type="text" name="ape_mat_maestro" id="ape_mat_maestro" class="form-control" placeholder="Apellido Materno" />
												</div>
												<div class="col-md-4 form-group">
													<label for="name_maestro" class="font-weight-bold">
														<i class="fas fa-user"></i> Nombre(s)
													</label>
													<input type="text" name="name_maestro" id="name_maestro" class="form-control" placeholder="Nombre(s)" />
												</div>
											</div>
										</div>
									</div>
								</div>

								<!-- Datos del Administrativo -->
								<div class="col-12 d-none" id="administrativo">
									<div class="card border-left-info mb-4">
										<div class="card-header bg-light border-left border-left-info">
											<h6 class="m-0 font-weight-bold text-info">
												<i class="fas fa-briefcase"></i> 4. Datos del Personal Administrativo
											</h6>
										</div>
										<div class="card-body">
											<div class="row">
												<div class="col-md-4 form-group">
													<label for="id_administrativo" class="font-weight-bold">
														<i class="fas fa-hashtag"></i> ID del Administrativo
													</label>
													<input type="number" name="id_administrativo" id="id_administrativo" class="form-control" placeholder="ID administrativo" />
												</div>
												<div class="col-md-8 form-group">
													<label for="admini_area" class="font-weight-bold">
														<i class="fas fa-building"></i> Área
													</label>
													<select class="form-control select2" name="admini_area" id="admini_area">
														<option disabled selected>-- Seleccionar área --</option>
														<?php foreach ($areas as $key => $valor) {
															echo "<option value='" . $valor->id_area . "'>" . $valor->nombre . "</option>";
														} ?>
													</select>
												</div>
											</div>
											<div class="row">
												<div class="col-md-4 form-group">
													<label for="ape_pat_adminis" class="font-weight-bold">
														<i class="fas fa-user"></i> Apellido Paterno
													</label>
													<input type="text" name="ape_pat_adminis" id="ape_pat_adminis" class="form-control" placeholder="Apellido Paterno" />
												</div>
												<div class="col-md-4 form-group">
													<label for="ape_mat_adminis" class="font-weight-bold">
														<i class="fas fa-user"></i> Apellido Materno
													</label>
													<input type="text" name="ape_mat_adminis" id="ape_mat_adminis" class="form-control" placeholder="Apellido Materno" />
												</div>
												<div class="col-md-4 form-group">
													<label for="name_administrativo" class="font-weight-bold">
														<i class="fas fa-user"></i> Nombre(s)
													</label>
													<input type="text" name="name_administrativo" id="name_administrativo" class="form-control" placeholder="Nombre(s)" />
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>



							<!-- SECCIÓN 5: MATERIALES -->
							<div class="row mb-4">
								<div class="col-12">
									<div class="card shadow-sm">
										<div class="card-header bg-gradient-primary text-white">
											<h6 class="m-0 font-weight-bold">
												<i class="fas fa-boxes"></i> 5. Materiales Entregados de Manera Extemporánea
											</h6>
										</div>
										<div class="card-body">
											<div class="row mb-3">
												<div class="col-12">
													<button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#exampleModalCenter" onclick="clear_inputs();">
														<i class="fas fa-plus-circle"></i> Agregar Material
													</button>
												</div>
											</div>
											<div class="row">
												<div class="col-12">
													<ul class="list-group" id="lista">
														<li class="list-group-item active text-center">
															<i class="fas fa-list"></i> Listado de Materiales
														</li>
													</ul>
												</div>
											</div>
										</div>
									</div>

									<!-- Modal para agregar material -->
									<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
										<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
											<div class="modal-content">
												<div class="modal-header bg-gradient-primary text-white">
													<h5 class="modal-title" id="exampleModalLongTitle">
														<i class="fas fa-book"></i> Agregar Material a la Multa
													</h5>
													<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
														<span aria-hidden="true">&times;</span>
													</button>
												</div>
												<div class="modal-body">
													<input type="hidden" id="articulo1" name="articulo1">
													<input type="hidden" id="articulo2" name="articulo2">

													<div class="form-group">
														<label for="no_inventario" class="font-weight-bold">
															<i class="fas fa-barcode"></i> No. de Inventario del Material <span class="text-danger">*</span>
														</label>
														<select class="form-control" name="no_inventario" id="no_inventario" style="width:100%;" onchange="get_data_inventario()">
															<option disabled selected>-- Seleccionar inventario --</option>
															<?php foreach($inventario as $key => $i){
																echo "<option value='$i->No_inventario'>$i->No_inventario</option>";
															} ?>
														</select>
														<small class="form-text text-muted">
															<a href="<?= base_url('inventario') ?>" class="btn btn-link btn-sm" target="_blank">
																<i class="fas fa-plus"></i> Agregar nuevo material
															</a>
														</small>
													</div>

													<div class="form-group">
														<label for="tipo_material" class="font-weight-bold">
															<i class="fas fa-layer-group"></i> Tipo de Material <span class="text-danger">*</span>
														</label>
														<select name="tipo_material" id="tipo_material" class="form-control">
															<option disabled selected>-- Seleccionar tipo --</option>
															<?php foreach ($materiales as $key => $value) {
																echo "<option value='" . $value->id . "'>" . $value->nombre . "</option>";
															} ?>
														</select>
													</div>

													<hr>
													<h6 class="font-weight-bold mb-3">Descripción del Material</h6>

													<div class="form-group">
														<label for="titulo" class="font-weight-bold">Título</label>
														<input type="text" name="titulo" id="titulo" class="form-control" placeholder="Título del material" disabled>
													</div>

													<div class="form-group">
														<label for="autor" class="font-weight-bold">Autor</label>
														<input type="text" name="autor" id="autor" class="form-control" placeholder="Autor del material" disabled>
													</div>

													<div class="form-group">
														<label for="editorial" class="font-weight-bold">Editorial</label>
														<input type="text" name="editorial" id="editorial" class="form-control" placeholder="Editorial" disabled>
													</div>

													<div class="row">
														<div class="col-md-6 form-group">
															<label for="edicion" class="font-weight-bold">Edición</label>
															<input type="text" name="edicion" id="edicion" class="form-control" placeholder="Edición" disabled>
														</div>
														<div class="col-md-6 form-group">
															<label for="isbn" class="font-weight-bold">ISBN</label>
															<input type="text" name="isbn" id="isbn" class="form-control" placeholder="ISBN" disabled />
														</div>
													</div>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-secondary" onclick="clear_inputs();" data-dismiss="modal">
														<i class="fas fa-times"></i> Cerrar
													</button>
													<button type="button" class="btn btn-primary" onclick="addArticulo()">
														<i class="fas fa-check"></i> Agregar Material
													</button>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- BARRA DE ACCIONES -->
				<div class="card-footer bg-white pt-4 pb-4 border-top border-gray-300">
					<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
						<div>
							<p class="text-muted small mb-0">
								<i class="fas fa-info-circle"></i> Los campos marcados con <span class="text-danger">*</span> son obligatorios
							</p>
						</div>
							<div class="btn-group" role="group">
								<button type="button" class="btn btn-primary btn-lg" onclick="multar(event);" title="Guardar la multa">
									<i class="fas fa-save"></i> Guardar Multa
								</button>
								<button type="button" class="btn btn-secondary btn-lg" onclick="cancelar(event);" title="Cancelar y volver atrás">
									<i class="fas fa-times-circle"></i> Cancelar
								</button>
							</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- /.container-fluid -->