<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2021-05-23 05:39:36 --> Query error: Unknown column 'product_status' in 'where clause' - Invalid query: SELECT *
FROM `brands`
WHERE `brand_id` = '1'
AND `product_status` = 1
ERROR - 2021-05-23 05:39:36 --> Severity: error --> Exception: Call to a member function num_rows() on bool /home/itechpri/public_html/application/models/Authenticate.php 113
ERROR - 2021-05-23 05:41:45 --> Severity: error --> Exception: Call to undefined method CI_DB_mysqli_driver::count_all_result() /home/itechpri/public_html/application/models/Authenticate.php 291
ERROR - 2021-05-23 05:42:00 --> Severity: error --> Exception: Call to undefined method CI_DB_mysqli_driver::counts_all_result() /home/itechpri/public_html/application/models/Authenticate.php 291
ERROR - 2021-05-23 05:42:29 --> Query error: Unknown column 'product_status' in 'where clause' - Invalid query: SELECT *
FROM `brands`
WHERE `brand_id` = '4'
AND `product_status` = 1
ERROR - 2021-05-23 05:42:29 --> Severity: error --> Exception: Call to a member function num_rows() on bool /home/itechpri/public_html/application/models/Authenticate.php 113
ERROR - 2021-05-23 05:42:31 --> Query error: Unknown column 'product_status' in 'where clause' - Invalid query: SELECT *
FROM `brands`
WHERE `brand_id` = '1'
AND `product_status` = 1
ERROR - 2021-05-23 05:42:31 --> Severity: error --> Exception: Call to a member function num_rows() on bool /home/itechpri/public_html/application/models/Authenticate.php 113
ERROR - 2021-05-23 05:46:26 --> Query error: Table 'itechpri_ces.orders' doesn't exist - Invalid query: SELECT `customers`.*, `cus_lname`, GROUP_CONCAT(products.name) as product, GROUP_CONCAT(orders.o_qty) as qty, GROUP_CONCAT(orders.o_price) as price, GROUP_CONCAT(orders.o_amount) as amount, `orders`.*
FROM `orders`
LEFT JOIN `customers` ON `orders`.`cus_id` = `customers`.`cus_id`
LEFT JOIN `products` ON `orders`.`id` = `products`.`id`
GROUP BY `orders`.`inv_no`
ORDER BY `orders`.`o_id` DESC
ERROR - 2021-05-23 05:46:26 --> Severity: error --> Exception: Call to a member function num_rows() on bool /home/itechpri/public_html/application/models/AdminModel.php 411
ERROR - 2021-05-23 12:20:26 --> Severity: Notice --> Undefined variable: id /home/itechpri/public_html/application/controllers/Home.php 142
ERROR - 2021-05-23 12:20:32 --> Severity: Notice --> Undefined variable: id /home/itechpri/public_html/application/controllers/Home.php 142
ERROR - 2021-05-23 12:20:55 --> Severity: Notice --> Undefined variable: id /home/itechpri/public_html/application/controllers/Home.php 142
ERROR - 2021-05-23 12:22:41 --> Severity: error --> Exception: Too few arguments to function Authenticate::categories_row(), 1 passed in /home/itechpri/public_html/application/controllers/Home.php on line 142 and at least 2 expected /home/itechpri/public_html/application/models/Authenticate.php 292
ERROR - 2021-05-23 12:42:17 --> Severity: error --> Exception: syntax error, unexpected '}', expecting ';' /home/itechpri/public_html/application/models/Authenticate.php 294
ERROR - 2021-05-23 14:14:46 --> Severity: error --> Exception: syntax error, unexpected 'where' (T_STRING), expecting ';' /home/itechpri/public_html/application/models/Authenticate.php 297
ERROR - 2021-05-23 15:05:21 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `product_price` > 'Rs. 0000'
AND `product_price` < 'Rs. 39999'
 LIMIT -32, 32
ERROR - 2021-05-23 15:06:16 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `product_price` > 'Rs. 40000'
AND `product_price` < 'Rs. 79999'
 LIMIT -32, 32
ERROR - 2021-05-23 15:06:20 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `product_price` > 'Rs. 80000'
AND `product_price` < 'Rs. 119999'
 LIMIT -32, 32
