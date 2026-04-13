<?php
session_start();
include '../includes/ketnoi.php';
$p = "../"; 

// Kiểm tra quyền Admin
if (!isset($_SESSION['MaQuyen']) || $_SESSION['MaQuyen'] != 1) {
    echo "<script>alert('Bạn không có quyền truy cập!'); window.location.href='../index.php';</script>";
    exit;
}

// Lấy thông tin thương hiệu cũ
if (!isset($_GET['id'])) {
    echo "<script>alert('Không tìm thấy ID thương hiệu!'); window.location.href='quanlythuonghieu.php';</script>";
    exit;
}
$id = (int)$_GET['id']; // Ép kiểu 
$sql_cu = "SELECT * FROM ThuongHieu WHERE MaThuongHieu = $id";
$kq_cu = $conn->query($sql_cu);

if ($kq_cu->num_rows == 0) {
    echo "<script>alert('Thương hiệu không tồn tại!'); window.location.href='quanlythuonghieu.php';</script>";
    exit;
}
$row = $kq_cu->fetch_assoc();


// XỬ LÝ CẬP NHẬT
if (isset($_POST['btnSua'])) {
    $ten = $conn->real_escape_string($_POST['TenThuongHieu']);
    $hinh_cu = $_POST['HinhLogoCu']; // Giữ lại đường dẫn chữ từ form ẩn
    
    // Mặc định, ảnh mới sẽ là ảnh cũ
    $hinh_final = $hinh_cu; 

    // KIỂM TRA XEM NGƯỜI DÙNG CÓ CHỌN FILE ẢNH MỚI KHÔNG
    if (isset($_FILES['HinhLogoMoi']) && $_FILES['HinhLogoMoi']['error'] == 0) {
        $ten_file_moi = time() . "_" . basename($_FILES['HinhLogoMoi']['name']);
        
        
        $duong_dan_cuoi_moi = "../image/" . $ten_file_moi;
        
        
        $hinh_final_moi = "image/" . $ten_file_moi;

        // Di chuyển file từ bộ nhớ tạm vào thư mục thực tế
        if (move_uploaded_file($_FILES['HinhLogoMoi']['tmp_name'], $duong_dan_cuoi_moi)) {
            // Nếu upload thành công, cập nhật biến ghi vào DB
            $hinh_final = $hinh_final_moi;

            // Xóa ảnh cũ 
            if (!empty($hinh_cu) && file_exists("../" . $hinh_cu)) {
                unlink("../" . $hinh_cu);
            }
        }
    }

    // CẬP NHẬT VÀO CSDL
    $sql_update = "UPDATE ThuongHieu SET TenThuongHieu='$ten', HinhLogo='$hinh_final' WHERE MaThuongHieu=$id";
    if ($conn->query($sql_update)) {
        echo "<script>alert('Cập nhật thương hiệu thành công!'); window.location.href='quanlythuonghieu.php';</script>";
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Thương Hiệu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial; background: #f4f6f9; padding: 20px; }
        .form-khung { max-width: 550px; margin: 30px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #333; }
        input[type="text"], input[type="file"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .logo-preview { height: 50px; margin-top: 10px; border: 1px solid #ddd; padding: 3px; object-fit: contain; }
        .btn-capnhat { background: #ffc107; color: black; padding: 12px; border: none; width: 100%; cursor: pointer; border-radius: 4px; font-size: 16px; font-weight: bold; }
        .btn-capnhat:hover { background: #e0a800; }
    </style>
</head>
<body>
    <div class="form-khung">
        <div style="border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 20px;">
            <h2 style="color: #c8102e; margin-top: 0; text-transform: uppercase;"><i class="fa-solid fa-pen-to-square"></i> CẬP NHẬT THƯƠNG HIỆU</h2>
            <a href="quanlythuonghieu.php" style="color: #007bff; text-decoration: none; font-size: 14px;">&larr; Quay lại danh sách</a>
        </div>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Tên Thương Hiệu:</label>
                <input type="text" name="TenThuongHieu" value="<?php echo $row['TenThuongHieu']; ?>" placeholder="Ví dụ: Apple, Samsung..." required>
            </div>
            
            <div class="form-group">
                <label>Logo hiện tại:</label>
                <img src="<?php echo $p . $row['HinhLogo']; ?>" class="logo-preview" alt="Logo hiện tại">
                <input type="hidden" name="HinhLogoCu" value="<?php echo $row['HinhLogo']; ?>">
            </div>

            <div class="form-group">
                <label>Chọn ảnh Logo mới (để trống nếu muốn giữ nguyên):</label>
                <input type="file" name="HinhLogoMoi" accept="image/*">
               
            </div>

            <button type="submit" name="btnSua" class="btn-capnhat">Cập Nhật</button>
        </form>
    </div>
</body>
</html>