<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2021-01-01 05:33:49 --> Query error: Unknown column 'products.sub_id' in 'on clause' - Invalid query: SELECT *
FROM `products`
LEFT JOIN `categories` ON `categories`.`cat_id` = `products`.`cat_id`
LEFT JOIN `sub_cat` ON `sub_cat`.`sub_id` = `products`.`sub_id`
LEFT JOIN `brands` ON `brands`.`b_id` = `products`.`b_id`
ORDER BY `products`.`id` DESC
ERROR - 2021-01-01 05:33:49 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /home2/sufialia/public_html/whatprice/application/models/AdminModel.php 219
