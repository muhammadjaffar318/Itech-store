<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Orders Table
        <small>Preview of Orders List</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Orders List</li>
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
              <h3 class="box-title">Orders List</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>S.No</th>
                  <th>Customer</th>
                  <th>Product</th>
                  <th>Qty</th>
                  <th>Price</th>
                  <th>Amount</th>
                  <th>Shipping</th>
                  <th>Date</th>
                  <th>Status</th>
                  <th>Receipt</th>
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
                  <td><a data-toggle="modal" data-target="#myCus<?= $row['cus_id'] ?>"><?= $row['cus_name'] . '&nbsp;' .$row['cus_lname']; ?></a></td>
                  <td><?php $item_array = explode(',',$row['product']);
				  foreach($item_array as $item) {
					  echo $item; echo "<br> <br>";  } ?></td>
                  <td><?php $qty_array = explode(',',$row['qty']);
				  foreach($qty_array as $qty) {
					  echo $qty; echo "<br>";  } ?></td>
                  <td><?php $price_array = explode(',',$row['price']);
				  foreach($price_array as $price) {
					  echo $price; echo "<br>";  } ?></td>
                  <td><?php $amount_array = explode(',',$row['amount']);
				  foreach($amount_array as $amount) {
					  echo $amount; echo "<br>";  } ?></td>
                  <td><?= $row['o_shipping']; ?></td>
                  <td><?= $row['o_date']; ?></td>
                   <td><?php if($row['o_status']==0)
				  { ?> <a class="btn btn-danger btn-sm" href="<?= base_url('Admin/orderStatus/1/').$row['o_id']?>">Pending</a>  
				<?php } else { ?> <a class="btn btn-success btn-sm" href="<?= base_url('Admin/orderStatus/0/').$row['o_id']?>">Confirm</a> 
                <?php } ?>
                   </td>
                   <td><a target="_blank" href="<?= base_url('Admin/getReceipt/').$row['inv_no']; ?>" class="btn btn-info btn-sm">Receipt</a></td>
                   <td><!-- Trigger the modal with a button -->
<button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#myModal<?= $row['o_id'] ?>"><i class="fa fa-trash"></i></button></td>

                 <!-- Modal -->
<div id="myModal<?= $row['o_id'] ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 id="myModalLabel"><b>Delete Order? </b></h3>
					</div>
      <div class="modal-body">
				<p><b>Do you really want to delete this records?</b></p>   
			</div>
      <div class="modal-footer">
      <a  href="<?= base_url('Admin/deleteorder/'.$row['inv_no']); ?>" class="btn btn-danger"  >Yes</a>
        <button type="button" class="btn btn-primary" data-dismiss="modal">No</button>
      </div>
    </div>

  </div>
</div>

                 <!-- Customer Modal -->
<div id="myCus<?= $row['cus_id'] ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 id="myModalLabel"><b>Customer Details </b></h3>
					</div>
      <div class="modal-body">
				<p><b>Name : </b><?= $row['cus_name'] . '&nbsp;' .$row['cus_lname']; ?></p>
                <p><b>Email : </b><?= $row['cus_email'] ?></p>
                <p><b>Contact No : </b><?= $row['cus_contact'] ?></p>
                <p><b>IP Address : </b><?= $row['cus_ip'] ?></p>
                <p><b>Default Address : </b><?= $row['cus_address'] ?></p>   
			</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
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