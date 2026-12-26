<?php
require_once 'models/orderdetailmodel.php';

class PricedDetails extends OrderDetailModel {
    public function readByOrder($orderNum) {
        $rows = parent::readByOrder($orderNum);
        foreach ($rows as &$row) {
            $row['fld_product_price'] = $row['fld_unit_price'];
        }
        return $rows;
    }

    public function create($data) {
        $db = (new Database())->getConnection();
        $stmt = $db->prepare('INSERT INTO tbl_orders_details_a215501
            (fld_order_num, fld_product_num, fld_order_detail_quantity, fld_unit_price)
            SELECT o.fld_order_num, p.fld_product_num, ?, ROUND(p.fld_product_price, 2)
            FROM tbl_orders_a215501 o CROSS JOIN tbl_products_a215501 p
            WHERE o.fld_order_num = ? AND p.fld_product_num = ?');
        $stmt->execute([(int)$data['quantity'], (int)$data['order_num'], $data['product_num']]);
        if (!$stmt->rowCount()) {
            http_response_code(409);
            exit('Order or product no longer available.');
        }
        return true;
    }

    public function update($data) {
        // Only replacing the product changes its price. Quantity edits keep the sale price.
        $db = (new Database())->getConnection();
        $stmt = $db->prepare('UPDATE tbl_orders_details_a215501 d
            JOIN tbl_products_a215501 p ON p.fld_product_num = ?
            SET d.fld_unit_price = IF(d.fld_product_num = p.fld_product_num,
                                      d.fld_unit_price, ROUND(p.fld_product_price, 2)),
                d.fld_product_num = p.fld_product_num, d.fld_order_detail_quantity = ?
            WHERE d.fld_order_detail_num = ? AND d.fld_order_num = ?');
        $stmt->execute([$data['product_num'], (int)$data['quantity'], (int)$data['detail_num'], $data['order_num']]);
        if (!$stmt->rowCount()) {
            $line = $this->readById($data['detail_num']);
            if (!$line || $line['fld_product_num'] !== $data['product_num']
                || (int)$line['fld_order_detail_quantity'] !== (int)$data['quantity']) {
                http_response_code(409);
                exit('Order detail or product no longer available.');
            }
        }
        return true;
    }
}
