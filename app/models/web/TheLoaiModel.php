<?php

class TheLoaiModel extends Model
{
    // Lấy thông tin thể loại
    public function layThongTinTheLoai($matheloai)
    {
        $sql = "
            SELECT *
            FROM theloai
            WHERE Matheloai = ?
        ";

        return $this->query($sql, [$matheloai], true)->fetch();
    }

    // Lấy phim theo thể loại
    public function layPhimTheoTheLoai($matheloai)
    {
        $sql = "
            SELECT p.*
            FROM phim p

            INNER JOIN chitiettheloai ct
            ON p.Maphim = ct.Maphim

            WHERE ct.Matheloai = ?

            ORDER BY p.Maphim DESC
        ";

        return $this->query($sql, [$matheloai], true)->fetchAll();
    }
}