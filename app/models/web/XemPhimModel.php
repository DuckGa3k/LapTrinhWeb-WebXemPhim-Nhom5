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
    public function themDanhGia($data)
{
    $sql = "
        INSERT INTO danhgia
        (
            Noidung,
            Xephang,
            Thoigian,
            Manguoidung,
            Maphim
        )
        VALUES
        (
            ?,
            ?,
            NOW(),
            ?,
            ?
        )
    ";

    return $this->query(
        $sql,
        [
            $data['Noidung'],
            $data['Xephang'],
            $data['Manguoidung'],
            $data['Maphim']
        ]
    );
}
public function kiemTraDanhGia($manguoidung, $maphim)
{
    $sql = "
        SELECT *
        FROM danhgia
        WHERE Manguoidung = ?
        AND Maphim = ?
    ";

    return $this->query(
        $sql,
        [$manguoidung, $maphim],
        true
    )->fetch();
}
public function capNhatDanhGia(
    $manguoidung,
    $maphim,
    $xephang,
    $noidung
)
{
    $sql = "
        UPDATE danhgia
        SET
            Xephang = ?,
            Noidung = ?,
            Thoigian = NOW()
        WHERE
            Manguoidung = ?
        AND
            Maphim = ?
    ";

    return $this->query(
        $sql,
        [
            $xephang,
            $noidung,
            $manguoidung,
            $maphim
        ]
    );
}
public function layDiemTrungBinh($maphim)
{
    $sql = "
        SELECT ROUND(AVG(Xephang),1) AS DiemTB
        FROM danhgia
        WHERE Maphim = ?
    ";

    return $this->query(
        $sql,
        [$maphim],
        true
    )->fetch();
}
public function demDanhGia($maphim)
{
    $sql = "
        SELECT COUNT(*) AS Tong
        FROM danhgia
        WHERE Maphim = ?
    ";

    return $this->query(
        $sql,
        [$maphim],
        true
    )->fetch();
}
public function themBaoLoi($noidung, $manguoidung, $matapphim)
{
    $sql = "
        INSERT INTO baoloi
        (
            Noidung,
            Thoigian,
            Trangthai,
            Manguoidung,
            Matapphim
        )
        VALUES
        (
            ?,
            NOW(),
            0,
            ?,
            ?
        )
    ";

    return $this->query(
        $sql,
        [
            $noidung,
            $manguoidung,
            $matapphim
        ]
    );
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
}
