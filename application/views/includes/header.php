<div class="header-area">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="user-menu">
                        <ul>
                            <li><a href="<?= base_url('privacy-policy') ?>"><i class="fa fa-book fa-lg"></i> Privacy Policy</a></li>
                            <li><a href="<?= base_url('term-of-services') ?>"><i class="fa fa-info fa-lg"></i> Term of Services</a></li>
                            <li><a href="<?= base_url('Disclaimer') ?>"><i class="fa fa-legal fa-lg"></i> Disclaimer</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="header-right">
                        <ul class="list-unstyled list-inline">
                            <li><a href=""><i class="fa fa-user"></i> Login</a></li>

                            <li><a href=""><i class="fa fa-user"></i> Contact</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End header area -->
    
    <div class="site-branding-area">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <div class="logo">
                        <h1><a href="./"><img src="<?= base_url('public/img/logo.png'); ?>"></a></h1>
                    </div>
                </div>
                
              <!--  <div class="col-sm-6">
                    <div class="shopping-item">
                        <a href="cart.html">Cart - <span class="cart-amunt">$100</span> <i class="fa fa-shopping-cart"></i> <span class="product-count">5</span></a>
                    </div> 
                </div>-->
            </div>
        </div>
    </div> <!-- End site branding area -->
    
    <div class="mainmenu-area">
        <div class="container">
            <div class="row">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div> 
                <div class="navbar-collapse collapse">
                    <ul class="nav navbar-nav">
                        <li class="active"><a href="<?= base_url('Home'); ?>">Home</a></li>
                        <?php if($cats) {
                                $i = 0;
                            foreach($cats as $f_cat) {
                                if($i < 6) { $i++;
                            if($f_cat['cat_status'] == 0) continue; ?>
                            <li><a href="<?= base_url('Home/categories/').$f_cat['cat_id']; ?>"><?= $f_cat['cat_name']; ?></a></li>
                            <?php } } } ?>
                    </ul>
                </div>  
            </div>
        </div>
    </div> <!-- End mainmenu area -->