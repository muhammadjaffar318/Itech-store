<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Admins Table
        <small>Preview of Admin List</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Admin Lists</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
       <div class="col-md-3">
        </div>
        <div class="col-md-6">
        <?php if($msg = $this->session->flashdata('update_msg')) { ?>
    
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?php echo $msg ?></strong> 
                    </div>
                    <?php } ?>
    <?php if($msg = $this->session->flashdata('update_failed')) { ?>
     <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?php echo $msg ?></strong> 
                    </div>
                    <?php } ?>
     <?php if($msg1 = $this->session->flashdata('delete_admin')) { ?>
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?php echo $msg1 ?></strong> 
                    </div>
                    <?php } elseif($msg1 = $this->session->flashdata('failed_admin')) { ?>
                    <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?php echo $msg1 ?></strong> 
                    </div>
                    <?php } ?>
        </div>
        <div class="col-xs-12">
          
          <!-- /.box -->

          <div class="box">
          <div class="box-header">
              <h3 class="box-title">Admin Lists</h3>
              
              <div class="pull-right">
<a href="<?= base_url('Admin/addAdmin'); ?>" class="fa fa-plus btn btn-primary"> Add New Admin</a></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Shop</th>
                  <th>Email</th>
                  <th>Contact</th>
                  <th>Address</th>
                  <th>Status</th>
                  <th>Edit</th>
                  <th>Delete</th>
                </tr>
                </thead>
                <tbody>
                <?php
				if($select > 0)
	            { $i=0;
				foreach($select as $row) { $i++; ?>
                <tr>
                  <td><?= $i; ?></td>
                  <td><?= $row['name']; ?></td>
                  <td><?= $row['shop']; ?></td>
                  <td><?= $row['email']; ?></td>
                  <td><?= $row['contact']; ?></td>
                  <td><?= $row['address']; ?></td>
                   <td><?php if($row['status']==0)
				  { ?> <a class="btn btn-danger btn-sm" href="<?= base_url('Admin/adminStatus/').$row['id'].'/1'?>">Block</a>  
				<?php } else { ?> <a class="btn btn-success btn-sm" href="<?= base_url('Admin/adminStatus/').$row['id'].'/0'?>">Active</a> 
                <?php } ?>
                   </td>
               <td><a type="button" class="btn btn-primary btn-sm" href="<?= base_url('Admin/editAdmin/'.$row['id']); ?>">Edit</a></td>
                   <td><!-- Trigger the modal with a button -->
<button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#myModal<?php echo $row['id'] ?>">Delete</button></td>

                 <!-- Modal -->
<div id="myModal<?= $row['id'] ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 id="myModalLabel"><b>Delete Admin? </b></h3>
					</div>
      <div class="modal-body">
				<p><b>Do you really want to delete this records?</b></p>   
			</div>
      <div class="modal-footer">
      <a  href="<?= base_url('Admin/deleteAdmin/'.$row['id']); ?>" class="btn btn-danger"  >Yes</a>
        <button type="button" class="btn btn-primary" data-dismiss="modal">No</button>
      </div>
    </div>

  </div>
</div>
                  <?php } } ?>
                </tr>
                </tbody>
                
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>