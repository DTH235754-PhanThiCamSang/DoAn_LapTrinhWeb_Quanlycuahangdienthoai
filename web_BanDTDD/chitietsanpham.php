<?php
session_start();
$p = "";
include 'includes/ketnoi.php';
// LẤY ID SẢN PHẨM TỪ URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    
    $sql_sp = "SELECT * FROM sanpham WHERE MaSanPham = $id AND TrangThai = 1";
    $result_sp = $conn->query($sql_sp);

    if ($result_sp->num_rows > 0) {
        $sp = $result_sp->fetch_assoc();
        
        // LẤY DANH SÁCH PHIÊN BẢN
        $sql_pb = "SELECT * FROM phienban WHERE MaSanPham = $id ORDER BY GiaKhuyenMai ASC";
        $result_pb = $conn->query($sql_pb);
        
        $danhSachPhienBan = [];
        while($row = $result_pb->fetch_assoc()) {
            $danhSachPhienBan[] = $row;
        }
        
        if(count($danhSachPhienBan) > 0) {
            $pb_mac_dinh = $danhSachPhienBan[0];
        } else {
            $pb_mac_dinh = [
                'MaPhienBan' => 0,
                'DungLuong' => 'Mặc định',
                'MauSac' => 'Mặc định',
                'GiaGoc' => $sp['GiaGoc'],
                'GiaKhuyenMai' => $sp['GiaKhuyenMai'],
                'SoLuongTon' => $sp['SoLuongTon']
            ];
            $danhSachPhienBan[] = $pb_mac_dinh;
        }

    } else {
        echo "<script>alert('Sản phẩm không tồn tại!'); window.location.href='index.php';</script>";
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<div class="container" style="padding: 15px 0;">
    <a href="index.php" style="color: #2f80ed; font-size: 14px; font-weight: bold; text-decoration: none;">
        <i class="fas fa-home"></i> Trang chủ
    </a> 
    <span style="color: #888; margin: 0 10px;">/</span> 
    <span style="color: #555; font-size: 14px;"><?php echo $sp['TenSanPham']; ?></span>
</div>

<div class="container chi-tiet-sp-khung">
    <div class="cot-trai-anh">
        <div class="hinh-anh-lon">
            <img id="anh-chinh-sp" src="<?php echo $sp['HinhAnh']; ?>" alt="Hình sản phẩm" style="width: 100%; border-radius: 10px;">
        </div>
        
        <?php if($sp['CoAI'] == 1) { ?>
            <div class="nhan-ai-to">✨ Tích hợp Galaxy AI</div>
        <?php } ?>
    </div>

    <div class="cot-phai-thong-tin">
        <h1 class="ten-sp-chitiet"><?php echo $sp['TenSanPham']; ?></h1>

        <?php if($pb_mac_dinh['MaPhienBan'] != 0) { 
            $dsDungLuong = array_unique(array_column($danhSachPhienBan, 'DungLuong'));
            $dsMauSac = array_unique(array_filter(array_column($danhSachPhienBan, 'MauSac'))); 
        ?>
            <div class="khu-vuc-chon-phien-ban">
                <p style="font-weight: bold; margin-bottom: 10px;">Chọn dung lượng:</p>
                <div class="danh-sach-nut-pb" id="khung-dung-luong">
                    <?php foreach($dsDungLuong as $dl) { 
                        $activeDL = ($dl == $pb_mac_dinh['DungLuong']) ? 'active' : '';
                    ?>
                        <button type="button" class="nut-phien-ban <?php echo $activeDL; ?>" 
                                data-dungluong="<?php echo $dl; ?>" 
                                onclick="chonThuocTinh('dungluong', '<?php echo $dl; ?>', this)">
                            <strong><?php echo $dl; ?></strong>
                        </button>
                    <?php } ?>
                </div>

                <p style="font-weight: bold; margin-top: 15px; margin-bottom: 10px;">Chọn màu sắc:</p>
                <div class="danh-sach-mau" id="khung-mau-sac">
                    <?php 
                    $mauDaThem = [];
                    foreach($danhSachPhienBan as $pb) { 
                        if(!empty($pb['MauSac']) && !in_array($pb['MauSac'], $mauDaThem)) {
                            $mauDaThem[] = $pb['MauSac'];
                            $isActive = ($pb['MauSac'] == $pb_mac_dinh['MauSac']) ? 'active' : '';
                    ?>
                        <div class="nut-mau <?php echo $isActive; ?>" 
                             data-mau="<?php echo $pb['MauSac']; ?>"
                             data-img="<?php echo $pb['HinhAnhMau']; ?>" 
                             onclick="chonThuocTinh('mau', '<?php echo $pb['MauSac']; ?>', this)">
                            <span><?php echo $pb['MauSac']; ?></span>
                        </div>
                    <?php 
                        }
                    } 
                    ?>
                </div>
            </div>
        <?php } ?>

        <div class="khu-vuc-gia" style="margin-top: 20px;">
            <span class="gia-khuyen-mai-to" id="hien-thi-gia-km"><?php echo number_format($pb_mac_dinh['GiaKhuyenMai'], 0, ',', '.'); ?>₫</span>
            <span class="gia-goc-to" id="hien-thi-gia-goc" style="<?php echo ($pb_mac_dinh['GiaGoc'] <= $pb_mac_dinh['GiaKhuyenMai']) ? 'display:none;' : ''; ?>">
                <?php echo number_format($pb_mac_dinh['GiaGoc'], 0, ',', '.'); ?>₫
            </span>
        </div>

        <div class="thong-so-ngan" style="margin: 20px 0;">
            <p><i class="fas fa-check-circle" style="color: #10B981;"></i> Tình trạng: 
                <strong id="hien-thi-ton-kho">Còn hàng </strong>
            </p>
            <p id="bao-het-hang" style="color: red; font-weight: bold; display: none;"></p>
        </div>

        <form action="xuly/xulygiohang.php" method="POST" class="nhom-nut-mua">
            <input type="hidden" name="masanpham" value="<?php echo $sp['MaSanPham']; ?>">
            <input type="hidden" name="maphienban" id="input-ma-phien-ban" value="<?php echo $pb_mac_dinh['MaPhienBan']; ?>">

            <button type="submit" name="btnMuaNgay" class="nut-mua-ngay">
                <strong>MUA NGAY<br></strong> 
                <span>Giao tận nơi hoặc nhận tại cửa hàng</span>
            </button>

            <button type="submit" name="btnThemVaoGio" class="nut-them-gio">
                <i class="fas fa-cart-plus"></i><br>Thêm vào giỏ
            </button>
        </form>
    </div>
</div>

<script>
   
    const mangPhienBan = <?php echo json_encode($danhSachPhienBan); ?>;
    // Khởi tạo giá trị ban đầu dựa trên phiên bản mặc định 
    let dangChonDL = '<?php echo $pb_mac_dinh['DungLuong']; ?>';
    let dangChonMau = '<?php echo $pb_mac_dinh['MauSac']; ?>';
</script>

    <script src="assets/script.js"></script>
</body>
</html>