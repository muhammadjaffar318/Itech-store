<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Admin | Login</title>
  <!-- Tell the browser to be responsive to screen width -->
  <link rel="shortcut icon" href="<?= base_url(); ?>/uploads/logo.png">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="<?= base_url(); ?>public/template_components/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url(); ?>public/template_components/style.css">
  <link rel="stylesheet" href="<?= base_url(); ?>public/template_components/dist/AdminLTE.min.css">
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
</head>
<body class="hold-transition login-page">
<style> html * { font-family:'Montserrat' } </style>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="javascript:void(0);"><b>iTech</b>Prices</a>
  </div>
  <?php if($status = $this->session->flashdata('status')): ?>
        <div class="alert alert-danger" role="alert">
           <strong><?= $status ?></strong> 
                    </div>
<?php endif; ?>
  <?php if($error = $this->session->flashdata('Login_failed')): ?>
        <div class="alert alert-danger" role="alert">
           <strong><?= $error ?></strong> 
                    </div>
                    
<?php endif; ?>
<?php if($attempt = $this->session->flashdata('attempt')): ?>
        <div class="alert alert-danger" role="alert">
           <strong><?= $attempt ?></strong> 
                    </div>
                    
<?php endif; ?>
                    <?php if($status_failed = $this->session->flashdata('status_failed')): ?>
        <div class="alert alert-danger" role="alert">
           <strong><?= $status_failed ?></strong> 
                    </div>
                    <?php endif; ?>
                    <?php if($reCapcha = $this->session->flashdata('reCapcha')) { ?>
             <div class="alert alert-danger alert-dismissible" role="alert">
                   <strong><?php echo $reCapcha ?></strong> 
                            </div>
                            <?php } ?>
  <!-- /.login-logo -->
  <div class="login-box-body">
    <p class="login-box-msg">Sign in to start your session</p>
    <form action="<?= base_url('AdminLogin/login'); ?>" method="post">
      <div class="form-group has-feedback">
        <input type="email" name="email" value="<?= set_value('email'); ?>" class="form-control" placeholder="Email">
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
        <span class="text-danger"><?= form_error('email'); ?></span>
      </div>
      <div class="form-group has-feedback">
        <input type="password" name="pass" class="form-control" placeholder="Password">
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
        <span class="text-danger"><?= form_error('pass'); ?></span>
      </div>
      <div class="g-recaptcha" data-sitekey="6Lcrdj4aAAAAAKCGtmRa9OglBhoBZeW3ApxSTM8Y"></div>
  	<span class="text-danger"><?= form_error('g-recaptcha-response'); ?></span><br>
      <div class="row">
        <div class="col-xs-8">
        <a href="<?= base_url('AdminLogin/forgotPassword'); ?>">Forgot Password?</a> 
        </div>
        <!-- /.col -->
        <div class="col-xs-4">
          <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
        </div>
        <!-- /.col -->
      </div>
    </form>
  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->
</body>
</html>
