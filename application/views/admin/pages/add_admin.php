<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Add Admin
        <small>Preview</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">New Admin</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-2">
        </div>
        <div class="col-md-7">
        <?php if($msg = $this->session->flashdata('msg')) { ?>
    
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?php echo $msg ?></strong> 
                    </div>
                    <?php } ?>
    <?php if($msg = $this->session->flashdata('failed')) { ?>
     <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?php echo $msg ?></strong> 
                    </div>
                    <?php } ?>
          <!-- general form elements -->
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Add New Admin Here: </h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form action="<?php echo base_url('admin/addAdmin'); ?>" method="post" enctype="multipart/form-data" role="form">
              <div class="box-body">
              <div class="col-md-6">
              <?php if(form_error('name')) { echo '<div class="form-group has-error">'; }
			  else { echo '<div class="form-group">'; } ?>
                  <label class="control-label" for="inputError">Admin Name:</label>
                  <input type="text" name="name" maxlength="30" class="form-control input-lg" value="<?php echo set_value('name'); ?>" id="inputError" placeholder="Enter name">
                  <span class="help-block"><?php echo form_error('name'); ?></span>
                </div>
                </div>
                <div class="col-md-6">
              <?php if(form_error('shop')) { echo '<div class="form-group has-error">'; }
			  else { echo '<div class="form-group">'; } ?>
                  <label class="control-label" for="inputError">Shop Name:</label>
                  <input type="text" name="shop" class="form-control input-lg" value="<?php echo set_value('shop'); ?>" id="inputError" placeholder="Shop Name">
                  <span class="help-block"><?php echo form_error('shop'); ?></span>
                </div>
                </div>
                <div class="col-md-6">
                <?php if(form_error('email')) { echo '<div class="form-group has-error">'; }
			  else { echo '<div class="form-group">'; } ?>
                  <label for="exampleInputEmail1">Email address:</label>
                  <input type="email" name="email" maxlength="30" class="form-control input-lg" value="<?php echo set_value('email'); ?>" id="exampleInputEmail1" placeholder="Enter email">
                  <span class="help-block"><?php echo form_error('email'); ?></span>
                </div>
                </div>
                <div class="col-md-6">
                 <?php if(form_error('password')) { echo '<div class="form-group has-error">'; }
			  else { echo '<div class="form-group">'; } ?>
                  <label for="exampleInputPassword1">Admin Password:</label>
                  <input type="password" name="password" maxlength="20" class="form-control input-lg" value="<?php echo set_value('password'); ?>" id="exampleInputPassword1" placeholder="Password">
                  <span class="help-block"><?php echo form_error('password'); ?></span>
                </div>
                </div>
                <div class="col-md-6">
                 <?php if(form_error('contact')) { echo '<div class="form-group has-error">'; }
			  else { echo '<div class="form-group">'; } ?>
                  <label for="exampleInputPassword1">Admin Contact:</label>
                  <input type="number" name="contact" maxlength="13" class="form-control input-lg" value="<?php echo set_value('contact'); ?>" id="exampleInputContact1" placeholder="Contact">
                  <span class="help-block"><?php echo form_error('contact'); ?></span>
                </div>
                </div>
                <div class="col-md-6">
              <?php if(form_error('shop')) { echo '<div class="form-group has-error">'; }
			  else { echo '<div class="form-group">'; } ?>
                  <label class="control-label" for="inputError">Role:</label>
                  <select name="role" class="form-control input-lg" >
                      <option value="" selected disabled> Select Role</option>
                      <option value="admin"> Admin</option>
                      <option value="editor"> Editor</option>
                      </select>
                  <span class="help-block"><?php echo form_error('role'); ?></span>
                </div>
                </div>
                <div class="col-md-12">
                 <?php if(form_error('address')) { echo '<div class="form-group has-error">'; }
			  else { echo '<div class="form-group">'; } ?>
                  <label for="exampleInputPassword1">Admin Address:</label>
                  <textarea type="text" name="address" rows="2" maxlength="200" class="form-control input-lg" value="<?php echo set_value('address'); ?>" id="exampleInputAddress1" placeholder="Address"></textarea>
                  <span class="help-block"><?php echo form_error('address'); ?></span>
                </div>
                </div>
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
              <div class="pull-right">
                <button type="reset" class="btn btn-primary btn-lg">RESET</button>
                <button type="submit" name="submit" class="btn btn-primary btn-lg"><i class="fa fa-plus"> SAVE </i></button>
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