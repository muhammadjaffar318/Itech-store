<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<header class="main-header">
    <!-- Logo -->
    <a href="<?php echo base_url('Admin/dashboard'); ?>" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><b>L</b>TE</span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg">
      <i class="fa fa-bolt"></i> <b>iTech</b>Prices</span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
        <li><a target="_blank" href="<?= base_url('Home/'); ?>"> <i class="fa fa-users"></i> Go To <b> <span class="hidden-xs"> Front Site</span>
				</b></a></li>
        <li><a href="<?= base_url('Admin/changePassword'); ?>"> <i class="fa fa-key"></i><b> <span class="hidden-xs"> Change Password</span>
				</b></a></li>
          <li><a> <i class="fa fa-calendar"></i><b>
								<?php
								$Today = date('y:m:d',time());
								//$Today = date('y:m:d');
								$new = date('l, F d, Y', strtotime($Today));
								echo $new;
								?>
				</b></a></li>
                <?php $profile = $this->AdminModel->admin_profile();
				if($profile > 0) {
		        foreach($profile as $row)  { ?>
                <li>
                <a href="javascript:void(0);">
                <i class="fa fa-user"></i>
              <b>Welcome: </b>
              <span class="hidden-xs"><?= $row['name'];  ?></span>
            </a>
            </li><?php } } else { ?>
            <li>
                <a href="javascript:void(0);">
                <i class="fa fa-user"></i>
              <b>Welcome: </b>
              <span class="hidden-xs">Owner</span>
            </a>
            </li>
            <?php } ?>
          <li class="active hov"> 
          <a href="<?= base_url('AdminLogin/logout'); ?>">
          <i class="fa fa-power-off"></i><b> Log Out</b></a>
          </li>
        </ul>
      </div>
    </nav>
  </header>