<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        MCQS List
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">MCQS List</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
       <div class="col-md-3">
        </div>
        <div class="col-md-6">
        <?php if($update_mcq = $this->session->flashdata('update_mcq')) { ?>
    
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?php echo $update_mcq ?></strong> 
                    </div>
                    <?php } ?>
    <?php if($msg = $this->session->flashdata('update_failed')) { ?>
     <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?php echo $msg ?></strong> 
                    </div>
                    <?php } ?>
     <?php if($deleteMcq = $this->session->flashdata('deleteMcq')) { ?>
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?php echo $deleteMcq ?></strong> 
                    </div>
                    <?php } elseif($failedMcq = $this->session->flashdata('failedMcq')) { ?>
                    <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?php echo $failedMcq ?></strong> 
                    </div>
                    <?php } ?>
        </div>
        <div class="col-xs-12">
          
          <!-- /.box -->

          <div class="box">
          <div class="box-header">
              <h3 class="box-title">View MCQS</h3>
              <div class="pull-right">
<a href="<?= base_url('Admin/addMcqs'); ?>" class="fa fa-plus btn btn-primary btn-sm"> Add New MCQ</a></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>S.No</th>
                  <th>Category</th>
                  <th>Sub Category</th>
                  <th>MCQ</th>
                  <th>Details</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
				if($mcqs > 0)
	            { $i=0;
				foreach($mcqs as $row) { $i++; ?>
                <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $row['cat_name']; ?></td>
                  <td><?php echo $row['sub_cat']; ?></td>
                  <td><?php echo $row['mcq']; ?></td>
                  <td><?php echo $row['m_detail']; ?></td>
                   <td><?php if($row['m_status']==0){ ?>
                <a class="btn btn-danger btn-sm" href="<?= base_url('Admin/mcqStatus/1/')?><?= $row['m_id'] ?>">Block</a>  
				<?php  } else { ?>
               <a class="btn btn-success btn-sm" href="<?= base_url('Admin/mcqStatus/0/')?><?= $row['m_id'] ?>">Active</a>  
                <?php } ?> </td>
                  <td><a class="btn btn-primary btn-sm" href="<?= site_url("Admin/editMcq/".$row['m_id']);?>"><i class="fa fa-edit"></i></a>
                   <!-- Trigger the modal with a button -->
<button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#myModal<?= $row['m_id'] ?>"><i class="fa fa-trash"></i></button></td>

                 <!-- Modal -->
<div id="myModal<?= $row['m_id'] ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 id="myModalLabel"><b>Delete MCQ? </b></h3>
					</div>
      <div class="modal-body">
				<p><b>Do you really want to delete this records?</b></p>   
			</div>
      <div class="modal-footer">
      <a  href="<?= base_url('Admin/deleteMcq/'.$row['m_id']); ?>" class="btn btn-danger"  >Yes</a>
        <button type="button" class="btn btn-primary" data-dismiss="modal">No</button>
      </div>
    </div>

  </div>
</div>
                  <?php } } ?>
                </tr>
                </tbody>
                <tfoot>
                <tr>
                  <th>S.No</th>
                  <th>Category</th>
                  <th>Sub Category</th>
                  <th>MCQ</th>
                  <th>Status</th>
                  <th>Edit</th>
                  <th>Delete</th>
                </tr>
                </tfoot>
                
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