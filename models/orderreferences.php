<?php
class OrderReferences {
    public static function inUse($page, $id) {
        $queries = [
            'customercontroller' => 'SELECT 1 FROM tbl_orders_a215501 WHERE fld_customer_num = ? LIMIT 1',
            'staffcontroller' => 'SELECT 1 FROM tbl_orders_a215501 WHERE fld_staff_num = ? LIMIT 1',
            'productcontroller' => 'SELECT 1 FROM tbl_orders_details_a215501 WHERE fld_product_num = ? LIMIT 1'
        ];
        if (!isset($queries[$page])) return false;
        $statement = (new Database())->getConnection()->prepare($queries[$page]);
        $statement->execute([$id]);
        return (bool)$statement->fetchColumn();
    }
}
