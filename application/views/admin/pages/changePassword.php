<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Manage Password Area
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">New Password</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-3">
        </div>
        <div class="col-md-4">
        <?php if($successPass = $this->session->flashdata('successPass')) { ?>
    
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?php echo $successPass ?></strong> 
                    </div>
                    <?php } ?>
    <?php if($failedPass = $this->session->flashdata('failedPass')) { ?>
     <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?php echo $failedPass ?></strong> 
                    </div>
                    <?php } ?>
          <!-- general form elements -->
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Change Password: </h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form action="<?php echo base_url('Admin/updatePassword'); ?>" method="post" role="form">
              <div class="box-body">
              <div class="col-md-12">
              <?php if(form_error('old')) { echo '<div class="form-group has-error">'; }
			  else { echo '<div class="form-group">'; } ?>
                  <label class="control-label" for="inputError">Old Password:</label>
                  <input type="password" name="old" maxlength="30" class="form-control" id="inputError" placeholder="Enter Old Password">
                  <span class="help-block"><?php echo form_error('old'); ?></span>
                </div>
                </div>
                <div class="col-md-12">
                <?php if(form_error('new')) { echo '<div class="form-group has-error">'; }
			  else { echo '<div class="form-group">'; } ?>
                  <label for="exampleInputEmail1">New Password:</label>
                  <input type="password" name="new" maxlength="30" class="form-control" id="exampleInputEmail1" placeholder="Enter New Password">
                  <span class="help-block"><?php echo form_error('new'); ?></span>
                </div>
                </div>
                <div class="col-md-12">
                 <?php if(form_error('confirm')) { echo '<div class="form-group has-error">'; }
			  else { echo '<div class="form-group">'; } ?>
                  <label for="exampleInputPassword1">Confirm Password:</label>
                  <input type="password" name="confirm" maxlength="20" class="form-control" id="exampleInputPassword1" placeholder="Confirm Your Password">
                  <span class="help-block"><?php echo form_error('confirm'); ?></span>
                </div>
                </div>
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
              <div class="pull-right">
                <button type="reset" class="btn btn-primary">reset</button>
                <button type="submit" name="submit" class="btn btn-primary">Change Password</button>
                </div>
              </div>
            </form>
          </div>
          <!-- /.box -->
        </div>
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>