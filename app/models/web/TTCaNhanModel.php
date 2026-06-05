<?php

class TTCaNhanModel extends Model {

    public function __construct() {

        parent::__construct();
    }

    // =========================
    // USER INFO
    // =========================

    public function getUserInfo($manguoidung) {

        $sql = "SELECT *
                FROM nguoidung
                WHERE Manguoidung = ?";

        $statement =
            $this->query($sql, [$manguoidung], true);

        $result =
            $statement->fetch(PDO::FETCH_ASSOC);

        return $result ? $result : [];
    }

    public function updateUser($manguoidung, $data) {

        $sql = "UPDATE nguoidung

                SET

                    Tenhienthi = ?,

                    Email = ?,

                    SDT = ?,

                    Gioitinh = ?,

                    Ngaysinh = ?";

        $params = [

            $data['Tenhienthi'],

            $data['Email'],

            $data['SDT'],

            $data['Gioitinh'],

            $data['Ngaysinh']
        ];

        // Có avatar mới thì update
        if (!empty($data['Avatar'])) {

            $sql .= ", Avatar = ?";

            $params[] = $data['Avatar'];
        }

        $sql .= " WHERE Manguoidung = ?";

        $params[] = $manguoidung;

        return $this->query($sql, $params);
    }

    // =========================
    // WATCHLIST
    // =========================

    public function getWatchlist($manguoidung) {

        $sql = "SELECT

                    p.Maphim,

                    p.Tenphim,

                    p.poster_public_id,

                    w.Thoigianluu

                FROM chitietwatchlist w

                INNER JOIN phim p
                    ON w.Maphim = p.Maphim

                WHERE w.Manguoidung = ?

                ORDER BY w.Thoigianluu DESC";

        $statement =
            $this->query($sql, [$manguoidung], true);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteWatchlist($manguoidung, $maphim) {

        $sql = "DELETE FROM chitietwatchlist

                WHERE Manguoidung = ?

                AND Maphim = ?";

        return $this->query($sql, [$manguoidung, $maphim]);
    }

    // =========================
    // HISTORY
    // =========================

    public function getLichSu($manguoidung) {

        $sql = "SELECT

                    l.Malichsuxem,

                    l.Khoangthoigian, 

                    l.Capnhatgannhat,

                    p.Maphim,

                    p.Tenphim,

                    p.poster_public_id,

                    t.Tentapphim,

                    t.Sotapphim

                FROM lichsuxem l

                INNER JOIN tapphim t
                    ON l.Matapphim = t.Matapphim

                INNER JOIN phim p
                    ON t.Maphim = p.Maphim

                WHERE l.Manguoidung = :manguoidung1 AND 
                l.Capnhatgannhat = (SELECT MAX(Capnhatgannhat) FROM lichsuxem WHERE l.Matapphim = Matapphim AND l.Manguoidung = :manguoidung2)

                ORDER BY l.Capnhatgannhat DESC";

        $statement =
            $this->query($sql, [":manguoidung1"=>$manguoidung, ":manguoidung2"=>$manguoidung], true);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteLichSu($malichsu) {

        $sql = "DELETE FROM lichsuxem

                WHERE Malichsuxem = ?";

        return $this->query($sql, [$malichsu]);
    }
}