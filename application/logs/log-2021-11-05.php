<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2021-11-05 05:31:50 --> Severity: error --> Exception: Too few arguments to function Authenticate::brandsName(), 0 passed in /home/itechpri/public_html/application/controllers/Home.php on line 343 and exactly 1 expected /home/itechpri/public_html/application/models/Authenticate.php 777
ERROR - 2021-11-05 11:08:14 --> Query error: Table 'itechpri_ces.orders' doesn't exist - Invalid query: SELECT `customers`.*, `cus_lname`, GROUP_CONCAT(products.name) as product, GROUP_CONCAT(orders.o_qty) as qty, GROUP_CONCAT(orders.o_price) as price, GROUP_CONCAT(orders.o_amount) as amount, `orders`.*
FROM `orders`
LEFT JOIN `customers` ON `orders`.`cus_id` = `customers`.`cus_id`
LEFT JOIN `products` ON `orders`.`id` = `products`.`id`
GROUP BY `orders`.`inv_no`
ORDER BY `orders`.`o_id` DESC
ERROR - 2021-11-05 11:08:14 --> Severity: error --> Exception: Call to a member function num_rows() on bool /home/itechpri/public_html/application/models/AdminModel.php 411
