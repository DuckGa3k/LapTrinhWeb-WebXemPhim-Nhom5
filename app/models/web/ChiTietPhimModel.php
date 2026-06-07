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
public function layDanhSachBinhLuan($maphim)
{
    $sql = "
        SELECT
            bl.*,
            nd.Tenhienthi,
            nd.Avatar,

            (
                SELECT COUNT(*)
                FROM tuongtacbinhluan tt
                WHERE tt.Mabinhluan = bl.Mabinhluan
                AND tt.Loaituongtac = 1
            ) AS TongLike

        FROM binhluan bl

        INNER JOIN nguoidung nd
            ON nd.Manguoidung = bl.Manguoidung

        WHERE bl.Maphim = ?
        AND bl.Trangthai = 1

        ORDER BY bl.Ngaytao ASC
    ";

    return $this->query(
        $sql,
        [$maphim],
        true
    )->fetchAll();
}
public function themBinhLuan(
    $noiDung,
    $maNguoiDung,
    $maPhim,
    $maCha = null
)
{
    $sql = "
        INSERT INTO binhluan
        (
            Noidung,
            Manguoidung,
            Maphim,
            Mabinhluancha,
            Ngaytao,
            Trangthai
        )
        VALUES
        (
            ?, ?, ?, ?, NOW(), 1
        )
    ";

    return $this->query(
        $sql,
        [
            $noiDung,
            $maNguoiDung,
            $maPhim,
            $maCha
        ]
    );
}
public function demLike($maBinhLuan)
{
    $sql = "
        SELECT COUNT(*) AS Tong
        FROM tuongtacbinhluan
        WHERE Mabinhluan = ?
        AND Loaituongtac = 1
    ";

    return $this->query(
        $sql,
        [$maBinhLuan],
        true
    )->fetch()['Tong'];
}
public function daLike(
    $maNguoiDung,
    $maBinhLuan
)
{
    $sql = "
        SELECT *
        FROM tuongtacbinhluan
        WHERE Manguoidung = ?
        AND Mabinhluan = ?
        AND Loaituongtac = 1
    ";

    return $this->query(
        $sql,
        [$maNguoiDung, $maBinhLuan],
        true
    )->fetch();
}
public function toggleLike(
    $maNguoiDung,
    $maBinhLuan
)
{
    $check = $this->daLike(
        $maNguoiDung,
        $maBinhLuan
    );

    if($check)
    {
        $sql = "
            DELETE FROM tuongtacbinhluan
            WHERE Manguoidung = ?
            AND Mabinhluan = ?
        ";

        $this->query(
            $sql,
            [$maNguoiDung,$maBinhLuan]
        );

        return false;
    }

    $sql = "
        INSERT INTO tuongtacbinhluan(
            Manguoidung,
            Mabinhluan,
            Loaituongtac
        )
        VALUES(?,?,1)
    ";

    $this->query(
        $sql,
        [$maNguoiDung,$maBinhLuan]
    );

    return true;
}
public function themWatchlist($maNguoiDung, $maPhim)
{
    $sql = "
        INSERT INTO chitietwatchlist
        (
            Manguoidung,
            Maphim,
            Thoigianluu
        )
        VALUES
        (
            ?,
            ?,
            NOW()
        )
    ";

    return $this->query(
        $sql,
        [
            $maNguoiDung,
            $maPhim
        ]
    );
}
public function daCoTrongWatchlist($maNguoiDung, $maPhim)
{
    $sql = "
        SELECT *
        FROM chitietwatchlist
        WHERE Manguoidung = ?
        AND Maphim = ?
    ";

    return $this->query(
        $sql,
        [
            $maNguoiDung,
            $maPhim
        ],
        true
    )->fetch();
}
public function themYeuThich($maNguoiDung, $maPhim)
{
    $sql = "
        INSERT INTO danhsachyeuthich
        (
            Manguoidung,
            Maphim,
            Thoigian
        )
        VALUES
        (
            ?,
            ?,
            NOW()
        )
    ";

     return $this->query(
        $sql,
        [
            $maNguoiDung,
            $maPhim
        ]
    );
}
public function daYeuThich($maNguoiDung, $maPhim)
{
    $sql = "
        SELECT *
        FROM danhsachyeuthich
        WHERE Manguoidung = ?
        AND Maphim = ?
    ";

    return $this->query(
        $sql,
        [
            $maNguoiDung,
            $maPhim
        ],
        true
    )->fetch();
}
public function xoaYeuThich($maNguoiDung, $maPhim)
{
    $sql = "
        DELETE FROM danhsachyeuthich
        WHERE Manguoidung = ?
        AND Maphim = ?
    ";

    return $this->query(
        $sql,
        [
            $maNguoiDung,
            $maPhim
        ]
    );
}
public function xoaBinhLuan(
    $maBinhLuan,
    $maNguoiDung
)
{
    // Xóa lượt thích/tương tác
    $sql0 = "
        DELETE FROM tuongtacbinhluan
        WHERE Mabinhluan = ?
    ";

    $this->query(
        $sql0,
        [$maBinhLuan]
    );

    // Xóa báo cáo
    $sql00 = "
        DELETE FROM baocaobinhluan
        WHERE Mabinhluan = ?
    ";

    $this->query(
        $sql00,
        [$maBinhLuan]
    );

    // Xóa bình luận con
    $sql1 = "
        DELETE FROM binhluan
        WHERE Mabinhluancha = ?
    ";

    $this->query(
        $sql1,
        [$maBinhLuan]
    );

    // Xóa bình luận cha
    $sql2 = "
        DELETE FROM binhluan
        WHERE Mabinhluan = ?
        AND Manguoidung = ?
    ";

    return $this->query(
        $sql2,
        [
            $maBinhLuan,
            $maNguoiDung
        ]
    );
}
public function suaBinhLuan(
    $maBinhLuan,
    $noiDung,
    $maNguoiDung
)
{
    $sql = "
        UPDATE binhluan
        SET Noidung = ?
        WHERE Mabinhluan = ?
        AND Manguoidung = ?
    ";

    return $this->query(
        $sql,
        [
            $noiDung,
            $maBinhLuan,
            $maNguoiDung
        ]
    );
}
public function baoCaoBinhLuan(
    $maNguoiDung,
    $maBinhLuan,
    $noiDung
)
{
    $sql = "
        INSERT INTO baocaobinhluan
        (
            Manguoidung,
            Mabinhluan,
            Noidung,
            Thoigianbaocao,
            Trangthai
        )
        VALUES
        (
            ?,
            ?,
            ?,
            NOW(),
            0
        )
    ";

    return $this->query(
        $sql,
        [
            $maNguoiDung,
            $maBinhLuan,
            $noiDung
        ]
    );
}
}