<?php
class LichSuXemModel extends Model
{
public function luuLichSu($maNguoiDung, $maPhim)
{
    $sql = "
        SELECT *
        FROM lichsuxem
        WHERE Manguoidung = ?
        AND Matapphim = ?
    ";

    $check = $this->query(
        $sql,
        [$maNguoiDung, $maPhim],
        true
    )->fetch();

    if($check)
    {
        $sql = "
            UPDATE lichsuxem
            SET Capnhatgannhat = NOW()
            WHERE Manguoidung = ?
            AND Matapphim = ?
        ";

        $this->query(
            $sql,
            [$maNguoiDung, $maPhim]
        );
    }
    else
    {
        $sql = "
            INSERT INTO lichsuxem
            (
                Khoangthoigian,
                Capnhatgannhat,
                Manguoidung,
                Matapphim
            )
            VALUES
            (
                0,
                NOW(),
                ?,
                ?
            )
        ";

        $this->query(
            $sql,
            [$maNguoiDung, $maPhim]
        );
    }
}
}