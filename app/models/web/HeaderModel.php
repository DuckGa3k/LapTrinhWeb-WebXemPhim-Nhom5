<?php

class HeaderModel extends Model
{
    public function layTatCaTheLoai()
    {
        $sql = "SELECT * FROM theloai";

        return $this->query($sql, [], true)->fetchAll();
    }

    public function layTatCaQuocGia()
    {
        $sql = "SELECT * FROM quocgia";

        return $this->query($sql, [], true)->fetchAll();
    }
}