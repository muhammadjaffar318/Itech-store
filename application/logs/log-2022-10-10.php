<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2022-10-10 19:46:02 --> Query error: MySQL server has gone away - Invalid query: SELECT *
FROM `products`
LEFT JOIN `categories` ON `categories`.`cat_id` = `products`.`cat_id`
LEFT JOIN `sub_cat` ON `sub_cat`.`sub_id` = `products`.`sub_id`
LEFT JOIN `brands` ON `brands`.`brand_id` = `products`.`brand_id`
WHERE `product_id` = '201'
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2022-10-10 19:46:02 --> Query error: MySQL server has gone away - Invalid query: SELECT *
FROM `products`
LEFT JOIN `categories` ON `categories`.`cat_id` = `products`.`cat_id`
LEFT JOIN `sub_cat` ON `sub_cat`.`sub_id` = `products`.`sub_id`
LEFT JOIN `brands` ON `brands`.`brand_id` = `products`.`brand_id`
WHERE `product_id` = '201'
ERROR - 2022-10-10 19:46:02 --> Severity: error --> Exception: Call to a member function num_rows() on bool /home/itechpri/public_html/application/models/Authenticate.php 283
ERROR - 2022-10-10 19:46:02 --> Severity: error --> Exception: Call to a member function num_rows() on bool /home/itechpri/public_html/application/models/Authenticate.php 283
