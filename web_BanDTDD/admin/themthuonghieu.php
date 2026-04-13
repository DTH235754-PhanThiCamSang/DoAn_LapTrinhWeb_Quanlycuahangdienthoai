<?php
session_start();
include '../includes/ketnoi.php';

if (isset($_POST['btnThem'])) {
    $ten = $_POST['TenThuongHieu'];
    
    // XỬ LÝ UPLOAD FILE ẢNH
       $hinh = ""; 
    if (isset($_FILES['HinhLogo']) && $_FILES['HinhLogo']['error'] == 0) {
        // Tên file chống trùng
        $ten_file = time() . "_" . basename($_FILES['HinhLogo']['name']); 
        
        $duong_dan_copy_file = "../image/" . $ten_file; 
        $duong_dan_luu_db = "image/" . $ten_file;       
        
        $duong_dan_tam = $_FILES['HinhLogo']['tmp_name'];

        // Di chuyển file từ bộ nhớ tạm vào thư mục image/
        if (move_uploaded_file($duong_dan_tam, $duong_dan_copy_file)) {
            $hinh = $duong_dan_luu_db; // luu đường dẫn để ghi vào CSDL
        }
    }

    // LƯU VÀO CSDL
    if ($hinh != "") {
        $sql = "INSERT INTO ThuongHieu (TenThuongHieu, HinhLogo) VALUES ('$ten', '$hinh')";
        if ($conn->query($sql)) {
            echo "<script>alert('Thêm thương hiệu thành công!'); window.location.href='quanlythuonghieu.php';</script>";
        } else {
            echo "Lỗi: " . $conn->error;
        }
    } else {
        echo "<script>alert('Lỗi: Không thể tải ảnh lên!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Thương Hiệu</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; padding: 20px; }
        .form-khung { max-width: 500px; margin: 30px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="file"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-luu { background: #2f80ed; color: white; padding: 12px; border: none; width: 100%; cursor: pointer; border-radius: 4px; font-size: 16px; font-weight: bold; }
        .btn-luu:hover { background: #1e60b5; }
    </style>
</head>
<body>
    <div class="form-khung">
        <div style="border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 20px;">
            <h2 style="color: #c8102e; margin-top: 0; text-transform: uppercase;">+ THÊM THƯƠNG HIỆU</h2>
            <a href="quanlythuonghieu.php" style="color: #007bff; text-decoration: underline; font-size: 14px;">&larr; Quay lại danh sách</a>
        </div>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Tên Thương Hiệu:</label>
                <input type="text" name="TenThuongHieu" placeholder="Ví dụ: Apple, Samsung..." required>
            </div>
            
            <div class="form-group">
                <label>Chọn Logo từ máy tính:</label>
                <input type="file" name="HinhLogo" accept="image/*" required>
                <small style="color: #666;">(Nên chọn ảnh đuôi .png hoặc .jpg)</small>
            </div>

            <button type="submit" name="btnThem" class="btn-luu">Tải lên & Lưu</button>
        </form>
    </div>
</body>
</html>
