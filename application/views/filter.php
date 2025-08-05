<!DOCTYPE html>
<html lang="en">
  <?php include_once 'includes/head.php'; ?>
  <body>
   
    <?php include_once 'includes/header.php'; ?>
    <div class="product-big-title-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="product-bit-title text-center">
                        <h2>Advance Filter</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="single-product-area">
        <div class="zigzag-bottom"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <div class="single-shop-product">
                     
                        <form action="<?= base_url('Home/filterResult'); ?>" method="post" autocomplete="off" id="filter_form">
                          <div class="form-group">
                            <input type="text" class="form-control"  placeholder="Search by Title" name="sar_name">
                            
                          </div>
                          <div class="form-group">
                             <select  name="sar_categories" class="form-control" id="sar_categories" action_url="<?=base_url('Home/brandOnly'); ?>">
                                <option value="" selected disabled>Categories</option>
                                 <?php foreach($categoriesName as $values): ?> 
                                <option value="<?= $values['cat_id']?>"><?= $values['cat_name'];?></option>
                                <?php endforeach; ?>
                            </select>
                          </div>
                          <div class="form-group">
                             <input  type="range" min="0" max="160" value="0" name="sar_price" />
                            
                          </div>
                          <div class="form-group">
                              <select  name="sar_brands" class="form-control" id="sar_brands">
                                <option value="" selected disabled>Brands</option>
                                 
                            </select>
                          </div>
                              <button type="submit" class="btn btn-default">Search</button>
                        </form>
                    </div>
                </div>
            </div>
            
            
            
          <!----  <?php if($allProduct) { 
                            foreach($allProduct as $mobile) {
                            if($mobile['product_status'] == 0) continue;?>
                <div class="col-md-3">
                    <div class="single-product-widget">
                        <div class="single-wid-product">
                            <a href="<?= base_url('Home/details/').$mobile['product_id']; ?>">
                                <?php if($mobile['product_image']) { ?>
                                <img src="<?= base_url('uploads/products/').$mobile['product_image']; ?>" alt="<?= $mobile['product_keywords']; ?>" class="product-thumb">
                                <?php } else { ?>
                                <img src="<?= base_url('uploads/products/itech.webp'); ?>" alt="<?= $mobile['product_keywords']; ?>" class="product-thumb">
                                <?php } ?>
                                </a>
                            <h2><b><a href="<?= base_url('Home/details/').$mobile['product_id']; ?>"><?= substr($mobile['product_name'],0,21); ?></a></b></h2>
                            <div class="product-wid-price">
                                <ins><?= $mobile['product_price']; ?><br>
                                <?= $mobile['usd_price']; ?></ins> 
                            </div>                            
                        </div>
                    </div>
                </div>
                <?php } } else { ?>
                <div class="col-md-12">
                    <h3 class="text-danger text-center">
                        Sorry!! No Record Found.
                    </h3>
                </div>
                <?php } ?>-->
                
            
        </div>
    </div>
    
    <?php include_once 'includes/footer.php'; ?>
    
    <?php include_once 'includes/js_files.php'; ?>
  </body>
</html>