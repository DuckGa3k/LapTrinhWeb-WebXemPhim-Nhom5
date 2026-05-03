<?php
    class PhimModel extends Model{
        private $table = "Phim";
        private $data;
        public function layDSPhim(){
            $sql = "SELECT p.*, qg.Tenquocgia FROM {$this->table} p LEFT JOIN QuocGia qg ON p.Maquocgia = qg.Maquocgia";
            $this->data = $this->query($sql, [], true)->fetchAll();
            return $this->data;
        }
    }