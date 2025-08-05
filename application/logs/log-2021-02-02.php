<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2021-02-02 09:10:44 --> Query error: Table 'itechpri_ces.orders' doesn't exist - Invalid query: SELECT `customers`.*, `cus_lname`, GROUP_CONCAT(products.name) as product, GROUP_CONCAT(orders.o_qty) as qty, GROUP_CONCAT(orders.o_price) as price, GROUP_CONCAT(orders.o_amount) as amount, `orders`.*
FROM `orders`
LEFT JOIN `customers` ON `orders`.`cus_id` = `customers`.`cus_id`
LEFT JOIN `products` ON `orders`.`id` = `products`.`id`
GROUP BY `orders`.`inv_no`
ORDER BY `orders`.`o_id` DESC
ERROR - 2021-02-02 09:10:44 --> Severity: error --> Exception: Call to a member function num_rows() on bool /home/itechpri/public_html/application/models/AdminModel.php 411
