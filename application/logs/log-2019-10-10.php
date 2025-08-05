<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2019-10-10 05:48:23 --> Query error: Illegal mix of collations (latin1_swedish_ci,IMPLICIT) and (utf8_general_ci,COERCIBLE) for operation 'like' - Invalid query: SELECT *
FROM `products`
LEFT JOIN `categories` ON `products`.`cat_id` = `categories`.`cat_id`
LEFT JOIN `sub_cat` ON `products`.`sub_id` = `sub_cat`.`sub_id`
WHERE `pro_keyword` LIKE '%Косц https://harismart.com/ 1%' ESCAPE '!'
OR  `categories`.`cat_name` LIKE '%Косц https://harismart.com/ 1%' ESCAPE '!'
OR  `sub_cat` LIKE '%Косц https://harismart.com/ 1%' ESCAPE '!'
AND `pro_status` = 1
ERROR - 2019-10-10 05:48:23 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home/harismar/public_html/application/models/Authenticate.php:361) /home/harismar/public_html/system/core/Common.php 570
ERROR - 2019-10-10 05:48:23 --> Severity: Error --> Call to a member function num_rows() on boolean /home/harismar/public_html/application/models/Authenticate.php 361
ERROR - 2019-10-10 07:18:49 --> Severity: Notice --> Undefined offset: 26 /home/harismar/public_html/application/controllers/Home.php 26
ERROR - 2019-10-10 07:18:49 --> The insert method must be passed an array containing data.
ERROR - 2019-10-10 07:25:16 --> Severity: Notice --> Undefined offset: 25 /home/harismar/public_html/application/controllers/Home.php 26
ERROR - 2019-10-10 07:25:16 --> The insert method must be passed an array containing data.
ERROR - 2019-10-10 07:25:34 --> Severity: Notice --> Undefined offset: 24 /home/harismar/public_html/application/controllers/Home.php 26
ERROR - 2019-10-10 07:25:34 --> The insert method must be passed an array containing data.
ERROR - 2019-10-10 07:27:48 --> Severity: Notice --> Undefined offset: 27 /home/harismar/public_html/application/controllers/Home.php 26
ERROR - 2019-10-10 07:27:48 --> The insert method must be passed an array containing data.
ERROR - 2019-10-10 07:27:53 --> Severity: Notice --> Undefined offset: 21 /home/harismar/public_html/application/controllers/Home.php 26
ERROR - 2019-10-10 07:27:53 --> The insert method must be passed an array containing data.
ERROR - 2019-10-10 12:26:29 --> Query error: Column 'sub_id' cannot be null - Invalid query: INSERT INTO `products` (`cat_id`, `sub_id`, `b_id`, `name`, `pro_nick`, `pro_sku`, `unit_price`, `price`, `qty`, `pro_desc`, `pro_detail`, `more_info`, `image`, `pro_keyword`, `on_sale`, `pro_status`) VALUES ('2', NULL, '0', 'Apples', '', '', '', '', 1, 'Apples', '', '', 'apple_edity.jpg', 'Apples', '2', 1)
ERROR - 2019-10-10 12:45:28 --> Query error: Column 'sub_id' cannot be null - Invalid query: INSERT INTO `products` (`cat_id`, `sub_id`, `b_id`, `name`, `pro_nick`, `pro_sku`, `unit_price`, `price`, `qty`, `pro_desc`, `pro_detail`, `more_info`, `image`, `pro_keyword`, `on_sale`, `pro_status`) VALUES ('2', NULL, '0', 'Orange', '', '', '', '', 1, 'Orange', '', '', 'Orange.jpg', 'Orange', '2', 1)
ERROR - 2019-10-10 15:44:11 --> Severity: Notice --> Undefined offset: 4 /home/harismar/public_html/application/controllers/Home.php 28
ERROR - 2019-10-10 15:44:11 --> The insert method must be passed an array containing data.
ERROR - 2019-10-10 22:36:52 --> Severity: Notice --> Undefined offset: 4 /home/harismar/public_html/application/controllers/Home.php 28
ERROR - 2019-10-10 22:36:52 --> The insert method must be passed an array containing data.
ERROR - 2019-10-10 23:16:56 --> An invalid name was submitted as the product name: Pear (Nashpaty) The name can only contain alpha-numeric characters, dashes, underscores, colons, and spaces
