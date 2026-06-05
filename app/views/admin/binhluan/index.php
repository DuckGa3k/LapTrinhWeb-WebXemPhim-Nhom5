<?php
// echo "<pre>";
// print_r($pagination_info ?? []);
// echo "</pre>";
//  exit;
if (!isset($dsBaoCaoBinhLuan)) {
  echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>";
  exit;
}
?>
<?php
// Xác định giá trị của cột STT và gán các giá trị cho việc phân trang
$trang_hien_tai = $pagination_info['trang_hien_tai'] ?? 1;;
$so_ban_ghi_moi_trang = $pagination_info['so_ban_ghi_moi_trang'] ?? 5;
$so_trang = $pagination_info['so_trang'] ?? 1;
?>
<div class="card shadow-sm border-0 mt-3 mb-1">
    <div class="card-body p-4">
        <form id="filter-form" action="<?php echo _WEB_ROOT . "/admin/quan-ly-binh-luan"; ?>" method="GET" class="mx-auto">
            <!-- Thanh tìm kiếm chính -->
            <div class="row mb-4">
                <div class="col-md-10">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 ps-0" name="ly-do-bao-cao"
                               placeholder="Nhập lý do báo cáo cần tìm..." id="searchContent">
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
                  <label class="form-label fw-bold small">Mã người bị báo cáo</label>
                  <input type="text" class="form-control" name="ma-nguoi-bi-bao-cao"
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
                        $so_bao_cao_binh_luan = $so_bao_cao_binh_luan??0;
                        if(isset($is_filterd)){
                            if($is_filterd){
                                echo "<strong>Đã tìm thấy " . $so_bao_cao_binh_luan . " báo cáo phù hợp với điều kiện lọc!</strong>";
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
<table id="table-bao-cao-binh-luan" class="table table-hover mx-auto mt-2 text-start align-middle" style="width: 95%">
  <thead>
    <tr>
      <th scope="col">Người báo cáo</th>
      <th scope="col">Lý do</th>
      <th scope="col">Người bị báo cáo</th>
      <th scope="col">Nội dung</th>
      <th scope="col">Tên phim</th>
      <th scope="col" class="text-center">Trạng thái</th>
      <th scope="col" class="text-center">Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($dsBaoCaoBinhLuan as $bao_cao) { ?>
      <tr>
        <td scope="row"><?php echo isset($bao_cao['Nguoibaocao']) ? htmlspecialchars($bao_cao['Nguoibaocao']) : ""; ?></td>
        <td scope="row" class="text-truncate" style="max-width: 200px;"><?php echo isset($bao_cao['Lydobaocao']) ? htmlspecialchars($bao_cao['Lydobaocao']) : ""; ?></td>
        <td scope="row"><a class="text-primary text-decoration-none fw-bold" href="<?php echo _WEB_ROOT . "/admin/quan-ly-nguoi-dung?ma-nguoi-dung=" . $bao_cao['Manguoibibaocao']; ?>">
            <?php echo isset($bao_cao['Nguoibibaocao']) ? htmlspecialchars($bao_cao['Nguoibibaocao']) : ""; ?>
          </a></td>
        <td scope="row" class="text-truncate" style="max-width: 200px;"><?php echo isset($bao_cao['Noidungbinhluan']) ? htmlspecialchars($bao_cao['Noidungbinhluan']) : ""; ?></td>
        <td scope="row" class="text-truncate" style="max-width: 200px;"><?php echo isset($bao_cao['Tenphim']) ? htmlspecialchars($bao_cao['Tenphim']) : ""; ?></td>
        <?php
        $bg = "";
        $trangthai_text = "";
        if ($bao_cao['Trangthai'] == '1') {
          $bg = "rgb(75, 192, 104)";
          $trangthai_text = "Đã xử lý";
        } else {
          $bg = "rgba(255, 99, 132, 1)";
          $trangthai_text = "Chờ xử lý";
        }
        ?>
        <td scope="row" class="text-center btn-update-status" role="button"
          data-ma-nguoi-bao-cao="<?php echo $bao_cao['Manguoibaocao']; ?>"
          data-ma-binh-luan="<?php echo $bao_cao['Mabinhluan']; ?>">
          <span class="badge bg-opacity-10 text-white" style="background-color: <?php echo $bg; ?>">
            <?php echo $trangthai_text; ?></span>
        </td>
        <td scope="row" class="text-center">
          <button data-ma-binh-luan="<?php echo htmlspecialchars($bao_cao['Mabinhluan']); ?>"
            class="btn btn-xs btn-sm btn-outline-primary btn-view-comment" title="Xem cuộc trò chuyện">
            <i class="fa-solid fa-magnifying-glass"></i>
          </button>
          <button data-ma-binh-luan="<?php echo htmlspecialchars($bao_cao['Mabinhluan']); ?>"
            class="btn btn-xs btn-sm btn-outline-danger btn-hide-comment" title="Ẩn bình luận vi phạm">
            <i class="fa-solid fa-eye-slash"></i>
          </button>
        </td>
      </tr>
  </tbody>
<?php } ?>
</table>
<?php
//Dùng để giữ lại thông tin về điều kiện tìm kiếm khi chuyển trang
$params = $_GET;
unset($params['page']);
$query_string = http_build_query($params);
$search_string = !empty($query_string) ? ("&" . $query_string) : ""; //nếu ko tìm kiếm gì thì ko nối thêm gì vào URL 
?>
<div id="my-pagination" class="d-flex flex-wrap justify-content-center gap-3 mt-3">
  <a href="<?php echo (_WEB_ROOT . "/admin/binhluan/index/?page=1" . $search_string); ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-left fs-3"></i></a>
  <!-- chặn tương tác khi ở trang đầu -->
  <?php if ($trang_hien_tai <= 1) { ?>
    <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php } else { ?>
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
  <?php } else { ?>
    <a href="<?php echo _WEB_ROOT . "/admin/binhluan/index/?page=" . ($trang_hien_tai + 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php } ?>
  <a href="<?php echo _WEB_ROOT . "/admin/binhluan/index/?page=" . $so_trang . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-right fs-3"></i></a>
</div>
 <!-- Modal giới thiệu phim -->
 <div class="modal fade" id="cuoc-tro-chuyen-modal" tabindex="-1">
     <div class="modal-dialog modal-lg">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title fw-bold">Cuộc trò chuyện</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body" id="cuocTroChuyenModalContent" style="text-align: justify;">

             </div>
             <div class="modal-footer">
                 <button id="btn-delete-confirm" type="button" class="btn btn-outline-success" data-bs-dismiss="modal">Đóng</button>
             </div>
         </div>
     </div>
 </div>