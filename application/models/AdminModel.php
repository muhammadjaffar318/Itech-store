<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class AdminModel extends CI_Model {
	
	public function __construct()
	{
		parent::__construct();
	}
	
    public function login($email,$password)
	{
		//$email = $this->db->escape($email);
		//$password = $this->db->escape($password);
		$this->db->select();
		$this->db->from('admin');
		$this->db->where('email',$email);
		$this->db->where('password',$password);
		$query=$this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
    }
	
	public function checkPass($old)
	{
	    $user_id = $this->session->userdata('unique_Key');
	    $this->db->select();
		$this->db->from('admin');
		$this->db->where('id',$user_id);
		$this->db->where('password',$old);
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
	    $user_id = $this->session->userdata('unique_Key');
	    return $this->db->set('password',hash('sha1',$new))
		         ->where('id',$user_id)	
	              ->update('admin');
	}
	
	public function check_email($email)
	{
	  	$this->db->select();
		$this->db->from('admin');
		$this->db->where('email',$email);
		$query=$this->db->get();
		if($query->num_rows()>0)
		{
		return $query->result_array();
		}
		else
		{
			return false;
		}
	}
	
	public function recover_account($data,$pass)
	{
		return $query = $this->db->set('password',$pass)
		->where('id', $data['id'])
		->update('admin');
	}
	
	public function insert($table,$input)
	{
		return $this->db->insert($table,$input);
	}
	
	public function select($table)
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
	
	public function edit($table,$table_id,$id)
	{
		$this->db->select();
		$this->db->from($table);
		$this->db->where($table_id,$id);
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
	
	public function update($table,$table_id,$id,$data)
	{
	  return $q = $this->db->where($table_id,$id)
	  ->update($table,$data);	
	}
	
	public function delete($table,$table_id,$id)
	{
	   return $this->db->where($table_id,$id)
	                   ->delete($table);	
	}
	
	public function deleteAdmin($id)
	{
		$this->db->select();
		$this->db->from('admin');
		$this->db->where('id',$id);
		$query = $this->db->get();
		$data = $query->result_array();
		
		//$path = './uploads/'.$data[0]['img'];
		//unlink($path);
		  
	   return $this->db->where('id',$id)
	                   ->delete('admin');	
	}
	
	public function adminStatus($id,$status)
	{
		$this->db->set('status',$status)
		         ->where('id',$id)	
	              ->update('admin');
	}
	
	public function admin_profile()
	{
	    $user_id = $this->session->userdata('unique_Key');
	    $this->db->select();
		$this->db->from('admin');
		$this->db->where('id',$user_id);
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
	
	public function categoriesNames()
	{
	    $this->db->select('cat_id,cat_name,cat_status');
		$this->db->from('categories');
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
	
	public function brandsNames()
	{
	    $this->db->select('brand_id,brand_name,brand_status');
		$this->db->from('brands');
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
	
	public function productNames()
	{
	    $this->db->select('product_id,product_name,product_status');
		$this->db->from('products');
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
	
	public function brands()
	{
	    $this->db->select();
		$this->db->from('brands');
		$this->db->join('categories','categories.cat_id = brands.cat_id','left')->order_by('brands.brand_id','DESC');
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
	
	public function outlets()
	{
	    $this->db->select();
		$this->db->from('outlets');
		$this->db->join('brands','brands.brand_id = outlets.brand_id','left')->order_by('outlets.outlet_id','DESC');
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
	
	public function products()
	{
	    
	    $this->db->select();
		$this->db->from('products');
		$this->db->join('categories','categories.cat_id = products.cat_id','left');
		$this->db->join('sub_cat','sub_cat.sub_id = products.sub_id','left');
		$this->db->join('brands','brands.brand_id = products.brand_id','left');
		if($this->session->userdata('role') == "editor") {
	        $this->db->where('products.user_id',$this->session->userdata('unique_Key'));
	    }
		$this->db->order_by('products.product_id','DESC');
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
	
	public function editProduct($id)
	{
	    $this->db->select();
		$this->db->from('products');
		$this->db->join('categories','categories.cat_id = products.cat_id','left');
		$this->db->join('sub_cat','sub_cat.sub_id = products.sub_id','left');
		$this->db->join('brands','brands.brand_id = products.brand_id','left');
		$this->db->where('products.product_id',$id);
		$res=$this->db->get();
		if($res->num_rows())
		{
		    
		   // print_r($res->result_array()) ;exit();
		return $res->result_array();
		}
		else
		{
		   return false;
		}	
	}
	
	public function editCat($id)
	{
	    $this->db->select();
		$this->db->from('products');
		$this->db->join('categories','categories.cat_id = products.cat_id','left');
		$this->db->where('products.product_id',$id);
		$res=$this->db->get();
		if($res->num_rows())
		{
		    
		   //print_r($res->result_array()) ;exit();
		return $res->result_array();
		}
		else
		{
		   return false;
		}	
	}
	
	public function news()
	{
	    $this->db->select();
		$this->db->from('news');
		$this->db->join('brands','news.brand_id = brands.brand_id','left');
		$res=$this->db->get();
		if($res->num_rows())
		{
		    
		   //print_r($res->result_array()) ;exit();
		return $res->result_array();
		}
		else
		{
		   return false;
		}	
	}
	
	public function catStatus($status,$id)
	{
		$this->db->set('cat_status',$status)
		         ->where('cat_id',$id)	
	              ->update('categories');
	}
	
	public function brandStatus($status,$id)
	{
		$this->db->set('brand_status',$status)
		         ->where('brand_id',$id)	
	              ->update('brands');
	}
	
	public function outletStatus($status,$id)
	{
		$this->db->set('outlet_status',$status)
		         ->where('outlet_id',$id)	
	              ->update('outlets');
	}
	
	public function selectSubCat()
	{
	    $this->db->select();
		$this->db->from('sub_cat');
		$this->db->join('categories','sub_cat.cat_id = categories.cat_id','left');
		$this->db->order_by('1','DESC');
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
	
	public function subCatStatus($status,$id)
	{
		$this->db->set('sub_status',$status)
		         ->where('sub_id',$id)	
	              ->update('sub_cat');
	}
	
	public function proStatus($id,$status)
	{
		$this->db->set('product_status',$status)
		         ->where('product_id',$id)	
	              ->update('products');
	}
	
	public function subAjax($sub_id)
	{
		$this->db->select('*');    
		$this->db->from('sub_cat');
		$this->db->where('cat_id',$sub_id);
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
	
	public function feedbackStatus($status,$id)
	{
		$this->db->set('status',$status)
		         ->where('feedback_id',$id)	
	              ->update('feedbacks');
	}
	
	public function customerStatus($status,$id)
	{
		$this->db->set('cus_status',$status)
		         ->where('cus_id',$id)	
	              ->update('customers');
	}
	
	public function orders()
	{
	    $this->db->select('customers.*,cus_lname,GROUP_CONCAT(products.name) as product,GROUP_CONCAT(orders.o_qty) as qty,GROUP_CONCAT(orders.o_price) as price,GROUP_CONCAT(orders.o_amount) as amount,orders.*');
		$this->db->from('orders');
		$this->db->join('customers','orders.cus_id = customers.cus_id','left');
		$this->db->join('products','orders.id = products.id','left');
		$this->db->group_by('orders.inv_no');
		$this->db->order_by('orders.o_id','DESC');
		$res=$this->db->get();
		if($res->num_rows())
		{ //print_r($res->result_array()); exit;
		return $res->result_array();
		}
		else
		{
		   return false;
		}	
	}
	
	public function getReceipt($invoice)
	{
	    $this->db->select();
		$this->db->from('orders');
		$this->db->join('customers','orders.cus_id = customers.cus_id','left');
		$this->db->join('products','orders.id = products.id','left');
		$this->db->where('orders.inv_no',$invoice);
		$res=$this->db->get();
		if($res->num_rows())
		{ //print_r($res->result_array()); exit;
		return $res->result_array();
		}
		else
		{
		   return false;
		}	
	}
	
	public function orderStatus($status,$id)
	{
		$this->db->set('o_status',$status)
		         ->where('o_id',$id)	
	              ->update('orders');
	}
}
?>