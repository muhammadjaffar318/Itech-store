<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Authenticate extends CI_Model {
	
	public function __construct()
	{
		parent::__construct();
	}
	
	public function login($email,$pass)
	{
	    $this->db->select();
		$this->db->from('customers');
		$this->db->where('cus_email',$email);
		$this->db->where('cus_pass',$pass);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function promoCode($value)
	{
	  	$this->db->select();
		$this->db->from('coupons');
		$this->db->where('cou_title',$value);
		$this->db->where('cou_status',1);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function select($table)
	{
	  	$this->db->select();
		$this->db->from($table);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function selectD($table)
	{
	  	$this->db->select();
		$this->db->from($table);
		$this->db->order_by('1','DESC');
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function selectRand($table)
	{
	  	$this->db->select();
		$this->db->from($table);
		$this->db->order_by('rand()');
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function RandProduct($id){
	   $query=$this->db->select('*')->where('cat_id',$id)->where('product_status',1)->order_by('id','RANDOM')->limit(10)->get('products');
	    if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	public function brands($brands,$limit,$offset){
	    $upto=($offset-1)*$limit;
	    $query = $this->db->select('*')->from('products')->where('brand_id',$brands)->where('product_status',1)->limit($limit,$upto)->get();
	    if($query){
	        return $query->result_array();
	    }
	    else{
	        return false;
	    }
	}
	public function brandTitle($brands){
	    $query = $this->db->select()->where('brand_id',$brands)->get('brands');
	    if($query->num_rows()>0){
	        return $query->result_array();
	    }
	    else{
	        return false;
	    }
	}

	public function selectBrands($id){
	    $query = $this->db->select()->where('cat_id',$id)->where('brand_status',1)->get('brands');
	    if($query->num_rows()>0){
	        return $query->result_array();
	    }
	    else{
	        return false;
	    }
	}
	
	public function categories($id)
	{
	  	$this->db->select('*');
		$this->db->from('categories');
		$this->db->where('cat_id',$id)->where('cat_status',1);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	public function categoriesAll(){
	    $query = $this->db->select()->where('cat_status',1)->get('categories');
	    if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function selectRange($lessPrice,$graterPrice,$limit,$offset){
	    $upto=($offset-1)*$limit;
	   $query = $this->db->select()->where('product_price >', $lessPrice)->
	    where('product_price <',$graterPrice)->where('product_status',1)->limit($limit,$upto)->get('products');
	    if($query){
	        return $query->result_array();
	    }
	    else{
	        return false;
	    }
	    
	}
	
	public function latestMobile()
	{
	  	$this->db->select();
		$this->db->from('products');
		$this->db->where('cat_id',1)
		->limit(12);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function latestLaptop()
	{
	  	$this->db->select();
		$this->db->from('products');
		$this->db->where('cat_id',2)
		->limit(12);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function latestCameras()
	{
	  	$this->db->select();
		$this->db->from('products');
		$this->db->where('cat_id',3)
		->limit(12);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function topMobiles()
	{
	  	$this->db->select();
		$this->db->from('products');
		$this->db->where('cat_id',1)
		->order_by('rand()')->limit(3);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function topLaptops()
	{
	  	$this->db->select();
		$this->db->from('products');
		$this->db->where('cat_id',2)
		->order_by('rand()')->limit(3);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function topCameras()
	{
	  	$this->db->select();
		$this->db->from('products');
		$this->db->where('cat_id',3)
		->order_by('rand()')->limit(3);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function details($id)
	{
	  	$this->db->select('*');
		$this->db->from('products');
		$this->db->join('categories','categories.cat_id = products.cat_id','left');
		$this->db->join('sub_cat','sub_cat.sub_id = products.sub_id','left');
		$this->db->join('brands','brands.brand_id = products.brand_id','left');
		$this->db->where('product_id',$id);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	public function price_rows($lessPrice,$graterPrice){
	    return $query = $this->db->select('*')->where('product_price >',$lessPrice)->
	    where('product_price <',$graterPrice)->where('product_status',1)->count_all_results('products');
	}
	public function categories_row($id,$field_id='cat_id'){

	   return $query =$this->db->where($field_id,$id)->where('product_status',1)->count_all_results('products');
	}
	
	public function categoriesProduct($id,$limit,$offset){
	    $upto=($offset-1)*$limit;
	   $query=  $this->db->select('*')->where('cat_id',$id)->where('product_status',1)->limit($limit,$upto)->get('products');
	   
	    if($query){
	        return $query->result_array();
	    }
	    else{
	        return false;
	    }
	}
	
	public function priceRange($price1,$price2,$limit,$offset){
	    $upto=($offset-1)*$limit;
	   $query=  $this->db->select('*')->like('product_price >',$price1)
	   ->like('product_price >=',$price2)->limit($limit,$upto)->get('products');
	   
	    if($query){
	        return $query->result_array();
	    }
	    else{
	        return false;
	    }
	}
    public function selectAllProduct(){
        $query= $this->db->select()->where('product_status',1)->get('products');
        if($query){
            return $query->result_array();
        }
        else{
            return false;
        }
    } 
	public function selectSub($id)
	{
	  	$this->db->select();
		$this->db->from('sub_cat');
		$this->db->where('cat_id',$id);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function allProducts($limit,$offset)
	{
	  	$this->db->select('products.*,categories.cat_id,cat_name,sub_cat.sub_id,sub_cat');
		$this->db->from('products');
		$this->db->join('categories','categories.cat_id = products.cat_id','left');
		$this->db->join('sub_cat','sub_cat.sub_id = products.sub_id','left')->limit($limit,$offset)->where('pro_status',1)->order_by('products.id','DESC');
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function regularProducts()
	{
	  	$this->db->select('products.*,categories.cat_id,cat_name,sub_cat.sub_id,sub_cat');
		$this->db->from('products');
		$this->db->join('categories','categories.cat_id = products.cat_id','left');
		$this->db->join('sub_cat','sub_cat.sub_id = products.sub_id','left')->where('on_sale',2)->where('pro_status',1)
		->order_by('products.id','DESC')->limit('20');
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function saleProdcuts()
	{
	  	$this->db->select('products.*,categories.cat_id,cat_name,sub_cat.sub_id,sub_cat');
		$this->db->from('products');
		$this->db->join('categories','categories.cat_id = products.cat_id','left');
		$this->db->join('sub_cat','sub_cat.sub_id = products.sub_id','left')->where('on_sale',1)->where('pro_status',1)
		->order_by('products.id','DESC')->limit('20');
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function products()
	{
	    $this->db->select('id,cat_id,sub_id,name,price,qty,pro_desc,image,on_sale,pro_status');
		$this->db->from('products')->where('pro_status',1)->order_by('products.id','DESC');
		$query = $this->db->get();
		if($query)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function customerRegister($input)
	{
	    $this->db->insert('customers',$input);
		return $this->db->insert_id();
	}
	
	public function cats()
	{
	  	$this->db->select();
		$this->db->from('categories');
		$query = $this->db->get();
		//echo $this->db->last_query(); exit;
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function select2($limit,$offset)
	{
	  	$this->db->select();
		$this->db->from('mcqs')->limit($limit,$offset);
		$this->db->order_by('1','DESC');
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function select3($table)
	{
	  	$this->db->select();
		$this->db->from($table);
		$this->db->order_by('rand()')->limit(3);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function subCategories($id)
	{
	  	$this->db->select();
		$this->db->from('sub_cat')->where('cat_id',$id);
		$this->db->order_by('1','DESC');
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function productDetails($id)
	{
	  	$this->db->select('products.*,categories.cat_id,cat_name,sub_cat.sub_id,sub_cat');
		$this->db->from('products');
		$this->db->join('categories','categories.cat_id = products.cat_id','left');
		$this->db->join('sub_cat','sub_cat.sub_id = products.sub_id','left');
		$this->db->where('id',$id);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function categoryProduct($limit,$offset,$id)
	{
	    if($id == 43) {
	       $this->db->select('products.*,categories.cat_id,cat_name,cat_banner,cat_status,sub_cat.sub_id,sub_cat,sub_status');
		$this->db->from('products')->limit($limit,$offset);
		$this->db->join('categories','categories.cat_id = products.cat_id','left');
		$this->db->join('sub_cat','sub_cat.sub_id = products.sub_id','left');
		$this->db->where('products.cat_id',$id)->where('pro_status',1);
		$this->db->order_by('products.name','ASC');
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		} 
	    } else {
	  	$this->db->select('products.*,categories.cat_id,cat_name,cat_banner,cat_status,sub_cat.sub_id,sub_cat,sub_status');
		$this->db->from('products')->limit($limit,$offset);;
		$this->db->join('categories','categories.cat_id = products.cat_id','left');
		$this->db->join('sub_cat','sub_cat.sub_id = products.sub_id','left');
		$this->db->where('products.cat_id',$id)->where('pro_status',1);
		$this->db->order_by('products.price','ASC');
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	    }
	}
	public function subCategoryProducts($id)
	{
	  	$this->db->select();
		$this->db->from('products');
		$this->db->join('categories','categories.cat_id = products.cat_id','left');
		$this->db->join('sub_cat','sub_cat.sub_id = products.sub_id','left');
		$this->db->where('products.sub_id',$id)->where('pro_status',1);
		$this->db->order_by('products.price','ASC');
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function brandProducts($id)
	{
	  	$this->db->select();
		$this->db->from('products');
		$this->db->join('categories','categories.cat_id = products.cat_id','left');
		$this->db->join('sub_cat','sub_cat.sub_id = products.sub_id','left');
		$this->db->where('products.b_id',$id)->where('pro_status',1);
		$this->db->order_by('products.price','ASC');
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function joinSelect($limit,$offset,$sub_id)
	{
	  	$this->db->select();
		$this->db->from('mcqs')->limit($limit,$offset);
		$this->db->join('sub_cat','mcqs.sub_id = sub_cat.sub_id','left');
		$this->db->order_by('1','DESC');
		$this->db->where('mcqs.sub_id',$sub_id);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function joinSelect1($limit,$offset,$cat_id)
	{
	  	$this->db->select();
		$this->db->from('mcqs')->limit($limit,$offset);
		$this->db->join('categories','mcqs.cat_id = categories.cat_id','left');
		$this->db->join('sub_cat','mcqs.sub_id = sub_cat.sub_id','left');
		$this->db->order_by('1','DESC');
		$this->db->where('mcqs.cat_id',$cat_id);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function get_requests_sub($sub_id)
	{
	  $this->db->select();
	  $this->db->from('mcqs');
	  $this->db->join('sub_cat','mcqs.sub_id = sub_cat.sub_id');
	  $this->db->where('mcqs.sub_id',$sub_id);
	  $result = $this->db->get();
      return $result->num_rows();
    }
	
	public function get_requests_cat($cat_id)
	{
	  $this->db->select();
	  $this->db->from('mcqs');
	  $this->db->join('categories','mcqs.cat_id = categories.cat_id','left');
	  $this->db->where('mcqs.cat_id',$cat_id);
	  $result = $this->db->get();
      return $result->num_rows();
    }
	
	public function search($string)
	{
	  	$this->db->select('products.*,categories.cat_id,cat_name,cat_status,sub_cat.sub_id,sub_cat,sub_status');
		$this->db->from('products');
		$this->db->join('categories','products.cat_id = categories.cat_id','left');
		$this->db->join('sub_cat','products.sub_id = sub_cat.sub_id','left');
		$this->db->like('pro_keyword',$string);
		$this->db->or_like('categories.cat_name', $string);
		$this->db->or_like('sub_cat',$string);
		$this->db->where('pro_status',1);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function session()
	{
		$id = $this->session->userdata('cus_id');
	    $this->db->select();
		$this->db->from('customers');
		$this->db->where('cus_id',$id);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function whishlist()
	{
		$id = $this->session->userdata('cus_id');
	    $this->db->select();
		$this->db->from('whishlists');
		$this->db->join('products','whishlists.id = products.id','left');
		$this->db->where('cus_id',$id);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function insert($data)
	{
	return $this->db->insert('feedbacks',$data);	
	}
	
	public function update($data)
	{
	$id = $this->session->userdata('cus_id');
	return $this->db->where('cus_id',$id)->update('customers',$data);	
	}
	
	public function updateField($add)
	{
	$id = $this->session->userdata('cus_id');
	return $this->db->set('cus_address',$add)->where('cus_id',$id)->update('customers');	
	}
	
	public function customers()
	{
		$id = $this->session->userdata('cus_id');
	  	$this->db->select();
		$this->db->from('customers');
		$this->db->where('cus_id',$id);
		$query = $this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function get_rows()
	{
	  $result = $this->db->get('products');
      return $result->num_rows();
    }
    
    public function get_cat_rows($id)
	{
	    $this->db->select();
		$this->db->from('products');
		$this->db->where('cat_id',$id);
		$result = $this->db->get();
      return $result->num_rows();
    }
	
	public function checkPass($old)
	{
	    $user_id = $this->session->userdata('cus_id');
	    $this->db->select();
		$this->db->from('customers');
		$this->db->where('cus_id',$user_id);
		$this->db->where('cus_pass',$old);
		$res=$this->db->get();
		if($res->num_rows())
		{
		return $res->result_array();
		}
		else
		{
		   return false;
		}
	}
	
	public function changePass($new)
	{
	    $user_id = $this->session->userdata('cus_id');
	    return $this->db->set('cus_pass',$new)
		         ->where('cus_id',$user_id)	
	              ->update('customers');
	}
	
	public function categoriesName(){
	    $query =$this->db->select('cat_name, cat_id')->where('cat_status',1)->get('categories');
	    if($query){
	        return $query->result_array();
	    }
	    else{
	        return false;
	    }
	}
	public function brandsName($data){
	    $query =$this->db->select('brand_name, brand_id')->where('cat_id',$data)->where('brand_status',1)->get('brands');
	    if($query){
	        return $query->result_array();
	    }
	    else{
	        return false;
	    }
	}

	public function filterResult($datafilter,$limit,$offset){
	    $upto=($offset-1)*$limit;
	    $price = "Rs ". $datafilter['product_price'].",000";
	    $this->db->select()->from('products');
	    if($datafilter['brand_id']) { $this->db->where('brand_id',$datafilter['brand_id']); }
	    if($datafilter['product_name']) { $this->db->where('product_name',$datafilter['product_name']); }
	    if($datafilter['cat_id']) { $this->db->where('cat_id',$datafilter['cat_id']); }
	    if($datafilter['product_price']) { $this->db->where('product_price >=',$price); }
	    $this->db->where('product_status',1)->limit($limit,$upto);
	    $query = $this->db->get();
	    if($query){
    	        return $query->result_array();
    	    }
    	    else{
    	        return false;
    	    }
        /*$newarray=[];
    	    foreach($datafilter as $x => $value){
    	        $query = $this->db->select()->from('products')
    	                    ->where($x,$value)->get();
    	        if($query){
    	            $newarray[$x]=$query->result_array();
    	        }
    	        else{
    	            
    	        }
    	      
    	    }
    	     return $newarray;*/
   
	}
	
	public function outlets() {
	    $query = $this->db->select()->from('outlets o')->join('brands b','o.brand_id=b.brand_id')->get();
	    if($query){
	        return $query->result_array();
	    }
	    else{
	        return false;
	    }
	}
	
	public function cityes(){
	    $query = $this->db->select('outlet_id, outlet_city')->from('outlets')
	        ->get();
	   if($query){
	       return $query->result_array();
	   }
	   else{
	       return false;
	   }
	}
	
	public function selectOutlet($userData){
	    $query = $this->db->select()->where('brand_id',$userData['brand_id'])
	        ->where('outlet_city',$userData['outlet_city'])->get('outlets');
	   if($query){
	       return $query->result_array();
	   }
	   else{
	       return false;
	   }
	}
}
?>