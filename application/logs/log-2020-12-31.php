<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2020-12-31 11:39:28 --> Query error: Unknown column 'b_id' in 'field list' - Invalid query: SELECT `b_id`, `b_name`
FROM `brands`
ERROR - 2020-12-31 11:39:28 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /home2/sufialia/public_html/whatprice/application/models/AdminModel.php 186
ERROR - 2020-12-31 11:39:59 --> Query error: Table 'sufialia_whatprice.orders' doesn't exist - Invalid query: SELECT `customers`.*, `cus_lname`, GROUP_CONCAT(products.name) as product, GROUP_CONCAT(orders.o_qty) as qty, GROUP_CONCAT(orders.o_price) as price, GROUP_CONCAT(orders.o_amount) as amount, `orders`.*
FROM `orders`
LEFT JOIN `customers` ON `orders`.`cus_id` = `customers`.`cus_id`
LEFT JOIN `products` ON `orders`.`id` = `products`.`id`
GROUP BY `orders`.`inv_no`
ORDER BY `orders`.`o_id` DESC
ERROR - 2020-12-31 11:39:59 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /home2/sufialia/public_html/whatprice/application/models/AdminModel.php 354
ERROR - 2020-12-31 11:40:06 --> Query error: Unknown column 'products.sub_id' in 'on clause' - Invalid query: SELECT *
FROM `products`
LEFT JOIN `categories` ON `categories`.`cat_id` = `products`.`cat_id`
LEFT JOIN `sub_cat` ON `sub_cat`.`sub_id` = `products`.`sub_id`
LEFT JOIN `brands` ON `brands`.`b_id` = `products`.`b_id`
ORDER BY `products`.`id` DESC
ERROR - 2020-12-31 11:40:06 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /home2/sufialia/public_html/whatprice/application/models/AdminModel.php 219
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:08:02 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:08:12 --> Query error: Unknown column 'b_id' in 'field list' - Invalid query: SELECT `b_id`, `b_name`
FROM `brands`
ERROR - 2020-12-31 12:08:12 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /home2/sufialia/public_html/whatprice/application/models/AdminModel.php 186
ERROR - 2020-12-31 12:08:18 --> Query error: Unknown column 'products.sub_id' in 'on clause' - Invalid query: SELECT *
FROM `products`
LEFT JOIN `categories` ON `categories`.`cat_id` = `products`.`cat_id`
LEFT JOIN `sub_cat` ON `sub_cat`.`sub_id` = `products`.`sub_id`
LEFT JOIN `brands` ON `brands`.`b_id` = `products`.`b_id`
ORDER BY `products`.`id` DESC
ERROR - 2020-12-31 12:08:18 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /home2/sufialia/public_html/whatprice/application/models/AdminModel.php 219
ERROR - 2020-12-31 12:08:24 --> Query error: Table 'sufialia_whatprice.customers' doesn't exist - Invalid query: SELECT *
FROM `customers`
ORDER BY 1 DESC
ERROR - 2020-12-31 12:08:24 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /home2/sufialia/public_html/whatprice/application/models/AdminModel.php 89
ERROR - 2020-12-31 12:08:38 --> Query error: Table 'sufialia_whatprice.customers' doesn't exist - Invalid query: SHOW CREATE TABLE `sufialia_whatprice`.`customers`
ERROR - 2020-12-31 12:08:38 --> Query error: Table 'sufialia_whatprice.orders' doesn't exist - Invalid query: SHOW CREATE TABLE `sufialia_whatprice`.`orders`
ERROR - 2020-12-31 12:08:38 --> Severity: Notice --> Only variables should be assigned by reference /home2/sufialia/public_html/whatprice/application/controllers/Admin.php 647
ERROR - 2020-12-31 12:08:38 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home2/sufialia/public_html/whatprice/system/core/Exceptions.php:271) /home2/sufialia/public_html/whatprice/system/helpers/download_helper.php 136
ERROR - 2020-12-31 12:08:38 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home2/sufialia/public_html/whatprice/system/core/Exceptions.php:271) /home2/sufialia/public_html/whatprice/system/helpers/download_helper.php 137
ERROR - 2020-12-31 12:08:38 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home2/sufialia/public_html/whatprice/system/core/Exceptions.php:271) /home2/sufialia/public_html/whatprice/system/helpers/download_helper.php 138
ERROR - 2020-12-31 12:08:38 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home2/sufialia/public_html/whatprice/system/core/Exceptions.php:271) /home2/sufialia/public_html/whatprice/system/helpers/download_helper.php 139
ERROR - 2020-12-31 12:08:38 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home2/sufialia/public_html/whatprice/system/core/Exceptions.php:271) /home2/sufialia/public_html/whatprice/system/helpers/download_helper.php 140
ERROR - 2020-12-31 12:08:38 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home2/sufialia/public_html/whatprice/system/core/Exceptions.php:271) /home2/sufialia/public_html/whatprice/system/helpers/download_helper.php 141
ERROR - 2020-12-31 12:09:20 --> Query error: Table 'sufialia_whatprice.orders' doesn't exist - Invalid query: SELECT `customers`.*, `cus_lname`, GROUP_CONCAT(products.name) as product, GROUP_CONCAT(orders.o_qty) as qty, GROUP_CONCAT(orders.o_price) as price, GROUP_CONCAT(orders.o_amount) as amount, `orders`.*
FROM `orders`
LEFT JOIN `customers` ON `orders`.`cus_id` = `customers`.`cus_id`
LEFT JOIN `products` ON `orders`.`id` = `products`.`id`
GROUP BY `orders`.`inv_no`
ORDER BY `orders`.`o_id` DESC
ERROR - 2020-12-31 12:09:20 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /home2/sufialia/public_html/whatprice/application/models/AdminModel.php 354
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 12:09:26 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:17:06 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:17:38 --> Query error: Table 'sufialia_whatprice.customers' doesn't exist - Invalid query: SELECT *
FROM `customers`
ORDER BY 1 DESC
ERROR - 2020-12-31 14:17:38 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /home2/sufialia/public_html/whatprice/application/models/AdminModel.php 89
ERROR - 2020-12-31 14:18:12 --> Query error: Unknown column 'products.sub_id' in 'on clause' - Invalid query: SELECT *
FROM `products`
LEFT JOIN `categories` ON `categories`.`cat_id` = `products`.`cat_id`
LEFT JOIN `sub_cat` ON `sub_cat`.`sub_id` = `products`.`sub_id`
LEFT JOIN `brands` ON `brands`.`b_id` = `products`.`b_id`
ORDER BY `products`.`id` DESC
ERROR - 2020-12-31 14:18:12 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /home2/sufialia/public_html/whatprice/application/models/AdminModel.php 219
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 130
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 131
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 133
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_status /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 135
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 136
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 142
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 144
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 154
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_name /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 160
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_pic /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 167
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_banner /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 174
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 190
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 192
ERROR - 2020-12-31 14:18:17 --> Severity: Notice --> Undefined index: b_id /home2/sufialia/public_html/whatprice/application/views/admin/pages/brands.php 205
ERROR - 2020-12-31 14:20:03 --> Query error: Table 'sufialia_whatprice.orders' doesn't exist - Invalid query: SELECT `customers`.*, `cus_lname`, GROUP_CONCAT(products.name) as product, GROUP_CONCAT(orders.o_qty) as qty, GROUP_CONCAT(orders.o_price) as price, GROUP_CONCAT(orders.o_amount) as amount, `orders`.*
FROM `orders`
LEFT JOIN `customers` ON `orders`.`cus_id` = `customers`.`cus_id`
LEFT JOIN `products` ON `orders`.`id` = `products`.`id`
GROUP BY `orders`.`inv_no`
ORDER BY `orders`.`o_id` DESC
ERROR - 2020-12-31 14:20:03 --> Severity: error --> Exception: Call to a member function num_rows() on boolean /home2/sufialia/public_html/whatprice/application/models/AdminModel.php 354
