<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php if($title == '') { $title = 'Dashboard'; } ?>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $title; ?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="shortcut icon" href="<?= base_url(); ?>/uploads/logo.png">
  <link rel="stylesheet" href="<?= base_url(); ?>public/template_components/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= base_url(); ?>public/template_components/style.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?= base_url(); ?>public/template_components/new/plugins/datatables/dataTables.bootstrap.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= base_url(); ?>public/template_components/bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url(); ?>public/template_components/dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="<?= base_url(); ?>public/template_components/dist/css/skins/skin-blue.min.css">
  <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
  <!--- JQUERY Autocomplete 
  <link rel="stylesheet" href="<?= base_url(); ?>public/template_components/jquery-ui.min.css">--->
  
  
<script src="https://www.google.com/recaptcha/api.js?render=6LdDj8IUAAAAAEMvslKPBckdaBf4CMeiRJNMHbM6" async defer></script>
<script>
grecaptcha.ready(function() {
    grecaptcha.execute('6LdDj8IUAAAAAEMvslKPBckdaBf4CMeiRJNMHbM6', {action: 'homepage'}).then(function(token) {
       ...
    });
});
</script>
         
</head>