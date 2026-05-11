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
  if(!isset($dsBinhLuan)){ 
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

<div id="resultCount" class="text-success text-center">
    <?php 
        $so_the_loai = $so_the_loai??0;
        if(isset($is_filterd)){
            if($is_filterd){
                echo "<strong>Đã tìm thấy " . $so_the_loai . " thể loại phù hợp với điều kiện lọc!</strong>";
            }
        } 
    ?>
</div>
<div class="mx-auto my-3" style="width: 90%">
  <div id="add-container" class="d-flex align-items-center input-group ms-0">
    <label class="m-0 me-2">Thêm thể loại: </label>
    <input id="them-the-loai-data" type="text" class="form-control" placeholder="Nhập tên thể loại...">
    <button id="btn-add" type="button" class="btn btn-outline-success">Thêm</button>
  </div>
  <small id="error-ten-the-loai" class="text-danger"></small>
</div>

<table id="table-binh-luan" class="table table-bordered table-hover mx-auto mt-2 text-center align-middle" style="width: 95%">
  <thead>
    <tr>
      <th scope="col">STT</th>
      <th scope="col">Người dùng</th>
      <th scope="col">Phim</th>
      <th scope="col">Nội dung</th>
      <th scope="col">Thời gian</th>
      <th scope="col">Trạng thái</th>
      <th scope="col">Bình luận cha</th>
      <th scope="col">Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($dsBinhLuan as $binhluan){ ?>
    <tr>
      <td scope="row"><?php echo $stt; ?></td>
      <td scope="row"><?php echo isset($binhluan['Tenhienthi'])?htmlspecialchars($binhluan['Tenhienthi']):""; ?></td>
      <td scope="row" class="text-truncate" style="max-width: 200px;"><?php echo isset($binhluan['Tenphim'])?htmlspecialchars($binhluan['Tenphim']):""; ?></td>
      <td scope="row" class="text-truncate" style="max-width: 200px;"><?php echo isset($binhluan['Noidung'])?htmlspecialchars($binhluan['Noidung']):""; ?></td>
      <td scope="row"><?php echo isset($binhluan['Ngaytao'])?time_elapsed_string($binhluan['Ngaytao']):"" ?></td>
      <td scope="row"><?php 
        if(isset($binhluan['Trangthai'])){
            if($binhluan['Trangthai'] == 0){
              echo '<i class="fa-solid fa-eye-slash" title="Đã ẩn"></i>';
            }else{
              echo '<i class="fa-solid fa-eye title="Đang hiện"></i>';
            }
        }else{  
          echo "";
        }
      ?></td>
      <td scope="row"><?php echo isset($binhluan['Mabinhluancha'])?htmlspecialchars($binhluan['Mabinhluancha']):""; ?></td>
      <td scope="row" style="width: 150px;">
        <div class="dropdown">
          <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
            Tùy chọn
          </button>
          <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            <!-- <li><button class="dropdown-item btn-edit" data-ma-binh-luan="<?php echo htmlspecialchars($binhluan['Mabinhluan']); ?>" data-noi-dung="<?php echo htmlspecialchars($binhluan['Noidung']); ?>">Thay đổi trạng thái</button></li> -->
            <li><button class="dropdown-item btn-view-detail">Xem đầy đủ bình luận</button></li>
            <?php 
            if($binhluan['Trangthai'] == 0){
              echo '<li><button class="dropdown-item btn-show">Hiện bình luận</button></li>';
            }else{
              echo '<li><button class="dropdown-item btn-hide">Ẩn bình luận</button></li>';
            }
             ?>
          </ul>
        </div>
      </td>
    </tr>
  </tbody>
  <?php $stt++; } ?>
</table>
<?php 
  //Dùng để giữ lại thông tin về điều kiện tìm kiếm khi chuyển trang
  $params = $_GET;
  unset($params['page']);
  $query_string = http_build_query($params);
  $search_string = !empty($query_string)?("&" . $query_string):""; //nếu ko tìm kiếm gì thì ko nối thêm gì vào URL 
 ?>
<div id="my-pagination" class="d-flex flex-wrap justify-content-center gap-3 mt-3">
  <a href="<?php echo (_WEB_ROOT . "/admin/binhluan/index/?page=1" . $search_string); ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-left fs-3"></i></a>
    <!-- chặn tương tác khi ở trang đầu -->
  <?php if ($trang_hien_tai <= 1) { ?>
      <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php }else{ ?>
      <a href="<?php echo _WEB_ROOT . "/admin/binhluan/index/?page=" . ($trang_hien_tai - 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php } ?>
  <?php for ($i = 1; $i <= $so_trang; $i++) { ?>
      <a href="<?php echo _WEB_ROOT . "/admin/binhluan/index/?page=" . $i . $search_string; ?>" class="pagination-item d-none p-1 px-3 
          border border-secondary rounded fs-4 text-dark text-decoration-none"><?php echo $i; ?></a>
  <?php } ?>
  <!-- chặn tương tác khi ở trang cuối -->
  <?php if ($trang_hien_tai >= $so_trang) { ?>
      <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php }else{ ?>
      <a href="<?php echo _WEB_ROOT . "/admin/binhluan/index/?page=" . ($trang_hien_tai + 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php } ?>
  <a href="<?php echo _WEB_ROOT . "/admin/binhluan/index/?page=" . $so_trang . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-right fs-3"></i></a>
</div>

