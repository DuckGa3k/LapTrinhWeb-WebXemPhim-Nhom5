<?php
class QuocGiaModel extends Model{
public function layThongTinQuocGia($maquocgia)
{
    $sql = "
        SELECT *
        FROM quocgia
        WHERE Maquocgia = ?
    ";

    return $this->query(
        $sql,
        [$maquocgia],
        true
    )->fetch();
}

public function layPhimTheoQuocGia($maquocgia)
{
    $sql = "
        SELECT *
        FROM phim
        WHERE Maquocgia = ?
        ORDER BY Maphim DESC
    ";

    return $this->query(
        $sql,
        [$maquocgia],
        true
    )->fetchAll();
}
}