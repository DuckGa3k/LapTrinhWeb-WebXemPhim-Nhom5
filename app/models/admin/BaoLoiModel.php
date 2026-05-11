<?php
    class BaoLoiModel extends Model{
        private $table = "BaoLoi";
        private $data;
        public function layDSBaoLoi(){
            $sql = "SELECT bl.*, nd.Manguoidung, tp.Matapphim  FROM {$this->table} bl 
            LEFT JOIN nguoidung nd ON bl.Manguoidung = nd.Manguoidung 
            LEFT JOIN tapphim tp ON bl.Matapphim = tp.Matapphim";
            $this->data = $this->query($sql, [], true)->fetchAll();
            return $this->data;
        }
    }