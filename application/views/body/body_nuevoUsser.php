<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('startbootstrap/materialize/css/materialize.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('startbootstrap/css/login.css') ?>">
    <title>nuevoUsser</title>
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
        REGISTRAR NUEVO USUARIO
        </p>
        <div class="content">
        <div class="row">
            <div class="col-12">
                <form action="<?= base_url('login/insert') ?>" method="POST" >
                    <div class="row">
                        <div class="form-group col-12 col-lg-6 col-xl-6 col-md-6">
                            <label for="nombres">Nombres</label>
                            <input type="text" name="nombres" class="form-control" placeholder="Nombres"/>
                        </div>
                        <div class="form-group col-12 col-lg-6 col-xl-6 col-md-6">
                            <label for="apellidos">Apellidos</label>
                            <input type="text" name="apellidos"  class="form-control" placeholder="Apellidos" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-12 col-lg-6 col-xl-6 col-md-6">
                            <label for="username">Nombre de usuario</label>
                            <input type="text" name="username"  class="form-control" placeholder="Alias" />
                        </div>
                        <div class="form-group col-12 col-lg-6 col-xl-6 col-md-6">
                            <label for="password">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Contraseña"/>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        mandar datos
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
 
  
    <script src="<?= base_url('startbootstrap/materialize/js/materialize.min.js') ?>"></script>
    <script>
        M.AutoInit();
    </script>

</body>

</html>














































