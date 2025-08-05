<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Edit Product <small> Preview</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Product</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
      <div class="col-md-2"></div>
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
              <h3 class="box-title">Update Product
              </h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body pad">
              <form method="post" action="<?= base_url('Admin/updateProduct'); ?>" enctype="multipart/form-data">
                  <div class="col-md-4">
              <div class="form-group">
                  <select id="cat-select" name="cat" class="form-control input-lg" required>
                  <option value="<?= $editcat[0]['cat_id'] ?>"><?= $editcat[0]['cat_name'] ?></option>
                  <?php foreach($cats as $cat) {
                  if($editcat[0]['cat_id'] == $cat['cat_id']) continue; ?>
                  <option value="<?= $cat['cat_id'] ?>"><?= $cat['cat_name'] ?></option>
                  <?php } ?>
                  </select>
                </div>
                </div>
                <div class="col-md-4">
              <div class="form-group">
                  <select id="sub-select" name="sub" class="form-control input-lg">
                      <?php if($edit[0]['sub_id']) { ?>
                  <option value="<?= $edit[0]['sub_id'] ?>"><?= $edit[0]['sub_cat'] ?></option>
                  <?php } else { ?>
                  <option value="0">No Sub Category Found</option>
                  <?php } ?>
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
                  <option value="<?= $edit[0]['brand_id'] ?>"><?= $edit[0]['brand_name'] ?></option>
                  <?php foreach($brands as $brand) {
                  if($edit[0]['cat_id'] == $brand['brand_id']) continue; ?>
                  <option value="<?= $brand['brand_id'] ?>"><?= $brand['brand_name'] ?></option>
                  <?php } ?>
                  </select>
                </div>
                </div><br>
                <div class="col-md-12">
                    <input type="text" name="title" class="form-control input-lg" id="inputError" placeholder="Product Title *" value="<?= $edit[0]['product_name'] ?>"> <input type="hidden" name="id" value="<?= $edit[0]['product_id'] ?>">
                </div>
                <div style="margin-top:10px" class="col-md-4">
                    <input type="text" name="rs" class="form-control input-lg" id="inputError" placeholder="Rs Price" value="<?= $edit[0]['product_price'] ?>"> 
                </div>
                <div style="margin-top:10px" class="col-md-4">
                    <input type="text" name="usd" class="form-control input-lg" id="inputError" placeholder="USD Price" value="<?= $edit[0]['usd_price'] ?>"> 
                </div>
                <div  style="margin-top:10px"class="col-md-4">
                    <input type="text" name="date" class="form-control input-lg" id="inputError" placeholder="Date" value="<?= $edit[0]['launch_date'] ?>"> 
                </div>
                <div style="margin-top:10px" class="col-md-12">
                    <textarea id="editor1" name="desc" rows="10" cols="80" placeholder="Product Description" required> <?= $edit[0]['product_desc'] ?></textarea>
                    </div>
                    <div style="margin-top:10px" class="col-md-12">
                    <textarea id="editor2" name="spec" rows="10" cols="80" placeholder="Product Specification" required><?= $edit[0]['product_specification'] ?> </textarea>
                    </div>
                    <div style="margin-top:10px" class="col-md-6">
                    <input type="text" name="keyword" class="form-control input-lg" id="inputError" placeholder="Product Keywords *" value="<?= $edit[0]['product_keywords'] ?>" required> 
                </div>
                <div style="margin-top:10px" class="col-md-6">
                    <input type="file" name="pic" class="form-control input-lg"> 
                </div>
                    
                    <div class="col-md-12">
   <button style="margin-top:10px; margin-left:20px" type="submit" class="btn btn-primary btn-lg pull-right"><span class="fa fa-refresh"> Update Product</span></button></div>
              </form>
            </div>
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col-->
        
      </div>
      <!-- ./row -->
    </section>
    <!-- /.content -->
  </div>