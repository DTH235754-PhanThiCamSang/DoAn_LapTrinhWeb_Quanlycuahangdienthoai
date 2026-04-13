<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . '/ketnoi.php'; 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $p; ?>assets/style.css">
    <title>SPhone Store</title>
</head>

<body>
    <header>
        <a href="https://www.thegioididong.com/mua-online-gia-re" target="_blank">
            <img src="<?php echo $p; ?>image/banner_thuturuclua.png" style="width: 100%; display: block;">
        </a>
    </header>

    <nav>
        <div class="container" style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0;">
            
            <ul style="list-style: none; padding: 0; margin: 0; display: flex; align-items: center; gap: 20px;">
                <li>
                    <a href="<?php echo $p; ?>index.php">
                        <img src="<?php echo $p; ?>image/logo_xoanen.png" alt="SPhone Logo" style="width: 130px; height: auto;">
                    </a>
                </li>
                <li>
                    <a href="#" id="btnMoModalDiaChi"><i class="fa-solid fa-location-dot"></i></a>
                </li>
            </ul>

            <form action="<?php echo $p; ?>index.php" method="GET" class="search-bar-modern" style="position: relative; display: flex;">
    
                <input type="text" name="timkiem" id="txtTimKiem" 
                    placeholder="Hôm nay bạn muốn tìm kiếm gì?" 
                    autocomplete="off"
                    style="width: 100%;">
                
                <button type="submit" class="btn-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
                
                <div id="boxKetQuaTimKiem" style="display: none; position: absolute; top: 110%; left: 0; right: 0; background: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.15); border-radius: 8px; z-index: 1000; max-height: 400px; overflow-y: auto; border: 1px solid #eee;">
                </div>
            </form>

            <ul style="list-style: none; padding: 0; margin: 0; display: flex; align-items: center; gap: 20px;">
                <?php
                    $soLuongTrongGio = 0;
                    if (isset($_SESSION['giohang'])) {
                        foreach ($_SESSION['giohang'] as $item) {
                            $soLuongTrongGio += $item['SoLuong'];
                        }
                    }
                ?>
                <li>
                    <a href="<?php echo $p; ?>giohang.php" style="text-decoration: none;">
                        <button>
                            <i class="fa-solid fa-cart-plus"></i> Giỏ hàng 
                            <span style="background: red; color: white; padding: 2px 6px; border-radius: 50%; font-size: 12px; margin-left: 3px;">
                                <?php echo $soLuongTrongGio; ?>
                            </span>
                        </button>
                    </a>
                </li>

                <?php if(isset($_SESSION['HoTen'])) { ?>
                    <li style="display: flex; align-items: center; gap: 15px;">
                        <span style="font-weight: bold; color: #333;">
                            <i class="fa-solid fa-user"></i> Xin chào, <?php echo $_SESSION['HoTen']; ?>
                        </span>
                        
                        <?php if(isset($_SESSION['MaQuyen']) && $_SESSION['MaQuyen'] == 1) { ?>
                            <div class="menu-admin-dropdown">
                                <a href="javascript:void(0)" style="color: #d0021c; font-weight: bold; text-decoration: none; padding: 10px 0;">
                                    <i class="fa-solid fa-gear" style="color: var(--color-primary);"></i> Quản lý Web <i class="fa-solid fa-caret-down" style="font-size: 12px; color: #666; margin-left: 3px;"></i>
                                </a>
                                
                                <ul class="ds-menu-admin">
                                    <li><a href="<?php echo $p; ?>admin/quanlydonhang.php"><i class="fa-solid fa-box-open"></i> Quản lý đơn hàng</a></li>
                                    <li><a href="<?php echo $p; ?>admin/quanlysanpham.php"><i class="fa-solid fa-mobile-screen-button"></i> Quản lý sản phẩm</a></li>
                                    <li><a href="<?php echo $p; ?>admin/quanlythuonghieu.php"><i class="fa-solid fa-tags"></i> Quản lý thương hiệu</a></li>
                                    <li><a href="<?php echo $p; ?>admin/quanlytaikhoan.php"><i class="fa-solid fa-users"></i> Quản lý tài khoản</a></li>
                                </ul>
                            </div>
                        <?php } ?>

                       <a href="<?php echo $p; ?>logout.php" style="color: #555; text-decoration: none; font-weight: bold;"><i class="fa-solid fa-right-from-bracket"></i> Thoát</a>
                    </li>
                <?php } else { ?>
                    <li>
                        <a href="<?php echo $p; ?>login.php" style="text-decoration: none;">
                            <button><i class="fa-solid fa-right-to-bracket"></i>Đăng nhập</button>
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </nav>
<div id="modalDiaChi" class="modal-dia-chi-bg" style="display: none;">
    <div class="modal-diachi-content" style="padding: 20px; width: 90%; max-width: 450px; background: #fff; border-radius: 8px;">
        
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 10px;">
            <h3 style="margin: 0; font-size: 16px;"><i class="fa-solid fa-location-dot"></i> Địa chỉ nhận hàng</h3>
            <span id="btnDongModalDiaChi" style="font-size: 24px; cursor: pointer; color: #888;">&times;</span>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; margin-bottom: 5px;">
            <p class="khu-vuc-title" style="margin: 0; color: #888; font-size: 14px;">Khu vực đã chọn</p>
            <a href="#" id="btnResetDiaChi" style="color: #2f80ed; font-size: 13px; text-decoration: none; display: none;">Thiết lập lại</a>
        </div>

        <div id="stepContainer" style="margin-bottom: 15px;">
            <div class="step active-step" style="margin-bottom: 10px;">
                <strong style="display:block; font-size:15px; color:#333;">Chọn Tỉnh/Thành</strong>
            </div>
            <div class="step" style="opacity: 0.5;">
                <strong style="display:block; font-size:15px; color:#333;">Chọn Phường/Xã</strong>
            </div>
        </div>

        <ul class="province-list" style="list-style: none; padding: 0; max-height: 250px; overflow-y: auto; border-top: 1px solid #eee; padding-top: 10px;">
            <li><strong>Thành phố Hồ Chí Minh</strong></li>
            <li><strong>Tỉnh An Giang</strong></li>
            <li><strong>Thành phố Cần Thơ</strong></li>
        </ul>

        <div id="formSoNha" style="display: none; margin-top: 15px;">
    <input type="text" id="txtSoNha" placeholder="Nhập số nhà, tên đường..." style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 10px;">
    
    <button type="button" onclick="xuLyXacNhanDiaChi()" style="width: 100%; padding: 12px; background: #2f80ed; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
        Xác Nhận
    </button>
</div>

    </div>
</div>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputTimKiem = document.getElementById('txtTimKiem');
        const boxKetQua = document.getElementById('boxKetQuaTimKiem');
        let timeoutId;

        if(inputTimKiem) {
            inputTimKiem.addEventListener('input', function() {
                clearTimeout(timeoutId);
                let tuKhoa = this.value.trim();
                
                if(tuKhoa.length > 0) {
                    timeoutId = setTimeout(() => {
                        fetch('<?php echo $p; ?>xuly/xulytimkiem.php?q=' + encodeURIComponent(tuKhoa))
                        .then(response => response.text())
                        .then(html => {
                            boxKetQua.innerHTML = html;
                            boxKetQua.style.display = 'block';
                        });
                    }, 300);
                } else {
                    boxKetQua.style.display = 'none';
                }
            });

            document.addEventListener('click', function(e) {
                if(!inputTimKiem.contains(e.target) && !boxKetQua.contains(e.target)) {
                    boxKetQua.style.display = 'none';
                }
            });
        }
    });
    </script>
    
</body>
</html>