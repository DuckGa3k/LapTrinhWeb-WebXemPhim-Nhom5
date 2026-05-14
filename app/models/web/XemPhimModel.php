<?php

class XemPhimModel extends Model
{
    public function layThongTinPhim($maphim)
    {
        $sql = "SELECT * FROM phim WHERE Maphim = ?";

        return $this->query($sql, [$maphim], true)->fetch();
    }

    public function layDanhSachTap($maphim)
    {
        $sql = "
            SELECT *
            FROM tapphim
            WHERE Maphim = ?
            ORDER BY Sotapphim ASC
        ";

        return $this->query($sql, [$maphim], true)->fetchAll();
    }

    public function layTapTheoId($matap)
    {
        $sql = "
            SELECT *
            FROM tapphim
            WHERE Matapphim = ?
        ";

        return $this->query($sql, [$matap], true)->fetch();
    }
    public function layPhimDeXuat($maphim, $limit = 6)
{
    $sql = "
        SELECT *
        FROM phim
        WHERE Maphim != ?
        ORDER BY RAND()
        LIMIT $limit
    ";

    return $this->query($sql, [$maphim], true)->fetchAll();
}
public function layTheLoaiPhim($maPhim)
    {
        $sql = "
            SELECT tl.Matheloai, tl.Tentheloai
            FROM chitiettheloai ct

            INNER JOIN theloai tl
            ON ct.Matheloai = tl.Matheloai

            WHERE ct.Maphim = ?
        ";

        return $this->query($sql, [$maPhim], true)->fetchAll();
    }
    // Tăng lượt xem
    public function tangLuotXem($maPhim)
    {
        $sql = "
            UPDATE phim
            SET Soluotxem = Soluotxem + 1
            WHERE Maphim = ?
        ";

        return $this->query($sql, [$maPhim]);
    }
}
