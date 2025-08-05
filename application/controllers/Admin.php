<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
	
	public function __construct()
	{
		parent::__construct();
		$this->load->model('AdminModel');
		if(!$this->session->userdata('unique_Key'))
		return redirect('AdminLogin/index');
	}
	
	var $sub_title = false;
	var $sub_page = false;
	
	public function index()
	{
	   $data['title'] = $this->sub_title;
	   $data['sub_pages'] = $this->sub_page;
	   $this->load->view('admin/index',$data);
	}
	
	public function dashboard()
	{
	   $this->sub_title = 'Dashboard';
	  $this->sub_page = 'content';
	  $this->index();
	}
	
	public function notFound()
	{
	  $this->sub_title = '404 Page';
	  $this->sub_page = '404';
	  $this->index();
	}
	
	public function adminProfile()
	{
	  $data['title'] = 'Admin Profile';
	  $data['sub_pages'] = 'admin_profile';
	  $data['profile'] = $this->AdminModel->admin_profile();
	  $this->load->view('admin/index',$data);
		
	}
	
	public function addAdmin()
	{
	  $this->sub_title = 'Add New Admin';
	  $this->sub_page = 'add_admin';
	  if($this->form_validation->run('add_admin'))
	  { if($_POST) {
	  $pass =$this->input->post('password');
	  $password = hash('sha1',$pass);
			$input=array(
			   'name'=>$this->input->post('name'),
			   'shop'=>$this->input->post('shop'),
			   'email'=>$this->input->post('email'),
			   'password'=>$password,
			   'contact'=>$this->input->post('contact'),
			   'address'=>$this->input->post('address'),
			   'role'=>$this->input->post('role'),
			   'status'=>1);
		$rec = $this->AdminModel->insert('admin',$input);
		if($rec) { $this->session->set_flashdata('msg','Admin Added Successfully'); return redirect('Admin/addAdmin');
		} else { $this->session->set_flashdata('failed','Sorry!! Some Thing went Wrong'); } }
	  }
	  else
	  { 
	  }
	  $this->index();
	}
	
	public function viewAdmin()
	{
	  $data['title'] = 'View Admin';
	  $data['sub_pages'] = 'view_admin';
	  $data['select'] = $this->AdminModel->select('admin');
	  $this->load->view('admin/index',$data);
	}
	
	public function editAdmin($id)
	{
	  $data['title'] = 'Edit Admin';
	  $data['sub_pages'] = 'edit_admin';
	  $data['edit'] = $this->AdminModel->edit('admin','id',$id);
	  $this->load->view('admin/index',$data);
	}
	
	public function updateAdmin()
	{
	  if($_POST) {	
	  $id = $this->input->post('id');
			$data=array(
			   'name'=>$this->input->post('name'),
			   'email'=>$this->input->post('email'),
			   'contact'=>$this->input->post('contact'),
			   'address'=>$this->input->post('address'));  
			$result = $this->AdminModel->update('admin','id',$id,$data);
			if($result) { $this->session->set_flashdata('update_msg','Admin Updated Successfully');
			 return redirect('Admin/viewAdmin'); }
		    else $this->session->set_flashdata('update_failed','Sorry!! Some Thing went Wrong');
			return redirect('Admin/viewAdmin'); $this->session->set_flashdata('update_failed','Sorry!! Some Thing went Wrong');
		}
		else $this->viewAdmin();
	 }
	
	public function deleteAdmin($id)
	{
	  	$rec = $this->AdminModel->deleteAdmin($id);
		if($rec)
		{
		  $this->session->set_flashdata('delete_admin','Admin Deleted Successfully');	
		}
		else 
		{
		   $this->session->set_flashdata('failed_admin','Sorry!! Some Thing went Wrong');
		}
		return redirect('Admin/viewAdmin');
	}
	
	public function adminStatus($id,$status)
	{
	  $this->AdminModel->adminStatus($id,$status);
	  return redirect('Admin/viewAdmin');
	}
	
	public function changePassword()
	{
		$data['title'] = 'Change Password';
	    $data['sub_pages'] = 'changePassword';
		$this->load->view('admin/index',$data);
	}
	
	public function updatePassword()
	{
		$this->form_validation->set_rules('old', 'Old Password', 'trim|required|xss_clean');
		$this->form_validation->set_rules('new', 'Password', 'trim|required|xss_clean');
		$this->form_validation->set_rules('confirm', 'Confirm Password', 'required|matches[new]|trim|xss_clean');
		if ($this->form_validation->run() ) {
		$old = hash('sha1',$this->input->post('old'));
		$new = $this->input->post('new');
		$confirm = $this->input->post('confirm');
		$result = $this->AdminModel->checkPass($old);
		if($result > 0 ){
			 $show = $this->AdminModel->changePass($new);
			 if($show) $this->session->set_flashdata('successPass','Password Successfully Changed'); return redirect('Admin/changePassword');
		}else {
		  $this->session->set_flashdata('failedPass','Old password does not match');
		  return redirect('Admin/changePassword'); }
	}
	else { $this->session->set_flashdata('validation_error',validation_errors()); } 
	  $this->changePassword();
	}
	
