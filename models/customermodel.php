<?php

class CustomerModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readAll() {
        $stmt = $this->db->prepare("SELECT * FROM tbl_customers_a215501 ORDER BY fld_customer_num");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tbl_customers_a215501 WHERE fld_customer_num = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO tbl_customers_a215501 (fld_customer_num, fld_customer_name, fld_customer_gender, fld_customer_phone, fld_customer_register_date) VALUES (:customer_num, :customer_name, :customer_gender, :customer_phone, :register_date)");
        $stmt->bindValue(':customer_num', $data['customer_num'], PDO::PARAM_STR);
        $stmt->bindValue(':customer_name', $data['customer_name'], PDO::PARAM_STR);
        $stmt->bindValue(':customer_gender', $data['customer_gender'], PDO::PARAM_STR);
        $stmt->bindValue(':customer_phone', $data['customer_phone'], PDO::PARAM_STR);
        $stmt->bindValue(':register_date', $data['register_date'], PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function update($data) {
        $stmt = $this->db->prepare("UPDATE tbl_customers_a215501 SET fld_customer_num = :customer_num, fld_customer_name = :customer_name, fld_customer_gender = :customer_gender, fld_customer_phone = :customer_phone, fld_customer_register_date = :register_date WHERE fld_customer_num = :original_num");
        $stmt->bindValue(':customer_num', $data['customer_num'], PDO::PARAM_STR);
        $stmt->bindValue(':customer_name', $data['customer_name'], PDO::PARAM_STR);
        $stmt->bindValue(':customer_gender', $data['customer_gender'], PDO::PARAM_STR);
        $stmt->bindValue(':customer_phone', $data['customer_phone'], PDO::PARAM_STR);
        $stmt->bindValue(':register_date', $data['register_date'], PDO::PARAM_STR);
        $stmt->bindValue(':original_num', $data['original_customer_num'], PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tbl_customers_a215501 WHERE fld_customer_num = :id");
        return $stmt->execute(['id' => $id]);
    }
}
