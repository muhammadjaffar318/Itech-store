<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Admin Profile
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Profile</a></li>
        <li class="active">Admin</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="row">
      <div class="col-md-3">
      </div>
        <div class="col-md-6">
        <?php $profile = $this->AdminModel->admin_profile();
		foreach($profile as $row) { ?>
          <!-- Profile Image -->
          <div class="box box-primary">
          <div class="box-header with-border">
              <h3 class="box-title">View Profile</h3>
            </div>
            <div class="box-body box-profile">
            <div class="col-md-6">
               <strong><i class="fa fa-user"></i> Name</strong>

              <p><?php echo $row['name']; ?></p>
              </div>
              <div class="col-md-6">
              
               <strong><i class="fa fa-user-circle-o"></i> Role</strong>

              <p><?php echo $row['role']; ?></p>
              </div>
              <br>
              <div class="col-md-6">
              
               <strong><i class="fa fa-check"></i> Designation</strong>

              <p><?php echo $row['designation']; ?></p>
              </div>
              <div class="col-md-6">
              
            <strong><i class="fa fa-file-text-o margin-r-5"></i> Email Address</strong>

              <p><?php echo $row['email']; ?></p>
              </div>
              <br>
              <div class="col-md-6">
              <strong><i class="fa fa-book margin-r-5"></i> Branch</strong>

              <p>
                <?php echo $row['address']; ?>
              </p>
              </div>
              <div class="col-md-6">
              <strong><i class="fa fa-map-marker margin-r-5"></i> Contact</strong>

              <p><?php echo $row['contact']; ?></p>
              </div>
              <br>
              
              <div class="col-md-12">
              <strong><i class="fa fa-pencil margin-r-5"></i> Skills</strong>

              <p>
                <span class="label label-danger">UI Design</span>
                <span class="label label-success">Coding</span>
                <span class="label label-info">Javascript</span>
                <span class="label label-warning">PHP</span>
                <span class="label label-primary">Node.js</span>
                <span class="label label-danger">Codiegniter</span>
                <span class="label label-success">MySQL</span>
                <span class="label label-info">JQuery</span>
                <span class="label label-warning">Ajax</span>
              </p>
			</div>
              <hr>
            
           <div class="col-md-12">
             <a href="<?= base_url('Admin/changePassword'); ?>" class="btn btn-primary btn-block"><b>Change Password</b></a>
             </div>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->

          <!-- /.box -->
        </div>
        <?php } ?>
      </div>
      <!-- /.row -->

    </section>
    <!-- /.content -->
  </div>