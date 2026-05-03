<?php
    class ChiTietTheLoaiModel extends Model{
        private $table = "chitiettheloai";
        private $data;
        public function layTheLoaiTheoMaPhim($ma_phim){
            $sql = "SELECT tl.Tentheloai FROM {$this->table} cttl 
            LEFT JOIN Theloai tl ON cttl.Matheloai = tl.Matheloai WHERE cttl.Maphim = :ma_phim";
            $this->data = $this->query($sql, [":ma_phim"=>$ma_phim], true)->fetchAll();
            return $this->data;
        }
    }