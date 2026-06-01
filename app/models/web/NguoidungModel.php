<?php
class NguoidungModel extends Model{
    private $table = "NguoiDung";
    private $data;
   public function checkEmailExit($email) {
        $sql = "SELECT Manguoidung FROM {$this->table} WHERE Email = :email";
        return $this->query($sql, [':email' => $email], true)->fetch();
    }

    public function register($data) {
        $sql = "INSERT INTO {$this->table} (Tenhienthi, Gioitinh, Ngaysinh, Email, Sdt, Matkhau, Ngaytao, Trangthai) 
                VALUES (:ten, :gioitinh, :ngaysinh, :email, :sdt, :matkhau, NOW(), 1)";
        return $this->query($sql, [
            ':ten' => $data['tenhienthi'],
            ':gioitinh' => $data['gioitinh'],
            ':ngaysinh' => $data['ngaysinh'],
            ':email' => $data['email'],
            ':sdt' => $data['sdt'],
            ':matkhau' => password_hash($data['matkhau'], PASSWORD_DEFAULT)
        ], false);
    }

    public function getUserByEmail($email) {
        $sql = "SELECT * FROM {$this->table} WHERE Email = :email AND Trangthai = 1";
        return $this->query($sql, [':email' => $email], true)->fetch();
    }

    public function updatePassword($email, $new_password) {
        $sql = "UPDATE {$this->table} SET Matkhau = :matkhau WHERE Email = :email";
        return $this->query($sql, [':email' => $email, ':matkhau' => password_hash($new_password, PASSWORD_DEFAULT)], false);
    }
}