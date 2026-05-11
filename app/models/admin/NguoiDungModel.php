<?php
    class NguoiDungModel extends Model{
        private $table = "NguoiDung";
        private $data;
        public function layDSNguoiDung(){
            $sql = "SELECT *  FROM {$this->table};";
            $this->data = $this->query($sql, [], true)->fetchAll();
            return $this->data;
        }
    }