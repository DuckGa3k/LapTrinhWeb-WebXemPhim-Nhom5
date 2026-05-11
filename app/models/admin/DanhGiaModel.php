<?php
    class DanhGiaModel extends Model{
        private $table = "DanhGia";
        private $data;
        public function layDSDanhGia(){
            $sql = "SELECT dg.*, nd.Manguoidung, tp.Matapphim  FROM {$this->table} dg 
            LEFT JOIN nguoidung nd ON dg.Manguoidung = nd.Manguoidung 
            LEFT JOIN phim p ON dg.Maphim = p.Maphim";
            $this->data = $this->query($sql, [], true)->fetchAll();
            return $this->data;
        }
    }