// Brands

	public function brands()
	{
	  $data['title'] = 'View Brands';
	  $data['sub_pages'] = 'brands';
	  $data['brands'] = $this->AdminModel->brands();
	  $data['cats'] = $this->AdminModel->select('categories');
	  $this->load->view('admin/index',$data);
	}
	
	public function addbrand()
	{
	  if($_POST)
	  {  
	  $config['upload_path'] = './uploads/brands/';
      $config['allowed_types'] = 'gif|jpg|png|jpeg';
      $config['remove_spaces'] = FALSE;
	  $this->load->library('upload',$config);
	  $this->upload->do_upload('brand_pic');
			$input = array(
			   'cat_id' => $this->input->post('cat'),
			   'brand_name' => $this->input->post('brand'),
			   'brand_desc' => $this->input->post('desc'),
			   'brand_logo' => $_FILES['brand_pic']['name'],
			   'brand_status' => 1);
		$result = $this->AdminModel->insert('brands',$input);
		if($result) { $this->session->set_flashdata('cat_add','Brand Added Successfully'); return redirect('Admin/brands'); }
		else { $this->session->set_flashdata('cat_fail','Sorry!! Some Thing went Wrong'); return redirect('Admin/brands'); }
	  }
	  $this->brands();
	}
	
	public function editbrand($brand_id)
	{
	  if($_POST) {	
	  $config['upload_path'] = './uploads/brands/';
      $config['allowed_types'] = 'gif|jpg|png|jpeg';
      $config['remove_spaces'] = FALSE;
	  $this->load->library('upload',$config);
	  if($_FILES['brand_pic']['name']){
	  $this->upload->do_upload('brand_pic');
			$data = array(
			   'cat_id' => $this->input->post('cat'),
			   'brand_name' => $this->input->post('brand'),
			   'brand_desc' => $this->input->post('desc'),
			   'brand_logo' => $_FILES['brand_pic']['name']);
			$result = $this->AdminModel->update('brands','brand_id',$brand_id,$data); }
	  else{
			$data = array(
			   'cat_id' => $this->input->post('cat'),
			   'brand_name' => $this->input->post('brand'),
			   'brand_desc' => $this->input->post('desc'));
			$result = $this->AdminModel->update('brands','brand_id',$brand_id,$data); }
			if($result) { $this->session->set_flashdata('update_cat','Brand Updated Successfully'); return redirect('Admin/brands'); }
		    else $this->session->set_flashdata('updateCat_failed','Sorry!! Some Thing went Wrong'); return redirect('Admin/brands');
	  }
		else $this->brands();
	 }
	 
	public function brandStatus($status,$brand_id)
	{
	  $this->AdminModel->brandStatus($status,$brand_id);
	  return redirect('Admin/brands');
	}
	
	public function deletebrand($brand_id)
	{
	  	$result = $this->AdminModel->delete('brands','brand_id',$brand_id);
		if($result) $this->session->set_flashdata('deleteCat','Brand Deleted Successfully');	
		else  $this->session->set_flashdata('failedCat','Sorry!! Some Thing went Wrong');
		return redirect('Admin/brands');
	}
	
