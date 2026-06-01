<!-- <?php print_r($pagination_info??""); ?> -->
 <?php 
  if(!isset($dsTheLoai)){ 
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
<form id="search-form" action="<?php echo _WEB_ROOT . "/admin/theloai/index" ?>" method="GET" 
class="input-group my-3">
  <input type="search" class="form-control" name="ten-the-loai" placeholder="Tìm kiếm thể loại theo tên...">
  <button type="submit" class="btn btn-outline-success">Tìm kiếm</button>
  <a href="<?php echo _WEB_ROOT . "/admin/theloai/index" ?>" class="btn btn-outline-secondary">Reset</a>
</form>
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

<table id="table-the-loai" class="table table-hover mx-auto mt-2 text-start align-middle" style="width: 95%">
  <thead>
    <tr>
      <th scope="col">STT</th>
      <th scope="col">Tên thể loại</th>
      <th scope="col" class="text-center">Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($dsTheLoai as $index=>$theloai){ ?>
    <tr>
      <td scope="row" style="width: 80px;"><?php echo $stt; ?></td>
      <td scope="row"><?php echo isset($theloai['Tentheloai'])?htmlspecialchars($theloai['Tentheloai']):""; ?></td>
      <td scope="row" style="width: 150px;">
        <div class="dropdown d-flex justify-content-center">
          <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-ellipsis-vertical"></i>
          </button>
          <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            <li><button class="dropdown-item btn-edit" data-ma-the-loai="<?php echo htmlspecialchars($theloai['Matheloai']); ?>" data-ten-the-loai="<?php echo htmlspecialchars($theloai['Tentheloai']); ?>">Chỉnh sửa</button></li>
            <li><button class="dropdown-item btn-delete" data-ma-the-loai="<?php echo htmlspecialchars($theloai['Matheloai']); ?>" data-ten-the-loai="<?php echo htmlspecialchars($theloai['Tentheloai']); ?>">Xóa</button></li>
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
  <a href="<?php echo (_WEB_ROOT . "/admin/theloai/index/?page=1" . $search_string); ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-left fs-3"></i></a>
    <!-- chặn tương tác khi ở trang đầu -->
  <?php if ($trang_hien_tai <= 1) { ?>
      <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php }else{ ?>
      <a href="<?php echo _WEB_ROOT . "/admin/theloai/index/?page=" . ($trang_hien_tai - 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php } ?>
  <?php for ($i = 1; $i <= $so_trang; $i++) { ?>
      <a href="<?php echo _WEB_ROOT . "/admin/theloai/index/?page=" . $i . $search_string; ?>" class="pagination-item d-none p-1 px-3 
          border border-secondary rounded fs-4 text-dark text-decoration-none"><?php echo $i; ?></a>
  <?php } ?>
  <!-- chặn tương tác khi ở trang cuối -->
  <?php if ($trang_hien_tai >= $so_trang) { ?>
      <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php }else{ ?>
      <a href="<?php echo _WEB_ROOT . "/admin/theloai/index/?page=" . ($trang_hien_tai + 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php } ?>
  <a href="<?php echo _WEB_ROOT . "/admin/theloai/index/?page=" . $so_trang . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-right fs-3"></i></a>
</div>
<!-- Modal sửa thể loại -->
<div class="modal fade" id="edit-modal" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Sửa thể loại</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="modalContent">
        <div class="d-flex flex-column align-items-center input-group ms-0">
            <div class="w-75">
              <label class="m-0 me-2">Mã thể loại: </label>
              <input id="edit-ma-the-loai-data" type="text" class="form-control w-100" readonly>
              <small id="error-ma-the-loai-edit" class="text-danger"></small>
            </div>
            <div class="w-75 mt-3">
              <label class="m-0 me-2 w-75">Tên thể loại: </label>
              <input id="edit-ten-the-loai-data" type="text" class="form-control" placeholder="Nhập tên thể loại...">
              <small id="error-ten-the-loai-edit" class="text-danger"></small>
            </div>
          </div>
      </div>
      <div class="modal-footer">
        <button id="btn-edit-save" type="button" class="btn btn-outline-success">Lưu</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal xóa thể loại -->
<div class="modal fade" id="delete-modal" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Xóa thể loại</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="deleteModalContent">
      </div>
      <div class="modal-footer">
        <button id="btn-delete-confirm" type="button" class="btn btn-outline-success">Xác nhận</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
      </div>
    </div>
  </div>
</div>