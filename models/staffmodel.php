<?php

class StaffModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readAll() {
        $stmt = $this->db->prepare("SELECT * FROM tbl_staffs_a215501 ORDER BY fld_staff_num");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tbl_staffs_a215501 WHERE fld_staff_num = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO tbl_staffs_a215501 (fld_staff_num, fld_staff_name, fld_staff_phone, fld_staff_email) VALUES (:staff_num, :staff_name, :staff_phone, :staff_email)");
        $stmt->bindValue(':staff_num', $data['staff_num'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_name', $data['staff_name'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_phone', $data['staff_phone'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_email', $data['staff_email'], PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function update($data) {
        $stmt = $this->db->prepare("UPDATE tbl_staffs_a215501 SET fld_staff_num = :staff_num, fld_staff_name = :staff_name, fld_staff_phone = :staff_phone, fld_staff_email = :staff_email WHERE fld_staff_num = :original_num");
        $stmt->bindValue(':staff_num', $data['staff_num'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_name', $data['staff_name'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_phone', $data['staff_phone'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_email', $data['staff_email'], PDO::PARAM_STR);
        $stmt->bindValue(':original_num', $data['original_staff_num'], PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tbl_staffs_a215501 WHERE fld_staff_num = :id");
        return $stmt->execute(['id' => $id]);
    }
}
