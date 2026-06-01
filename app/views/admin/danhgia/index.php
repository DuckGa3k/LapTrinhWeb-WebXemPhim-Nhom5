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
  if(!isset($dsDanhGia)){ 
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>"; 
    exit;
  }
?>
<?php 
  // Xác định giá trị của cột STT và gán các giá trị cho việc phân trang
  $trang_hien_tai = $pagination_info['trang_hien_tai']??1;;
  $so_ban_ghi_moi_trang = $pagination_info['so_ban_ghi_moi_trang']??5;
  $so_trang = $pagination_info['so_trang']??1;
//   $stt = ($trang_hien_tai-1) * $so_ban_ghi_moi_trang + 1;
?>
<div class="card shadow-sm border-0 mt-3 mb-1"> 
    <div class="card-body p-4">
        <form id="filter-form" action="<?php echo _WEB_ROOT . "/admin/danhgia/index"; ?>" method="GET" class="mx-auto">
            <!-- Thanh tìm kiếm chính -->
            <div class="row mb-4">
                <div class="col-md-10">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 ps-0" name="noi-dung-danh-gia"
                               placeholder="Nhập nội dung đánh giá cần tìm..." id="searchContent">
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
                  <label class="form-label fw-bold small">Xếp hạng</label>
                  <select class="form-select" name="xep-hang" id="filterStatus">
                      <option value="" selected>-- Tất cả xếp hạng --</option>
                      <option value="1">Tuyệt vời</option>
                      <option value="2">Phim hay</option>
                      <option value="3">Khá ổn</option>
                      <option value="4">Phim chán</option>
                      <option value="5">Dở tệ</option>
                  </select>
              </div>
            </div>
            <!-- Nút Reset -->
            <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                <div id="resultCount" class="mx-auto text-success">
                    <?php 
                        $so_danh_gia = $so_danh_gia??0;
                        if(isset($is_filterd)){
                            if($is_filterd){
                                echo "<strong>Đã tìm thấy " . $so_danh_gia . " đánh giá phù hợp với điều kiện lọc!</strong>";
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
  <table id="table-danh-gia" class="table table-hover mx-auto mt-2 text-start align-middle" style="width: 95%"  data-toggle="table"
    data-show-columns="true" 
    data-search="true" >
    <thead>
      <tr>
        <!-- <th scope="col">STT</th> -->
        <th scope="col">Người dùng</th>
        <th scope="col">Nội dung</th>
        <th scope="col">Phim</th>
        <th scope="col">Xếp hạng</th>
        <th scope="col">Thời gian</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($dsDanhGia as $danhgia){ ?>
      <tr>
        <td scope="row" class="text-truncate" style="max-width: 200px;">
            <a class="text-primary text-decoration-none fw-bold" href="<?php echo _WEB_ROOT . "/admin/nguoidung/index?ma-nguoi-dung=" . $danhgia['Manguoidung']; ?>">
            <?php echo isset($danhgia['Tenhienthi'])?htmlspecialchars($danhgia['Tenhienthi']):""; ?></a>
        </td>
        <td scope="row" class="text-truncate" style="max-width: 200px;"><?php echo isset($danhgia['Noidung'])?htmlspecialchars($danhgia['Noidung']):""; ?></td>
        <?php 
          $html_xep_hang = "";
          switch($danhgia['Xephang']){
            case "1": {
              $html_xep_hang = '<span class="badge bg-success px-2 py-1 fs-7">
                    <i class="fas fa-heart me-1"></i>Tuyệt vời
                </span>';
                break;
            }
            case "2": {
              $html_xep_hang = '<span class="badge bg-success-subtle text-success border border-success px-2 py-1">
                    <i class="fas fa-thumbs-up me-1"></i> Phim hay
                </span>';
                break;
            }
            case "3": {
              $html_xep_hang = '<span class="badge bg-info-subtle text-info border border-info px-2 py-1">
                    <i class="fas fa-meh me-1"></i>Khá ổn
                </span>';
                break;
            }
            case "4": {
              $html_xep_hang = '<span class="badge bg-warning-subtle text-warning border border-warning px-2 py-1">
                    <i class="fas fa-thumbs-down me-1"></i>Phim chán
                </span>';
                break;
            }
            case "5": {
              $html_xep_hang = '<span class="badge bg-danger px-2 py-1">
                    <i class="fas fa-sad-tear me-1"></i>Dở tệ
                </span>';
                break;
            }
          }
        ?>
        <td scope="row" style="max-width: 200px;">
            <a class="text-primary text-decoration-none fw-bold" href="<?php echo _WEB_ROOT . "/admin/phim/index?ma-phim=" . $danhgia['Maphim']; ?>">
            <?php echo isset($danhgia['Tenphim'])?htmlspecialchars($danhgia['Tenphim']):""; ?></a>
        </td>
        <td scope="row"><?php echo $html_xep_hang; ?></td>
        <td scope="row"><?php echo isset($danhgia['Thoigian'])?time_elapsed_string($danhgia['Thoigian']):""; ?></td>
      </tr>
    </tbody>
    <?php } ?>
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
  <a href="<?php echo (_WEB_ROOT . "/admin/danhgia/index/?page=1" . $search_string); ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-left fs-3"></i></a>
    <!-- chặn tương tác khi ở trang đầu -->
  <?php if ($trang_hien_tai <= 1) { ?>
      <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php }else{ ?>
      <a href="<?php echo _WEB_ROOT . "/admin/danhgia/index/?page=" . ($trang_hien_tai - 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php } ?>
  <?php for ($i = 1; $i <= $so_trang; $i++) { ?>
      <a href="<?php echo _WEB_ROOT . "/admin/danhgia/index/?page=" . $i . $search_string; ?>" class="pagination-item d-none p-1 px-3 
          border border-secondary rounded fs-4 text-dark text-decoration-none"><?php echo $i; ?></a>
  <?php } ?>
  <!-- chặn tương tác khi ở trang cuối -->
  <?php if ($trang_hien_tai >= $so_trang) { ?>
      <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php }else{ ?>
      <a href="<?php echo _WEB_ROOT . "/admin/danhgia/index/?page=" . ($trang_hien_tai + 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php } ?>
  <a href="<?php echo _WEB_ROOT . "/admin/danhgia/index/?page=" . $so_trang . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-right fs-3"></i></a>
</div>