// Outlets

	public function outlets()
	{
	  $data['title'] = 'View Outlet';
	  $data['sub_pages'] = 'outlet';
	  $data['outlets'] = $this->AdminModel->outlets();
	  $data['brands'] = $this->AdminModel->select('brands');
	  $this->load->view('admin/index',$data);
	}
	
	public function addOutlet()
	{
	  if($_POST)
	  {  
	  $config['upload_path'] = './uploads/outlets/';
      $config['allowed_types'] = 'gif|jpg|png|jpeg';
      $config['remove_spaces'] = FALSE;
	  $this->load->library('upload',$config);
	  $this->upload->do_upload('outlet_pic');
			$input = array(
			   'brand_id' => $this->input->post('brand'),
			   'outlet_city' => $this->input->post('outlet'),
			   'outlet_address' => $this->input->post('desc'),
			   'outlet_logo' => $_FILES['outlet_pic']['name'],
			   'outlet_status' => 1);
		$result = $this->AdminModel->insert('outlets',$input);
		if($result) { $this->session->set_flashdata('cat_add','Outlet Added Successfully'); return redirect('Admin/outlets'); }
		else { $this->session->set_flashdata('cat_fail','Sorry!! Some Thing went Wrong'); return redirect('Admin/outlets'); }
	  }
	  $this->outlets();
	}
	
	public function editOutlet($outlet_id)
	{
	  if($_POST) {	
	  $config['upload_path'] = './uploads/outlets/';
      $config['allowed_types'] = 'gif|jpg|png|jpeg';
      $config['remove_spaces'] = FALSE;
	  $this->load->library('upload',$config);
	  if($_FILES['brand_pic']['name']){
	  $this->upload->do_upload('outlet_pic');
			$data = array(
			   'brand_id' => $this->input->post('brand'),
			   'outlet_city' => $this->input->post('outlet'),
			   'outlet_address' => $this->input->post('desc'),
			   'outlet_logo' => $_FILES['outlet_pic']['name']);
			$result = $this->AdminModel->update('outlets','outlet_id',$outlet_id,$data); }
	  else{
			$data = array(
			   'brand_id' => $this->input->post('brand'),
			   'outlet_city' => $this->input->post('outlet'),
			   'outlet_address' => $this->input->post('desc'));
			$result = $this->AdminModel->update('outlets','outlet_id',$outlet_id,$data); }
			if($result) { $this->session->set_flashdata('update_cat','Outlet Updated Successfully'); return redirect('Admin/outlets'); }
		    else $this->session->set_flashdata('updateCat_failed','Sorry!! Some Thing went Wrong'); return redirect('Admin/outlets');
	  }
		else $this->outlets();
	 }
	 
	public function outletStatus($status,$outlet_id)
	{
	  $this->AdminModel->outletStatus($status,$outlet_id);
	  return redirect('Admin/outlets');
	}
	
	public function deleteOutlet($outlet_id)
	{
	  	$result = $this->AdminModel->delete('outlets','outlet_id',$outlet_id);
		if($result) $this->session->set_flashdata('deleteCat','Outlet Deleted Successfully');	
		else  $this->session->set_flashdata('failedCat','Sorry!! Some Thing went Wrong');
		return redirect('Admin/outlets');
	}

