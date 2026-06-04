<?php

class DanhSachPhimModel extends Model
{
    public function layDanhSachTheoDangPhim($dangPhim)
{
    $sql = "
        SELECT *
        FROM phim
        WHERE Dangphim = ?
        ORDER BY Maphim DESC
    ";

    return $this->query(
        $sql,
        [$dangPhim],
        true
    )->fetchAll();
}
}