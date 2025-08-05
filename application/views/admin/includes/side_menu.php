<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu">
        <li class="header">MAIN NAVIGATION</li>
        <li class="active treeview">
          <a href="<?= base_url('Admin/dashboard'); ?>">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
          </a>
        </li>
        <?php if($this->session->userdata('role') == "admin") { ?>
        <li>
          <a href="<?= base_url('Admin/viewAdmin'); ?>">
            <i class="fa fa-odnoklassniki"></i> <span>Manage User's</span>
          </a>
        </li>
        <?php } ?>
        <li>
          <a href="<?= base_url('Admin/categories'); ?>">
            <i class="fa fa-list-alt"></i> <span>Manage Categories</span>
          </a>
        </li>
        <li>
          <a href="<?= base_url('Admin/subCategories'); ?>">
            <i class="fa fa-list"></i> <span>Manage Sub-Categories</span>
          </a>
        </li>
        <li>
          <a href="<?= base_url('Admin/brands'); ?>">
            <i class="fa fa-xing"></i> <span>Manage Brands</span>
          </a>
        </li>
        <li>
          <a href="<?= base_url('Admin/outlets'); ?>">
            <i class="fa fa-list"></i> <span>Manage Outlets</span>
          </a>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-product-hunt"></i>
            <span>Manage Products's</span>
            <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?= base_url('Admin/addProduct'); ?>"><i class="fa fa-circle-o"></i> Add Product</a></li>
            <li><a href="<?= base_url('Admin/products'); ?>"><i class="fa fa-circle-o"></i> View Products</a></li>
          </ul>
        </li>
        <li>
          <a href="<?= base_url('Admin/customers'); ?>">
            <i class="fa fa-users"></i> <span>Manage News</span>
          </a>
        </li>
         <li>
          <a href="<?= base_url('Admin/feedbacks'); ?>">
            <i class="fa fa-th"></i> <span>Feedback</span>
          </a>
        </li>
        <li class="header">BACKUP'S</li>
        <li>
          <a href="<?= base_url('Admin/backup'); ?>">
            <i class="fa fa-download"></i> <span>Website Backup</span>
            <small class="label pull-right bg-green">new</small>
          </a>
        </li>
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>