<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2021-01-26 13:05:25 --> Query error: Unknown column 'b_id' in 'field list' - Invalid query: SELECT `b_id`, `b_name`
FROM `brands`
ERROR - 2021-01-26 13:05:25 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /data/sufialia/public_html/whatprice/application/models/AdminModel.php 186
ERROR - 2021-01-26 13:05:25 --> Query error: Unknown column 'b_id' in 'field list' - Invalid query: SELECT `b_id`, `b_name`
FROM `brands`
ERROR - 2021-01-26 13:05:25 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /data/sufialia/public_html/whatprice/application/models/AdminModel.php 186
ERROR - 2021-01-26 13:05:36 --> Query error: Unknown column 'products.sub_id' in 'on clause' - Invalid query: SELECT *
FROM `products`
LEFT JOIN `categories` ON `categories`.`cat_id` = `products`.`cat_id`
LEFT JOIN `sub_cat` ON `sub_cat`.`sub_id` = `products`.`sub_id`
LEFT JOIN `brands` ON `brands`.`b_id` = `products`.`b_id`
ORDER BY `products`.`id` DESC
ERROR - 2021-01-26 13:05:36 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /data/sufialia/public_html/whatprice/application/models/AdminModel.php 251
ERROR - 2021-01-26 13:05:46 --> Query error: Table 'sufialia_whatprice.customers' doesn't exist - Invalid query: SELECT *
FROM `customers`
ORDER BY 1 DESC
ERROR - 2021-01-26 13:05:46 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /data/sufialia/public_html/whatprice/application/models/AdminModel.php 89
