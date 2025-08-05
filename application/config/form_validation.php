<?php

$config = 
[
    'admin_login' => 
		   [
		   [
		      'field' => 'email',
              'label' => 'Email',
              'rules' => 'required|valid_email|valid_emails|trim|xss_clean'
		   ],
		    [
		      'field' => 'pass',
              'label' => 'Password',
              'rules' => 'trim|required|xss_clean'
		     ],
		     [
		      'field' => 'g-recaptcha-response',
              'label' => '',
              'rules' => 'required'
		     ]
		   ],
'add_admin' => 
		   [
		   [
		      'field' => 'name',
              'label' => 'Name',
              'rules' => 'required'
		   ],
		   [
		      'field' => 'email',
              'label' => 'Email',
              'rules' => 'required|valid_email|valid_emails|is_unique[admin.email]'
		   ],
		    [
		      'field' => 'password',
              'label' => 'Password',
              'rules' => 'required|trim'
		     ],
			 [
		      'field' => 'contact',
              'label' => 'Contact',
              'rules' => 'required'
		   ],
		   [
		      'field' => 'address',
              'label' => 'Address',
              'rules' => 'required'
		   ],
		   ],			   		   
		   
];
?>