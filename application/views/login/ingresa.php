<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('startbootstrap/materialize/css/materialize.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('startbootstrap/css/login.css') ?>">
    <title>Login</title>
</head>
<body>
    <div class="panel">
        <?php
            if(isset($msg)){
                echo "
                <div id='alerta'>
                    <p>$msg</p>
                </div>";
            }
        ?>
        <p id="title">
            Inicio de sesión
        </p>
        <form id="loginForm" novalidate>
            
            <div class="input-field col s12">
                <input id="username" name="username" type="text" class="validate" required>
                <label for="username">Nombre de usuario</label>
                <span class="helper-text" data-error="Campo requerido"></span>
            </div>
            <div class="input-field col s12">
                <input id="password" type="password" name="password" class="validate" required>
                <label for="password">Contraseña</label>
                <span class="helper-text" data-error="Campo requerido"></span>
            </div>
            
            <center>
                <button type="button" id="loginBtn" class="btn boton" onclick="loginUser()">
                        Ingresar
                </button>
                <br>
                </br>
                <a href="<?= base_url('login/registrar') ?>" class="btn boton">Registrar nuevo usuario</a>
            </center>
        </form>
       
    </div>

 
  
    <script src="<?= base_url('startbootstrap/vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('startbootstrap/materialize/js/materialize.min.js') ?>"></script>
    <script>
        M.AutoInit();

        function loginUser() {
            const form = document.getElementById('loginForm');
            if (!form.checkValidity()) {
                M.updateTextFields();
                return;
            }

            const loginBtn = document.getElementById('loginBtn');
            const originalText = loginBtn.innerHTML;
            loginBtn.innerHTML = 'Cargando...';
            loginBtn.disabled = true;

            const data = {
                username: document.getElementById('username').value,
                password: document.getElementById('password').value
            };

            $.ajax({
                url: '<?= base_url('login/verifica') ?>',
                type: 'POST',
                data: data,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        window.location.href = response.redirect || '<?= base_url('multas') ?>';
                    } else {
                        M.toast({html: response.message || 'Error de login', classes: 'red'});
                    }
                },
                error: function() {
                    M.toast({html: 'Error de conexión', classes: 'red'});
                },
                complete: function() {
                    loginBtn.innerHTML = originalText;
                    loginBtn.disabled = false;
                }
            });
        }
    </script>

</body>

</html>