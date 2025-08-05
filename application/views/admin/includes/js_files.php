<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- jQuery 2.2.0 -->
<script src="<?= base_url(); ?>public/template_components/new/plugins/jQuery/jQuery-2.2.0.min.js"></script>
<!-- Bootstrap 3.3.6 -->
<script src="<?= base_url(); ?>public/template_components/new/bootstrap/js/bootstrap.min.js"></script>
<!-- DataTables -->
<script src="<?= base_url(); ?>public/template_components/new/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url(); ?>public/template_components/new/plugins/datatables/dataTables.bootstrap.min.js"></script>
<!-- AdminLTE App -->
<script src="<?= base_url(); ?>public/template_components/new/dist/js/app.min.js"></script>
<!-- Custom JS -->
<script src="<?= base_url(); ?>public/template_components/custom.js"></script>
<script src="<?= base_url(); ?>public/template_components/angular.js"></script>
<script src="<?= base_url(); ?>public/template_components/module.js"></script>
<!-- JQuery UI AutoComplete -->
<script src="<?= base_url(); ?>public/template_components/jquery-ui.min.js"></script>
<!-- CK Editor -->
<script src="<?= base_url(); ?>public/template_components/ckeditor/ckeditor.js"></script>
<!-- AdminLTE for demo purposes -->
<!---end -->
<script>
  $(function () {
    $("#example1").DataTable();
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false
    });
	CKEDITOR.replace('editor1');
	CKEDITOR.replace('editor2');
  });
</script>