<div class="container-fluid col-12 ">
 <div style="clear: both"></div>
    <div class="tam borde " style="height: auto;">
        <div class="imagen ">
            <img src="<?= base_url('startbootstrap/img/utplogo.png') ?>" width="80px"><br>
            <p style="text-align: center"> Departamento de Servicios Bibliotecarios <br>
             "Dr. Erique G. León López"</p>
        </div>
        <div class="info ">
            <p style="float: right;margin-right: 10px;">Folio:<?= $folio ?></p>
            <p style="text-align: center;margin-right: 200px;">Universidad Tecnológica de Puebla <br>
                Departamento de Servcios Bibliotecarios <br>
                DR. Erique G. León López<br>
            </p>

            <p style="text-align: justify; font-size:12px"> 
                ORDEN DE COBRO POR CONCEPTO DE USO DE CADA DE UNIDAD DE MATERIAL DEL CENTRO DE INFORMACIÒN, APARTIR DEL SEXTO DÌA  HÀBIL POR CADA DÌA NATURAL
            </p>
        </div >
    </div>
    <div class="tam borde" style="height: auto;">
        <table border="1" class="tam mitabla">
            <tr>
                <th>
                    Fecha limite de devolución
                    <p><?= $fecha_limite ?></p>
                </th>
                <th>
                    Fecha de devolucion
                    <p><?= $fecha_creada ?></p>
                </th>
                <th>
                    Días de atraso
                    <p><?= $dias_arasados ?></p>
                </th>
            </tr>
            <tr>
                <th colspan="3">Monto economico <?= $monto ?> <?= $montoText ?></th>
            </tr>

        </table>
    </div>
    <div class="tam borde" style="height: auto;">
        <table border="1" class="tam mitabla">
            <tr>
                <th>
                    Materiales
                </th>
                <th>
                    <?= $material1 ?> <br>
                    <?= $material2 ?> <br>

                </th>
            </tr>
            <tr>
                <th colspan="2">
                    <span style="float:left;margin-left: 30px;">
                        Nombre del usuario: <?= $nombre ?>
                    </span>
                    <span style="float: right; margin-right: 30px;"><?= $Tipo_personal ?></span>

                </th>
            </tr>

        </table>
    </div>
    <div class="tam borde" style="height: auto;">
        <table border="1" class="tam mitabla">
            <tr>
                <th>
                    N° de matrícula/ N° de ID: <?= $multado ?>
                </th>
                <th><br><br>
                    <p style="border-top: 1px solid rgb(19, 18, 18);width: 200px;margin: auto;">
                        Firma confirmadad del usuario
                    </p>
                </th>
            </tr>
        </table>
    </div>
    <div class="tam borde" style="height: auto;">
        <table border="1" class="tam mitabla">
            <tr>
                <th>
                    <p>Elaboró</p><br><br><br><br><br>
                    <?php
                    $usuarioName='';
                    if(isset($this->session->userdata('usuario')['id'])){
                        $usuarioName=$this->session->userdata('usuario')['nombre'];
                    }
                    echo $usuarioName;
                    ?>
                </th>
                <th>

                    concilió
                </th>
                <th>
                    Liberación de no adeudo por parte del Módulo de <br>
                     Atenciòn  de Servicios Bibliotecarios
                    <br><br><br><br><br>
                    Nombre,firma,sello
                </th>
            </tr>
        </table>
    </div>
    <div class="tam " style="height: auto;font-size: 12px;">
        <strong>Nota:</strong> Tiene dos días habiles apartir de la fecha de emisiòn para devolver el formato devidamente requisitado
        al Departamento de Servicios Bibliotecarios.
    </div>
    <br>
    <!----->
    <div style="clear: both"></div>
    <div class="tam borde " style="height: auto;">
        <div class="imagen ">
            <img src="<?= base_url('startbootstrap/img/utplogo.png') ?>" width="80px"><br>
            <p style="text-align: center">  Departamento de servicios Bibliotecarios <br>
             "Dr. Erique G. León Lópezz"</p>
        </div>
        <div class="info ">
            <p style="float: right;margin-right: 10px;">Folio:<?= $folio ?></p>
            <p style="text-align: center;margin-right: 200px;">Universidad Tecnológica de Puebla <br>
                 Departamento de Servicios Bibliotecarios <br>
                Dr. Erique G. León López <br>
            </p>

            <p style="text-align: justify; font-size:12px"> 
            ORDEN DE COBRO POR CONCEPTO DE USO DE CADA DE UNIDAD DE MATERIAL DEL CENTRO DE INFORMACIÒN, APARTIR DEL SEXTO DÌA  HÀBIL POR CADA DÌA NATURAL 
            </p>
        </div >
    </div>
    <div class="tam borde" style="height: auto;">
        <table border="1" class="tam mitabla">
            <tr>
                <th>
                    Fecha límite de devolución
                    <p><?= $fecha_limite ?></p>
                </th>
                <th>
                    Fecha de devolución
                    <p><?= $fecha_creada ?></p>
                </th>
                <th>
                    Días de atraso
                    <p><?= $dias_arasados ?></p>
                </th>
            </tr>
            <tr>
                <th colspan="3">Monto Económico <?= $monto ?> <?= $montoText ?></th>
            </tr>

        </table>
    </div>
    <div class="tam borde" style="height: auto;">
        <table border="1" class="tam mitabla">
            <tr>
                <th>
                    Materiales
                </th>
                <th>
                    <?= $material1 ?> <br>
                    <?= $material2 ?> <br>

                </th>
            </tr>
            <tr>
                <th colspan="2">
                    <span style="float:left;margin-left: 30px;">
                        Nombre del usuario: <?= $nombre ?>
                    </span>
                    <span style="float: right; margin-right: 30px;"><?= $Tipo_personal ?></span>

                </th>
            </tr>

        </table>
    </div>
    <div class="tam borde" style="height: auto;">
        <table border="1" class="tam mitabla">
            <tr>
                <th>
                    N° de matrícula/ N° de ID: <?= $multado ?>
                </th>
                <th><br><br>
                    <p style="border-top: 1px solid rgb(19, 18, 18);width: 200px;margin: auto;">
                        Firma conformidad del usuario
                    </p>
                </th>
            </tr>
        </table>
    </div>
    <div class="tam borde" style="height: auto;">
        <table border="1" class="tam mitabla">
            <tr>
                <th>
                    <p>Elaboró</p><br><br><br><br><br>
                    <?php
                    $usuarioName='';
                    if(isset($this->session->userdata('usuario')['id'])){
                        $usuarioName=$this->session->userdata('usuario')['nombre'];
                    }
                    echo $usuarioName;
                    ?>
                </th>
                <th>
                    concilió
                </th>
                <th>
                Liberación de no adeudo por parte del Módulo de <br>
                    Atenciòn de Servicios Bibliotecarios
                    <br><br><br><br><br>
                    Nombre,firma,sello
                </th>                
            </tr>
        </table>
    </div>
    <div class="tam " style="height: auto;font-size: 12px;">
        <strong>Nota:</strong> Tiene dos días habiles apartir de la fecha de emisiòn para devolver el formato devidamente requisitado
        al Departamento de Servicios Bibliotecarios.
    </div>
    <br>
    

    </body>

    <!-- /.container-fluid -->