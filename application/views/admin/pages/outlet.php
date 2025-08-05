<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Manage Outlets
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?= base_url('Admin/'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Outlets</li>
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
              <h3 class="box-title">View Outlets</h3>
              <div class="pull-right">
<button type="button" class="fa fa-plus btn btn-primary" data-toggle="modal" data-target="#myAdd"> Add New Outlet</button></div>
<div id="myAdd" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 class="modal-title">Add New Outlet </h3>
					</div>
      <div class="modal-body">
      <form action="<?= base_url('Admin/addOutlet'); ?>" method="post" enctype="multipart/form-data">
                 <div class="row">
                 <div class="col-md-12">
                 <div class="col-md-6">
                 <div class="form-group">
				<select name="brand" class="form-control input-lg" required>
                  <option value="" selected disabled>  Select Brand </option>
                  <?php foreach($brands as $brand) { ?>
                  <option value="<?= $brand['brand_id'] ?>"><?= $brand['brand_name'] ?></option>
                  <?php } ?>
                  </select>
				</div>
                </div>
                <div class="col-md-6">
                 <div class="form-group">
                <input type="text" name="outlet" class="form-control input-lg" id="inputEmail3" placeholder="Outlet City" required>
                </div>
                </div>
                <div class="col-md-12">
                 <div class="form-group">
				<textarea type="text" class="form-control input-lg" id="inputError" placeholder="Outlet Complete Address" name="desc"></textarea>
                </div>
                </div>
                <div class="col-md-12">
                 <div class="form-group">
				<label class="control-label input-lg">Logo: (Max Size 1Mb)<br>
				(Width: 186 X Height 92)</label> 
                <input type="file" name="outlet_pic" >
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
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>S.NO</th>
                  <th>Brand</th>
                  <th>Outlet</th>
                  <th>logo</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
				if($outlets > 0)
	            { $i = 0;
				foreach($outlets as $row) { $i++; ?>
                <tr>
                  <td><?= $i; ?></td>
                  <td><?= $row['brand_name']; ?></td>
                  <td><?= $row['outlet_city']; ?></td>
                  <td><?php if($row['outlet_logo']) { ?><img src="<?= base_url('uploads/outlets/').$row['outlet_logo']; ?>" height="50" width="50">
                  <?php } ?></td>
                  <td><?php if($row['outlet_status']==0) { ?>
                <a class="btn btn-danger btn-sm" href="<?= base_url('Admin/outletStatus/1/')?><?= $row['outlet_id'] ?>">Block</a>  
				<?php  } else { ?>
               <a class="btn btn-success btn-sm" href="<?= base_url('Admin/outletStatus/0/')?><?= $row['outlet_id'] ?>">Active</a>  
                <?php } ?>
                   </td>
                    <td><!-- Trigger the modal with a button -->
<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#myEdit<?php echo $row['outlet_id'] ?>">Edit</button>
<button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#myModal<?= $row['outlet_id'] ?>">Delete</button></td>


                   <!--Edit ModAL ----->
<div id="myEdit<?= $row['outlet_id'] ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 class="modal-title">Update Outlet </h3>
					</div>
      <div class="modal-body">
      <form action="<?= base_url('Admin/editOutlet/').$row['outlet_id']; ?>" method="post" enctype="multipart/form-data">
                 <div class="row">
                 <div class="col-md-12">
                     <div class="col-md-6">
                 <div class="form-group">
				<select name="cat" class="form-control input-lg" required>
                  <option value="<?= $row['brand_id'] ?>">  <?= $row['brand_name'] ?> </option>
                  <?php foreach($brands as $brand) { ?>
                  <option value="<?= $brand['brand_id'] ?>"><?= $brand['brand_name'] ?></option>
                  <?php } ?>
                  </select>
				</div>
                </div>
                 <div class="col-md-6">
                 <div class="form-group">
                <input type="text" name="outlet" class="form-control input-lg" id="inputEmail3" value="<?= $row['outlet_city'] ?>" required>
                </div>
                </div>
                <div class="col-md-12">
                 <div class="form-group">
				<textarea type="text" class="form-control input-lg" id="inputError" placeholder="Outlet Complete Address" name="desc"><?= $row['outlet_address'] ?></textarea>
                </div>
                </div>
                <div class="col-md-12">
                 <div class="form-group">
				<label class="control-label input-lg">Logo: (Max Size 2Mb) </label> 
                <input type="file" name="outlet_pic" ><br>
                <img src="<?= base_url('uploads/outlets/').$row['outlet_logo']; ?>" height="50" width="50">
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
<div id="myModal<?= $row['outlet_id'] ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 id="myModalLabel"><b>Delete Outlet? </b></h3>
					</div>
      <div class="modal-body">
				<p><b>Do you really want to delete this records?</b></p>   
			</div>
      <div class="modal-footer">
      <a  href="<?= base_url('Admin/deleteOutlet/'.$row['outlet_id']); ?>" class="btn btn-danger"  >Yes</a>
        <button type="button" class="btn btn-primary" data-dismiss="modal">No</button>
      </div>
    </div>

  </div>
</div>
                  <?php } }?>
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