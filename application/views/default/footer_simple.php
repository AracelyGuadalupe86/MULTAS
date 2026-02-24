      </div>
      <!-- End of Main Content -->

      <!-- Footer -->
      <footer class="sticky-footer bg-white">
        <div class="container my-auto">
          <div class="copyright text-center my-auto">
            <span>Derechos reservados &copy; Universidad Tecnológica de Puebla </span>
          </div>
        </div>
      </footer>
      <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

  </div>
  <!-- End of Page Wrapper -->

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!--Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Cerrar sesión</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">¿Estás seguro que deseas cerrar la sesión?</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                <a class="btn btn-primary" href="Login/">Cerrar sesión </a>
            </div>
        </div>
    </div>
</div>

  <!-- Bootstrap core JavaScript-->
  <script src="<?= base_url('startbootstrap/vendor/jquery/jquery.min.js') ?>"></script>
  <script src="<?= base_url('startbootstrap/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

  <!-- Core plugin JavaScript-->
  <script src="<?= base_url('startbootstrap/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>

  <script>
    var base_url = '<?= base_url() ?>';
  </script>

  <!-- Custom scripts for all pages-->
  <script src="<?= base_url('startbootstrap/js/sb-admin-2.min.js') ?>"></script>

  <!-- Page level plugins -->
  <script src="<?= base_url('startbootstrap/vendor/datatables/jquery.dataTables.min.js') ?>"></script>
  <script src="<?= base_url('startbootstrap/vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>

  <!-- Page level custom scripts -->
  <script src="<?= base_url('startbootstrap/js/demo/datatables-demo.js') ?>"></script>

  <!-- select2 -->
  <script src="<?= base_url('startbootstrap/plugins/select2/js/select2.full.min.js') ?>"></script>

  <!--peticiones ajax-->
  <script src="<?= base_url('startbootstrap/js/ajax/alumnos.js') ?>"></script>
  <script src="<?= base_url('startbootstrap/js/ajax/Precios.js') ?>"></script>
  <script src="<?= base_url('startbootstrap/js/ajax/existente.js') ?>"></script>
  <script src="<?= base_url('startbootstrap/js/ajax/inventario.js') ?>"></script>
  <script src="<?= base_url('startbootstrap/js/ajax/multas.js') ?>"></script>
 

  <script src="<?= base_url('startbootstrap/js/toastr.min.js') ?>"></script>
  
  <!--CDN de moment Manejar fechas -->
  <script src="http://momentjs.com/downloads/moment.min.js"></script>
  <!-- iniciamos el select 2 -->
  <script>
      $(function () {
        //Initialize Select2 Elements
        $('.select2').select2();
      })
  </script>
</body>

</html>
