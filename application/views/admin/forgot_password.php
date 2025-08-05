<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Admin | Forgot Password</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="<?= base_url(); ?>public/template_components/style.css">
  <link rel="stylesheet" href="<?= base_url(); ?>public/template_components/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url(); ?>public/template_components/dist/AdminLTE.min.css">
  <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
</head>
<body class="hold-transition login-page">
<style> html * { font-family:'Montserrat' } </style>
<div class="login-box">
  <div class="login-logo">
    <a href="javascript:void(0);"><b>Forgot</b>Password</a>
  </div>
  <?php if($Login_failed = $this->session->flashdata('Login_failed')): ?>
        <div class="alert alert-danger" role="alert">
           <strong><?= $Login_failed ?></strong> 
                    </div>
<?php endif; ?>
<?php if($Verification_Failed = $this->session->flashdata('Verification_Failed')): ?>
        <div class="alert alert-danger" role="alert">
           <strong><?= $Verification_Failed ?></strong> 
                    </div>
<?php endif; ?>
<?php if($Verification_success = $this->session->flashdata('Verification_success')): ?>
        <div class="alert alert-success" role="alert">
           <strong><?= $Verification_success ?></strong> 
                    </div>
<?php endif; ?>
<?php if($not_send = $this->session->flashdata('not_send')): ?>
        <div class="alert alert-success" role="alert">
           <strong><?= $not_send ?></strong> 
                    </div>
<?php endif; ?>
<?php if($email_failed = $this->session->flashdata('email_failed')): ?>
        <div class="alert alert-danger" role="alert">
           <strong><?= $email_failed ?></strong> 
                    </div>
<?php endif; ?>
  <!-- /.login-logo -->
  <div class="login-box-body">
    <p class="login-box-msg">Forgot Password</p>

    <form action="<?= base_url('AdminLogin/checkEmail'); ?>" method="post">
      <div class="form-group has-feedback">
        <input type="email" name="email" value="<?= set_value('email'); ?>" class="form-control" placeholder="Email">
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
        <span class="text-danger"><?= form_error('email'); ?></span>
      </div>
      <div class="row">
        <div class="col-xs-7">
        <label>Login?</label><a href="<?= base_url('AdminLogin/login'); ?>">Click Here </a>
        </div>
        <!-- /.col -->
        <div class="col-xs-5">
          <button type="submit" class="btn btn-primary btn-block btn-flat">Send Email</button>
        </div>
        <!-- /.col -->
      </div>
    </form>
  </div>
  <!-- /.login-box-body -->
</div>
</body>
</html>