// Categories

	public function categories()
	{
	  $data['title'] = 'View Categories';
	  $data['sub_pages'] = 'category';
	  $data['cats'] = $this->AdminModel->select('categories');
	  $this->load->view('admin/index',$data);
	}
	
	public function addCat()
	{
	  if($_POST)
	  {  
	  $config['upload_path'] = './uploads/categories/';
      $config['allowed_types'] = 'gif|jpg|png|jpeg';
      $config['remove_spaces'] = FALSE;
	  $this->load->library('upload',$config);
	  $this->upload->do_upload('cat_pic');
	  $this->upload->do_upload('banner');
			$input = array(
			   'cat_name' => $this->input->post('cat'),
			   'cat_desc' => $this->input->post('cat_desc'),
			   'cat_pic' => $_FILES['cat_pic']['name'],
			   'cat_banner' => $_FILES['banner']['name'],
			   'cat_status' => 1);
		$result = $this->AdminModel->insert('categories',$input);
		if($result) { $this->session->set_flashdata('cat_add','Category Added Successfully'); return redirect('Admin/categories'); }
		else { $this->session->set_flashdata('cat_fail','Sorry!! Some Thing went Wrong'); return redirect('Admin/categories'); }
	  }
	  $this->categories();
	}
	
	public function editCat($cat_id)
	{
	  if($_POST) {
	  $config['upload_path'] = './uploads/categories/';
      $config['allowed_types'] = 'gif|jpg|png|jpeg';
      $config['remove_spaces'] = FALSE;
	  if($_FILES['cat_pic']['name'] && $_FILES['cat_banner']['name']) {
	  $this->load->library('upload',$config);
	  $this->upload->do_upload('cat_pic');
	  $this->upload->do_upload('cat_banner');
			$data = array(
			   'cat_name' => $this->input->post('cat'),
			   'cat_desc' => $this->input->post('cat_desc'),
			   'cat_pic' => $_FILES['cat_pic']['name'],
			   'cat_banner' => $_FILES['cat_banner']['name']); }
		elseif($_FILES['cat_pic']['name']) {
	  $this->load->library('upload',$config);
	  $this->upload->do_upload('cat_pic');
			$data = array(
			   'cat_name' => $this->input->post('cat'),
			   'cat_desc' => $this->input->post('cat_desc'),
			   'cat_pic' => $_FILES['cat_pic']['name']); }
	   elseif($_FILES['cat_banner']['name']) {
	  $this->load->library('upload',$config);
	  $this->upload->do_upload('cat_banner');
			$data = array(
			   'cat_name' => $this->input->post('cat'),
			   'cat_desc' => $this->input->post('cat_desc'),
			   'cat_banner' => $_FILES['cat_banner']['name']); }
	   else { 
	   $data = array(
			   'cat_name' => $this->input->post('cat'),
			   'cat_desc' => $this->input->post('cat_desc'));
	   }
			$result = $this->AdminModel->update('categories','cat_id',$cat_id,$data);
			if($result) { $this->session->set_flashdata('update_cat','Category Updated Successfully'); return redirect('Admin/categories'); }
		    else $this->session->set_flashdata('updateCat_failed','Sorry!! Some Thing went Wrong'); return redirect('Admin/categories');
	  }
		else $this->categories();
	 }
	 
	public function catStatus($status,$cat_id)
	{
	  $this->AdminModel->catStatus($status,$cat_id);
	  return redirect('Admin/categories');
	}
	
	public function deleteCat($cat_id)
	{
	  	$result = $this->AdminModel->delete('categories','cat_id',$cat_id);
		if($result) $this->session->set_flashdata('deleteCat','Category Deleted Successfully');	
		else  $this->session->set_flashdata('failedCat','Sorry!! Some Thing went Wrong');
		return redirect('Admin/categories');
	}
	
