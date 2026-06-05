<?php
    class LichSuXemModel extends Model{
        private $table = "lichsuxem";
        private $data = [];
        public function xoaLichSuXemTheoMaTapPhim($ma_tap_phim){
            $sql = "DELETE FROM {$this->table} WHERE Matapphim = :ma_tap_phim";
            $this->data = $this->query($sql, [":ma_tap_phim"=>$ma_tap_phim], false);
            return $this->data;
        }
    }