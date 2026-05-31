<?php
    class QuocGiaModel extends Model{
        private $table = "QuocGia";
        private $data;
        public function layToanBoQuocGia(){
            $sql = "SELECT * FROM {$this->table}";
            $this->data = $this->query($sql, [], true)->fetchAll();
            return $this->data;
        }
        public function layDSQuocGia($so_ban_ghi_moi_trang = 10, $trang = 1, $search_conditions = []){
            //search_conditions là 1 mảng có dạng [[0]=>[[0]=>"Tên cột",[1]=>"Phép toán",[2]=>"Giá trị"], [1]=>[[0]=>"Tên cột", [1]=>"Phép toán", [2]=>"Giá trị"]]
            //ví dụ [[0]=>["Hoten","LIKE","Nguyen An"], [1]=>["Gioitinh","=","Nam"]]
            $sql = "SELECT * FROM {$this->table} WHERE 1=1";
            $filter = $this->filterBuilder($search_conditions);
            $sql .= $filter['where_clauses'];
            $params = $filter['params'];
            $sql .= " ORDER BY Maquocgia DESC LIMIT {$so_ban_ghi_moi_trang} OFFSET " . $so_ban_ghi_moi_trang*($trang-1) . ";";
            $this->data = $this->query($sql, $params, true)->fetchAll();
            return $this->data;
        }
        public function laySoBanGhi($search_conditions = []){
            $sql = "SELECT COUNT(Maquocgia) as soluong FROM {$this->table} WHERE 1=1";
            $filter = $this->filterBuilder($search_conditions);
            // echo "<pre>"; print_r($filter); echo "</pre>";
            $sql .= $filter['where_clauses'];
            // echo "<pre>" . $sql . "</pre>";
            $params = $filter['params'];
            $this->data = $this->query($sql, $params, true)->fetch();
            return $this->data['soluong'];
        }
        private function filterBuilder($search_conditions = []){
            $params = [];
            $where_clauses = "";
            //danh sách các cột được phép cho vào điều kiện truy vấn
            $allowed_column = ["Tenquocgia"]; 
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
        public function layQuocGiaTheoMa($ma_quoc_gia){
            $sql = "SELECT * FROM {$this->table} WHERE Maquocgia = :ma_quoc_gia";
            $this->data = $this->query($sql, [":ma_quoc_gia"=>$ma_quoc_gia], true)->fetch();
            return $this->data;
        }
        public function tenQuocGiaDaTonTai($ten_quoc_gia){
            $sql = "SELECT Maquocgia FROM {$this->table} WHERE Tenquocgia = :ten_quoc_gia";
            $this->data = $this->query($sql, [":ten_quoc_gia"=>$ten_quoc_gia], true)->fetchAll();
            return $this->data;
        }
        public function tenQuocGiaDaTonTaiVaKhacMaQuocGia($ma_quoc_gia, $ten_quoc_gia){
            $sql = "SELECT Maquocgia FROM {$this->table} WHERE Tenquocgia = :ten_quoc_gia AND Maquocgia != :ma_quoc_gia";
            $this->data = $this->query($sql, [":ten_quoc_gia"=>$ten_quoc_gia, ":ma_quoc_gia"=>$ma_quoc_gia], true)->fetchAll();
            return $this->data;
        }
        public function themQuocGia($ten_quoc_gia){
            $sql = "INSERT INTO {$this->table}(Tenquocgia) VALUE(:ten_quoc_gia);";
            $this->data = $this->query($sql, [":ten_quoc_gia"=>$ten_quoc_gia], false);
            return $this->data;
        }
        public function suaQuocGia($ma_quoc_gia, $ten_quoc_gia){
            $sql = "UPDATE {$this->table} SET Tenquocgia = :ten_quoc_gia WHERE Maquocgia = :ma_quoc_gia";
            $this->data = $this->query($sql, [":ten_quoc_gia"=>$ten_quoc_gia, ":ma_quoc_gia"=>$ma_quoc_gia], false);
            return $this->data;
        }
        public function xoaQuocGia($ma_quoc_gia){
            $sql = "DELETE FROM {$this->table} WHERE Maquocgia = :ma_quoc_gia";
            $this->data = $this->query($sql, [":ma_quoc_gia"=>$ma_quoc_gia], false);
            return $this->data;
        }
    }