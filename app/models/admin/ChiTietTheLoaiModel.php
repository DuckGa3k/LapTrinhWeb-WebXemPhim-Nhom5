<?php
    class ChiTietTheLoaiModel extends Model{
        private $table = "chitiettheloai";
        private $data;
        public function layTheLoaiTheoMaPhim($ma_phim){
            $sql = "SELECT cttl.*, tl.Tentheloai FROM {$this->table} cttl 
            LEFT JOIN Theloai tl ON cttl.Matheloai = tl.Matheloai WHERE cttl.Maphim = :ma_phim";
            $this->data = $this->query($sql, [":ma_phim"=>$ma_phim], true)->fetchAll();
            return $this->data;
        }
        public function laySoPhimTheoTheLoai($ma_the_loai){
            $sql = "SELECT COUNT(Maphim) as soluong FROM {$this->table} WHERE Matheloai = :ma_the_loai";
            $this->data = $this->query($sql, [":ma_the_loai"=>$ma_the_loai], true)->fetch();
            return $this->data['soluong'];
        }
        public function themChiTietTheLoai($ma_phim, $ma_the_loai){
            $sql = "INSERT INTO {$this->table}(Maphim, Matheloai) VALUES(:ma_phim, :ma_the_loai);";
            $this->data = $this->query($sql, [":ma_phim"=>$ma_phim, ":ma_the_loai"=>$ma_the_loai], false);
            return $this->data;
        }
        public function xoaChiTietTheLoaiTheoMaPhim($ma_phim){
            $sql = "DELETE FROM {$this->table} WHERE Maphim = :ma_phim";
            $this->data = $this->query($sql, [":ma_phim"=>$ma_phim], false);
            return $this->data;
        }
    }