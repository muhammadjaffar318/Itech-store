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
                        <h2><?php if($brandTitle){ print_r($brandTitle[0]['brand_name'])  ;} else{ echo $categories[0]['cat_name']; } ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="single-product-area">
        <div class="zigzag-bottom"></div>
        <div class="container">
            <div class="row">
                 <?php if($categoriesProduct) { 
                            foreach($categoriesProduct as $mobile) {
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
                <?php } ?>
                
        </div>
        <div class="text-center"><?= $this->pagination->create_links(); ?></div>
    </div>
     <?php include_once 'includes/footer.php'; ?>
    
    <?php include_once 'includes/js_files.php'; ?>
  </body>
</html>