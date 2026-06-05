<?php
class LichSuXemModel extends Model
{
public function luuLichSu(
    $maNguoiDung,
    $maTapPhim
)
{
    $sql = "
        SELECT *
        FROM lichsuxem
        WHERE Manguoidung = ?
        AND Matapphim = ?
    ";

    $check = $this->query(
        $sql,
        [$maNguoiDung, $maTapPhim],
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
            [$maNguoiDung, $maTapPhim]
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
            [$maNguoiDung, $maTapPhim]
        );
    }
}
public function capNhatThoiGian($maNguoiDung, $maTapPhim, $thoiGian)
{
    $sql = "
        UPDATE lichsuxem
        SET Khoangthoigian = ?,
            Capnhatgannhat = NOW()
        WHERE Manguoidung = ?
        AND Matapphim = ?
    ";

    return $this->query(
        $sql,
        [
            $thoiGian,
            $maNguoiDung,
            $maTapPhim
        ]
    );
}
}