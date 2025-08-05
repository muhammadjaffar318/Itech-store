<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Manage Categories
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Categories</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
      <div class="col-md-3">
        </div>
        <div class="col-md-6">
          <?php if($cat_add = $this->session->flashdata('cat_add')) { ?>
    
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?php echo $cat_add ?></strong> 
                    </div>
                    <?php } ?>
    <?php if($cat_fail = $this->session->flashdata('cat_fail')) { ?>
     <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?php echo $cat_fail ?></strong> 
                    </div>
                    <?php } ?>
                    <?php if($update_cat = $this->session->flashdata('update_cat')) { ?>
    
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?php echo $update_cat ?></strong> 
                    </div>
                    <?php } ?>
    <?php if($updateCat_failed = $this->session->flashdata('updateCat_failed')) { ?>
     <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?php echo $updateCat_failed ?></strong> 
                    </div>
                    <?php } ?>
                    <?php if($deleteCat = $this->session->flashdata('deleteCat')) { ?>
    
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?php echo $deleteCat ?></strong> 
                    </div>
                    <?php } ?>
    <?php if($failedCat
	 = $this->session->flashdata('failedCat')) { ?>
     <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?php echo $failedCat ?></strong> 
                    </div>
                    <?php } ?>
                    </div>
          <!-- /.box -->
         <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">View Categories</h3>
              <div class="pull-right">
<button type="button" class="fa fa-plus btn btn-primary" data-toggle="modal" data-target="#myAdd"> Add New Category</button></div>
<div id="myAdd" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 class="modal-title">Add New Category </h3>
					</div>
      <div class="modal-body">
      <form action="<?= base_url('Admin/addCat'); ?>" method="post" enctype="multipart/form-data">
                 <div class="row">
                 <div class="col-md-12">
                 <div class="col-md-12">
                 <div class="form-group">
				<label class="control-label input-lg">Category Name: <span class="text-danger">*</span></label> 
                <input type="text" name="cat" class="form-control input-lg" id="inputEmail3" placeholder="Category Name" required>
                </div>
                </div>
                <div class="col-md-12">
                 <div class="form-group">
				<label class="control-label input-lg">Category Description: </label> 
                <textarea type="text" name="cat_desc" class="form-control input-lg" id="inputEmail3" placeholder="Descripion (if any)"></textarea>
                </div>
                </div>
                <div class="col-md-6">
                 <div class="form-group">
				<label class="control-label input-lg">Main Image: <br>(Max Size 1Mb) </label> 
                <input type="file" name="cat_pic" >
                </div>
                </div>
                <div class="col-md-6">
                 <div class="form-group">
				<label class="control-label input-lg">Banner Image: <br>
				(Max Size 2Mb) <br>(Width: 870 X Height 331) </label> 
                <input type="file" name="banner" >
                </div>
                </div>
                <div class="col-md-12">
                <button style="margin-top:28px" type="submit" name="submit" class="btn btn-primary btn-lg pull-right">Insert</button>
                </div>
                </div>
                </div>
              </form>
			</div>
            <div class="modal-footer">
        <button type="button" class="btn btn-default btn-lg" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>S.NO</th>
                  <th>Category Name</th>
                  <th>Category Description</th>
                  <th>Category Image</th>
                  <th>Banner Image</th>
                  <?php if($this->session->userdata('role') == "admin") { ?>
                  <th>Status</th>
                  <th>Edit</th>
                  <th>Delete</th>
                  <?php } ?>
                </tr>
                </thead>
                <tbody>
                <?php
				if($cats > 0)
	            { $i = 0;
				foreach($cats as $row) { $i++; ?>
                <tr>
                  <td><?= $i; ?></td>
                  <td><?= $row['cat_name']; ?></td>
                  <td><?= $row['cat_desc']; ?></td>
                  <td><?php if($row['cat_pic']) { ?><img src="<?= base_url('uploads/categories/').$row['cat_pic']; ?>" height="50" width="50">
                  <?php } ?></td>
                  
                  <td><?php if($row['cat_banner']) { ?><img src="<?= base_url('uploads/categories/').$row['cat_banner']; ?>" height="50" width="50">
                  <?php } ?></td>
                  <?php if($this->session->userdata('role') == "admin") { ?>
                  <td><?php if($row['cat_status']==0) { ?>
                <a class="btn btn-danger btn-sm" href="<?= base_url('Admin/catStatus/1/')?><?= $row['cat_id'] ?>">Block</a>  
				<?php  } else { ?>
               <a class="btn btn-success btn-sm" href="<?= base_url('Admin/catStatus/0/')?><?= $row['cat_id'] ?>">Active</a>  
                <?php } ?>
                   </td>
                    <td><!-- Trigger the modal with a button -->
<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#myEdit<?php echo $row['cat_id'] ?>">Edit</button></td>
                   <!--Edit ModAL ----->

<td><button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#myModal<?= $row['cat_id'] ?>">Delete</button></td>

<div id="myEdit<?php echo $row['cat_id'] ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 class="modal-title">Update Category </h3>
					</div>
      <div class="modal-body">
      <form action="<?= base_url('Admin/editCat/').$row['cat_id']; ?>" method="post" enctype="multipart/form-data">
                 <div class="row">
                 <div class="col-md-12">
                 <div class="col-md-12">
                 <div class="form-group">
				<label class="control-label input-lg">Category Name: <span class="text-danger">*</span></label> 
                <input type="text" name="cat" class="form-control input-lg" id="inputEmail3" value="<?= $row['cat_name'] ?>" required>
                </div>
                </div>
                <div class="col-md-12">
                 <div class="form-group">
				<label class="control-label input-lg">Category Description: </label> 
                <textarea type="text" name="cat_desc" class="form-control input-lg" id="inputEmail3"><?= $row['cat_desc'] ?></textarea>
                </div>
                </div>
                <div class="col-md-6">
                 <div class="form-group">
				<label class="control-label input-lg">Image: (Max Size 2Mb) </label> 
                <input type="file" name="cat_pic" ><br>
                <img src="<?= base_url('uploads/categories/').$row['cat_pic']; ?>" height="50" width="50">
                </div>
                </div>
                <div class="col-md-6">
                 <div class="form-group">
				<label class="control-label input-lg">Banner Image: (Max Size 2Mb) <br>
				(Max Size 2Mb) <br>(Width: 870 X Height 331) </label> 
                <input type="file" name="cat_banner" ><br>
                <img src="<?= base_url('uploads/categories/').$row['cat_banner']; ?>" height="50" width="50">
                </div>
                </div>
                <div class="col-md-12">
                <button style="margin-top:58px" type="submit" name="submit" class="btn btn-primary btn-lg pull-right">Update</button>
                </div>
                </div>
                </div>
              </form>
			</div>
            <div class="modal-footer">
        <button type="button" class="btn btn-default btn-lg" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
                  <!-- Modal -->
<div id="myModal<?= $row['cat_id'] ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 id="myModalLabel"><b>Delete Category? </b></h3>
					</div>
      <div class="modal-body">
				<p><b>Do you really want to delete this records?</b></p>   
			</div>
      <div class="modal-footer">
      <a  href="<?= base_url('Admin/deleteCat/'.$row['cat_id']); ?>" class="btn btn-danger"  >Yes</a>
        <button type="button" class="btn btn-primary" data-dismiss="modal">No</button>
      </div>
    </div>

  </div>
</div>
                  <?php } }?>
                  
                  <?php } ?>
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