<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2021-12-09 14:06:50 --> Query error: Unknown column 'unique_Key' in 'where clause' - Invalid query: SELECT *
FROM `products`
LEFT JOIN `categories` ON `categories`.`cat_id` = `products`.`cat_id`
LEFT JOIN `sub_cat` ON `sub_cat`.`sub_id` = `products`.`sub_id`
LEFT JOIN `brands` ON `brands`.`brand_id` = `products`.`brand_id`
WHERE `unique_Key` = 'editor'
ORDER BY `products`.`product_id` DESC
ERROR - 2021-12-09 14:06:50 --> Severity: error --> Exception: Call to a member function num_rows() on bool /home/itechpri/public_html/application/models/AdminModel.php 256
