<!-- <?php print_r($pagination_info??""); ?> -->
  <?php 
 function time_elapsed_string($datetime, $full = false) {
    // Thiết lập múi giờ Việt Nam
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'năm',
        'm' => 'tháng',
        'w' => 'tuần',
        'd' => 'ngày',
        'h' => 'giờ',
        'i' => 'phút',
        's' => 'giây',
    );
    
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ' trước';
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) : 'vừa xong';
  }  
?>
 <?php 
  if(!isset($dsBaoLoi)){ 
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>"; 
    exit;
  }
?>
<?php 
  // Xác định giá trị của cột STT và gán các giá trị cho việc phân trang
  $trang_hien_tai = $pagination_info['trang_hien_tai']??1;;
  $so_ban_ghi_moi_trang = $pagination_info['so_ban_ghi_moi_trang']??5;
  $so_trang = $pagination_info['so_trang']??1;
  $stt = ($trang_hien_tai-1) * $so_ban_ghi_moi_trang + 1;
?>
<div class="card shadow-sm border-0 mt-3 mb-1">
    <div class="card-body p-4">
        <form id="filter-form" action="<?php echo _WEB_ROOT . "/admin/baoloi/index"; ?>" method="GET" class="mx-auto">
            <!-- Thanh tìm kiếm chính -->
            <div class="row mb-4">
                <div class="col-md-10">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 ps-0" name="noi-dung-bao-loi"
                               placeholder="Nhập nội dung báo lỗi cần tìm..." id="searchContent">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fa-solid fa-filter me-1"></i> <span class="d-md-none d-lg-inline">Lọc</span>
                    </button>
                </div>
            </div>
            <div class="row g-3">
              <div class="col-lg-6">
                  <label class="form-label fw-bold small">Mã phim</label>
                  <input type="text" class="form-control" name="ma-phim"
                          placeholder="Nhập mã phim...">
              </div>
              <div class="col-lg-6">
                  <label class="form-label fw-bold small">Tên phim</label>
                  <input type="text" class="form-control" name="ten-phim"
                          placeholder="Nhập tên phim...">
              </div>
              <div class="col-lg-6">
                  <label class="form-label fw-bold small">Mã người dùng</label>
                  <input type="text" class="form-control" name="ma-nguoi-dung"
                          placeholder="Nhập mã người dùng...">
              </div>
              <div class="col-lg-6">
                  <label class="form-label fw-bold small">Trạng thái</label>
                  <select class="form-select" name="trang-thai" id="filterStatus">
                      <option value="" selected>-- Tất cả trạng thái --</option>
                      <option value="0">Chưa xử lý</option>
                      <option value="1">Đã xử lý</option>
                  </select>
              </div>
            </div>
            <!-- Nút Reset -->
            <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                <div id="resultCount" class="mx-auto text-success">
                    <?php 
                        $so_bao_loi = $so_bao_loi??0;
                        if(isset($is_filterd)){
                            if($is_filterd){
                                echo "<strong>Đã tìm thấy " . $so_bao_loi . " báo lỗi phù hợp với điều kiện lọc!</strong>";
                            }
                        } 
                    ?>
                </div>
                <button type="reset" class="btn btn-outline-secondary btn-sm" id="btnReset">
                    <i class="fa-solid fa-rotate-left me-1"></i> Hủy bộ lọc
                </button>
            </div>
        </form>
    </div>
