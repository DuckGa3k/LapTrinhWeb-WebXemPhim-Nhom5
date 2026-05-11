<?php
    class PhimModel extends Model{
        private $table = "Phim";
        private $data;
        public function layDSPhim(){
            $sql = "SELECT p.*, qg.Tenquocgia FROM {$this->table} p LEFT JOIN QuocGia qg ON p.Maquocgia = qg.Maquocgia";
            $this->data = $this->query($sql, [], true)->fetchAll();
            return $this->data;
        }
        public function laySoPhimTheoQuocGia($ma_quoc_gia){
            $sql = "SELECT COUNT(Maphim) as soluong FROM {$this->table} WHERE Maquocgia = :ma_quoc_gia";
            $this->data = $this->query($sql, [":ma_quoc_gia"=>$ma_quoc_gia], true)->fetch();
            return $this->data['soluong'];
        }
    }