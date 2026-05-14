<?php

class ChiTietPhimModel extends Model
{
    private $table = "phim";

    // Lấy chi tiết phim
    public function layChiTietPhim($maPhim)
    {
        $sql = "
            SELECT 
                p.*,
                qg.Tenquocgia
            FROM {$this->table} p

            LEFT JOIN quocgia qg
            ON p.Maquocgia = qg.Maquocgia

            WHERE p.Maphim = ?
            LIMIT 1
        ";

        return $this->query($sql, [$maPhim], true)->fetch();
    }

    // Lấy danh sách tập
    public function layDanhSachTapPhim($maPhim)
    {
        $sql = "
            SELECT *
            FROM tapphim
            WHERE Maphim = ?
            ORDER BY Sotapphim ASC
        ";

        return $this->query($sql, [$maPhim], true)->fetchAll();
    }

    // Lấy thể loại phim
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

    // Lấy bình luận
    public function layBinhLuan($maPhim)
    {
        $sql = "
            SELECT *
            FROM binhluan
            WHERE Maphim = ?
            ORDER BY Ngaybinhluan DESC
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

    // Phim đề xuất
    public function layPhimDeXuat($maPhim, $limit = 8)
{
    $sql = "
        SELECT *
        FROM phim
        WHERE Maphim != ?
        ORDER BY RAND()
        LIMIT $limit
    ";
       return $this->query($sql, [$maPhim], true)->fetchAll();
    
}
}