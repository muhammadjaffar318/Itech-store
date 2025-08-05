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
                        <h2><?= $details[0]['product_name'] ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="single-product-area">
        <div class="zigzag-bottom"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="single-sidebar">
                        <h2 class="sidebar-title">Search Products</h2>
                        <form action="">
                            <input type="text" placeholder="Search products...">
                            <input type="submit" value="Search">
                        </form>
                    </div>
                    
                    <div class="single-sidebar">
                        <h2 class="sidebar-title">Prices</h2>
                        <ul>
                            <li><a href="<?= base_url('Home/priceRange/0'); ?>">Below to 39,999</a></li>
                            <li><a href="<?= base_url('Home/priceRange/40'); ?>">40,000 to 79,999</a></li>
                            <li><a href="<?= base_url('Home/priceRange/80'); ?>">80,000 to 119,999</a></li>
                            <li><a href="<?= base_url('Home/priceRange/120'); ?>">120,000 to 159,999</a></li>
                            <li><a href="<?= base_url('Home/priceRange/160'); ?>">Greter to 160,000 </a></li>
                        </ul>
                    </div>
                    
                    <div class="single-sidebar">
                        <h2 class="sidebar-title">Brand</h2>
                         <ul>
                             <?php foreach($brands as $brands): ?>
                             <?php if(!$brands){echo '';} else{ ?>
                            <li><a href="<?= base_url('Home/brands/').$brands['brand_id']?>"><?= $brands['brand_name'] ?></a></li>
                            <?php } endforeach ?>
                        </ul>
                    </div>
                </div>
                
                <div class="col-md-8">
                    <div class="product-content-right">
                        <div class="product-breadcroumb">
                            <a href="<?= base_url(); ?>">Home</a>
                            <a href="<?= base_url(); ?>"><?= $details[0]['cat_name']; ?></a>
                            <a href=""><?= $details[0]['product_name']; ?></a>
                        </div>
                        
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="product-images">
                                    <div class="product-main-img">
                                        <?php $img_sorce=$details[0]['product_image']?base_url('uploads/products/').$details[0]['product_image']:base_url('uploads/products/itech.webp'); ?>
                                        <img src="<?= $img_sorce ?>" alt="<?= $details[0]['product_keywords']; ?>">
                                    </div>
                                    
                                    <div class="product-gallery">
                                        <img src="<?=$img_sorce ?>" alt="<?= $details[0]['product_keywords']; ?>">
                                        <img src="<?= $img_sorce ?>" alt="<?= $details[0]['product_keywords']; ?>">
                                        <img src="<?= $img_sorce ?>" alt="<?= $details[0]['product_keywords']; ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-sm-6">
                                <div class="product-inner">
                                    <h2 class="product-name"><?= $details[0]['product_name']; ?></h2>
                                    <div class="product-inner-price">
                                        <ins><?= $details[0]['product_price'] . '<br>'. $details[0]['usd_price']; ?></ins>
                                    </div>    
                                     
                                    
                                    <div class="product-inner-category">
                                        <p>Category: <a href="<?=base_url('Home/categories/').$details[0]['cat_id']?>"><?= $details[0]['cat_name']; ?></a> </p>
                                        <?php if($details[0]['sub_cat'] == '') { } else {?>
                                        <p>Sub Category: <a href=""><?= $details[0]['sub_cat']; ?></a> </p>
                                        <?php } ?>
                                        <p>Brand: <a href="<?= base_url('Home/brands/').$details[0]['brand_id']?>"><?= $details[0]['brand_name']; ?></a> </p>
                                    </div> 
                                    
                                    <div role="tabpanel">
                                        <ul class="product-tab" role="tablist">
                                            <li role="presentation" class="active"><a href="#home" aria-controls="home" role="tab" data-toggle="tab">Description</a></li>
                                            <li role="presentation"><a href="#profile" aria-controls="profile" role="tab" data-toggle="tab">Reviews</a></li>
                                        </ul>
                                        <div class="tab-content">
                                            <div role="tabpanel" class="tab-pane fade in active" id="home">
                                                <h2>Product Description</h2>  
                                                <p><?= $details[0]['product_desc']; ?></p>
                                            </div>
                                            <div role="tabpanel" class="tab-pane fade" id="profile">
                                                <h2>Reviews</h2>
                                                <div class="submit-review">
                                                    <p><label for="name">Name</label> <input name="name" type="text"></p>
                                                    <p><label for="email">Email</label> <input name="email" type="email"></p>
                                                    <div class="rating-chooser">
                                                        <p>Your rating</p>

                                                        <div class="rating-wrap-post">
                                                            <i class="fa fa-star"></i>
                                                            <i class="fa fa-star"></i>
                                                            <i class="fa fa-star"></i>
                                                            <i class="fa fa-star"></i>
                                                            <i class="fa fa-star"></i>
                                                        </div>
                                                    </div>
                                                    <p><label for="review">Your review</label> <textarea name="review" id="" cols="30" rows="10"></textarea></p>
                                                    <p><input type="submit" value="Submit"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        
                        
                        <div class="related-products-wrapper">
                            <h2 class="related-products-title">Related Products</h2>
                            <div class="related-products-carousel">
                                <?php foreach($products as $ranProduct) :?>
                                <div class="single-product-widget">
                                    <div class="single-wid-product">
                                        
                                    
                                    <?php if($ranProduct['product_image']){ ?>
                                    <img src="<?= base_url('uploads/products/').$ranProduct['product_image']; ?>" alt="" class="product-thumb" >
                                        <?php } 
                                            else{
                                        ?>
                                        <img src="<?= base_url('uploads/products/itech.webp'); ?>" alt"" class="product-thumb">
                                        <?php }?>
                                    <h2><a href="<?= base_url('Home/details/').$ranProduct['product_id']; ?>"><?=substr($ranProduct['product_name'],0,25)?></a></h2>
                                    <div class="product-wid-price">
                                        <ins><?=$ranProduct['product_price']?> <?=$ranProduct['usd_price']?></ins>
                                    </div>
                                    </div>
                                </div>
                               
                               <?php endforeach; ?>  
                            </div>
                        </div>
                    </div>                    
                </div>
            </div>
        </div>
    </div>


<?php include_once 'includes/footer.php'; ?>
    
    <?php include_once 'includes/js_files.php'; ?>
  </body>
</html>