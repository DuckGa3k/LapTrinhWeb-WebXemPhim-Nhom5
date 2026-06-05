<?php
    class TapPhimModel extends Model{
        private $table = "tapphim";
        private $data;
        public function layDSTapPhimTheoMaPhim($ma_phim, $so_ban_ghi_moi_trang = 10, $trang = 1, $search_conditions = []){
            $sql = "SELECT * FROM {$this->table} WHERE Maphim = :ma_phim";
            $filter = $this->filterBuilder($search_conditions);
            $sql .= $filter['where_clauses'];
            // echo "<pre>" . $sql . "</pre>";
            $params = $filter['params'];
            $params[':ma_phim'] = $ma_phim; // mặc định có mã phim trong điều kiện lọc
            $sql .= " ORDER BY Sotapphim LIMIT {$so_ban_ghi_moi_trang} OFFSET " . $so_ban_ghi_moi_trang*($trang-1) . ";";
            $this->data = $this->query($sql, $params, true)->fetchAll();
            return $this->data;
        }
        public function layTongSoTapPhimTheoMaPhim($ma_phim){
            $sql = "SELECT COUNT(Matapphim) as soluong FROM {$this->table} WHERE Maphim = :ma_phim";
            $this->data = $this->query($sql, [":ma_phim"=>$ma_phim], true)->fetch();
            return $this->data['soluong'];
        }
        public function laySoBanGhi($ma_phim, $search_conditions = []){
            $sql = "SELECT COUNT(Matapphim) as soluong FROM {$this->table} WHERE Maphim = :ma_phim";
            $filter = $this->filterBuilder($search_conditions);
            // echo "<pre>"; print_r($filter); echo "</pre>";
            $sql .= $filter['where_clauses'];
            // echo "<pre>" . $sql . "</pre>";
            $params = $filter['params'];
            $params[':ma_phim'] = $ma_phim;
            $this->data = $this->query($sql, $params, true)->fetch();
            return $this->data['soluong'];
        }
        //Trả về mảng chứa where_clauses để gán vào chuỗi sql và params chứa các placeholder
        private function filterBuilder($search_conditions = []){
            $params = [];
            $where_clauses = "";
            //danh sách các cột được phép cho vào điều kiện truy vấn
            $allowed_column = ["Matapphim", "Tentapphim", "Sotapphim", "Chedohienthi"]; 
            if(!empty($search_conditions)){
                foreach($search_conditions as $index=>$condition){
                    if(count($condition) !== 3){
                        break;
                    }
                    //nếu cột truyền vào ko thuộc mảng các cột cho phép thì dừng
                    if(!in_array($condition[0], $allowed_column)){
                        break;
                    }
                    $ten_cot = $condition[0];
                    $toan_tu = $condition[1];
                    $gia_tri = $condition[2];
                    if($toan_tu === 'IN' && is_array($gia_tri)){
                        $inPlaceholderArray = []; //mảng chứa các placeholder cho các giá trị con
                        foreach($gia_tri as $index1=>$gia_tri_con){
                            $placeholder = ":" . $ten_cot . "_" . $index . "_" . $index1; //thêm index cho trường hợp 1 cột áp nhiều điều kiện, ví dụ giá từ -> đến
                            $placeholder = str_replace(".","_",$placeholder); //nếu cột có dấu chấm thì thay dấu . thành _
                            $inPlaceholderArray[] = $placeholder; 
                            $params[$placeholder] = $gia_tri_con; //thêm luôn placeholder=>value vào params
                        }
                        $inPlaceholderString = implode(", ",$inPlaceholderArray); //tạo chuỗi các placeholder ngăn cách bởi dấu ',', ví dụ: :ch_Dokho_0, ch_Dokho_1,...
                        $where_clauses = $where_clauses . " AND {$ten_cot} IN ({$inPlaceholderString})";
                        continue; //tiếp tục vòng lặp vì đoạn mã if này đã thực hiện đầy đủ việc thêm vào params và where_clauses 
                    }
                    if($toan_tu === 'LIKE') {
                        $gia_tri = "%$gia_tri%";
                    }
                    $placeholder = ":" . $ten_cot . "_" . $index;
                    $placeholder = str_replace(".","_",$placeholder);
                    $where_clauses = $where_clauses . " AND {$ten_cot} {$toan_tu} {$placeholder}";
                    $params[$placeholder] = $gia_tri;
                }
            }
            return ["where_clauses"=>$where_clauses, "params"=>$params];
        }
    }