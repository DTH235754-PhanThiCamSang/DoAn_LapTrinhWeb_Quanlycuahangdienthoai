<?php
session_start();
include 'includes/ketnoi.php';

  // Lấy mã sản phẩm vừa bấm Mua Ngay , nếu không có thì gán bằng -1
  $id_vua_mua = isset($_SESSION['sp_mua_ngay']) ? $_SESSION['sp_mua_ngay'] : -1;


// Xử lý XÓA khỏi giỏ
if (isset($_GET['xoa']) && isset($_SESSION['giohang'][$_GET['xoa']])) {
    unset($_SESSION['giohang'][$_GET['xoa']]);
    header('Location: giohang.php'); // Xóa xong tự tải lại trang cho sạch
    exit();
}
// Tính tổng tiền giỏ hàng
$tongTien = 0;
if (isset($_SESSION['giohang'])) {
    foreach ($_SESSION['giohang'] as $item) {
        $tongTien += $item['Gia'] * $item['SoLuong'];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng - SPhone Store</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cart-container { max-width: 600px; margin: 20px auto; background: #fff; padding: 20px; border-radius: 8px; }
        .item-cart { display: flex; gap: 15px; border-bottom: 1px solid #eee; padding-bottom: 15px; }
        .payment-method { margin-top: 20px; border-top: 2px solid #f1f1f1; padding-top: 20px; }
        .method-item { border: 1px solid #ddd; padding: 15px; border-radius: 8px; margin-bottom: 10px; cursor: pointer; display: flex; align-items: center; gap: 10px; }
        .method-item input { width: 18px; height: 18px; }
        .method-item.active { border-color: #2f80ed; background: #f0f7ff; }
        .btn-dat-hang { width: 100%; padding: 15px; background: #ff8a00; color: #fff; border: none; border-radius: 8px; font-weight: bold; font-size: 18px; cursor: pointer; margin-top: 20px; }
    </style>
</head>
<body style="background: #f4f4f4;">

<div class="cart-container">
    <h3 style="text-align: center; color: #333;">GIỎ HÀNG CỦA BẠN</h3>

    <?php if (isset($_SESSION['giohang']) && count($_SESSION['giohang']) > 0) { ?>
        
        <form action="xuly/xulythanhtoan.php" method="POST" id="form-thanh-toan">
            
            <div style="background: #fff; padding: 15px; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 20px;">
                <h4 style="margin-top: 0; margin-bottom: 15px;">Thông tin nhận hàng:</h4>
                <div style="margin-bottom: 10px;">
                    <input type="text" name="hoten" placeholder="Họ và tên của bạn" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                </div>
                <div style="margin-bottom: 10px;">
                    <input type="text" name="sodienthoai" placeholder="Số điện thoại" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                </div>
                <div style="margin-bottom: 10px;">
                    <input type="text" name="diachi" placeholder="Địa chỉ giao hàng" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                </div>
            </div>

            
               <?php foreach ($_SESSION['giohang'] as $maPB => $item) { ?>
                <div class="item-cart" style="display: flex; align-items: center; gap: 15px; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px;">
                    
                    <input type="checkbox" name="sanpham_chon[]" value="<?php echo $maPB; ?>" class="chon-sp-checkbox" id="checkbox-<?php echo $maPB; ?>" data-dongia="<?php echo $item['Gia']; ?>" <?php echo ($maPB == $id_vua_mua) ? 'checked' : ''; ?> style="width: 20px; height: 20px; cursor: pointer;" onchange="capNhatTongTien()">

<img src="<?php echo $item['HinhAnh']; ?>" width="80" style="border-radius: 8px;">

<div style="flex: 1;">
    <h4 style="margin: 0; font-size: 16px;"><?php echo $item['TenSanPham']; ?></h4>
    <p style="color: #666; font-size: 13px; margin: 5px 0;">Màu: <?php echo $item['MauSac']; ?> | Bản: <?php echo $item['DungLuong']; ?></p>
    <strong style="color: #d0021c; font-size: 15px;"><?php echo number_format($item['Gia'], 0, ',', '.'); ?>₫</strong>
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px;">
        <div style="display: flex; align-items: center; border: 1px solid #ccc; border-radius: 4px; overflow: hidden;">
            
            <button type="button" onclick="giamSoLuong('<?php echo $maPB; ?>')" style="width: 32px; height: 30px; background: #f1f1f1; border: none; border-right: 1px solid #ccc; cursor: pointer; font-weight: bold;">-</button>
            
            <input type="text" name="soluong_chon[<?php echo $maPB; ?>]" id="sl-<?php echo $maPB; ?>" value="<?php echo $item['SoLuong']; ?>" readonly style="width: 40px; height: 30px; border: none; text-align: center; font-weight: bold; outline: none; background: #fff;">
            
            <button type="button" onclick="tangSoLuong('<?php echo $maPB; ?>')" style="width: 32px; height: 30px; background: #f1f1f1; border: none; border-left: 1px solid #ccc; cursor: pointer; font-weight: bold;">+</button>
            
        </div>
        
        <a href="giohang.php?xoa=<?php echo $maPB; ?>" onclick="return confirm('Bạn muốn xóa sản phẩm này khỏi giỏ?');" style="color: #999; text-decoration: none; font-size: 14px;">
            <i class="fa-solid fa-trash"></i> Xóa
        </a>
    </div>
</div>
                </div>
            <?php } ?>
            

            <div style="display: flex; justify-content: space-between; margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee;">
                <span>Tạm tính (<span id="dem-sp">0</span> sản phẩm):</span>
                <strong style="font-size: 18px; color: #d0021c;" id="tong-tien-hien-thi">0₫</strong>
            </div>

            <div class="payment-method" style="margin-top: 20px;">
                <h4 style="margin-bottom: 15px;">Chọn hình thức thanh toán:</h4>
                
                <label class="method-item" style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px; cursor: pointer;">
                    <input type="radio" name="phuongthuc" value="Chuyển khoản" required>
                    <i class="fa-solid fa-bank" style="color: #2f80ed;"></i>
                    <span>Chuyển khoản ngân hàng (Quét mã QR)</span>
                </label>

                <label class="method-item" style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; cursor: pointer;">
                    <input type="radio" name="phuongthuc" value="Tại cửa hàng">
                    <i class="fa-solid fa-store" style="color: #ff8a00;"></i>
                    <span>Thanh toán tại cửa hàng</span>
                </label>

                <?php if (isset($_SESSION['HoTen'])) { ?>
                    <button type="submit" style="width: 100%; padding: 15px; background: #ff8a00; color: white; border: none; border-radius: 8px; font-weight: bold; font-size: 16px; cursor: pointer;">
                        ĐẶT HÀNG NGAY
                    </button>
                <?php } else { ?>
                    <button type="button" onclick="window.location.href='login.php'" style="width: 100%; padding: 15px; background: #2f80ed; color: white; border: none; border-radius: 8px; font-weight: bold; font-size: 16px; cursor: pointer;">
                        <i class="fa-solid fa-user-lock"></i> ĐĂNG NHẬP ĐỂ ĐẶT HÀNG
                    </button>
                    <p style="text-align: center; color: #d0021c; margin-top: 10px; font-size: 14px;">
                        * Bạn cần đăng nhập tài khoản để thực hiện thanh toán!
                    </p>
                <?php } ?></div>

        </form>

    <?php } else { ?>
        <p style="text-align: center; padding: 30px;">Giỏ hàng của bạn đang trống. <br><br><a href="index.php" style="padding: 10px 20px; background: #2f80ed; color: white; text-decoration: none; border-radius: 5px;">Quay lại mua sắm</a></p>
    <?php } ?>
</div>



<script>
   function capNhatTongTien() {
    let tongTien = 0;
    let dem = 0;
    let checkboxes = document.querySelectorAll('.chon-sp-checkbox');
    
    checkboxes.forEach(function(cb) {
        if (cb.checked) {
            let maPB = cb.value;
            // Lấy đơn giá (nếu bị lỗi không lấy được sẽ tính là 0 để không chết code)
            let donGia = parseInt(cb.getAttribute('data-dongia')) || 0; 
            let inputSL = document.getElementById('sl-' + maPB);
            let soLuong = inputSL ? parseInt(inputSL.value) : 1;
            
            tongTien += (donGia * soLuong);
            dem++; 
        }
    });
    
    let theTongTien = document.getElementById('tong-tien-hien-thi');
    let theDemSP = document.getElementById('dem-sp');
    
    if (theTongTien) theTongTien.innerText = new Intl.NumberFormat('vi-VN').format(tongTien) + '₫';
    if (theDemSP) theDemSP.innerText = dem;
}

// Hàm tăng số lượng
function tangSoLuong(maPB) {
    let inputSL = document.getElementById('sl-' + maPB);
    if (inputSL) {
        inputSL.value = parseInt(inputSL.value) + 1;
        document.getElementById('checkbox-' + maPB).checked = true; // Auto tick checkbox
        capNhatTongTien(); // Tính lại tiền ngay lập tức
    }
}

// Hàm giảm số lượng
function giamSoLuong(maPB) {
    let inputSL = document.getElementById('sl-' + maPB);
    if (inputSL) {
        let slHienTai = parseInt(inputSL.value);
        if (slHienTai > 1) {
            inputSL.value = slHienTai - 1;
            capNhatTongTien(); // Tính lại tiền ngay lập tức
        } else {
            // Nếu bằng 1 mà trừ tiếp thì hỏi xóa
            if (confirm('Xóa sản phẩm này khỏi giỏ?')) {
                window.location.href = 'giohang.php?xoa=' + maPB;
            }
        }
    }
}

// Hàm kiểm tra trước khi đặt hàng
const formThanhToan = document.getElementById('form-thanh-toan');
if (formThanhToan) {
    formThanhToan.addEventListener('submit', function(e) {
        let coChon = false;
        document.querySelectorAll('.chon-sp-checkbox').forEach(cb => {
            if(cb.checked) coChon = true;
        });
        if (!coChon) {
            e.preventDefault();
            alert('Vui lòng tick chọn ít nhất 1 sản phẩm để thanh toán!');
        }
    });
}

// Chạy tính tiền lần đầu khi vừa mở trang
window.onload = function() {
    capNhatTongTien();
};
</script>
<?php 
  // Xóa session -lần sau vào lại giỏ hàng mặc định là không tick
  unset($_SESSION['sp_mua_ngay']); 
?>
</body>
</html>