// Sub Categories
	
	public function subCategories()
	{
	  $data['title'] = 'View Sub Categories';
	  $data['sub_pages'] = 'sub_category';
	  $data['cats'] = $this->AdminModel->select('categories');
	  $data['sub'] = $this->AdminModel->selectSubCat();
	  $this->load->view('admin/index',$data);
	}
	
	public function addSubCat()
	{
	  if($_POST)
	  {
	  $config['upload_path'] = './uploads/Subcategories/';
      $config['allowed_types'] = 'gif|jpg|png|jpeg';
      $config['remove_spaces'] = FALSE;
	  $this->load->library('upload',$config);
	  $this->upload->do_upload('cat_pic');
			$input = array(
			   'cat_id' => $this->input->post('cat'),
			   'sub_cat' => $this->input->post('sub'),
			   'sub_cat_pic' => $_FILES['cat_pic']['name'],
			   'sub_desc' => $this->input->post('desc'),
			   'sub_status' => 1);
			   //print_r($input); exit;
		$result = $this->AdminModel->insert('sub_cat',$input);
		if($result) { $this->session->set_flashdata('sub_add','Sub Category Added Successfully'); return redirect('Admin/subCategories'); }
		else { $this->session->set_flashdata('sub_fail','Sorry!! Some Thing went Wrong'); return redirect('Admin/subCategories'); }
	  }
	  $this->subCategories();
	}
	
	public function editSubCat($sub_id)
	{
	  if($_POST) {	
	  $config['upload_path'] = './uploads/Subcategories/';
      $config['allowed_types'] = 'gif|jpg|png|jpeg';
      $config['remove_spaces'] = FALSE;
	  $this->load->library('upload',$config);
	  $this->upload->do_upload('cat_pic');
			$data = array(
			   'cat_id' => $this->input->post('cat'),
			   'sub_cat' => $this->input->post('sub'),
			   'sub_cat_pic' => $_FILES['cat_pic']['name'],
			   'sub_desc' => $this->input->post('desc'));
			$result = $this->AdminModel->update('sub_cat','sub_id',$sub_id,$data);
			if($result) { $this->session->set_flashdata('update_sub','Sub Category Updated Successfully'); return redirect('Admin/subCategories'); }
		    else $this->session->set_flashdata('updatesub_failed','Sorry!! Some Thing went Wrong'); return redirect('Admin/subCategories');	}
		else $this->viewSubCategories();
	 }
	
	public function subCatStatus($status,$sub_id)
	{
	  $this->AdminModel->subCatStatus($status,$sub_id);
	  return redirect('Admin/subCategories');
	}
	
	public function deleteSubCat($sub_id)
	{
	  	$result = $this->AdminModel->delete('sub_cat','sub_id',$sub_id);
		if($result) $this->session->set_flashdata('deleteSubCat','Sub Category Deleted Successfully');	
		else  $this->session->set_flashdata('failedSubCat','Sorry!! Some Thing went Wrong');
		return redirect('Admin/subCategories');
	}	
	
