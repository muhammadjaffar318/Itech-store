<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Customers Table
        <small>Preview of Customers List</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Feedbacks List</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
       <div class="col-md-3">
        </div>
        <div class="col-md-6">
        <?php if($delete = $this->session->flashdata('delete')) { ?>
    
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?php echo $delete ?></strong> 
                    </div>
                    <?php } ?>
    <?php if($msg = $this->session->flashdata('failed')) { ?>
     <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?php echo $msg ?></strong> 
                    </div>
                    <?php } ?>
        </div>
        <div class="col-xs-12">
          
          <!-- /.box -->

          <div class="box">
          <div class="box-header">
              <h3 class="box-title">Customers List</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>S.No</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Contact</th>
                  <th>Address</th>
                  <th>IP Address</th>
                  <th>Status</th>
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
                  <td><?= $row['cus_name'] .' '. $row['cus_lname']; ?></td>
                  <td><?= $row['cus_email']; ?></td>
                  <td><?= $row['cus_contact']; ?></td>
                  <td><?= $row['cus_address']; ?></td>
                  <td><?= $row['cus_ip']; ?></td>
                   <td><?php if($row['cus_status']==0)
				  { ?> <a class="btn btn-danger btn-sm" href="<?= base_url('Admin/customerStatus/1/').$row['cus_id']?>">Block</a>  
				<?php } else { ?> <a class="btn btn-success btn-sm" href="<?= base_url('Admin/customerStatus/0/').$row['cus_id']?>">Active</a> 
                <?php } ?>
                   </td>
                   <td><!-- Trigger the modal with a button -->
<button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#myModal<?= $row['cus_id'] ?>"><i class="fa fa-trash"></i></button></td>

                 <!-- Modal -->
<div id="myModal<?= $row['cus_id'] ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 id="myModalLabel"><b>Delete Customer? </b></h3>
					</div>
      <div class="modal-body">
				<p><b>Do you really want to delete this records?</b></p>   
			</div>
      <div class="modal-footer">
      <a  href="<?= base_url('Admin/deletecustomer/'.$row['cus_id']); ?>" class="btn btn-danger"  >Yes</a>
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