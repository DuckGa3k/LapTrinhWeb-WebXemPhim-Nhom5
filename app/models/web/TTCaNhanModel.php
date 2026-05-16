<?php
class TTCaNhanModel extends Model {
    
    // Lấy thông tin tài khoản người dùng dựa trên mã ID
    public function getUserInfo($manguoidung) {
        return $this->db->table('nguoidung')
            ->where('Manguoidung', '=', $manguoidung)
            ->first();
    }

    // Cập nhật thông tin hồ sơ vào cơ sở dữ liệu
    public function updateProfile($manguoidung, $data) {
        return $this->db->table('nguoidung')
            ->where('Manguoidung', '=', $manguoidung)
            ->update($data);
    }

    // Lấy danh sách phim lưu (Watchlist) của người dùng
    public function getWatchlist($manguoidung) {
        return $this->db->table('chitietwatchlist as w')
            ->select('p.Maphim, p.Tenphim, p.poster_public_id, w.Thoigianluu')
            ->join('phim as p', 'w.Maphim = p.Maphim')
            ->where('w.Manguoidung', '=', $manguoidung)
            ->orderBy('w.Thoigianluu', 'DESC')
            ->get();
    }

    // Xóa bộ phim khỏi danh sách Watchlist thực tế
    public function deleteFromWatchlist($manguoidung, $maphim) {
        return $this->db->table('chitietwatchlist')
            ->where('Manguoidung', '=', $manguoidung)
            ->where('Maphim', '=', $maphim)
            ->delete();
    }

    // Lấy lịch sử xem (Join lồng: lichsuxem -> tapphim -> phim)
    public function getLichSu($manguoidung) {
        return $this->db->table('lichsuxem as l')
            ->select('p.Maphim, p.Tenphim, p.poster_public_id, t.Tentapphim, t.Sotapphim, l.Capnhatgannhat, l.Malichsuxem')
            ->join('tapphim as t', 'l.Matapphim = t.Matapphim')
            ->join('phim as p', 't.Maphim = p.Maphim')
            ->where('l.Manguoidung', '=', $manguoidung)
            ->orderBy('l.Capnhatgannhat', 'DESC')
            ->get();
    }

    // Xóa dòng lịch sử xem phim cụ thể
    public function deleteFromLichSu($manguoidung, $malichsuxem) {
        return $this->db->table('lichsuxem')
            ->where('Manguoidung', '=', $manguoidung)
            ->where('Malichsuxem', '=', $malichsuxem)
            ->delete();
    }
}
