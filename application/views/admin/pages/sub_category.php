<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Manage Sub Categories 
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Sub Categories List</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-md-3">
        </div>
        <div class="col-md-6">
          <?php if($sub_add = $this->session->flashdata('sub_add')) { ?>
    
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?php echo $sub_add ?></strong> 
                    </div>
                    <?php } ?>
    <?php if($sub_fail = $this->session->flashdata('sub_fail')) { ?>
     <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?php echo $sub_fail ?></strong> 
                    </div>
                    <?php } ?>
                    <?php if($update_sub = $this->session->flashdata('update_sub')) { ?>
    
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?php echo $update_sub ?></strong> 
                    </div>
                    <?php } ?>
    <?php if($updatesub_failed = $this->session->flashdata('updatesub_failed')) { ?>
     <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?php echo $updatesub_failed ?></strong> 
                    </div>
                    <?php } ?>
                    <?php if($deleteSubCat = $this->session->flashdata('deleteSubCat')) { ?>
    
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?php echo $deleteSubCat ?></strong> 
                    </div>
                    <?php } ?>
    <?php if($failedSubCat = $this->session->flashdata('failedSubCat')) { ?>
     <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?php echo $failedSubCat ?></strong> 
                    </div>
                    <?php } ?>
         </div>
          <!-- /.box -->
         <div class="col-xs-12">
         <div class="box">
            <div class="box-header">
              <h3 class="box-title">View Sub Categories</h3>
              <div class="pull-right">
<button type="button" class="fa fa-plus btn btn-primary btn-sm" data-toggle="modal" data-target="#myAdd"> Add New Sub Category</button></div>
<div id="myAdd" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                    <h3 class="modal-title">Add New Sub Category </h3>
					</div>
      <div class="modal-body">
      <form action="<?= base_url('Admin/addSubCat'); ?>" method="post" enctype="multipart/form-data">
     		 <div class="row">
             <div class="form-group">
                  <div class="col-md-6">
                  <select name="cat" class="form-control input-lg" required>
                  <option value="" selected disabled>  Select Category </option>
                  <?php foreach($cats as $cat) { ?>
                  <option value="<?= $cat['cat_id'] ?>"><?= $cat['cat_name'] ?></option>
                  <?php } ?>
                  </select>
                </div>
              <div class="col-md-6">
                  <input type="text" name="sub" class="form-control input-lg" id="inputError" placeholder="Enter Sub Category *" required>
                </div>
                <div style="margin-top:8px" class="col-md-12">
                  <textarea type="text" class="form-control input-lg" id="inputError" placeholder="Description if any" name="desc"></textarea>
                </div>
                <div style="margin-top:8px" class="col-md-12">
                  <input type="file" name="cat_pic">
                </div>
                </div>
                </div>
              
			</div>
            <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left btn-lg" data-dismiss="modal">Close</button>
            <button type="submit" name="submit" class="btn btn-primary pull-right btn-lg">Insert</button>
            </form>
      </div>
    </div>
  </div>
</div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>S.NO</th>
                  <th>Category</th>
                  <th>Sub-Category</th>
                  <th>Description</th>
                  <th>Image</th>
                  
                  <?php if($this->session->userdata('role') == "admin") { ?>
                  <th>Status</th>
                  <th>Edit</th>
                  <th>Delete</th><?php } ?>
                </tr>
                </thead>
                <tbody>
                <?php
				if($sub > 0)
	            { $i = 0;
				foreach($sub as $row) { $i++; ?>
                <tr>
                  <td><?= $i; ?></td>
                  <td><?= $row['cat_name']; ?></td>
                  <td><?= $row['sub_cat']; ?></td>
                  <td><?= $row['sub_desc']; ?></td>
                  <td><?php if($row['sub_cat_pic']) { ?><img src="<?= base_url('uploads/Subcategories/').$row['sub_cat_pic']; ?>" height="50" width="50">
                  <?php } ?></td>
                  
                  <?php if($this->session->userdata('role') == "admin") { ?>
                  <td><?php if($row['sub_status']==0){ ?>
                <a class="btn btn-danger btn-sm" href="<?= base_url('Admin/subCatStatus/1/')?><?= $row['sub_id'] ?>">Block</a>  
				<?php  } else { ?>
               <a class="btn btn-success btn-sm" href="<?= base_url('Admin/subCatStatus/0/')?><?= $row['sub_id'] ?>">Active</a>  
                <?php } ?>
                   </td>
                    <td><!-- Trigger the modal with a button -->
<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#myEdit<?php echo $row['sub_id'] ?>">Edit</button></td>
                   <!--Edit ModAL ----->
<div id="myEdit<?php echo $row['sub_id'] ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                    <h3 class="modal-title">Update Sub Category </h3>
					</div>
      <div class="modal-body">
      <form action="<?= base_url('Admin/editSubCat/').$row['sub_id']; ?>" method="post" enctype="multipart/form-data">
     		 <div class="row">
             <div class="form-group">
                  <div class="col-md-6">
                  <select name="cat" class="form-control input-lg" required>
                  <option value="<?= $row['cat_id'] ?>"><?= $row['cat_name'] ?></option>
                  <?php foreach($cats as $cat) { ?>
                  <option value="<?= $cat['cat_id'] ?>"><?= $cat['cat_name'] ?></option>
                  <?php } ?>
                  </select>
                </div>
              <div class="col-md-6">
                  <input type="text" name="sub" class="form-control input-lg" id="inputError" value="<?= $row['sub_cat'] ?>" required>
                </div>
                <div style="margin-top:8px" class="col-md-12">
                  <textarea type="text" class="form-control input-lg" id="inputError" placeholder="Description if any" name="desc"><?= $row['sub_desc'] ?></textarea>
                </div>
                <div style="margin-top:8px" class="col-md-12">
                  <input type="file" name="cat_pic"><br>
                  <img src="<?= base_url('uploads/Subcategories/').$row['sub_cat_pic']; ?>" height="50" width="50">
                </div>
                </div>
                </div>
			</div>
            <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left btn-lg" data-dismiss="modal">Close</button>
            <button type="submit" name="submit" class="btn btn-primary pull-right btn-lg">Update</button>
              </form>
      </div>
    </div>
  </div>
</div>

<td><button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#myModal<?= $row['sub_id'] ?>">Delete</button></td>
                  <!-- Modal -->
<div id="myModal<?= $row['sub_id'] ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 id="myModalLabel">Delete Sub Category? </h3>
					</div>
      <div class="modal-body">
				<p><b>Do you really want to delete this records?</b></p>   
			</div>
      <div class="modal-footer">
      <a  href="<?= base_url('Admin/deleteSubCat/'.$row['sub_id']); ?>" class="btn btn-danger"  >Yes</a>
        <button type="button" class="btn btn-primary" data-dismiss="modal">No</button>
      </div>
    </div>

  </div>
</div>
                  <?php } } } ?>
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