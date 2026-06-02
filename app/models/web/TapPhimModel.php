<?php
class TapPhimModel extends Model
{
    private $table = "tapphim";
    private $data;
    public function __construct()
    {
        parent::__construct();
    }
    public function layTongSoTapPhimTheoMaPhim($maphim)
    {
        $sql = "SELECT COUNT(*) as tong FROM {$this->table} WHERE Maphim = ?";
        $result = $this->query($sql, [$maphim], true)->fetch();
        return $result ? (int)$result['tong'] : 0;
    }
    public function layDanhSachTapPhimTheoMaPhim($maphim)
    {
        $sql = "SELECT * FROM {$this->table} WHERE Maphim = ? ORDER BY Matap ASC";
        $this->data = $this->query($sql, [$maphim], true)->fetchAll();
        return $this->data;
    }
    public function layTapPhimTheoMaTap($matap)
    {
        $sql = "SELECT * FROM {$this->table} WHERE Matap = ?";
        $this->data = $this->query($sql, [$matap], true)->fetch();
        return $this->data;
    }
}

