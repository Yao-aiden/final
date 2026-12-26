-- TTTM2113 Web Development Final. Schema for Uiflow.

CREATE TABLE `tbl_products_a215501` (
  `fld_product_num` varchar(255) NOT NULL,
  `fld_product_name` varchar(255) NOT NULL,
  `fld_product_price` float NOT NULL,
  `fld_product_brand` varchar(255) NOT NULL,
  `fld_product_condition` varchar(255) NOT NULL,
  `fld_product_year` varchar(255) NOT NULL,
  `fld_product_quantity` int NOT NULL,
  `fld_product_image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`fld_product_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `tbl_customers_a215501` (
  `fld_customer_num` varchar(255) NOT NULL,
  `fld_customer_name` varchar(255) DEFAULT NULL,
  `fld_customer_gender` varchar(255) DEFAULT NULL,
  `fld_customer_phone` varchar(255) DEFAULT NULL,
  `fld_customer_register_date` date DEFAULT NULL,
  PRIMARY KEY (`fld_customer_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE `tbl_staffs_a215501` (
  `fld_staff_num` varchar(255) NOT NULL,
  `fld_staff_name` varchar(255) DEFAULT NULL,
  `fld_staff_phone` varchar(255) DEFAULT NULL,
  `fld_staff_email` varchar(255) DEFAULT NULL,
  `fld_staff_password` char(32) DEFAULT NULL,
  `fld_staff_role` enum('Admin','Normal Staff') NOT NULL DEFAULT 'Normal Staff',
  PRIMARY KEY (`fld_staff_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE `tbl_orders_a215501` (
  `fld_order_num` int NOT NULL AUTO_INCREMENT,
  `fld_order_date` date DEFAULT NULL,
  `fld_staff_num` varchar(255) DEFAULT NULL,
  `fld_customer_num` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`fld_order_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE `tbl_orders_details_a215501` (
  `fld_order_detail_num` int NOT NULL AUTO_INCREMENT,
  `fld_order_num` varchar(255) NOT NULL,
  `fld_product_num` varchar(255) NOT NULL,
  `fld_order_detail_quantity` int DEFAULT NULL,
  PRIMARY KEY (`fld_order_detail_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Final upgrade: protect invoice references (existing installations run this section once).
ALTER TABLE tbl_orders_a215501
  ADD FOREIGN KEY (fld_customer_num) REFERENCES tbl_customers_a215501(fld_customer_num) ON UPDATE CASCADE ON DELETE RESTRICT,
  ADD FOREIGN KEY (fld_staff_num) REFERENCES tbl_staffs_a215501(fld_staff_num) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE tbl_orders_details_a215501
  ADD FOREIGN KEY (fld_product_num) REFERENCES tbl_products_a215501(fld_product_num) ON UPDATE CASCADE ON DELETE RESTRICT;

-- Existing orders have no original price. Freeze the current catalogue price once.
ALTER TABLE tbl_orders_details_a215501 ADD COLUMN fld_unit_price DECIMAL(16,2) NULL;
UPDATE tbl_orders_details_a215501 d
JOIN tbl_products_a215501 p ON p.fld_product_num = d.fld_product_num
SET d.fld_unit_price = ROUND(p.fld_product_price, 2) WHERE d.fld_unit_price IS NULL;
ALTER TABLE tbl_orders_details_a215501 MODIFY fld_unit_price DECIMAL(16,2) NOT NULL;
