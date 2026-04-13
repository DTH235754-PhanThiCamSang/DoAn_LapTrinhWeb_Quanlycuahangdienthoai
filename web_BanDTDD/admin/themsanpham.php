<?php
session_start();
include '../includes/ketnoi.php';

// KIỂM TRA BẢO MẬT
if (!isset($_SESSION['MaQuyen']) || $_SESSION['MaQuyen'] != 1) {
    header("Location: index.php");
    exit();
}

// Lấy danh sách Hãng sản xuất cho dropdown
$sql_thuonghieu = "SELECT * FROM ThuongHieu";
$kq_thuonghieu = $conn->query($sql_thuonghieu);

// XỬ LÝ LƯU SẢN PHẨM
if (isset($_POST['btnThem'])) {
    $tenSP = mysqli_real_escape_string($conn, $_POST['tensanpham']);
    $maThuongHieu = $_POST['mathuonghieu'];
    $trangThai = 1;

    // 1. Xử lý Upload ảnh chính
    $duongDanAnhDB = ""; 
    if (isset($_FILES['hinhanh']) && $_FILES['hinhanh']['error'] == 0) {
        $thuMucLuu = "image/";
        $tenFile = time() . "_" . basename($_FILES["hinhanh"]["name"]);
        $duongDanThucTe = $thuMucLuu . $tenFile;
        if (move_uploaded_file($_FILES["hinhanh"]["tmp_name"], $duongDanThucTe)) {
            $duongDanAnhDB = $duongDanThucTe;
        }
    }

    // 2. Chèn vào bảng SanPham trước để lấy ID
    $sql_insert_sp = "INSERT INTO SanPham (TenSanPham, HinhAnh, MaThuongHieu, TrangThai) 
                      VALUES ('$tenSP', '$duongDanAnhDB', '$maThuongHieu', '$trangThai')";
    
    if ($conn->query($sql_insert_sp) === TRUE) {
        $last_id = $conn->insert_id; // Lấy ID sản phẩm vừa tạo

        // 3. Chèn các phiên bản (Nếu có nhập)
        if (isset($_POST['phienban'])) {
            foreach ($_POST['phienban'] as $pb) {
                // Chỉ chèn nếu người dùng có nhập Dung lượng
                if (!empty($pb['DungLuong'])) {
                    $dl = mysqli_real_escape_string($conn, $pb['DungLuong']);
                    $ms = mysqli_real_escape_string($conn, $pb['MauSac']);
                    $hinhPB = mysqli_real_escape_string($conn, $pb['HinhAnhMau']);
                    $giaG = (double)$pb['GiaGoc'];
                    $giaK = (double)$pb['GiaKhuyenMai'];
                    $sl = (int)$pb['SoLuongTon'];

                    $sql_pb = "INSERT INTO phienban (MaSanPham, DungLuong, MauSac, HinhAnhMau, GiaGoc, GiaKhuyenMai, SoLuongTon) 
                               VALUES ($last_id, '$dl', '$ms', '$hinhPB', $giaG, $giaK, $sl)";
                    $conn->query($sql_pb);
                }
            }
        }

        echo "<script>alert('Thêm sản phẩm và các phiên bản thành công!'); window.location.href = 'quanlysanpham.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi thêm sản phẩm!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Sản Phẩm Mới</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; padding: 30px; }
        .khung-admin { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.05); max-width: 900px; margin: auto; }
        .tieu-de-admin { color: #c8102e; font-weight: bold; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; text-transform: uppercase; }
        .table-phienban th { background-color: #f8f9fa; font-size: 13px; }
    </style>
</head>
<body>

<div class="khung-admin">
    <h3 class="tieu-de-admin"><i class="fa-solid fa-plus"></i> THÊM SẢN PHẨM MỚI</h3>
    
    <a href="quanlysanpham.php" class="text-decoration-none mb-3 d-block">← Quay lại danh sách</a>

    <form method="POST" action="" enctype="multipart/form-data">
        
        <div class="row">
            <div class="col-md-8 mb-3">
                <label class="form-label fw-bold">Tên điện thoại:</label>
                <input type="text" class="form-control" name="tensanpham" required placeholder="VD: iPhone 16 Pro Max">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Hãng sản xuất:</label>
                <select name="mathuonghieu" class="form-select" required>
                    <option value="">-- Chọn Hãng --</option>
                    <?php 
                    if ($kq_thuonghieu->num_rows > 0) {
                        while($th = $kq_thuonghieu->fetch_assoc()) {
                            echo "<option value='".$th['MaThuongHieu']."'>".$th['TenThuongHieu']."</option>";
                        }
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Hình ảnh chính:</label>
            <input type="file" class="form-control" name="hinhanh" accept="image/*" required>
        </div>

        <h5 class="mt-4 mb-3" style="color: #333;"><i class="fas fa-boxes"></i> Thiết lập các phiên bản (Dung lượng, Giá, Kho)</h5>
        
        <div class="table-responsive">
            <table class="table table-bordered align-middle" id="bangPhienBan">
                <thead class="text-center table-light">
                    <tr>
                        <th width="15%">Dung lượng</th>
                        <th width="15%">Màu sắc</th>
                        <th width="20%">Đường dẫn ảnh màu</th>
                        <th width="18%">Giá gốc</th>
                        <th width="18%">Giá bán</th>
                        <th width="10%">Kho</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for($i=0; $i<3; $i++): // Cho sẵn 3 dòng để nhập ?>
                    <tr>
                        <td><input type="text" class="form-control form-control-sm" name="phienban[<?php echo $i; ?>][DungLuong]" placeholder="128GB"></td>
                        <td><input type="text" class="form-control form-control-sm" name="phienban[<?php echo $i; ?>][MauSac]" placeholder="Titan"></td>
                        <td><input type="text" class="form-control form-control-sm" name="phienban[<?php echo $i; ?>][HinhAnhMau]" placeholder="image/sp1.jpg"></td>
                        <td><input type="number" class="form-control form-control-sm" name="phienban[<?php echo $i; ?>][GiaGoc]" value="0"></td>
                        <td><input type="number" class="form-control form-control-sm" name="phienban[<?php echo $i; ?>][GiaKhuyenMai]" value="0"></td>
                        <td><input type="number" class="form-control form-control-sm" name="phienban[<?php echo $i; ?>][SoLuongTon]" value="10"></td>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
            <p class="text-muted small"><em>* Bạn có thể nhập một hoặc nhiều phiên bản. Những dòng để trống "Dung lượng" sẽ bị bỏ qua.</em></p>
        </div>

        <button type="submit" name="btnThem" class="btn btn-danger w-100 py-2 fw-bold mt-3" style="background-color: #c8102e;">
            <i class="fa-solid fa-floppy-disk"></i> LƯU SẢN PHẨM MỚI
        </button>
    </form>
</div>

</body>
</html>