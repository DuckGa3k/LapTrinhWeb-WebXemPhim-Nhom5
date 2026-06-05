 <?php 
  if(!isset($dsNguoiDung)){ 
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
        <form id="filter-form" action="<?php echo _WEB_ROOT . "/admin/quan-ly-nguoi-dung"; ?>" method="GET" class="mx-auto">
            <!-- Thanh tìm kiếm chính -->
            <div class="row mb-4">
                <div class="col-md-10">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 ps-0" name="ten-hien-thi"
                               placeholder="Nhập tên người dùng cần tìm..." id="searchContent">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fa-solid fa-filter me-1"></i> <span class="d-md-none d-lg-inline">Lọc</span>
                    </button>
                </div>
            </div>
            <div class="row g-3">
              <div class="col-lg-4">
                  <label class="form-label fw-bold small">Mã người dùng</label>
                  <input type="text" class="form-control" name="ma-nguoi-dung"
                          placeholder="Nhập mã người dùng...">
              </div>
              <div class="col-lg-4">
                  <label class="form-label fw-bold small">Vai trò</label>
                  <select class="form-select" name="vai-tro" id="filterRole">
                      <option value="" selected>-- Tất cả vai trò --</option>
                      <option value="Thành viên">Thành viên</option>
                      <option value="Admin">Admin</option>
                  </select>
              </div>
              <div class="col-lg-4">
                  <label class="form-label fw-bold small">Trạng thái</label>
                  <select class="form-select" name="trang-thai" id="filterStatus">
                      <option value="" selected>-- Tất cả trạng thái --</option>
                      <option value="1">Đang hoạt động</option>
                      <option value="0">Đã khóa</option>
                  </select>
              </div>
            </div>
            <!-- Nút Reset -->
            <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                <div id="resultCount" class="mx-auto text-success">
                    <?php 
                        $so_nguoi_dung = $so_nguoi_dung??0;
                        if(isset($is_filterd)){
                            if($is_filterd){
                                echo "<strong>Đã tìm thấy " . $so_nguoi_dung . " người dùng phù hợp với điều kiện lọc!</strong>";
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
        <th scope="col">Tên hiển thị</th>
        <th scope="col">Giới tính</th>
        <th scope="col">EMail</th>
        <th scope="col">Vai trò</th>
        <th scope="col" class="text-center">Trạng thái</th>
        <th scope="col">Ngày tạo</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($dsNguoiDung as $nguoidung){
            $urlAvatar = is_null($nguoidung['Avatar'])?(_WEB_ROOT."/public/assets/web/images/none_avatar.jpg"):(_WEB_ROOT."/".$nguoidung['Avatar']);
         ?>
      <tr>
        <td scope="row" class="text-truncate" style="max-width: 200px;"><img src="<?php echo $urlAvatar; ?>" class="avatar me-2" alt="Avatar"><?php echo isset($nguoidung['Tenhienthi'])?htmlspecialchars($nguoidung['Tenhienthi']):""; ?></td>
        <td scope="row"><?php echo isset($nguoidung['Gioitinh'])?htmlspecialchars($nguoidung['Gioitinh']):""; ?></td>
        <td scope="row" class="text-truncate" style="max-width: 200px;"><?php echo isset($nguoidung['Email'])?htmlspecialchars($nguoidung['Email']):""; ?></td>
        <td scope="row"><?php echo isset($nguoidung['Vaitro'])?htmlspecialchars($nguoidung['Vaitro']):""; ?></td>
        <?php
        $bg = "";
        $trangthai_text = "";
        if ($nguoidung['Trangthai'] == '1') {
            $bg = "rgb(75, 192, 104)";
            $trangthai_text = "Đang hoạt động";
        } else {
            $bg = "rgba(255, 99, 132, 1)";
            $trangthai_text = "Đã khóa";
        }
        ?>
        <td scope="row" class="text-center btn-update-status" role="button" 
        data-ma-nguoi-dung="<?php echo $nguoidung['Manguoidung']; ?>">
            <span class="badge bg-opacity-10 text-white" style="background-color: <?php echo $bg; ?>">
                <?php echo $trangthai_text; ?></span>
        </td>
        <td scope="row"><?php echo isset($nguoidung['Ngaytao'])?htmlspecialchars($nguoidung['Ngaytao']):""; ?></td>
      </tr>
    </tbody>
    <?php  } ?>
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
  <a href="<?php echo (_WEB_ROOT . "/admin/quan-ly-nguoi-dung?page=1" . $search_string); ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-left fs-3"></i></a>
    <!-- chặn tương tác khi ở trang đầu -->
  <?php if ($trang_hien_tai <= 1) { ?>
      <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php }else{ ?>
      <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-nguoi-dung?page=" . ($trang_hien_tai - 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php } ?>
  <?php for ($i = 1; $i <= $so_trang; $i++) { ?>
      <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-nguoi-dung?page=" . $i . $search_string; ?>" class="pagination-item d-none p-1 px-3 
          border border-secondary rounded fs-4 text-dark text-decoration-none"><?php echo $i; ?></a>
  <?php } ?>
  <!-- chặn tương tác khi ở trang cuối -->
  <?php if ($trang_hien_tai >= $so_trang) { ?>
      <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php }else{ ?>
      <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-nguoi-dung?page=" . ($trang_hien_tai + 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php } ?>
  <a href="<?php echo _WEB_ROOT . "/admin/quan-ly-nguoi-dung?page=" . $so_trang . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-right fs-3"></i></a>
</div>
