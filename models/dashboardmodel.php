<?php
class DashboardModel {
    public function summary() {
        $db = (new Database())->getConnection();
        // Use the same product prices as the invoice. Orders have no stored sale price.
        $sql = "SELECT DATE_FORMAT(o.fld_order_date, '%Y-%m') AS month,
                       d.fld_product_num AS id, p.fld_product_name AS name,
                       SUM(d.fld_order_detail_quantity) AS units,
                       SUM(ROUND(p.fld_product_price * 100) * d.fld_order_detail_quantity) AS cents
                FROM tbl_orders_a215501 o
                JOIN tbl_orders_details_a215501 d ON d.fld_order_num = o.fld_order_num
                LEFT JOIN tbl_products_a215501 p ON p.fld_product_num = d.fld_product_num
                GROUP BY month, d.fld_product_num, p.fld_product_name
                ORDER BY month, d.fld_product_num";

        $months = [];
        $products = [];
        $incomplete = false;
        foreach ($db->query($sql) as $row) {
            if (!$row['month'] || $row['cents'] === null || $row['units'] === null) {
                $incomplete = true;
                continue;
            }
            $month = $row['month'];
            $id = $row['id'];
            $months[$month] = $months[$month] ?? ['month' => $month, 'units' => 0, 'cents' => 0];
            $months[$month]['units'] += (int)$row['units'];
            $months[$month]['cents'] += (int)$row['cents'];
            $products[$id] = $products[$id] ?? ['id' => $id, 'name' => $row['name'], 'units' => 0];
            $products[$id]['units'] += (int)$row['units'];
        }

        usort($products, function ($a, $b) {
            return ($b['units'] <=> $a['units']) ?: strcmp($a['id'], $b['id']);
        });
        return ['monthly' => array_values($months), 'products' => $products, 'incomplete' => $incomplete];
    }
}