// Products

	public function products()
	{
	  $data['title'] = 'View Products';
	  $data['sub_pages'] = 'products';
	  $data['select'] = $this->AdminModel->products();
	  $this->load->view('admin/index',$data);
	}
	
	public function subAjax($cat_id)
	{
	  $cats = $this->AdminModel->edit('sub_cat','cat_id',$cat_id);
	  //print_r($cats);exit;
	  if($cats > 0) {
	  foreach($cats as $row) {
		echo '<option value=" '. $row['sub_id'] . '"> '. $row['sub_cat'] .' </option>';  
	  } } else { echo "<option value='0'>No Sub Category Found</option>"; }
	}
	
	public function addProduct()
	{
	  $data['title'] = 'Add Product';
	  $data['sub_pages'] = 'addProduct';
	  $data['cats'] = $this->AdminModel->categoriesNames();
	  $data['brands'] = $this->AdminModel->brandsNames();
	  $data['products'] = $this->AdminModel->productNames();
	  $this->load->view('admin/index',$data);
	}
	
	public function insertProduct()
	{
	    $date = str_replace('/', '-', $_POST['date']);
	  if($_POST)
	  {
	  $config['upload_path'] = './uploads/products/';
      $config['allowed_types'] = 'gif|jpg|png|jpeg';
      $config['remove_spaces'] = FALSE;
	  $this->load->library('upload',$config);
	  $this->upload->do_upload('pic');
	  $data1 = $this->upload->data();
	  $image_path = $data1['raw_name'] . $data1['file_ext'];
		$data = array(
			   'cat_id' => $this->input->post('cat'),
			   'sub_id' => $this->input->post('sub'),
			   'brand_id' => $_POST['brand'],
			   'user_id' => $this->session->userdata('unique_Key'),
			   'product_name' => $_POST['title'],
			   'product_price' => $_POST['rs'],
			   'usd_price' => $_POST['usd'],
			   'product_desc' => $_POST['desc'],
			   'product_specification' => $_POST['spec'],
			   'product_image' => $image_path,
			   'launch_date' => date('Y-m-d',strtotime($date)),
			   'product_keywords' => $_POST['keyword'],
			   'product_status' => 1);
		$result = $this->AdminModel->insert('products',$data);
		if($result) { $this->session->set_flashdata('add','Product Added Successfully'); return redirect('Admin/addProduct'); }
		else { $this->session->set_flashdata('fail','Sorry!! Some Thing went Wrong'); return redirect('Admin/addProduct'); }
	  }
	  $this->addProduct();
	}
	
	public function insertImages()
	{
	  if($_POST)
	  {
	  $config['upload_path'] = './uploads/products/';
      $config['allowed_types'] = 'gif|jpg|png|jpeg';
	  $this->load->library('upload',$config);
	  $this->upload->do_upload('pic');
	  $data1 = $this->upload->data();
	  $image_path = $data1['raw_name'] . $data1['file_ext'];
		$data = array(
			   'product_id' => $_POST['pro'],
			   'image_name' => $image_path);
		$result = $this->AdminModel->insert('images',$data);
		if($result) { $this->session->set_flashdata('addImage','Image Added Successfully'); return redirect('Admin/addProduct'); }
		else { $this->session->set_flashdata('failImage','Sorry!! Some Thing went Wrong'); return redirect('Admin/addProduct'); }
	  }
	  $this->addProduct();
	}
	
	public function editProduct($id)
	{
	  $data['title'] = 'Edit Product';
	  $data['sub_pages'] = 'editProduct';
	  $data['cats'] = $this->AdminModel->categoriesNames();
	  $data['sub'] = $this->AdminModel->select('sub_cat');
	  $data['brands'] = $this->AdminModel->brandsNames();
	  $data['editcat'] = $this->AdminModel->editCat($id);
	  $data['edit'] = $this->AdminModel->editProduct($id);
	  $this->load->view('admin/index',$data);
	}
	
	public function updateProduct()
	{
	    
	  $config['upload_path'] = './uploads/products/';
      $config['allowed_types'] = 'gif|jpg|png|jpeg';
	  $this->load->library('upload',$config);
	  $this->upload->do_upload('pic');
	  $data1 = $this->upload->data();
	  $image_path = $data1['raw_name'] . $data1['file_ext'];
	  if($_POST){
	  if($_FILES['pic']['name'] == '') {
		$data = array(
			   'cat_id' => $this->input->post('cat'),
			   'sub_id' => $this->input->post('sub'),
			   'brand_id' => $_POST['brand'],
			   'product_name' => $_POST['title'],
			   'product_price' => $_POST['rs'],
			   'usd_price' => $_POST['usd'],
			   'product_desc' => $_POST['desc'],
			   'product_specification' => $_POST['spec'],
			   'launch_date' => $_POST['date'],
			   'product_keywords' => $_POST['keyword']);
	  } else {
		$data = array(
			   'cat_id' => $this->input->post('cat'),
			   'sub_id' => $this->input->post('sub'),
			   'brand_id' => $_POST['brand'],
			   'product_name' => $_POST['title'],
			   'product_price' => $_POST['rs'],
			   'usd_price' => $_POST['usd'],
			   'product_desc' => $_POST['desc'],
			   'product_specification' => $_POST['spec'],
			   'product_image' => $image_path,
			   'launch_date' => $_POST['date'],
			   'product_keywords' => $_POST['keyword']);  
	  }
			$result = $this->AdminModel->update('products','product_id',$_POST['id'],$data);
			if($result) { $this->session->set_flashdata('update_msg','Product Updated Successfully'); return redirect('Admin/products'); }
		    else $this->session->set_flashdata('update_failed','Sorry!! Some Thing went Wrong'); return redirect('Admin/products');	}
		else $this->products();
	 }
	
	public function proStatus($pro_id,$status)
	{
	  $this->AdminModel->proStatus($pro_id,$status);
	  return redirect('Admin/products');
	}
	
	public function deleteProduct($pro_id)
	{
	  	$result = $this->AdminModel->delete('products','product_id',$pro_id);
		if($result) $this->session->set_flashdata('deletePro','Product Deleted Successfully');	
		else  $this->session->set_flashdata('failedPro','Sorry!! Some Thing went Wrong');
		return redirect('Admin/products');
	}
	