ERROR - 2021-05-23 15:06:23 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `product_price` > 'Rs. 120000'
AND `product_price` < 'Rs. 159999'
 LIMIT -32, 32
ERROR - 2021-05-23 15:06:28 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `product_price` > 'Rs. 160000'
AND `product_price` < 'Rs. 1999999999'
 LIMIT -32, 32
ERROR - 2021-05-23 15:06:33 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `product_price` > 'Rs. 0000'
AND `product_price` < 'Rs. 39999'
 LIMIT -32, 32
ERROR - 2021-05-23 15:06:46 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `product_price` > 'Rs. 40000'
AND `product_price` < 'Rs. 79999'
 LIMIT -32, 32
ERROR - 2021-05-23 15:06:54 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `product_price` > 'Rs. 80000'
AND `product_price` < 'Rs. 119999'
 LIMIT -32, 32
ERROR - 2021-05-23 15:06:57 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `product_price` > 'Rs. 120000'
AND `product_price` < 'Rs. 159999'
 LIMIT -32, 32
ERROR - 2021-05-23 15:07:03 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `product_price` > 'Rs. 160000'
AND `product_price` < 'Rs. 1999999999'
 LIMIT -32, 32
ERROR - 2021-05-23 15:07:33 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `product_price` > 'Rs. 0000'
AND `product_price` < 'Rs. 39999'
 LIMIT -32, 32
ERROR - 2021-05-23 16:44:06 --> Severity: Notice --> Undefined variable: pages /home/itechpri/public_html/application/controllers/Home.php 117
ERROR - 2021-05-23 16:44:06 --> Severity: Notice --> Undefined variable: pages /home/itechpri/public_html/application/controllers/Home.php 126
ERROR - 2021-05-23 16:44:06 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `cat_id` = '1'
AND `product_status` = 1
 LIMIT -32, 32
ERROR - 2021-05-23 16:44:18 --> Severity: Notice --> Undefined variable: pages /home/itechpri/public_html/application/controllers/Home.php 117
ERROR - 2021-05-23 16:44:18 --> Severity: Notice --> Undefined variable: pages /home/itechpri/public_html/application/controllers/Home.php 126
ERROR - 2021-05-23 16:44:18 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `cat_id` = '2'
AND `product_status` = 1
 LIMIT -32, 32
ERROR - 2021-05-23 16:45:26 --> Severity: Notice --> Undefined variable: pages /home/itechpri/public_html/application/controllers/Home.php 117
ERROR - 2021-05-23 16:45:26 --> Severity: Notice --> Undefined variable: pages /home/itechpri/public_html/application/controllers/Home.php 126
ERROR - 2021-05-23 16:45:26 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `cat_id` = '2'
AND `product_status` = 1
 LIMIT -32, 32
ERROR - 2021-05-23 16:45:51 --> Severity: Notice --> Undefined variable: pages /home/itechpri/public_html/application/controllers/Home.php 117
ERROR - 2021-05-23 16:45:51 --> Severity: Notice --> Undefined variable: pages /home/itechpri/public_html/application/controllers/Home.php 126
ERROR - 2021-05-23 16:45:51 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `cat_id` = '2'
AND `product_status` = 1
 LIMIT -32, 32
ERROR - 2021-05-23 16:46:00 --> Severity: Notice --> Undefined variable: pages /home/itechpri/public_html/application/controllers/Home.php 117
ERROR - 2021-05-23 16:46:00 --> Severity: Notice --> Undefined variable: pages /home/itechpri/public_html/application/controllers/Home.php 126
ERROR - 2021-05-23 16:46:00 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `cat_id` = '1'
AND `product_status` = 1
 LIMIT -32, 32
ERROR - 2021-05-23 17:16:27 --> Severity: Notice --> Undefined variable: pages /home/itechpri/public_html/application/controllers/Home.php 117
ERROR - 2021-05-23 17:16:27 --> Severity: Notice --> Undefined variable: pages /home/itechpri/public_html/application/controllers/Home.php 126
ERROR - 2021-05-23 17:16:27 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '-32, 32' at line 5 - Invalid query: SELECT *
FROM `products`
WHERE `cat_id` = '2'
AND `product_status` = 1
 LIMIT -32, 32
