<?php
class TrangChuModel extends Model{
    private $table = "phim";
    private $data;
    public function layDanhSachPhim($limit){
        $limit = (int)$limit;
        $sql = "SELECT * FROM {$this->table} ORDER BY Maphim DESC LIMIT $limit";
        $this->data = $this->query($sql, [], true)->fetchAll();
        return $this->data;
    }
}
