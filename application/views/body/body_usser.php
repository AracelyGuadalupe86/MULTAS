<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><i class="fas fa-user-edit"></i> <?= $titulo_seccion ?></h1>
    <div class="content">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-edit"></i> Actualizar Información de Usuario</h6>
                    </div>
                    <form id="userForm" novalidate>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-12 col-md-6">
                                    <label for="nombres" class="font-weight-bold"><i class="fas fa-user"></i> Nombres</label>
                                    <input type="text" name="nombres" id="nombres" class="form-control" placeholder="Nombres" required>
                                    <div class="invalid-feedback">Por favor ingrese sus nombres.</div>
                                </div>
                                <div class="form-group col-12 col-md-6">
                                    <label for="apellidos" class="font-weight-bold"><i class="fas fa-user"></i> Apellidos</label>
                                    <input type="text" name="apellidos" id="apellidos" class="form-control" placeholder="Apellidos" required>
                                    <div class="invalid-feedback">Por favor ingrese sus apellidos.</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-12 col-md-6">
                                    <label for="username" class="font-weight-bold"><i class="fas fa-at"></i> Nombre de usuario</label>
                                    <input type="text" name="username" id="username" class="form-control" placeholder="Alias" required>
                                    <div class="invalid-feedback">Por favor ingrese un nombre de usuario.</div>
                                </div>
                                <div class="form-group col-12 col-md-6">
                                    <label for="password" class="font-weight-bold"><i class="fas fa-lock"></i> Nueva Contraseña</label>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Contraseña nueva">
                                    <small class="form-text text-muted">Deje vacío para mantener la contraseña actual.</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <button type="button" id="submitBtn" class="btn btn-primary btn-lg" onclick="updateUser()">
                                <i class="fas fa-save"></i> Actualizar Datos
                            </button>
                            <button type="button" class="btn btn-secondary btn-lg ml-2" onclick="resetForm()">
                                <i class="fas fa-undo"></i> Limpiar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

<script>
function updateUser() {
    const form = document.getElementById('userForm');
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
    }

    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Actualizando...';
    submitBtn.disabled = true;

    const data = {
        nombres: document.getElementById('nombres').value,
        apellidos: document.getElementById('apellidos').value,
        username: document.getElementById('username').value,
        password: document.getElementById('password').value
    };

    $.ajax({
        url: '<?= base_url('login/Update') ?>',
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                notificacion('Usuario actualizado correctamente', 'success');
                resetForm();
            } else {
                notificacion(response.message || 'Error al actualizar', 'error');
            }
        },
        error: function() {
            notificacion('Error de conexión', 'error');
        },
        complete: function() {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    });
}

function resetForm() {
    document.getElementById('userForm').reset();
    document.getElementById('userForm').classList.remove('was-validated');
}
</script>