<?php
session_start();
include 'includes/ketnoi.php';
?>
<?php
  $p = ""; // Để trống vì đang ở thư mục gốc
  include 'includes/header.php'; 
?>


    <div class="container">
            <div class="danh-sach-thuong-hieu" >
                
                <div id="btnMoBoLoc" style="padding: 10px 20px;  border-radius: 20px; text-decoration: none; color: #555; background: #fafafa; font-size: 14px;">
                    <i class="fa-solid fa-filter"></i> Bộ Lọc
                </div>

                <a href="index.php" class="nut-tat-ca" style="padding: 10px 20px;  border-radius: 20px; text-decoration: none; color: #555; background: #fafafa; font-size: 14px;">
                    Tất cả
                </a>

                <?php
                $sql_thuonghieu = "SELECT * FROM ThuongHieu WHERE HinhLogo IS NOT NULL AND HinhLogo != ''";
                $kq_thuonghieu = $conn->query($sql_thuonghieu);

                if ($kq_thuonghieu->num_rows > 0) {
                    while($th = $kq_thuonghieu->fetch_assoc()) {
                        $maHang = $th['MaThuongHieu'];
                        $tenHang = $th['TenThuongHieu'];
                        $hinhLogo = $th['HinhLogo']; 
                        
                        $idHangDangChon = isset($_GET['hang']) ? $_GET['hang'] : 0;
                        $vienNangDong = ($maHang == $idHangDangChon) ? 'border: 2px solid #2f80ed;' : 'border: 1px solid #eee;';

                        echo "<a href='index.php?hang=$maHang' title='$tenHang' class='nut-thuong-hieu' style='display: flex; align-items: center; justify-content: center; width: 80px; height: 40px; border-radius: 20px; background: #fff; overflow: hidden; padding: 5px; transition: 0.3s; $vienNangDong'>
                                <img src='$hinhLogo' alt='$tenHang' style='max-width: 100%; max-height: 100%; object-fit: contain;'>
                              </a>";
                    }
                }
                ?>
            </div>

            <div id="khungBoLocHienTai" style="display: none; background: #fff; border: 1px solid #e0e0e0; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); position: relative;">
                
                <div id="btnDongBoLoc" style="position: absolute; top: 15px; right: 15px; cursor: pointer; color: #999; border: 1px solid #ccc; padding: 2px 10px; border-radius: 4px; font-size: 13px;">
                    &times; Đóng
                </div>
                
                <h3 style="text-align: center; margin-top: 0; margin-bottom: 25px; color: #333; font-size: 18px;">Tất cả bộ lọc</h3>

                <form action="index.php" method="GET" id="formBoLoc" style="display: flex; flex-direction: column; gap: 20px;">
                    
                    <div class="nhom-dieu-kien-loc">
                        <h4 class="tieu-de-loc">Hãng</h4>
                        <div class="danh-sach-nut-loc">
                            <?php
                            // Truy vấn lại CSDL để lấy logo hãng
                            $kq_hang_loc = $conn->query($sql_thuonghieu);
                            if ($kq_hang_loc->num_rows > 0) {
                                while($th = $kq_hang_loc->fetch_assoc()) {
                                    $ma = $th['MaThuongHieu'];
                                    $ten = $th['TenThuongHieu'];
                                    $logo = $th['HinhLogo'];
                                    
                                    // Kiểm tra xem hãng này có đang được chọn trên URL không
                                    $checked = (isset($_GET['hang']) && $_GET['hang'] == $ma) ? 'checked' : '';

                                    echo '<label class="nhan-nut-loc">
                                            <input type="radio" name="hang" value="'.$ma.'" '.$checked.'>
                                            <span style="padding: 5px 15px; display: flex; align-items: center; justify-content: center; height: 35px; min-width: 80px;">
                                                <img src="'.$logo.'" alt="'.$ten.'" style="max-height: 20px; max-width: 100%;">
                                            </span>
                                          </label>';
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <div class="nhom-dieu-kien-loc">
                        <h4 class="tieu-de-loc">Giá</h4>
                        <div class="danh-sach-nut-loc">
                            <label class="nhan-nut-loc">
                                <input type="radio" name="mucgia" value="duoi-2t" <?php echo (isset($_GET['mucgia']) && $_GET['mucgia']=='duoi-2t') ? 'checked' : ''; ?>>
                                <span>Dưới 2 triệu</span>
                            </label>
                            <label class="nhan-nut-loc">
                                <input type="radio" name="mucgia" value="2-4t" <?php echo (isset($_GET['mucgia']) && $_GET['mucgia']=='2-4t') ? 'checked' : ''; ?>>
                                <span>Từ 2 - 4 triệu</span>
                            </label>
                            <label class="nhan-nut-loc">
                                <input type="radio" name="mucgia" value="4-7t" <?php echo (isset($_GET['mucgia']) && $_GET['mucgia']=='4-7t') ? 'checked' : ''; ?>>
                                <span>Từ 4 - 7 triệu</span>
                            </label>
                            <label class="nhan-nut-loc">
                                <input type="radio" name="mucgia" value="7-13t" <?php echo (isset($_GET['mucgia']) && $_GET['mucgia']=='7-13t') ? 'checked' : ''; ?>>
                                <span>Từ 7 - 13 triệu</span>
                            </label>
                            <label class="nhan-nut-loc">
                                <input type="radio" name="mucgia" value="13-20t" <?php echo (isset($_GET['mucgia']) && $_GET['mucgia']=='13-20t') ? 'checked' : ''; ?>>
                                <span>Từ 13 - 20 triệu</span>
                            </label>
                            <label class="nhan-nut-loc">
                                <input type="radio" name="mucgia" value="tren-20t" <?php echo (isset($_GET['mucgia']) && $_GET['mucgia']=='tren-20t') ? 'checked' : ''; ?>>
                                <span>Trên 20 triệu</span>
                            </label>
                        </div>
                        
                        <div style="margin-top: 15px;">
                            <div style="display: flex; align-items: center; gap: 10px; color: #2f80ed; font-size: 14px; margin-bottom: 15px;">
                                <i class="fa-solid fa-sliders"></i> Hoặc chọn mức giá phù hợp với bạn
                            </div>
                            
                            <?php 
                                // Lấy giá trị cũ nếu đang lọc, nếu không thì mặc định là 0 và 65 triệu
                                $giaTuHienTai = isset($_GET['gia_tu']) && $_GET['gia_tu'] !== '' ? $_GET['gia_tu'] : 0;
                                $giaDenHienTai = isset($_GET['gia_den']) && $_GET['gia_den'] !== '' ? $_GET['gia_den'] : 65000000;
                            ?>

                            <div class="khung-thanh-truot-kep">
                                <div class="thanh-truot-nen"></div>
                                <div class="thanh-truot-mau" id="thanhTruotMau"></div>
                                <input type="range" id="truotTrai" min="0" max="65000000" step="500000" value="<?php echo $giaTuHienTai; ?>">
                                <input type="range" id="truotPhai" min="0" max="65000000" step="500000" value="<?php echo $giaDenHienTai; ?>">
                            </div>
                            
                            <div style="display: flex; gap: 10px; align-items: center; margin-top: 15px; justify-content: center;">
                                <input type="number" name="gia_tu" id="giaTu" placeholder="0" value="<?php echo $giaTuHienTai > 0 ? $giaTuHienTai : ''; ?>" style="width: 120px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; text-align: center;" min="0"> 
                                <span style="color: #666;">-</span>
                                <input type="number" name="gia_den" id="giaDen" placeholder="65.000.000" value="<?php echo $giaDenHienTai < 65000000 ? $giaDenHienTai : ''; ?>" style="width: 120px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; text-align: center;" max="65000000">
                                <span style="color: #666;">VNĐ</span>
                            </div>
                        </div>
                    </div>

                    <div class="nhom-dieu-kien-loc">
                        <h4 class="tieu-de-loc">Dung lượng</h4>
                        <div class="danh-sach-nut-loc">
                            <label class="nhan-nut-loc">
                                <input type="radio" name="dungluong" value="64GB" <?php echo (isset($_GET['dungluong']) && $_GET['dungluong']=='64GB') ? 'checked' : ''; ?>>
                                <span>64GB</span>
                            </label>
                            <label class="nhan-nut-loc">
                                <input type="radio" name="dungluong" value="128GB" <?php echo (isset($_GET['dungluong']) && $_GET['dungluong']=='128GB') ? 'checked' : ''; ?>>
                                <span>128GB</span>
                            </label>
                            <label class="nhan-nut-loc">
                                <input type="radio" name="dungluong" value="256GB" <?php echo (isset($_GET['dungluong']) && $_GET['dungluong']=='256GB') ? 'checked' : ''; ?>>
                                <span>256GB</span>
                            </label>
                            <label class="nhan-nut-loc">
                                <input type="radio" name="dungluong" value="512GB" <?php echo (isset($_GET['dungluong']) && $_GET['dungluong']=='512GB') ? 'checked' : ''; ?>>
                                <span>512GB</span>
                            </label>
                            <label class="nhan-nut-loc">
                                <input type="radio" name="dungluong" value="1TB" <?php echo (isset($_GET['dungluong']) && $_GET['dungluong']=='1TB') ? 'checked' : ''; ?>>
                                <span>1TB</span>
                            </label>
                        </div>
                    </div>

                    <div class="nhom-dieu-kien-loc">
                        <h4 class="tieu-de-loc">Tính năng đặc biệt</h4>
                        <div class="danh-sach-nut-loc">
                            <label class="nhan-nut-loc">
                                <input type="checkbox" name="co_ai" value="1" <?php echo (isset($_GET['co_ai']) && $_GET['co_ai']=='1') ? 'checked' : ''; ?>>
                                <span>✨ Có AI (Trí tuệ nhân tạo)</span>
                            </label>
                        </div>
                    </div>

                    <div style="text-align: center; margin-top: 10px;">
                        <button type="submit" style="padding: 10px 40px; border: none; border-radius: 4px; background: #2f80ed; color: #fff; font-size: 16px; cursor: pointer; transition: 0.2s;">
                            Xem kết quả
                        </button>
                    </div>
                </form>
            </div>
    </div>


    
    <section class="slider-section">
    <div class="slider-container">
        <div class="slider-track" id="sliderTrack">
            <div class="slide"><img src="<?php echo $p; ?>image/banners26.png" alt="Banner 1"></div>
            <div class="slide"><img src="<?php echo $p; ?>image/honor1.png" alt="Banner 2"></div>
            <div class="slide"><img src="<?php echo $p; ?>image/iphone-17e.png" alt="Banner 3"></div>
            <div class="slide"><img src="<?php echo $p; ?>image/xiaomi-17-ultra.png" alt="Banner 4"></div>
        </div>

        <button class="slider-btn prev-btn" id="btnPrevSlide"><i class="fa-solid fa-chevron-left"></i></button>
        <button class="slider-btn next-btn" id="btnNextSlide"><i class="fa-solid fa-chevron-right"></i></button>

        <div class="slider-dots" id="sliderDots"></div>
    </div>
</section>

    <div class="container">
    
    <div class="thanh-sap-xep" style="margin-bottom: 20px; padding: 10px 0; border-bottom: 1px solid #eee;">
        <span style="color: #555; margin-right: 15px;">Sắp xếp theo:</span>

        <?php
        // Giữ lại tham số hãng (nếu đang lọc) để khi bấm sắp xếp không bị văng mất hãng
        $urlHang = isset($_GET['hang']) ? "hang=" . $_GET['hang'] . "&" : "";
        $sortHienTai = isset($_GET['sort']) ? $_GET['sort'] : 'moi';
        ?>

        <a href="index.php?<?php echo $urlHang; ?>sort=moi" class="<?php echo ($sortHienTai == 'moi') ? 'active' : ''; ?>">Mới nhất</a>
        <span class="cham-cach">•</span>

        <a href="index.php?<?php echo $urlHang; ?>sort=gia-tang" class="<?php echo ($sortHienTai == 'gia-tang') ? 'active' : ''; ?>">Giá Thấp - Cao <i class="fa-solid fa-arrow-up-short-wide"></i></a>
        <span class="cham-cach">•</span>

        <a href="index.php?<?php echo $urlHang; ?>sort=gia-giam" class="<?php echo ($sortHienTai == 'gia-giam') ? 'active' : ''; ?>">Giá Cao - Thấp <i class="fa-solid fa-arrow-down-wide-short"></i></a>
    </div>

    
<div class="luoi-san-pham">
    <?php
        //  TẠO CÂU LỆNH SQL LỌC VÀ SẮP XẾP
        $sql = "SELECT s.*, COALESCE(MIN(p.GiaKhuyenMai), s.GiaKhuyenMai) AS GiaDeSapXep 
                FROM SanPham s 
                LEFT JOIN phienban p ON s.MaSanPham = p.MaSanPham 
                WHERE s.TrangThai = 1";


        if (isset($_GET['timkiem']) && $_GET['timkiem'] != '') {
            $tuKhoaTimKiem = $conn->real_escape_string($_GET['timkiem']);
            $sql .= " AND s.TenSanPham LIKE '%$tuKhoaTimKiem%'";
            
            // In ra câu thông báo để khách biết họ đang tìm gì
            echo "<h3 style='width: 100%; grid-column: 1 / -1; margin-bottom: 20px; font-size: 18px; color: #333;'>
                    Kết quả tìm kiếm cho: <span style='color: #d0021c;'>'$tuKhoaTimKiem'</span>
                  </h3>";
        }


        // Lọc theo Hãng
        if (isset($_GET['hang']) && $_GET['hang'] != '') {
            $sql .= " AND s.MaThuongHieu = " . $_GET['hang'];
        }

        // Lọc theo Mức Giá
        if (isset($_GET['gia_tu']) && $_GET['gia_tu'] != '' && isset($_GET['gia_den']) && $_GET['gia_den'] != '') {
            $sql .= " AND p.GiaKhuyenMai BETWEEN " . $_GET['gia_tu'] . " AND " . $_GET['gia_den'];
        } elseif (isset($_GET['mucgia']) && $_GET['mucgia'] != '') {
            $mucgia = $_GET['mucgia'];
            if ($mucgia == 'duoi-2t')      $sql .= " AND p.GiaKhuyenMai < 2000000";
            elseif ($mucgia == '2-4t')     $sql .= " AND p.GiaKhuyenMai BETWEEN 2000000 AND 4000000";
            elseif ($mucgia == '4-7t')     $sql .= " AND p.GiaKhuyenMai BETWEEN 4000000 AND 7000000";
            elseif ($mucgia == '7-13t')    $sql .= " AND p.GiaKhuyenMai BETWEEN 7000000 AND 13000000";
            elseif ($mucgia == '13-20t')   $sql .= " AND p.GiaKhuyenMai BETWEEN 13000000 AND 20000000";
            elseif ($mucgia == 'tren-20t') $sql .= " AND p.GiaKhuyenMai > 20000000";
        }

        // Lọc theo Dung lượng
        if (isset($_GET['dungluong']) && $_GET['dungluong'] != '') {
            $sql .= " AND p.DungLuong = '" . $_GET['dungluong'] . "'";
        }

        // Lọc theo tính năng AI
        if (isset($_GET['co_ai']) && $_GET['co_ai'] == '1') {
            $sql .= " AND s.CoAI = 1";
        }

        // Gom nhóm tránh trùng lặp
        $sql .= " GROUP BY s.MaSanPham";

        //sxep
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'moi';
        if ($sort == 'gia-tang') {
            $sql .= " ORDER BY GiaDeSapXep ASC";
        } elseif ($sort == 'gia-giam') {
            $sql .= " ORDER BY GiaDeSapXep DESC";
        } else {
            $sql .= " ORDER BY s.MaSanPham DESC";
        }

        $kq = $conn->query($sql);

        //  BẮT ĐẦU VÒNG LẶP HIỂN THỊ SẢN PHẨM
        if ($kq && $kq->num_rows > 0) {
            while ($row = $kq->fetch_assoc()) {
                $maSP = $row['MaSanPham'];

                // Lấy các phiên bản của sản phẩm này để tạo nút chọn (128GB, 256GB...)
                $sql_pb = "SELECT * FROM phienban WHERE MaSanPham = $maSP ORDER BY GiaKhuyenMai ASC";
                $kq_pb = $conn->query($sql_pb);
                
                $phienBans = [];
                $phienBanUnique = []; 
                $dungLuongDaThem = []; 
                
                if ($kq_pb && $kq_pb->num_rows > 0) {
                    while($pb = $kq_pb->fetch_assoc()) {
                        $phienBans[] = $pb; 
                        if(!in_array($pb['DungLuong'], $dungLuongDaThem)) {
                            $dungLuongDaThem[] = $pb['DungLuong'];
                            $phienBanUnique[] = $pb;
                        }
                    }
                }
                
                // Đặt giá hiển thị mặc định (Lấy bản rẻ nhất)
                if(count($phienBans) > 0) {
                    $giaHienThi = number_format($phienBans[0]['GiaKhuyenMai'], 0, ',', '.');
                    $giaCuHienThi = number_format($phienBans[0]['GiaGoc'], 0, ',', '.');
                } else {
                    $giaHienThi = number_format($row['GiaKhuyenMai'], 0, ',', '.');
                    $giaCuHienThi = number_format($row['GiaGoc'], 0, ',', '.');
                }
    ?>

        <div class="the-san-pham" id="the-sp-<?php echo $maSP; ?>">
            <?php if (isset($row['CoAI']) && $row['CoAI'] == 1) { ?>
                <div class="nhan-ai">✨ AI</div>
            <?php } ?>

            <a href="chitietsanpham.php?id=<?php echo $maSP; ?>" style="text-decoration: none; color: inherit;">
                <div class="hinh-anh-sp">
                    <img src="<?php echo $row['HinhAnh']; ?>" alt="<?php echo $row['TenSanPham']; ?>">
                </div>
                <h3 class="ten-san-pham"><?php echo $row['TenSanPham']; ?></h3>
            </a> 
                
            <?php if(count($phienBanUnique) > 1) { ?>
                <div class="nhom-dung-luong-mini">
                    <?php foreach($phienBanUnique as $index => $pb) { ?>
                        <button type="button" class="nut-dl-mini <?php echo ($index == 0) ? 'active' : ''; ?>" 
                                data-gia="<?php echo $pb['GiaKhuyenMai']; ?>"
                                data-giagoc="<?php echo $pb['GiaGoc']; ?>" 
                                onclick="doiGiaNgoaiTrangChu(this, 'the-sp-<?php echo $maSP; ?>'); return false;">
                            <?php echo $pb['DungLuong']; ?>
                        </button>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div style="height: 30px;"></div> 
            <?php } ?>

            <div class="thong-so-sp">
                <span class="the-thong-so">Mới</span>
                <span class="the-thong-so">Chính hãng</span>
            </div>
            
            <div class="day-the-sp">
                <div>
                    <strong class="gia-ban-sp" id="gia-ban-<?php echo $maSP; ?>"><?php echo $giaHienThi; ?>₫</strong>
                    <div class="khung-gia-cu">
                        <?php if($giaCuHienThi != $giaHienThi) { ?>
                            <span class="gia-cu-sp" id="gia-cu-<?php echo $maSP; ?>"><?php echo $giaCuHienThi; ?>₫</span>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

    <?php 
            } // Đóng vòng lặp while
        } else { 
            echo "<p style='text-align: center; width: 100%; grid-column: 1 / -1; padding: 50px 0;'>Không tìm thấy sản phẩm nào phù hợp với bộ lọc!</p>";
        } 
    ?>
</div>
 

<!-- -------Phần bài viết tượng trưng :-))------- -->
<div class="container khung-bai-viet">
    <div class="tieu-de-chuyen-muc">
        <h2 class="nhan-tieu-de">Bài viết mới</h2>
        <a href="#" class="nut-xem-tat-ca">Tất cả bài viết</a>
    </div>

    <div class="luoi-bai-viet">
        
        <div class="the-bai-viet">
            <a href="https://thegioidienthoai.net.vn/blogs/ung-dung/4-ung-dung-nghe-nhac-youtube-khong-quang-cao-tren-dien-thoai-android-va-iphone-ma-ban-nen-biet-ngay-4de25e">
                <div class="hinh-anh-bv">
                    <img src="https://images.unsplash.com/photo-1611162617474-5b21e879e113?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="App Youtube">
                </div>
                <div class="thong-tin-bv">
                    <span class="danh-muc-bv">ỨNG DỤNG</span>
                    <h3 class="ten-bv">4 ứng dụng nghe nhạc YouTube không quảng cáo trên điện thoại Android và iPhone</h3>
                    <p class="mo-ta-bv">Trải nghiệm nghe nhạc YouTube tắt màn hình mà không bị làm phiền bởi quảng cáo với các ứng dụng hoàn toàn miễn phí sau đây.</p>
                </div>
            </a>
        </div>

        <div class="the-bai-viet">
            <a href="https://thegioidienthoai.net.vn/blogs/tin-tuc-cong-nghe/bat-mi-nhung-diem-nang-cap-cua-oppo-reno8-series-truoc-ngay-ra-mat-tai-viet-nam-160444">
                <div class="hinh-anh-bv">
                    <img src="https://cdn.kiotvietweb.vn/merchant/fcde6ee8bf43c18ca64bb6ca403b0b5f/banner/1770628811/16614102418d6f0f4b73aafa7c0ae0d8325495dead.jpg" alt="Oppo Reno">
                </div>
                <div class="thong-tin-bv">
                    <span class="danh-muc-bv">TIN TỨC CÔNG NGHỆ</span>
                    <h3 class="ten-bv">Bật mí những điểm nâng cấp của OPPO Reno8 series trước ngày ra mắt tại Việt Nam</h3>
                    <p class="mo-ta-bv">Thế hệ Reno mới nhất mang đến thiết kế lột xác, camera chuyên nghiệp cùng hiệu năng vượt trội trong phân khúc cận cao cấp.</p>
                </div>
            </a>
        </div>

        <div class="the-bai-viet">
            <a href="https://thegioidienthoai.net.vn/blogs/thu-thuat/cach-cai-nut-home-ao-cho-iphone-12-12-pro-12-pro-max-don-gian-8d5034">
                <div class="hinh-anh-bv">
                    <img src="https://images.unsplash.com/photo-1510557880182-3d4d3cba35a5?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="iPhone Thủ thuật">
                </div>
                <div class="thong-tin-bv">
                    <span class="danh-muc-bv">THỦ THUẬT</span>
                    <h3 class="ten-bv">Cách cài nút home ảo cho iPhone 12, 12 Pro, 12 Pro Max đơn giản nhất</h3>
                    <p class="mo-ta-bv">AssistiveTouch là một tính năng cực kỳ hữu ích giúp bảo vệ phím cứng vật lý và thao tác nhanh chóng hơn trên màn hình.</p>
                </div>
            </a>
        </div>

        <div class="the-bai-viet">
            <a href="https://thegioidienthoai.net.vn/blogs/tin-tuc-cong-nghe/ky-vong-iphone-14-concept-thay-doi-thiet-ke-thanh-man-hinh-duc-lo-camera-do-phan-giai-48-mp-co-van-tay-trong-man-hinh-f1c1cb">
                <div class="hinh-anh-bv">
                    <img src="https://images.unsplash.com/photo-1556656793-08538906a9f8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="iPhone 14 Concept">
                </div>
                <div class="thong-tin-bv">
                    <span class="danh-muc-bv">TIN TỨC CÔNG NGHỆ</span>
                    <h3 class="ten-bv">Kỳ vọng iPhone 14 Concept: Thay đổi thiết kế màn hình đục lỗ, camera nâng cấp mạnh</h3>
                    <p class="mo-ta-bv">Những tin đồn mới nhất về siêu phẩm nhà Apple năm nay, hứa hẹn một sự lột xác hoàn toàn về mặt thiết kế mặt trước.</p>
                </div>
            </a>
        </div>

    </div>
</div>
<!-- ---- hết phần bài viết công nghệ tượng trưng---- -->


    <script src="assets/script.js"></script>
</body>
</html>