</div>
<div class="table-responsive">
  <table id="table-bao-loi" class="table table-hover mx-auto mt-2 text-start align-middle" style="width: 95%">
    <thead>
      <tr>
        <th scope="col">STT</th>
        <th scope="col">Người dùng</th>
        <th scope="col">Nội dung</th>
        <th scope="col">Phim</th>
        <th scope="col">Tập phim</th>
        <th scope="col">Thời gian</th>
        <th scope="col" class="text-center">Trạng thái</th>
        <th scope="col" class="text-center">Hành động</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($dsBaoLoi as $baoloi){ ?>
      <tr>
        <td scope="row" style="width: 100px;"><?php echo $stt; ?></td>
        <td scope="row" class="text-truncate" style="max-width: 200px;"><?php echo isset($baoloi['Tenhienthi'])?htmlspecialchars($baoloi['Tenhienthi']):""; ?></td>
        <td scope="row" class="text-truncate" style="max-width: 200px;"><?php echo isset($baoloi['Noidung'])?htmlspecialchars($baoloi['Noidung']):""; ?></td>
        <td scope="row" style="max-width: 200px;"><?php echo isset($baoloi['Tenphim'])?htmlspecialchars($baoloi['Tenphim']):""; ?></td>
        <td scope="row">Tập <?php echo isset($baoloi['Sotapphim'])?htmlspecialchars($baoloi['Sotapphim']):""; ?></td>
        <td scope="row"><?php echo isset($baoloi['Thoigian'])?time_elapsed_string($baoloi['Thoigian']):""; ?></td>
        <?php 
            $bg = "";
            $trangthai_text = "";
            if($baoloi['Trangthai'] == '1'){
              $bg = "rgb(75, 192, 104)";
              $trangthai_text = "Đã xử lý"; 
            }else {
                $bg = "rgba(255, 99, 132, 1)"; 
                $trangthai_text = "Chờ xử lý"; 
            }
        ?>
        <td scope="row" class="text-center"><span class="badge bg-opacity-10 text-white" style="background-color: <?php echo $bg; ?>">
            <?php echo $trangthai_text; ?></span>
        </td> 
        <td scope="row" style="width: 150px;">
          <div class="dropdown d-flex justify-content-center">
            <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fa-solid fa-ellipsis-vertical"></i>
            </button>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
              <li><button class="dropdown-item btn-check-phim" data-ma-tap-phim="<?php echo htmlspecialchars($baoloi['Matapphim']); ?>" data-ma-tap-phim="<?php echo htmlspecialchars($baoloi['Matapphim']); ?>">Kiểm tra</button></li>
              <li><button class="dropdown-item btn-edit" data-ma-bao-loi="<?php echo htmlspecialchars($baoloi['Mabaoloi']); ?>" data-ma-bao-loi="<?php echo htmlspecialchars($baoloi['Mabaoloi']); ?>">Cập nhật trạng thái</button></li>
            </ul>
          </div>
        </td>
      </tr>
    </tbody>
    <?php $stt++; } ?>
  </table>
</div>
<?php 
  //Dùng để giữ lại thông tin về điều kiện tìm kiếm khi chuyển trang
  $params = $_GET;
  unset($params['page']);
  $query_string = http_build_query($params);
  $search_string = !empty($query_string)?("&" . $query_string):""; //nếu ko tìm kiếm gì thì ko nối thêm gì vào URL 
 ?>
<div id="my-pagination" class="d-flex flex-wrap justify-content-center gap-3 mt-3">
  <a href="<?php echo (_WEB_ROOT . "/admin/baoloi/index/?page=1" . $search_string); ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-left fs-3"></i></a>
    <!-- chặn tương tác khi ở trang đầu -->
  <?php if ($trang_hien_tai <= 1) { ?>
      <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php }else{ ?>
      <a href="<?php echo _WEB_ROOT . "/admin/baoloi/index/?page=" . ($trang_hien_tai - 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php } ?>
  <?php for ($i = 1; $i <= $so_trang; $i++) { ?>
      <a href="<?php echo _WEB_ROOT . "/admin/baoloi/index/?page=" . $i . $search_string; ?>" class="pagination-item d-none p-1 px-3 
          border border-secondary rounded fs-4 text-dark text-decoration-none"><?php echo $i; ?></a>
  <?php } ?>
  <!-- chặn tương tác khi ở trang cuối -->
  <?php if ($trang_hien_tai >= $so_trang) { ?>
      <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php }else{ ?>
      <a href="<?php echo _WEB_ROOT . "/admin/baoloi/index/?page=" . ($trang_hien_tai + 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php } ?>
  <a href="<?php echo _WEB_ROOT . "/admin/baoloi/index/?page=" . $so_trang . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-right fs-3"></i></a>
</div>

<!-- Modal sửa quốc gia -->
<div class="modal" id="edit-modal" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Sửa quốc gia</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="modalContent">
        <div class="d-flex flex-column align-items-center input-group ms-0">
            <div class="w-75">
              <label class="m-0 me-2">Mã quốc gia: </label>
              <input id="edit-ma-quoc-gia-data" type="text" class="form-control w-100" readonly>
              <small id="error-ma-quoc-gia-edit" class="text-danger"></small>
            </div>
            <div class="w-75 mt-3">
              <label class="m-0 me-2 w-75">Tên quốc gia: </label>
              <input id="edit-ten-quoc-gia-data" type="text" class="form-control" placeholder="Nhập tên quốc gia...">
              <small id="error-ten-quoc-gia-edit" class="text-danger"></small>
            </div>
          </div>
      </div>
      <div class="modal-footer">
        <button id="btn-edit-save" type="button" class="btn btn-outline-success">Lưu</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal xóa quốc gia -->
<div class="modal" id="delete-modal" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Xóa quốc gia</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="deleteModalContent">
      </div>
      <div class="modal-footer">
        <button id="btn-delete-confirm" type="button" class="btn btn-outline-success">Xác nhận</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>