// Orders

	public function orders()
	{ 
	  $data['title'] = 'View Orders';
	  $data['sub_pages'] = 'orders';
	  $data['select'] = $this->AdminModel->orders();
	  $this->load->view('admin/index',$data);
	}
	
	public function getReceipt($invoice)
	{
	  $data['title'] = 'Sales Invoice';
	  $data['select'] = $this->AdminModel->getReceipt($invoice);
	  $this->load->view('admin/pages/sales_invoice',$data);
	}
	 
	public function orderStatus($status,$o_id)
	{
	  $this->AdminModel->orderStatus($status,$o_id);
	  return redirect('Admin/orders');
	}
	
	public function deleteorder($o_id)
	{
	  	$result = $this->AdminModel->delete('orders','inv_no',$o_id);
		if($result) $this->session->set_flashdata('delete','Order Deleted Successfully');	
		else  $this->session->set_flashdata('failed','Sorry!! Some Thing went Wrong');
		return redirect('Admin/orders');
	}	
	
// Customers

	public function news()
	{
	  $data['title'] = 'View News';
	  $data['sub_pages'] = 'news';
	  $data['select'] = $this->AdminModel->news();
	  $this->load->view('admin/index',$data);
	}
	 
	public function newsStatus($status,$news_id)
	{
	  $this->AdminModel->newsStatus($status,$news_id);
	  return redirect('Admin/news');
	}
	
	public function deletecustomer($news_id)
	{
	  	$result = $this->AdminModel->delete('news','news_id',$news_id);
		if($result) $this->session->set_flashdata('delete','News Deleted Successfully');	
		else  $this->session->set_flashdata('failed','Sorry!! Some Thing went Wrong');
		return redirect('Admin/news');
	}
	
// Feedbacks

	public function feedbacks()
	{
	  $data['title'] = 'View Feedbacks';
	  $data['sub_pages'] = 'feedbacks';
	  $data['select'] = $this->AdminModel->select('feedbacks');
	  $this->load->view('admin/index',$data);
	}
	 
	public function feedbackStatus($status,$f_id)
	{
	  $this->AdminModel->feedbackStatus($status,$f_id);
	  return redirect('Admin/feedbacks');
	}
	
	public function deletefeedback($f_id)
	{
	  	$result = $this->AdminModel->delete('feedbacks','feedback_id',$f_id);
		if($result) $this->session->set_flashdata('delete','Feedback Deleted Successfully');	
		else  $this->session->set_flashdata('failed','Sorry!! Some Thing went Wrong');
		return redirect('Admin/feedbacks');
	}
	
// Back UP

	public function backup()
	{
	    echo "<script>alert('This mode has been disabled by admin!!! if you have any query please contact him')</script>";
	    echo "<script>window.open('dashboard','_SELF');</script>";
	    exit;
		$this->load->dbutil();
		$prefs = array(
        'tables'        => array('admin','brands','categories','customers','feedbacks','images','orders','products','sub_cat'),   // Array of tables to backup.
        'ignore'        => array(),                     // List of tables to omit from the backup
        'format'        => 'zip',                       // gzip, zip, txt
        'filename'      => 'backup.sql',              // File name - NEEDED ONLY WITH ZIP FILES
        'add_drop'      => TRUE,                        // Whether to add DROP TABLE statements to backup file
        'add_insert'    => TRUE,                        // Whether to add INSERT data to backup file
        'newline'       => "\n"                         // Newline character used in backup file
		);
		$backup = & $this->dbutil->backup($prefs);
		$db_name = 'backup-on-' . date("d-m-Y-H-i-s") . '.zip';
		$save = 'backup/database_backup/' . $db_name;
		$this->load->helper('file');
		//write_file($save, $backup);
		$this->load->helper('download');
		force_download($db_name, $backup);
	}	
}
 ?>