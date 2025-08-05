<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Products List
        <small>Products table</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Products</li>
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
     <?php if($deleteProduct = $this->session->flashdata('deleteProduct')) { ?>
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?php echo $deleteProduct ?></strong> 
                    </div>
                    <?php } elseif($failedPro = $this->session->flashdata('failedPro')) { ?>
                    <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?php echo $failedPro ?></strong> 
                    </div>
                    <?php } ?>
        </div>
        <div class="col-xs-12">
          
          <!-- /.box -->

          <div class="box">
          <div class="box-header">
              <h3 class="box-title">View All Products</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>ID</th>
                  <th>Category</th>
                  <th>Sub Category</th>
                  <th>Brands</th>
                  <th>Product Name</th>
                  <th>Image</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
				if($select > 0)
	            { $i=0;
				foreach($select as $row) { $i++; ?>
                <tr>
                  <td><?php echo $i; ?></td>
                  <td><?= $row['cat_name']; ?></td>
                  <td><?= $row['sub_cat']; ?></td>
                  <td><?= $row['brand_name']; ?></td>
                  <td><?= $row['product_name']; ?></td>
                  <td><img src="<?= base_url('uploads/products/').$row['product_image']; ?>" height="50" width="50" /></td>
                   <td><?php if($row['product_status']==0) { ?>
             <a class="btn btn-danger btn-sm" href="<?= base_url('Admin/proStatus/').$row['product_id'].'/1'; ?>">DeActive</a>  
				<?php  } else { ?>
                <a class="btn btn-success btn-sm" href="<?= base_url('Admin/proStatus/').$row['product_id'].'/0'; ?>">Active</a> 
                <?php } ?>
                   </td>
                  <td><button type="button" class="btn btn-primary btn-sm"
                onclick="window.location='<?php  echo site_url("Admin/editProduct/".$row['product_id']); ?>'"><i class="fa fa-edit"></i></button>
<button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#myModal<?php echo $row['product_id'] ?>"><i class="fa fa-trash"></i></button></td>

                 <!-- Modal -->
<div id="myModal<?php echo $row['product_id'] ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 id="myModalLabel">Delete Product? </h3>
					</div>
      <div class="modal-body">
				<p><b>Do you really want to delete this Product?</b></p>   
			</div>
      <div class="modal-footer">
      <a  href="<?php echo base_url('Admin/deleteProduct/'.$row['product_id']); ?>" class="btn btn-danger"  >Yes</a>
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