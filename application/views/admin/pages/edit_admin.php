<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Update Admin Info
        <small>Preview</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Edit Admin</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <div class="row">
      <div class="col-md-2">
      </div>
        <!-- left column -->
        <div class="col-md-8">
          <!-- general form elements -->
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Update Admin Info: </h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <?php
			foreach($edit as $row) {
			 ?>
            <form action="<?php echo base_url('Admin/updateAdmin'); ?>" method="post" role="form">
              <div class="box-body">
              <div class="col-md-6">
              <?php if(form_error('name')) { echo '<div class="form-group has-error">'; }
			  else { echo '<div class="form-group">'; } ?>
                  <label for="exampleInputEmail1">Admin Name:</label>
                   <input type="hidden" name="id" class="form-control" value="<?php echo $row['id']; ?>" id="exampleInputEmail1" placeholder="Enter id">
                  <input type="text" name="name" maxlength="30" class="form-control input-lg" value="<?php echo $row['name']; ?>" id="exampleInputName1" placeholder="Enter name">
                  <span class="help-block"><?php echo form_error('name'); ?></span>
                </div>
                </div>
                <div class="col-md-6">
                <?php if(form_error('email')) { echo '<div class="form-group has-error">'; }
			  else { echo '<div class="form-group">'; } ?>
                  <label for="exampleInputEmail1">Email address:</label>
                  <input type="email" name="email" maxlength="30" class="form-control input-lg" value="<?php echo $row['email']; ?>" id="exampleInputEmail1" placeholder="Enter email">
                  <span class="help-block"><?php echo form_error('email'); ?></span>
                </div>
                </div>
                <div class="col-md-6">
                <?php if(form_error('contact')) { echo '<div class="form-group has-error">'; }
			  else { echo '<div class="form-group">'; } ?>
                  <label for="exampleInputPassword1">Admin Contact:</label>
                  <input type="number" name="contact" maxlength="13" class="form-control input-lg" value="<?php echo $row['contact']; ?>" id="exampleInputContact1" placeholder="Contact">
                  <span class="help-block"><?php echo form_error('contact'); ?></span>
                </div>
                </div>
                <div class="col-md-6">
                 <?php if(form_error('address')) { echo '<div class="form-group has-error">'; }
			  else { echo '<div class="form-group">'; } ?>
                  <label for="exampleInputPassword1">Admin Address:</label>
                  <textarea type="text" name="address" maxlength="200" rows="3" class="form-control input-lg" id="exampleInputAddress1" placeholder="Address Bar" value="<?php echo $row['address']; ?>"><?php echo $row['address']; ?></textarea>
                  <span class="help-block"><?php echo form_error('address'); ?></span>
                </div>
                </div>
                <div class="col-md-4">
                </div>
              </div> <?php } ?>
              <!-- /.box-body -->

              <div class="box-footer">
              <div class="pull-right">
                <button type="submit" name="submit" class="fa fa-refresh btn btn-primary btn-lg"> Update</button>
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