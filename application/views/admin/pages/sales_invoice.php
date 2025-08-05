<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<?php $this->view('admin/includes/head'); ?>

<body onload="window.print();">
<style> html * { font-family:Baskerville, "Palatino Linotype", Palatino, "Century Schoolbook L", "Times New Roman", serif } </style>
<div class="wrapper">

<section class="invoice">

<div class="row">
<div class="col-md-12">
<center>
<h2  style="font-size:34px"><?= $GLOBALS['project']['name'] ?></h2>
<h4 class="weight">Contact # <?= $GLOBALS['project']['contact'] ?></h4>
<h4 class="weight">Email # <?= $GLOBALS['project']['email'] ?></h4>
<h4 class="weight">Address # <?= $GLOBALS['project']['address'] ?></h4>
</center>
<hr>
<center><h3 class="page-center">Sales Invoice</h3></center>
</div>

</div>

<div class="col-xs-8 invoice-col">
<strong>Customer Details</strong><br>
<address>
<strong> Name: </strong> <?= $select[0]['cus_name'] . '&nbsp;' .$select[0]['cus_lname'];  ?><br>
<strong> Address: </strong> <?= $select[0]['cus_address'] ?><br>
<strong> Contact : </strong> <?= $select[0]['cus_contact'] ?><br>
</address>
</div>
<div class="row invoice-info">
<div class="col-xs-2 invoice-col">
<strong>Sales #</strong> <?= $select[0]['inv_no'] ?><br>
<strong>Date:</strong> <?= date('d-m-Y',strtotime($select[0]['o_date'])) ?><br>
<strong>Notes:</strong> <br>
</div>


</div>


<div class="row">
<div class="col-md-12">
<table class="table table-striped table-bordered table-condensed">
<thead>
<tr>
<th>SL#</th>
<th>Product Descritpion</th>
<th class="center1">Qty</th>
<th class="center1">Price</th>
<th class="center1">Amount</th>
</tr>
</thead>
<tbody>
<?php $amount = 0; $shipping = 0; if($select > 0) { $i = 0;
	foreach($select as $row) { $i++; ?>
<tr>
<td><?= $i; ?></td>
<td><?= $row['name'] ?> </td>
<td class="center1"><?= $row['o_qty'] ?></td>
<td class="center1"><?= $row['o_price'] ?>.00</td>
<td class="center1"><?= $row['o_amount'] ?>.00</td>
<?php $amount+= $row['o_amount']; ?>
</tr> <?php } } ?>
</tbody>
</table>
</div>
<div class="col-xs-6"></div>
<div class="col-xs-6 invoice-col">
<table class="table table-striped table-bordered table-condensed">
 <tr>
<th colspan="5">Sub - Total:</th>
<th>
Rs: <?= $amount; ?>.00 </th>
</tr>
<tr>
<th colspan="5">Shipping Charges:</th>
<th>
Rs: <?= '0.00'; ?> </th>
</tr>
 <tr>
<th colspan="5">Grand - Total:</th>
<th> <?php $amount = $amount+$shipping ?>
Rs: <?= $amount ?>.00 </th>
</tr>
</table>
</div>
<a href="javascript:window.print()" class="btn btn-default btn-lg pull-right no-print"><i class="fa fa-print"> Print</i></a>
</div>

</section>
<div><center>Powered By: <span><b><?= $GLOBALS['ad']['company'] ?><br><?= $GLOBALS['ad']['contact'] ?></b></span></center></div>
</div>

</body>
</html>