<!DOCTYPE html>
<html lang="en">
  <?php include_once 'includes/head.php'; ?>
  <body>
   
    <?php include_once 'includes/header.php'; ?>
    
    <div class="slider-area">
        	<!-- Slider -->
			<div class="block-slider block-slider4">
				<ul class="" id="bxslider-home4">
					<li>
						<img src="<?= base_url('public/img/h4-slide1.webp'); ?>" alt="iTech Prices Slider">
					<!--	<div class="caption-group">
							<h2 class="caption title">
								iPhone <span class="primary">6 <strong>Plus</strong></span>
							</h2>
							<h4 class="caption subtitle">Dual SIM</h4>
							<a class="caption button-radius" href="#"><span class="icon"></span>Shop now</a>
						</div> -->
					</li>
					<li><img src="<?= base_url('public/img/h4-slide2.webp'); ?>" alt="iTech Prices Slider">
						<!--<div class="caption-group">
							<h2 class="caption title">
								by one, get one <span class="primary">50% <strong>off</strong></span>
							</h2>
							<h4 class="caption subtitle">school supplies & backpacks.*</h4>
							<a class="caption button-radius" href="#"><span class="icon"></span>Shop now</a>
						</div>-->
					</li>
					<li><img src="<?= base_url('public/img/h4-slide3.webp'); ?>" alt="iTech Prices Slider">
						<!--<div class="caption-group">
							<h2 class="caption title">
								Apple <span class="primary">Store <strong>Ipod</strong></span>
							</h2>
							<h4 class="caption subtitle">Select Item</h4>
							<a class="caption button-radius" href="#"><span class="icon"></span>Shop now</a>
						</div>-->
					</li>
					<li><img src="<?= base_url('public/img/h4-slide4.webp'); ?>" alt="iTech Prices Slider">
						<!--<div class="caption-group">
						  <h2 class="caption title">
								Apple <span class="primary">Store <strong>Ipod</strong></span>
							</h2>
							<h4 class="caption subtitle">& Phone</h4>
							<a class="caption button-radius" href="#"><span class="icon"></span>Shop now</a>
						</div>-->
					</li>
					<li><img src="<?= base_url('public/img/h4-slide5.webp'); ?>" alt="iTech Prices Slider">
						<!--<div class="caption-group">
						  <h2 class="caption title">
								Apple <span class="primary">Store <strong>Ipod</strong></span>
							</h2>
							<h4 class="caption subtitle">& Phone</h4>
							<a class="caption button-radius" href="#"><span class="icon"></span>Shop now</a>
						</div>-->
					</li>
					<li><img src="<?= base_url('public/img/h4-slide6.webp'); ?>" alt="iTech Prices Slider">
						<!--<div class="caption-group">
						  <h2 class="caption title">
								Apple <span class="primary">Store <strong>Ipod</strong></span>
							</h2>
							<h4 class="caption subtitle">& Phone</h4>
							<a class="caption button-radius" href="#"><span class="icon"></span>Shop now</a>
						</div>-->
					</li>
				</ul>
			</div>
			<!-- ./Slider -->
    </div> <!-- End slider area -->
    
     <div class="product-widget-area">
        <!--<div class="zigzag-bottom"></div>-->
        <div class="container">
            <div class="row">
                <h2 class="section-title">Latest Arrivals in Mobile</h2>
                <?php if($mobiles) { 
                            foreach($mobiles as $mobile) {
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
                            <h2><b><a href="<?= base_url('Home/details/').$mobile['product_id']; ?>"><?= $mobile['product_name']; ?></a></b></h2>
                            <div class="product-wid-price">
                                <ins><?= $mobile['product_price']; ?><br>
                                <?= $mobile['usd_price']; ?></ins> 
                            </div>                            
                        </div>
                    </div>
                </div>
                <?php } } ?>
            </div>
        </div>
    </div> <!-- End product widget area -->
    
    <div class="product-widget-area">
        <!--<div class="zigzag-bottom"></div>-->
        <div class="container">
            <div class="row">
                <h2 class="section-title">Latest Arrivals in Laptops</h2>
                <?php if($laptops) { 
                            foreach($laptops as $laptop) {
                            if($laptop['product_status'] == 0) continue;?>
                <div class="col-md-3">
                    <div class="single-product-widget">
                        <div class="single-wid-product">
                            <a href="<?= base_url('Home/details/').$laptop['product_id']; ?>">
                                <?php if($laptop['product_image']) { ?>
                                <img src="<?= base_url('uploads/products/').$laptop['product_image']; ?>" alt="<?= $laptop['product_keywords']; ?>" class="product-thumb">
                                <?php } else { ?>
                                <img src="<?= base_url('uploads/products/itech.webp'); ?>" alt="<?= $laptop['product_keywords']; ?>" class="product-thumb">
                                <?php } ?>
                                </a>
                            <h2><b><a href="<?= base_url('Home/details/').$laptop['product_id']; ?>"><?= $laptop['product_name']; ?></a></b></h2>
                            <div class="product-wid-price">
                                <ins><?= $laptop['product_price']; ?><br>
                                <?= $laptop['usd_price']; ?></ins> 
                            </div>                            
                        </div>
                    </div>
                </div>
                <?php } } ?>
            </div>
        </div>
    </div> <!-- End product widget area -->
    
    <div class="product-widget-area">
        <!--<div class="zigzag-bottom"></div>-->
        <div class="container">
            <div class="row">
                <h2 class="section-title">Latest Arrivals in Camera's</h2>
                <?php if($cameras) { 
                            foreach($cameras as $camera) {
                            if($camera['product_status'] == 0) continue;?>
                <div class="col-md-3">
                    <div class="single-product-widget">
                        <div class="single-wid-product">
                            <a href="<?= base_url('Home/details/').$camera['product_id']; ?>">
                                <?php if($camera['product_image']) { ?>
                                <img src="<?= base_url('uploads/products/').$camera['product_image']; ?>" alt="<?= $camera['product_keywords']; ?>" class="product-thumb">
                                <?php } else { ?>
                                <img src="<?= base_url('uploads/products/itech.webp'); ?>" alt="<?= $camera['product_keywords']; ?>" class="product-thumb">
                                <?php } ?>
                                </a>
                            <h2><b><a href="<?= base_url('Home/details/').$camera['product_id']; ?>"><?= substr($camera['product_name'],0,15); ?></a></b></h2>
                            <div class="product-wid-price">
                                <ins><?= $camera['product_price']; ?><br>
                                <?= $camera['usd_price']; ?></ins> 
                            </div>                            
                        </div>
                    </div>
                </div>
                <?php } } ?>
            </div>
        </div>
    </div> <!-- End product widget area -->
    
    
    <div class="product-widget-area">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="single-product-widget">
                        <h2 class="product-wid-title">Top Mobiles</h2>
                        <a href="<?= base_url('Home/categories/1'); ?>" class="wid-view-more">View All</a>
                        <?php if($topMobiles) { 
                        foreach($topMobiles as $topMobile) { ?>
                        <div class="single-wid-product">
                            <a href="<?= base_url('Home/details/').$topMobile['product_id']; ?>">
                                
                                <?php if($topMobile['product_image']) { ?>
                                <img src="<?= base_url('uploads/products/').$topMobile['product_image']; ?>" alt="<?= $topMobile['product_keywords']; ?>" class="product-thumb">
                                <?php } else { ?>
                                <img src="<?= base_url('uploads/products/itech.webp'); ?>" alt="<?= $topMobile['product_keywords']; ?>" class="product-thumb">
                                <?php } ?>
                                </a>
                            <h2><b><a href="<?= base_url('Home/details/').$topMobile['product_id']; ?>"><?= $topMobile['product_name']; ?></a></b></h2>
                            <div class="product-wid-price">
                                <ins><?= $topMobile['product_price']; ?><br>
                                <?= $topMobile['usd_price']; ?></ins> 
                            </div>                            
                        </div>
                        <?php } } ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="single-product-widget">
                        <h2 class="product-wid-title">Top Laptops</h2>
                        <a href="<?= base_url('Home/categories/2'); ?>" class="wid-view-more">View All</a>
                        <?php if($topLaptops) { 
                        foreach($topLaptops as $topLaptop) { ?>
                        <div class="single-wid-product">
                            <a href="<?= base_url('Home/details/').$topLaptop['product_id']; ?>">
                                
                                <?php if($topLaptop['product_image']) { ?>
                                <img src="<?= base_url('uploads/products/').$topLaptop['product_image']; ?>" alt="<?= $topLaptop['product_keywords']; ?>" class="product-thumb">
                                <?php } else { ?>
                                <img src="<?= base_url('uploads/products/itech.webp'); ?>" alt="<?= $topLaptop['product_keywords']; ?>" class="product-thumb">
                                <?php } ?>
                                </a>
                            <h2><b><a href="<?= base_url('Home/details/').$topLaptop['product_id']; ?>"><?= $topLaptop['product_name']; ?></a></b></h2>
                            <div class="product-wid-price">
                                <ins><?= $topLaptop['product_price']; ?><br>
                                <?= $topLaptop['usd_price']; ?></ins> 
                            </div>                            
                        </div>
                        <?php } } ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="single-product-widget">
                        <h2 class="product-wid-title">Top Camera's</h2>
                        <a href="<?= base_url('Home/categories/3'); ?>" class="wid-view-more">View All</a>
                        <?php if($topCameras) { 
                        foreach($topCameras as $topCamera) { ?>
                        <div class="single-wid-product">
                            <a href="<?= base_url('Home/details/').$topCamera['product_id']; ?>">
                                
                                <?php if($topLaptop['product_image']) { ?>
                                <img src="<?= base_url('uploads/products/').$topLaptop['product_image']; ?>" alt="<?= $topLaptop['product_keywords']; ?>" class="product-thumb">
                                <?php } else { ?>
                                <img src="<?= base_url('uploads/products/itech.webp'); ?>" alt="<?= $topLaptop['product_keywords']; ?>" class="product-thumb">
                                <?php } ?>
                                </a>
                            <h2><b><a href="<?= base_url('Home/details/').$topCamera['product_id']; ?>"><?= $topCamera['product_name']; ?></a></b></h2>
                            <div class="product-wid-price">
                                <ins><?= $topCamera['product_price']; ?><br>
                                <?= $topCamera['usd_price']; ?></ins> 
                            </div>                            
                        </div>
                        <?php } } ?>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End product widget area -->
 
    <div class="brands-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="brand-wrapper">
                        <div class="brand-list">
                            <img src="<?= base_url('public/img/brand1.png'); ?>" alt="iTech Brands">
                            <img src="<?= base_url('public/img/brand2.png'); ?>" alt="iTech Brands">
                            <img src="<?= base_url('public/img/brand3.png'); ?>" alt="iTech Brands">
                            <img src="<?= base_url('public/img/brand4.png'); ?>" alt="iTech Brands">
                            <img src="<?= base_url('public/img/brand5.png'); ?>" alt="iTech Brands">
                            <img src="<?= base_url('public/img/brand6.png'); ?>" alt="iTech Brands">
                            <img src="<?= base_url('public/img/brand1.png'); ?>" alt="iTech Brands">
                            <img src="<?= base_url('public/img/brand2.png'); ?>" alt="iTech Brands">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End brands area -->
    
    <?php include_once 'includes/footer.php'; ?>
    
    <?php include_once 'includes/js_files.php'; ?>
  </body>
</html>