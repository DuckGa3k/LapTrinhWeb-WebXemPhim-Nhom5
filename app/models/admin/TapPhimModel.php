<?php
    class TapPhimModel extends Model{
        private $table = "tapphim";
        private $data;
        public function layDSTapPhimTheoMaPhim($ma_phim){
            $sql = "SELECT * FROM {$this->table} WHERE Maphim = :ma_phim";
            $this->data = $this->query($sql, [":ma_phim"=>$ma_phim], true)->fetchAll();
            return $this->data;
        }
        public function layTongSoTapPhimTheoMaPhim($ma_phim){
            $sql = "SELECT COUNT(Matapphim) as soluong FROM {$this->table} WHERE Maphim = :ma_phim";
            $this->data = $this->query($sql, [":ma_phim"=>$ma_phim], true)->fetch();
            return $this->data['soluong'];
        }
    }