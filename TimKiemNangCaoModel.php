<?php

class TimKiemNangCaoModel extends Model {
    private $db;

    public function __construct() {
        parent::__construct(); 
        
        try {
            $host = defined('_HOST') ? _HOST : 'localhost';
            $user = defined('_USER') ? _USER : 'root';
            $pass = defined('_PASS') ? _PASS : '';
            $dbName = 'csdl_xem_phim'; 
            
            $this->db = new PDO(
                "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            die("Lỗi kết nối cơ sở dữ liệu: " . $e->getMessage());
        }
    }

    public function getTheLoai() {
        $sql = "SELECT * FROM theloai";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getQuocGia() {
        $sql = "SELECT * FROM quocgia";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchMovies(array $filters, int $limit, int $offset) {
        $sql = "SELECT DISTINCT p.* FROM phim p WHERE 1=1";
        $params = [];

        if (!empty($filters['ten_phim'])) {
            $sql .= " AND (p.Tenphim LIKE :ten_phim OR p.Tenkhac LIKE :ten_khac)";
            $params['ten_phim'] = '%' . $filters['ten_phim'] . '%';
            $params['ten_khac'] = '%' . $filters['ten_phim'] . '%';
        }

        if (isset($filters['dang_phim']) && $filters['dang_phim'] !== '') {
            $sql .= " AND p.Dangphim = :dang_phim";
            $params['dang_phim'] = (int)$filters['dang_phim'];
        }

        if (isset($filters['trang_thai']) && $filters['trang_thai'] !== '') {
            $sql .= " AND p.Trangthai = :trang_thai";
            $params['trang_thai'] = (int)$filters['trang_thai'];
        }

        if (!empty($filters['nam_san_xuat']) && is_array($filters['nam_san_xuat'])) {
            $inClause = [];
            foreach ($filters['nam_san_xuat'] as $index => $nam) {
                $paramName = 'nam_' . $index;
                $inClause[] = ':' . $paramName;
                $params[$paramName] = $nam;
            }
            $sql .= " AND p.Namsanxuat IN (" . implode(',', $inClause) . ")";
        }

        if (!empty($filters['quoc_gia']) && is_array($filters['quoc_gia'])) {
            $inClause = [];
            foreach ($filters['quoc_gia'] as $index => $qgId) {
                $paramName = 'qg_' . $index;
                $inClause[] = ':' . $paramName;
                $params[$paramName] = $qgId;
            }
            $sql .= " AND p.Maquocgia IN (" . implode(',', $inClause) . ")";
        }

        if (!empty($filters['the_loai']) && is_array($filters['the_loai'])) {
            $inClause = [];
            foreach ($filters['the_loai'] as $index => $tlId) {
                $paramName = 'tl_' . $index;
                $inClause[] = ':' . $paramName;
                $params[$paramName] = $tlId;
            }
            $sql .= " AND p.Maphim IN (SELECT Maphim FROM chitiettheloai WHERE Matheloai IN (" . implode(',', $inClause) . "))";
        }

        $sql .= " LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countTotalMovies(array $filters) {
        $sql = "SELECT COUNT(DISTINCT p.Maphim) as total FROM phim p WHERE 1=1";
        $params = [];

        if (!empty($filters['ten_phim'])) {
            $sql .= " AND (p.Tenphim LIKE :ten_phim OR p.Tenkhac LIKE :ten_khac)";
            $params['ten_phim'] = '%' . $filters['ten_phim'] . '%';
            $params['ten_khac'] = '%' . $filters['ten_phim'] . '%';
        }
        if (isset($filters['dang_phim']) && $filters['dang_phim'] !== '') {
            $sql .= " AND p.Dangphim = :dang_phim";
            $params['dang_phim'] = (int)$filters['dang_phim'];
        }
        if (isset($filters['trang_thai']) && $filters['trang_thai'] !== '') {
            $sql .= " AND p.Trangthai = :trang_thai";
            $params['trang_thai'] = (int)$filters['trang_thai'];
        }
        if (!empty($filters['nam_san_xuat']) && is_array($filters['nam_san_xuat'])) {
            $inClause = [];
            foreach ($filters['nam_san_xuat'] as $index => $nam) {
                $paramName = 'nam_' . $index;
                $inClause[] = ':' . $paramName;
                $params[$paramName] = $nam;
            }
            $sql .= " AND p.Namsanxuat IN (" . implode(',', $inClause) . ")";
        }
        if (!empty($filters['quoc_gia']) && is_array($filters['quoc_gia'])) {
            $inClause = [];
            foreach ($filters['quoc_gia'] as $index => $qgId) {
                $paramName = 'qg_' . $index;
                $inClause[] = ':' . $paramName;
                $params[$paramName] = $qgId;
            }
            $sql .= " AND p.Maquocgia IN (" . implode(',', $inClause) . ")";
        }
        if (!empty($filters['the_loai']) && is_array($filters['the_loai'])) {
            $inClause = [];
            foreach ($filters['the_loai'] as $index => $tlId) {
                $paramName = 'tl_' . $index;
                $inClause[] = ':' . $paramName;
                $params[$paramName] = $tlId;
            }
            $sql .= " AND p.Maphim IN (SELECT Maphim FROM chitiettheloai WHERE Matheloai IN (" . implode(',', $inClause) . "))";
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
}
?>