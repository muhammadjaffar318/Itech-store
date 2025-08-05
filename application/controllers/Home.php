<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
	
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Authenticate');
		if($this->input->get('del') != '') {
		  $del = $this->input->get('del');
		  $this->cart->remove($del); }
	}
	
	public function index()
	{
		$data['title'] = 'Home | iTech Prices';
		$data['description'] = 'Home | iTech Prices';
		$data['keywords'] = 'Home | iTech Prices';
		$data['cats'] = $this->Authenticate->selectRand('categories');
		$data['mobiles'] = $this->Authenticate->latestMobile();
		$data['laptops'] = $this->Authenticate->latestLaptop();
		$data['cameras'] = $this->Authenticate->latestCameras();
		$data['topMobiles'] = $this->Authenticate->topMobiles();
		$data['topLaptops'] = $this->Authenticate->topLaptops();
		$data['topCameras'] = $this->Authenticate->topCameras();
		$this->load->view('index',$data);
	}
	
	public function details($id)
	{
		$data['details'] = $this->Authenticate->details($id);
		$data['title'] = $data['details'][0]['product_name'].' | iTech Prices';
		$data['description'] = $data['details'][0]['product_desc'].' | iTech Prices';
		$data['keywords'] = $data['details'][0]['product_keywords'].' | iTech Prices';
		$data['cats'] = $this->Authenticate->selectRand('categories');
		$data['products'] = $this->Authenticate->RandProduct($data['details'][0]['cat_id']);
		$data['brands'] =  $this->Authenticate->selectBrands($data['details'][0]['cat_id']);
	//	print_r($data['details']);
	//	$data['laptops'] = $this->Authenticate->latestLaptop();
	//	$data['cameras'] = $this->Authenticate->latestCameras();
	//	$data['topMobiles'] = $this->Authenticate->topMobiles();
	//	$data['topLaptops'] = $this->Authenticate->topLaptops();
	//	$data['topCameras'] = $this->Authenticate->topCameras();
		$this->load->view('details',$data);
	}
	public function brands($brands){
	    $this->load->library('pagination');
	    if(!$this->uri->segment(4)){
           $pages=1;
    	  }
         else{
           $pages=$this->uri->segment(4);
         }
	    $config=[
	        'base_url' => base_url('Home/brands/'.$brands),
            'per_page' =>32,
            'total_rows' => $this->Authenticate->categories_row($brands,'brand_id'),
            'use_page_numbers' => true,
			'full_tag_open' => '<ul class="pagination">',
			'full_tag_close' => '<ul>',
			'first_tag_open' => '<li>',
			'first_tag_close' => '</li>',
			'last_tag_open' => '<li>',
			'last_tag_close' => '</li>',
			'next_tag_open' => '<li>',
			'next_tag_close' => '</li>',
			'prev_tag_open' => '<li>',
			'prev_tag_close' => '</li>',
			'num_tag_open' => '<li>',
			'num_tag_close' => '</li>',
			'cur_tag_open' => '<li class="active"><a>',
			'cur_tag_close' => '</a></li>',
			'cur_page'=> $pages
            
     ];
	    $this->pagination->initialize($config);
	    $data['categoriesProduct']=$this->Authenticate->brands($brands,$config['per_page'],$pages);
	    $data['brandTitle']=$this->Authenticate->brandTitle($brands);
	    $data['categories'] = $this->Authenticate->categoriesAll($brands);
	    $data['title'] = $data['brandTitle'][0]['brand_name'].' | iTech Prices';
		$data['description'] = $data['categories'][0]['cat_desc'].' | iTech Prices';
		$data['keywords'] = $data['categories'][0]['cat_name'].' | iTech Prices';
		$data['cats'] = $this->Authenticate->selectRand('categories');
		$data['links'] = $this->pagination->create_links();
		$this->load->view('categories',$data);
	  	}
	
	public function categories($id)
	{
	  if(!$this->uri->segment(4)){
	      $pages=1;
	  }
     else{
       $pages=$this->uri->segment(4);
     }
	    $this->load->library('pagination');
        $config=[
            'base_url' => base_url('Home/categories/'.$id),
            'per_page' =>32,
            'total_rows' => $this->Authenticate->categories_row($id),
            'use_page_numbers' => true,
            'use_page_numbers' => true,
			'full_tag_open' => '<ul class="pagination">',
			'full_tag_close' => '<ul>',
			'first_tag_open' => '<li>',
			'first_tag_close' => '</li>',
			'last_tag_open' => '<li>',
			'last_tag_close' => '</li>',
			'next_tag_open' => '<li>',
			'next_tag_close' => '</li>',
			'prev_tag_open' => '<li>',
			'prev_tag_close' => '</li>',
			'num_tag_open' => '<li>',
			'num_tag_close' => '</li>',
			'cur_tag_open' => '<li class="active"><a>',
			'cur_tag_close' => '</a></li>',
			'cur_page'=> $pages
     ];
        $this->pagination->initialize($config);
	    $data['categories'] = $this->Authenticate->categories($id);
		$data['title'] = $data['categories'][0]['cat_name'].' | iTech Prices';
		$data['description'] = $data['categories'][0]['cat_desc'].' | iTech Prices';
		$data['keywords'] = $data['categories'][0]['cat_name'].' | iTech Prices';
		$data['brandTitle']='';
		$data['cats'] = $this->Authenticate->selectRand('categories');
		$data['categoriesProduct']=$this->Authenticate->categoriesProduct($id,$config['per_page'],$pages);
		$data['links'] = $this->pagination->create_links();
		$this->load->view('categories',$data);
	}
	public function priceRange($price){
	     $this->load->library('pagination');
	     if(!$this->uri->segment(4)){
           $pages=1;
    	  }
         else{
           $pages=$this->uri->segment(4);
         }
         
            $price2=$price+39;
    	    $lessPrice= 'Rs. '.$price.',000';
    	    $graterPrice= 'Rs. '.$price2.',999';
    	    if($price==160){
    	        $graterPrice= 'Rs. '.$price2.',9999999';    
    	    }
	        if($price==0){
	            $rangeTitle ='Less then Rs 40,000';
	        }
	        if($price==160){
	            $rangeTitle ='Grater Then Rs 160,000';
	        }
	        else{
	            $rangeTitle ='Between '.$lessPrice .' to '.$graterPrice;
	        }
        $config=[
            'base_url' => base_url('Home/priceRange/'.$price),
            'per_page' =>32,
            'total_rows' =>$this->Authenticate->price_rows($lessPrice,$graterPrice),
            'use_page_numbers' => true,
            'use_page_numbers' => true,
			'full_tag_open' => '<ul class="pagination">',
			'full_tag_close' => '<ul>',
			'first_tag_open' => '<li>',
			'first_tag_close' => '</li>',
			'last_tag_open' => '<li>',
			'last_tag_close' => '</li>',
			'next_tag_open' => '<li>',
			'next_tag_close' => '</li>',
			'prev_tag_open' => '<li>',
			'prev_tag_close' => '</li>',
			'num_tag_open' => '<li>',
			'num_tag_close' => '</li>',
			'cur_tag_open' => '<li class="active"><a>',
			'cur_tag_close' => '</a></li>',
			'cur_page'=> $pages
            
     ];
        $this->pagination->initialize($config);
	    $data['categoriesProduct']=$this->Authenticate->selectRange($lessPrice,$graterPrice,$config['per_page'],$pages);
	    $data['brandTitle']=array(array("brand_name"=> $rangeTitle));
	    $data['categories'] = $this->Authenticate->categoriesAll();
	    $data['title'] = 'some text';
		$data['description'] = $data['categories'][0]['cat_desc'].' | iTech Prices';
    	$data['keywords'] = $data['categories'][0]['cat_name'].' | iTech Prices';
    	$data['cats'] = $this->Authenticate->selectRand('categories');
    	$this->load->view('categories',$data);
	}
	
	

	public function about(){
	    $data['title'] = 'About Us | iTech Prices';
		$data['description'] = 'About Us | iTech Prices';
		$data['keywords'] = 'About Us | iTech Prices';
		$data['cats'] = $this->Authenticate->selectRand('categories');
		$this->load->view('about',$data);
	}
	
	public function privacy(){
	    $data['title'] = 'Privacy Policy | iTech Prices';
		$data['description'] = 'Privacy Policy | iTech Prices';
		$data['keywords'] = 'Privacy Policy | iTech Prices';
		$data['cats'] = $this->Authenticate->selectRand('categories');
		$this->load->view('privacy',$data);
	}
	
	public function terms(){
	    $data['title'] = 'Terms of Services | iTech Prices';
		$data['description'] = 'Terms of Services | iTech Prices';
		$data['keywords'] = 'Terms of Services | iTech Prices';
		$data['cats'] = $this->Authenticate->selectRand('categories');
		$this->load->view('terms',$data);
	}
	
	public function disclaimer(){
	    $data['title'] = 'Disclaimer | iTech Prices';
		$data['description'] = 'Disclaimer | iTech Prices';
		$data['keywords'] = 'Disclaimer | iTech Prices';
		$data['cats'] = $this->Authenticate->selectRand('categories');
		$this->load->view('disclaimer',$data);
	}
	
	public function filter(){
	    $data['title'] = 'Advance Filter | iTech Prices';
		$data['description'] = 'Advance Filter | iTech Prices';
		$data['keywords'] = 'Advance Filter | iTech Prices';
		$data['cats'] = $this->Authenticate->selectRand('categories');
		$data['categoriesName']=$this->Authenticate->categoriesName();
		//$data['barndName']=$this->Authenticate->brandsName();
		$data['allProduct']=$this->Authenticate->selectAllProduct();
	    $this->load->view('filter',$data);
	
	   
	}
	public function brandOnly(){
	    $data=$this->input->post('cat_id');
	    $result=$this->Authenticate->brandsName($data);
	    print_r(json_encode($result));
	    
	}
	public function filterResult($b_id=null,$cat_id=null){
	    
	    if(!$this->uri->segment(5)){
           $pages=1;
    	  }
         else{
           $pages=$this->uri->segment(5);
         }	
	    $base = base_url('Home/filterResult');
	    if($b_id && $cat_id>0) { $dataFilter=array('product_name'=>'',
	    'cat_id'=>$cat_id,
	    'brand_id'=>$b_id,
	    'product_price'=>''); }
	    elseif($b_id && $cat_id==-2) {
	    $dataFilter=array('product_name'=>'',
	    'cat_id'=>'',
	    'brand_id'=>$b_id,
	    'product_price'=>'');
	     }
	     elseif($cat_id && $cat_id==-1) { $dataFilter=array('product_name'=>'',
	     'cat_id'=>$b_id,
	    'brand_id'=>'',
	    'product_price'=>''); 

	     }
	    else {
	    $dataFilter=array('product_name'=>$this->input->post('sar_name'),
	    'cat_id'=>$this->input->post('sar_categories'),
	    'brand_id'=>$this->input->post('sar_brands'),
	    'product_price'=>$this->input->post('sar_price'));
	        
	     }
         $total_row=0;
         if($dataFilter['cat_id']){
	        $cat_id=-1;
	        
	        }
	       if($dataFilter['brand_id']){
	        $cat_id=-2;
	        }
        if($dataFilter['brand_id'] && $dataFilter['cat_id'] && $cat_id>0){
	        $row1 = $this->Authenticate->categories_row($dataFilter['brand_id'],'brand_id');
	        $row2 = $this->Authenticate->categories_row($dataFilter['cat_id']);
	        $total_row = $row1 + $row2;
	        $base = base_url('Home/filterResult/'.$dataFilter['brand_id'].'/'.$dataFilter['cat_id']); 
	    }
	    
	    elseif($dataFilter['brand_id'] && $cat_id==-2){
	        $total_row = $this->Authenticate->categories_row($dataFilter['brand_id'],'brand_id');
	        $base = base_url('Home/filterResult/'.$dataFilter['brand_id']."/-2"); 
	
	    }
	    elseif($dataFilter['cat_id'] && $cat_id==-1){
	        $total_row = $this->Authenticate->categories_row($dataFilter['cat_id']);
	         $base = base_url('Home/filterResult/'.$dataFilter['cat_id']."/-1");

	    }
	    $this->load->library('pagination');
        $config=[
            'base_url' => $base,
            'per_page' =>32,
            'total_rows' => $total_row,
            'use_page_numbers' => true,
            'use_page_numbers' => true,
			'full_tag_open' => '<ul class="pagination">',
			'full_tag_close' => '<ul>',
			'first_tag_open' => '<li>',
			'first_tag_close' => '</li>',
			'last_tag_open' => '<li>',
			'last_tag_close' => '</li>',
			'next_tag_open' => '<li>',
			'next_tag_close' => '</li>',
			'prev_tag_open' => '<li>',
			'prev_tag_close' => '</li>',
			'num_tag_open' => '<li>',
			'num_tag_close' => '</li>',
			'cur_tag_open' => '<li class="active"><a>',
			'cur_tag_close' => '</a></li>',
			'cur_page'=> $pages
     ];
        $this->pagination->initialize($config);
	    $data['title'] = 'Advance Filter | iTech Prices';
		$data['description'] = 'Advance Filter | iTech Prices';
		$data['keywords'] = 'Advance Filter | iTech Prices';
		$data['cats'] = $this->Authenticate->selectRand('categories');
		$data['categoriesName']=$this->Authenticate->categoriesName();
		$data['categoriesProduct']=$this->Authenticate->filterResult($dataFilter,$config['per_page'],$pages);
		$data['brandTitle']=array(array("brand_name"=> $dataFilter['product_name']));
	    $this->load->view('categories',$data);
	    
	
	}
	
	public function outlets(){
	    $userData=array('brand_id'=>$this->input->post('outletsCompany'),
	    'outlet_city'=>$this->input->post('outletsCity'));
	    $data['title'] = 'Outlets | iTech Prices';
		$data['description'] = 'Outlets | iTech Prices';
		$data['keywords'] = 'Outlets | iTech Prices';
		$data['outletData']=$this->Authenticate->selectOutlet($userData);
		$data['cats'] = $this->Authenticate->selectRand('categories');
		$data['categoriesName']=$this->Authenticate->categoriesName();
		$data['barndName']=$this->Authenticate->brandsName();
		$data['cityName']=$this->Authenticate->cityes();
	    $this->load->view('outlets',$data);
	    
	}
}
?>