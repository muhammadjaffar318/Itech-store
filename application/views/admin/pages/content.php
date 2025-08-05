<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <b>Dashboard </b> Site Statistics
        <small>Control Panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Info boxes -->
      <div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3><?= $this->db->count_all_results('products'); ?></h3>

              <p>Total Products</p>
            </div>
            <div class="icon">
             <i class="fa fa-product-hunt"></i>
            </div>
            <a href="<?= base_url('Admin/products'); ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-orange">
            <div class="inner">
              <h3><?= $this->db->count_all_results('categories'); ?></h3>

              <p>Total Categories</p>
            </div>
            <div class="icon">
              <i class="fa fa-list"></i>
            </div>
            <a href="<?= base_url('Admin/categories'); ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <h3><?= $this->db->count_all_results('sub_cat'); ?></h3>

              <p>Total Sub-Categories</p>
            </div>
            <div class="icon">
              <i class="fa fa-list-alt"></i>
            </div>
            <a href="<?= base_url('Admin/subCategories'); ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <h3><?= $this->db->count_all_results('brands'); ?></h3>

              <p>Total Brands</p>
            </div>
            <div class="icon">
              <i class="fa fa-xing"></i>
            </div>
            <a href="<?= base_url('Admin/brands'); ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>
      
      <!-- /.row -->
      <div class="row">
      <div class="col-xs-6">
      <!-- TABLE: LATEST ORDERS -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Latest Products</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <div class="table-responsive">
                <table class="table no-margin">
                  <thead>
                  <tr>
                    <th>S.No</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Brand</th>
                  </tr>
                  </thead>
                  <tbody>
                  <?php $this->db->select('products.product_name,categories.cat_name,brand_name');
		$this->db->from('products');
		$this->db->join('categories','categories.cat_id = products.cat_id','left');
		$this->db->join('brands','products.brand_id = brands.brand_id','left');
		$this->db->order_by('product_id', "DESC");
		$this->db->limit(4);
		$query = $this->db->get();
		$result = $query->result_array();
		if($result > 0) { $i = 0; foreach($result as $latest) { $i++; ?>
                  <tr>
                    <td><?= $i; ?></td>
                    <td><?= $latest['product_name'] ?></td>
                    <td>
                      <div class="sparkbar" data-color="#00a65a" data-height="20"><?= $latest['cat_name'] ?></div>
                    </td>
                    <td>
                      <div class="sparkbar" data-color="#00a65a" data-height="20"><?= $latest['brand_name'] ?></div>
                    </td>
                  </tr>
                  <?php } } ?>
                  </tbody>
                </table>
              </div>
              <!-- /.table-responsive -->
            </div>
            <!-- /.box-body -->
            <div class="box-footer clearfix">
              <a href="<?= base_url(); ?>" class="btn btn-sm btn-info btn-flat pull-left">Add New Product</a>
              <a target="_blank" href="<?= base_url('Admin/orders'); ?>" class="btn btn-sm btn-default btn-flat pull-right">Products List</a>
            </div>
            <!-- /.box-footer -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
        
         <div class="col-md-3">
          <!-- Info Boxes Style 2 -->
          <div class="info-box bg-yellow">
            <span class="info-box-icon"><i class="fa fa-bold"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">News / Blog</span>
              <span class="info-box-number"><?=$this->db->count_all_results('news'); ?></span>

              <div class="progress">
                <div class="progress-bar" style="width: 50%"></div>
              </div>
              <span class="progress-description">
              Total Blogs
                  </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
          <div class="info-box bg-green">
            <span class="info-box-icon"><i class="fa fa-plug"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Outlets</span>
              <span class="info-box-number"><?= $this->db->count_all_results('outlets'); ?></span>

              <div class="progress">
                <div class="progress-bar" style="width: 20%"></div>
              </div>
              <span class="progress-description">
              Total Outlets
                  </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
          <div class="info-box bg-red">
            <span class="info-box-icon"><i class="fa fa-users"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Registered Users</span>
              <span class="info-box-number"><?= $this->db->where('status',1)->count_all_results('admin'); ?></span>

              <div class="progress">
                <div class="progress-bar" style="width: 70%"></div>
              </div>
              <span class="progress-description">
                    Number of registered users
                  </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <div class="col-md-3">
          <!-- Info Boxes Style 2 -->
          <div class="info-box">
            <span class="info-box-icon bg-yellow"><i class="fa fa-user-o"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Active Reviews</span>
              <span class="info-box-number"><?= $this->db->count_all_results('reviews'); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
          <div class="info-box">
            <span class="info-box-icon bg-green"><i class="fa fa-clock-o"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Pending Reviews</span>
              <span class="info-box-number"><?= 0; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
          <div class="info-box">
            <span class="info-box-icon bg-aqua"><i class="fa fa-envelope-o"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">UnRead Feedbacks</span>
              <span class="info-box-number"><?= $this->db->where('status',0)->count_all_results('feedbacks'); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>