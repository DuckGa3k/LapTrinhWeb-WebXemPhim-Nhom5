<?php
class TTCaNhanModel extends Model {
    
    // ĐẶT CODE Ở ĐÂY: Khai báo tường minh để PHP 8.2+ không báo lỗi tạo thuộc tính động
    public $db;

    // Hàm khởi tạo để ép kiểm tra thuộc tính kết nối DB của hệ thống
    public function __construct() {
        // Nếu class cha (Model) có hàm __construct để nạp DB, mình phải gọi lại nó
        if (method_exists('Model', '__construct')) {
            parent::__construct();
        }
        
        // Bây giờ dòng này hoàn toàn hợp lệ và không bị dính Deprecated nữa
        if (!isset($this->db) || $this->db === null) {
            $this->db = null;
        }
    }

    // Lấy thông tin tài khoản người dùng dựa trên mã ID
    public function getUserInfo($manguoidung) {
        if ($this->db && method_exists($this->db, 'table')) {
            try {
                return $this->db->table('nguoidung')
                    ->where('Manguoidung', '=', $manguoidung)
                    ->first();
            } catch (Exception $e) {
                return []; 
            }
        }
        return [];
    }

    // Cập nhật thông tin hồ sơ vào cơ sở dữ liệu
    public function updateProfile($manguoidung, $data) {
        if ($this->db && method_exists($this->db, 'table')) {
            try {
                return $this->db->table('nguoidung')
                    ->where('Manguoidung', '=', $manguoidung)
                    ->update($data);
            } catch (Exception $e) {
                return false;
            }
        }
        return false;
    }

    // Lấy danh sách phim lưu (Watchlist) của người dùng
    public function getWatchlist($manguoidung) {
        if ($this->db && method_exists($this->db, 'table')) {
            try {
                return $this->db->table('chitietwatchlist as w')
                    ->select('p.Maphim, p.Tenphim, p.poster_public_id, w.Thoigianluu')
                    ->join('phim as p', 'w.Maphim = p.Maphim')
                    ->where('w.Manguoidung', '=', $manguoidung)
                    ->orderBy('w.Thoigianluu', 'DESC')
                    ->get();
            } catch (Exception $e) {
                return [];
            }
        }
        return [];
    }

    // Xóa bộ phim khỏi danh sách Watchlist thực tế
    public function deleteFromWatchlist($manguoidung, $maphim) {
        if ($this->db && method_exists($this->db, 'table')) {
            try {
                return $this->db->table('chitietwatchlist')
                    ->where('Manguoidung', '=', $manguoidung)
                    ->where('Maphim', '=', $maphim)
                    ->delete();
            } catch (Exception $e) {
                return false;
            }
        }
        return false;
    }

    // Lấy lịch sử xem (Join lồng: lichsuxem -> tapphim -> phim)
    public function getLichSu($manguoidung) {
        if ($this->db && method_exists($this->db, 'table')) {
            try {
                return $this->db->table('lichsuxem as l')
                    ->select('p.Maphim, p.Tenphim, p.poster_public_id, t.Tentapphim, t.Sotapphim, l.Capnhatgannhat, l.Malichsuxem')
                    ->join('tapphim as t', 'l.Matapphim = t.Matapphim')
                    ->join('phim as p', 't.Maphim = p.Maphim')
                    ->where('l.Manguoidung', '=', $manguoidung)
                    ->orderBy('l.Capnhatgannhat', 'DESC')
                    ->get();
            } catch (Exception $e) {
                return [];
            }
        }
        return [];
    }

    // Xóa dòng lịch sử xem phim cụ thể
    public function deleteFromLichSu($manguoidung, $malichsuxem) {
        if ($this->db && method_exists($this->db, 'table')) {
            try {
                return $this->db->table('lichsuxem')
                    ->where('Manguoidung', '=', $manguoidung)
                    ->where('Malichsuxem', '=', $malichsuxem)
                    ->delete();
            } catch (Exception $e) {
                return false;
            }
        }
        return false;
    }
}
