<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Add Product <small> Preview</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Product</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-md-8">
         <?php if($add = $this->session->flashdata('add')) { ?>
    
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?= $add ?></strong> 
                    </div>
                    <?php } ?>
    <?php if($fail = $this->session->flashdata('fail')) { ?>
     <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?= $fail ?></strong> 
                    </div>
                    <?php } ?>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">Add New Product
              </h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body pad">
              <form method="post" action="<?= base_url('Admin/insertProduct'); ?>" enctype="multipart/form-data">
                  <div class="col-md-4">
              <div class="form-group">
                  <select id="cat-select" name="cat" class="form-control input-lg" required>
                  <option value="" selected disabled>  Select Category <span class="text-danger">*</span></option>
                  <?php foreach($cats as $cat) { ?>
                  <option value="<?= $cat['cat_id'] ?>"><?= $cat['cat_name'] ?></option>
                  <?php } ?>
                  </select>
                </div>
                </div>
                <div class="col-md-4">
              <div class="form-group">
                  <select id="sub-select" name="sub" class="form-control input-lg">
                  <option value="" selected disabled>  Sub Category </option>
                  </select>
                </div>
                </div>
                <script type="text/javascript">
function getStatesSelectList() {
var cat_select = document.getElementById("cat-select");
var cat_id = cat_select.options[cat_select.selectedIndex].value;
console.log('CategoryID :' + cat_id); 
 var xhr = new XMLHttpRequest();
  var url = "<?= base_url('Admin/subAjax/') ?>" + cat_id;
  // For Console Message To Show
  console.log('Ready State After new :' + xhr.readyState);
  
  xhr.open("GET", url , true);
  // For Post Request add this line
  xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  
  // For Console Message To Show
  console.log('Ready State After open :' + xhr.readyState);
  xhr.onreadystatechange = function() {
	  // For Console Message To Show
	  console.log('Ready States inside function :' + this.readyState);
	  
	  //Check Ready State
    if (this.readyState == 4 && this.status == 200) {
		// For Console Message To Show
		console.log('response from sub Categories :' + this.responseText);
		
		//Get Html Code through ID
      var states = document.getElementById("sub-select").innerHTML =
      this.responseText;
	  //states.style.display='inline';
    }
  };
  //Send request to server
  xhr.send();
}

var cat_select = document.getElementById("cat-select");
cat_select.addEventListener("change", getStatesSelectList);
</script>
				<div class="col-md-4">
              <div class="form-group">
                  <select name="brand" class="form-control input-lg">
                  <option value="0" selected>  Select Brand </option>
                  <?php foreach($brands as $brand) { ?>
                  <option value="<?= $brand['brand_id'] ?>"><?= $brand['brand_name'] ?></option>
                  <?php } ?>
                  </select>
                </div>
                </div><br>
                <div class="col-md-12">
                    <input type="text" name="title" class="form-control input-lg" id="inputError" placeholder="Product Title *"> 
                </div>
                <div style="margin-top:10px" class="col-md-4">
                    <input type="text" name="rs" class="form-control input-lg" id="inputError" placeholder="Rs Price"> 
                </div>
                <div style="margin-top:10px" class="col-md-4">
                    <input type="text" name="usd" class="form-control input-lg" id="inputError" placeholder="usd Price"> 
                </div>
                <div  style="margin-top:10px"class="col-md-4">
                    <input type="date" name="date" class="form-control input-lg" id="inputError" placeholder="Launching Date"> 
                </div>
                <div style="margin-top:10px" class="col-md-12">
                    <textarea id="editor1" name="desc" rows="10" cols="80" placeholder="Description" required>Description </textarea>
                    </div>
                    <div style="margin-top:10px" class="col-md-12">
                    <textarea id="editor2" name="spec" rows="10" cols="80" placeholder="Specifications" required>Specifications </textarea>
                    </div>
                    <div style="margin-top:10px" class="col-md-6">
                    <input type="text" name="keyword" class="form-control input-lg" id="inputError" placeholder="Product Keywords *" required> 
                </div>
                <div style="margin-top:10px" class="col-md-6">
                    <input type="file" name="pic" class="form-control input-lg"> 
                </div>
                    
                    <div class="col-md-12">
   <button style="margin-top:10px; margin-left:20px" type="submit" class="btn btn-primary btn-lg pull-right"><span class="fa fa-plus"> Add Product</span></button></div>
              </form>
            </div>
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col-->
        <div class="col-md-4">
         <?php if($add = $this->session->flashdata('addImage')) { ?>
    
     <div class="alert alert-success alert-dismissible" role="alert">
           <strong><?= $add ?></strong> 
                    </div>
                    <?php } ?>
    <?php if($fail = $this->session->flashdata('failImage')) { ?>
     <div class="alert alert-danger alert-dismissible" role="alert">
           <strong><?= $fail ?></strong> 
                    </div>
                    <?php } ?>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title"> Product Images
              </h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body pad">
              <form method="post" action="<?= base_url('Admin/insertImages'); ?>" enctype="multipart/form-data">
                  <div class="col-md-12">
              <div class="form-group">
                  <select name="pro" class="form-control input-lg" required>
                  <option value="" selected disabled>  Select Product <span class="text-danger">*</span></option>
                  <?php foreach($products as $product) { ?>
                  <option value="<?= $product['product_id'] ?>"><?= $product['product_name'] ?></option>
                  <?php } ?>
                  </select>
                </div>
                </div>
                <div style="margin-top:10px" class="col-md-12">
                    <input type="file" name="pic" class="form-control input-lg"> 
                </div>
                    
                    <div class="col-md-12">
   <button style="margin-top:10px; margin-left:20px" type="submit" class="btn btn-primary btn-lg pull-right"><span class="fa fa-plus"> Add Images</span></button></div>
              </form>
            </div>
          </div>
          <!-- /.box -->
        </div>
      </div>
      <!-- ./row -->
    </section>
    <!-- /.content -->
  </div>