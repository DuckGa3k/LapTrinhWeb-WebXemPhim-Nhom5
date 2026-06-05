<?php
class BaoCaoBinhLuanModel extends Model
{
    private $table = "baocaobinhluan";
    private $data;
    public function layDSBaoCaoBinhLuan($so_ban_ghi_moi_trang = 5, $trang = 1, $search_conditions = [])
    {
        $sql = "SELECT bcbl.Manguoidung as Manguoibaocao,
             (SELECT Tenhienthi FROM nguoidung WHERE Manguoidung = bcbl.Manguoidung) as Nguoibaocao,
             bcbl.Noidung as Lydobaocao, bl.Mabinhluan, bl.Manguoidung as Manguoibibaocao, 
             (SELECT Tenhienthi FROM nguoidung WHERE Manguoidung = bl.Manguoidung) as Nguoibibaocao, 
             bl.Noidung as Noidungbinhluan, p.Tenphim, bcbl.Trangthai FROM {$this->table} bcbl 
             LEFT JOIN binhluan bl ON bcbl.Mabinhluan = bl.Mabinhluan 
             LEFT JOIN phim p ON bl.Maphim = p.Maphim WHERE 1=1";
        $filter = $this->filterBuilder($search_conditions);
        $sql .= $filter['where_clauses'];
        $params = $filter['params'];
        $sql .= " ORDER BY Thoigianbaocao DESC LIMIT {$so_ban_ghi_moi_trang} OFFSET " . $so_ban_ghi_moi_trang * ($trang - 1) . ";";
        $this->data = $this->query($sql, $params, true)->fetchAll();
        return $this->data;
    }
    public function laySoBanGhi($search_conditions = [])
    {
        $sql = "SELECT COUNT(*) as soluong FROM {$this->table} bcbl 
            LEFT JOIN binhluan bl ON bcbl.Mabinhluan = bl.Mabinhluan 
            LEFT JOIN phim p ON bl.Maphim = p.Maphim WHERE 1=1";
        $filter = $this->filterBuilder($search_conditions);
        // echo "<pre>"; print_r($filter); echo "</pre>";
        $sql .= $filter['where_clauses'];
        // echo "<pre>" . $sql . "</pre>";
        $params = $filter['params'];
        $this->data = $this->query($sql, $params, true)->fetch();
        return $this->data['soluong'];
    }
    //Trả về mảng chứa where_clauses để gán vào chuỗi sql và params chứa các placeholder
    private function filterBuilder($search_conditions = [])
    {
        $params = [];
        $where_clauses = "";
        //danh sách các cột được phép cho vào điều kiện truy vấn
        $allowed_column = ["bcbl.Trangthai", "bcbl.Noidung", "bl.Manguoidung"];
        if (!empty($search_conditions)) {
            foreach ($search_conditions as $index => $condition) {
                if (count($condition) !== 3) {
                    break;
                }
                //nếu cột truyền vào ko thuộc mảng các cột cho phép thì dừng
                if (!in_array($condition[0], $allowed_column)) {
                    break;
                }
                $ten_cot = $condition[0];
                $toan_tu = $condition[1];
                $gia_tri = $condition[2];
                if ($toan_tu === 'IN' && is_array($gia_tri)) {
                    $inPlaceholderArray = []; //mảng chứa các placeholder cho các giá trị con
                    foreach ($gia_tri as $index1 => $gia_tri_con) {
                        $placeholder = ":" . $ten_cot . "_" . $index . "_" . $index1; //thêm index cho trường hợp 1 cột áp nhiều điều kiện, ví dụ giá từ -> đến
                        $placeholder = str_replace(".", "_", $placeholder); //nếu cột có dấu chấm thì thay dấu . thành _
                        $inPlaceholderArray[] = $placeholder;
                        $params[$placeholder] = $gia_tri_con; //thêm luôn placeholder=>value vào params
                    }
                    $inPlaceholderString = implode(", ", $inPlaceholderArray); //tạo chuỗi các placeholder ngăn cách bởi dấu ',', ví dụ: :ch_Dokho_0, ch_Dokho_1,...
                    $where_clauses = $where_clauses . " AND {$ten_cot} IN ({$inPlaceholderString})";
                    continue; //tiếp tục vòng lặp vì đoạn mã if này đã thực hiện đầy đủ việc thêm vào params và where_clauses 
                }
                if ($toan_tu === 'LIKE') {
                    $gia_tri = "%$gia_tri%";
                }
                $placeholder = ":" . $ten_cot . "_" . $index;
                $placeholder = str_replace(".", "_", $placeholder);
                $where_clauses = $where_clauses . " AND {$ten_cot} {$toan_tu} {$placeholder}";
                $params[$placeholder] = $gia_tri;
            }
        }
        return ["where_clauses" => $where_clauses, "params" => $params];
    }
    public function layBinhLuanTheoMa($ma_binh_luan) {
        $sql = "SELECT bl.Mabinhluan, bl.Noidung, bl.Ngaytao, nd.Tenhienthi, nd.Avatar FROM binhluan bl LEFT JOIN Nguoidung nd ON bl.Manguoidung = nd.Manguoidung WHERE Mabinhluan = :ma_binh_luan";
        return $this->query($sql, [":ma_binh_luan" => $ma_binh_luan], true)->fetch();
    }
    public function layBinhLuanCon($ma_binh_luan_cha) {
        $sql = "SELECT bl.Mabinhluan, bl.Noidung, bl.Ngaytao, nd.Tenhienthi, nd.Avatar FROM binhluan bl LEFT JOIN Nguoidung nd ON bl.Manguoidung = nd.Manguoidung WHERE Mabinhluancha = :ma_binh_luan_cha";
        return $this->query($sql, [":ma_binh_luan_cha" => $ma_binh_luan_cha], true)->fetchAll();
    }
    public function laBinhLuanCha($ma_binh_luan)
    {
        $sql = "SELECT Mabinhluancha FROM binhluan WHERE Mabinhluan = :ma_binh_luan";
        return $this->query($sql, [":ma_binh_luan" => $ma_binh_luan], true)->fetch();
    }
    public function capNhatTrangThaiBaoCao($ma_nguoi_bao_cao, $ma_binh_luan){
        $sql = "UPDATE {$this->table} SET Trangthai = 1 WHERE Manguoidung = :ma_nguoi_bao_cao AND Mabinhluan = :ma_binh_luan";
        return $this->query($sql, [":ma_nguoi_bao_cao" => $ma_nguoi_bao_cao, ":ma_binh_luan" => $ma_binh_luan], false);
    }
    public function anBinhLuanTheoMa($ma_binh_luan){
        $sql = "UPDATE binhluan SET Trangthai = 0 WHERE Mabinhluan = :ma_binh_luan";
        return $this->query($sql, [":ma_binh_luan" => $ma_binh_luan], false);
    }
    public function anCacBinhLuanCon($ma_binh_luan_cha){
        $sql = "UPDATE binhluan SET Trangthai = 0 WHERE Mabinhluancha = :ma_binh_luan_cha";
        return $this->query($sql, [":ma_binh_luan_cha" => $ma_binh_luan_cha], false);
    }
}
