<?php
require_once 'models/ordermodel.php';
require_once 'models/orderdetailmodel.php';

class OrderContext {
    public static function resolve($action, $form, $id) {
        $order = $form['order_num'] ?? null;
        if ($action !== 'save') {
            $detail = (new OrderDetailModel())->readById($action === 'delete' ? $id : ($form['detail_num'] ?? null));
            if (!$detail) {
                http_response_code(404);
                exit('Order detail not found.');
            }
            $owner = $detail['fld_order_num'];
            if ($action === 'update' && (string)$owner !== $order) {
                http_response_code(409);
                exit('This detail belongs to another order. Reload the order and try again.');
            }
            $order = $owner;
        }
        if (!filter_var($order, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            || !(new OrderModel())->readById($order)) {
            http_response_code(404);
            exit('Order not found.');
        }
        return (int)$order;
    }
}
