<?php 
    class DashboardModel extends Model{
        private $data;
        public function layTongSoPhim(){
            $sql = "SELECT COUNT(Maphim) as soluong FROM phim;";
            return $this->query($sql, [], true)->fetch()['soluong'];
        }
        public function laySoNguoiDungMoiTrongThang(){
            $sql = "SELECT COUNT(Manguoidung) as soluong FROM nguoidung 
            WHERE MONTH(Ngaytao) = MONTH(CURDATE()) AND YEAR(Ngaytao) = YEAR(CURDATE());";
            return $this->query($sql, [], true)->fetch()['soluong'];
        }
        public function laySoBaoLoiPhimCanXuLy(){
            $sql = "SELECT COUNT(Mabaoloi) as soluong FROM baoloi WHERE Trangthai = 0;";
            return $this->query($sql, [], true)->fetch()['soluong'];
        }
        public function laySoBaoCaoBinhLuanCanXuLy(){
            $sql = "SELECT COUNT(*) as soluong FROM baocaobinhluan WHERE Trangthai = 0;";
            return $this->query($sql, [], true)->fetch()['soluong'];
        }
        public function layTop5PhimXemNhieuNhatTheoThang(){
            $sql = "SELECT COUNT(lsx.Malichsuxem) as soluong, p.Maphim FROM lichsuxem lsx 
            LEFT JOIN tapphim tp ON lsx.Matapphim = tp.Matapphim 
            LEFT JOIN phim p ON tp.Maphim = p.Maphim 
            WHERE MONTH(Capnhatgannhat) = MONTH(CURDATE()) AND YEAR(Capnhatgannhat) = YEAR(CURDATE())  
            GROUP BY p.Maphim ORDER BY COUNT(lsx.Malichsuxem) DESC LIMIT 5 OFFSET 0;";
            return $this->query($sql, [], true)->fetchAll();
        }
        public function layTop5PhimXemNhieuNhatTheoNam(){
            $sql = "SELECT COUNT(lsx.Malichsuxem) as soluong, p.Maphim FROM lichsuxem lsx 
            LEFT JOIN tapphim tp ON lsx.Matapphim = tp.Matapphim 
            LEFT JOIN phim p ON tp.Maphim = p.Maphim WHERE YEAR(Capnhatgannhat) = YEAR(CURDATE()) 
            GROUP BY p.Maphim ORDER BY COUNT(lsx.Malichsuxem) DESC LIMIT 5 OFFSET 0;";
            return $this->query($sql, [], true)->fetchAll();
        }
        public function layTop5PhimXemNhieuNhatToanThoiGian(){
            $sql = "SELECT COUNT(lsx.Malichsuxem) as soluong, p.Maphim FROM lichsuxem lsx 
            LEFT JOIN tapphim tp ON lsx.Matapphim = tp.Matapphim 
            LEFT JOIN phim p ON tp.Maphim = p.Maphim GROUP BY p.Maphim 
            ORDER BY COUNT(lsx.Malichsuxem) DESC LIMIT 5 OFFSET 0;";
            return $this->query($sql, [], true)->fetchAll();
        }

        public function layXuHuongLuotXemTheoThang(){
            $sql = "SELECT DATE(Capnhatgannhat) AS ngay, COUNT(Malichsuxem) AS soluong FROM lichsuxem
            WHERE MONTH(Capnhatgannhat) = MONTH(NOW()) AND YEAR(Capnhatgannhat) = YEAR(NOW()) GROUP BY DATE(Capnhatgannhat) ORDER BY ngay ASC;";
            return $this->query($sql, [], true)->fetchAll();
        }
        public function layXuHuongLuotXemTheoNam(){
            $sql = "SELECT MONTH(Capnhatgannhat) AS thang, COUNT(Malichsuxem) AS soluong FROM lichsuxem
            WHERE YEAR(Capnhatgannhat) = YEAR(NOW()) GROUP BY MONTH(Capnhatgannhat) ORDER BY thang ASC;";
            return $this->query($sql, [], true)->fetchAll();
        }
        public function layXuHuongLuotXemToanThoiGian(){
            $sql = "SELECT YEAR(Capnhatgannhat) AS nam, COUNT(Malichsuxem) AS soluong FROM lichsuxem GROUP BY YEAR(Capnhatgannhat) ORDER BY nam ASC;";
            return $this->query($sql, [], true)->fetchAll();
        }

        public function layTop5PhimNhieuBaoLoiChuaXuLy(){
            $sql = "SELECT COUNT(Mabaoloi) as soluong, P.Tenphim as tenphim FROM baoloi bl 
            LEFT JOIN tapphim tp ON bl.Matapphim = tp.Matapphim LEFT JOIN phim p ON tp.Maphim = p.Maphim 
            WHERE bl.Trangthai = 0 GROUP BY p.Maphim ORDER BY COUNT(Mabaoloi) DESC;";
            return $this->query($sql, [], true)->fetchAll();
        }
    }