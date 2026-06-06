<?php
class TrangChuModel extends Model{
    private $table = "phim";
    private $data;
    public function layDanhSachPhim($limit, $offset = 0){
        $limit = (int)$limit;
        $offset = (int)$offset;
        $sql = "SELECT * FROM {$this->table} ORDER BY Maphim DESC LIMIT $limit OFFSET $offset";
        $this->data = $this->query($sql, [], true)->fetchAll();
        return $this->data;
    }
    public function layphimdecu($limit = 8) {
        $limit = (int)$limit;
        $sql = "SELECT * FROM {$this->table} ORDER BY Soluotxem  DESC LIMIT $limit";
        return $this->query($sql, [], true)->fetchAll();
    }
    public function demTongSoPhim(){
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        $result = $this->query($sql, [], true)->fetch();
        return $result['total'] ?? 0;
    }

    public function layTopPhim($limit = 5) {
        $limit = (int)$limit;
        $sql = "SELECT * FROM {$this->table} ORDER BY Soluotxem DESC LIMIT $limit";
        return $this->query($sql, [], true)->fetchAll();
    }

    public function layTopPhimDiem($limit = 5) {
        $limit = (int)$limit;
        $sql = "SELECT * FROM {$this->table} ORDER BY IMDb DESC LIMIT $limit";
        return $this->query($sql, [], true)->fetchAll();
    }

    public function layPhimTheoDangPhim($dangPhim, $limit = 8) {
        $limit = (int)$limit;
        $sql = "SELECT * FROM {$this->table} WHERE Dangphim = ? ORDER BY Maphim DESC LIMIT $limit";
        return $this->query($sql, [$dangPhim], true)->fetchAll();
    }

    public function layPhimTheoMaPhim($maphim){
        $sql = "SELECT * FROM {$this->table} WHERE Maphim = ?";
        $this->data = $this->query($sql, [$maphim], true)->fetch();
        return $this->data;
    }
    public function layDanhSachPhimTheoTheLoai($matheloai, $limit){
        $limit = (int)$limit;
        $sql = "SELECT p.* FROM {$this->table} p 
                JOIN chitiettheloai ct ON p.Maphim = ct.Maphim 
                WHERE ct.Matheloai = ? 
                ORDER BY p.Maphim DESC 
                LIMIT $limit";
        $this->data = $this->query($sql, [$matheloai], true)->fetchAll();
        return $this->data;
    }
}
