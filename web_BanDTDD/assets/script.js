// ========================================================
// CÁC HÀM TOÀN CỤC 
// ========================================================

// Hàm định dạng tiền tệ
function formatTienVN(soTien) {
    return new Intl.NumberFormat('vi-VN').format(soTien) + '₫';
}

// Đổi giá sản phẩm ngoài trang chủ khi chọn dung lượng mini
function doiGiaNgoaiTrangChu(nutBam, idTheSanPham) {
    let theSP = document.getElementById(idTheSanPham);
    let cacNut = theSP.querySelectorAll('.nut-dl-mini');
    cacNut.forEach(nut => nut.classList.remove('active'));
    nutBam.classList.add('active');

    let giaMoi = nutBam.getAttribute('data-gia');
    let giaGocMoi = nutBam.getAttribute('data-giagoc');
    let idSo = idTheSanPham.split('-')[2];
    let theHienThiGia = document.getElementById('gia-ban-' + idSo);
    let theHienThiGiaGoc = document.getElementById('gia-cu-' + idSo);

    if (theHienThiGia) theHienThiGia.innerText = formatTienVN(giaMoi);
    if (theHienThiGiaGoc) {
        if (parseInt(giaGocMoi) > parseInt(giaMoi)) {
            theHienThiGiaGoc.style.display = 'inline-block';
            theHienThiGiaGoc.innerText = formatTienVN(giaGocMoi);
        } else {
            theHienThiGiaGoc.style.display = 'none';
        }
    }
}

// Chọn màu sắc và đổi ảnh chính (Trang chi tiết)
function chonMauVaDoiAnh(element) {
    let dsNut = document.querySelectorAll('.nut-mau');
    dsNut.forEach(btn => btn.classList.remove('active'));
    element.classList.add('active');

    let duongDanAnhMoi = element.getAttribute('data-img');
    let anhChinh = document.getElementById('anh-chinh-sp');
    if (anhChinh && duongDanAnhMoi && duongDanAnhMoi.trim() !== "") {
        anhChinh.src = duongDanAnhMoi;
    }

    if (typeof chonThuocTinh === "function") {
        chonThuocTinh('mau', element.getAttribute('data-giatri'), element);
    }
}

// Xác nhận địa chỉ và lưu vào localStorage
function xuLyXacNhanDiaChi() {
    try {
        const soNha = document.getElementById('txtSoNha').value.trim();
        const cacBuoc = document.querySelectorAll('.step');
        if (!cacBuoc || cacBuoc.length < 2) return;

        const tenTinhFull = cacBuoc[0].querySelector('strong').innerText;
        const tenPhuong = cacBuoc[1].querySelector('strong').innerText;
        const tenTinh = tenTinhFull.replace("Tỉnh ", "").replace("Thành phố ", "TP. ");

        let diaChiHoanChinh = soNha ? `${soNha}, ${tenPhuong}, ${tenTinh}` : `${tenPhuong}, ${tenTinh}`;
        localStorage.setItem('diaChiKhachHang', diaChiHoanChinh);

        const nutHeader = document.getElementById("btnMoModalDiaChi");
        if (nutHeader) nutHeader.innerHTML = `${diaChiHoanChinh} <i class="fa-solid fa-location-dot"></i>`;
        
        const modal = document.getElementById("modalDiaChi");
        if (modal) modal.style.display = "none";
    } catch (err) {
        console.error("Lỗi xác nhận địa chỉ: ", err);
    }
}

//  Xử lý logic chọn thuộc tính (Trang chi tiết)
// Hàm này chạy mỗi khi khách bấm chọn Dung Lượng hoặc Màu Sắc
function chonThuocTinh(loai, giaTri, element) {
    if(element.disabled) return; // Nếu nút bị mờ thì không cho bấm

    // 1. Đổi giao diện nút bấm (bỏ chọn cái cũ, chọn cái mới)
    let cha = element.parentNode;
    let cacNut = cha.children;
    for(let i=0; i<cacNut.length; i++) {
        cacNut[i].classList.remove('active');
    }
    element.classList.add('active');

    // 2. Cập nhật biến đang chọn
    if (loai === 'dungluong') {
        dangChonDL = giaTri;
        capNhatMauSacTheoDungLuong(); // KIỂM TRA MÀU KHI ĐỔI DUNG LƯỢNG
    } else if (loai === 'mau') {
        dangChonMau = giaTri;
        // Đổi hình ảnh sản phẩm nếu có
        let anhMoi = element.getAttribute('data-img');
        if (anhMoi && anhMoi !== "") {
            document.getElementById('anh-chinh-sp').src = anhMoi;
        }
    }

    // 3. Tìm phiên bản khớp với cả Dung lượng và Màu sắc vừa chọn
    capNhatGiaVaKho();
}

// Hàm kiểm tra và LÀM MỜ NÚT MÀU

function capNhatMauSacTheoDungLuong() {
    // Tìm các màu CÓ TỒN TẠI VÀ CÒN HÀNG của dung lượng đang chọn
    let mauCoHang = mangPhienBan
        .filter(pb => pb.DungLuong === dangChonDL && parseInt(pb.SoLuongTon) > 0)
        .map(pb => pb.MauSac);

    let tatCaNutMau = document.querySelectorAll('.nut-mau');
    
    tatCaNutMau.forEach(nutMau => {
        let tenMau = nutMau.getAttribute('data-mau');
        
        // Chèn class "het-hang" vào những màu không có hoặc hết hàng
        if (mauCoHang.includes(tenMau)) {
            // Còn hàng: Bỏ class mờ, cho bấm
            nutMau.classList.remove('het-hang'); 
            nutMau.style.pointerEvents = 'auto'; // Cho phép click
            nutMau.style.opacity = '1';          // Sáng rõ lại
        } else {
            // Hết hàng 
            nutMau.classList.add('het-hang'); 
            nutMau.style.pointerEvents = 'none'; // Cấm click vào nút này
            nutMau.style.opacity = '0.3';        // Làm mờ đi
            nutMau.classList.remove('active');   // Bỏ viền đỏ nếu đang được chọn
        }
    });

    // Xử lý trường hợp khách đang chọn màu A, nhưng khi đổi dung lượng màu A lại hết hàng
    let mauHienTaiConHopLe = document.querySelector('.nut-mau.active');
    if (!mauHienTaiConHopLe) {
        dangChonMau = ""; // Reset biến dangChonMau để hàm capNhatGiaVaKho báo lỗi "Vui lòng chọn màu"
    }
}


function capNhatGiaVaKho() {
    let phienBan = mangPhienBan.find(pb => pb.DungLuong === dangChonDL && pb.MauSac === dangChonMau);
    
    let theGiaKM = document.getElementById('hien-thi-gia-km');
    let theGiaGoc = document.getElementById('hien-thi-gia-goc');
    let theTonKho = document.getElementById('hien-thi-ton-kho');
    let theCanhBao = document.getElementById('bao-het-hang');
    let inputMaPB = document.getElementById('input-ma-phien-ban');
    
    let nutMuaNgay = document.querySelector('.nut-mua-ngay');
    let nutThemGio = document.querySelector('.nut-them-gio');

    if (phienBan) {
        // CẬP NHẬT GIÁ
        theGiaKM.innerText = parseInt(phienBan.GiaKhuyenMai).toLocaleString('vi-VN') + '₫';
        if (parseInt(phienBan.GiaGoc) > parseInt(phienBan.GiaKhuyenMai)) {
            theGiaGoc.innerText = parseInt(phienBan.GiaGoc).toLocaleString('vi-VN') + '₫';
            theGiaGoc.style.display = 'inline-block';
        } else {
            theGiaGoc.style.display = 'none';
        }

        // CẬP NHẬT KHO & MÃ PHIÊN BẢN
        inputMaPB.value = phienBan.MaPhienBan;
        
        if (parseInt(phienBan.SoLuongTon) > 0) {
            theTonKho.innerHTML = `Còn hàng`;
            theTonKho.parentNode.style.display = 'block';
            theCanhBao.style.display = 'none';
            // Mở khóa nút mua
            nutMuaNgay.disabled = false;
            nutThemGio.disabled = false;
            nutMuaNgay.style.opacity = '1';
            nutThemGio.style.opacity = '1';
        } 
    } else {
        // CHỌN MÀU TRƯỚC THÌ- HẾT HÀNG
        theGiaKM.innerText = "Liên hệ:  1900 232 460 (mua hàng)";
        theGiaGoc.style.display = 'none';
        theTonKho.parentNode.style.display = 'none';
        theCanhBao.style.display = 'block';
        
        if(dangChonMau === "") {
             theCanhBao.innerText = "Hết hàng.";
             theCanhBao.style.color = "#ff9800"; // Màu cam cảnh báo
        } else {
             theCanhBao.innerText = "Phiên bản này đã hết hàng.";
             theCanhBao.style.color = "red";
        }

        inputMaPB.value = "0"; // Gắn mã 0 để PHP biết là lỗi
        
        // Khóa nút mua
        nutMuaNgay.disabled = true;
        nutThemGio.disabled = true;
        nutMuaNgay.style.opacity = '0.5';
        nutThemGio.style.opacity = '0.5';
    }
}

// Bật chạy ngay khi vừa load trang để làm mờ các nút không hợp lệ từ đầu
window.onload = function() {
    capNhatMauSacTheoDungLuong();
    capNhatGiaVaKho();
};
// ========================================================
//CÁC SỰ KIỆN TỰ ĐỘNG CHẠY (DOMContentLoaded)
// ========================================================
document.addEventListener('DOMContentLoaded', function () {

    // --- 1. HIỂN THỊ ĐỊA CHỈ ĐÃ LƯU ---
    const diaChiDaLuu = localStorage.getItem('diaChiKhachHang');
    const nutHeader = document.getElementById("btnMoModalDiaChi");
    if (diaChiDaLuu && nutHeader) {
        nutHeader.innerHTML = `${diaChiDaLuu} <i class="fa-solid fa-location-dot"></i>`;
    }

    // --- 2. XỬ LÝ MODAL ĐỊA CHỈ ---
    const modalDiaChi = document.getElementById("modalDiaChi");
    const btnMoModalDC = document.getElementById("btnMoModalDiaChi");
    const btnDongModalDC = document.getElementById("btnDongModalDiaChi");

    if (btnMoModalDC) btnMoModalDC.onclick = (e) => { e.preventDefault(); modalDiaChi.style.display = "flex"; }
    if (btnDongModalDC) btnDongModalDC.onclick = () => { modalDiaChi.style.display = "none"; }

    // --- 3. XỬ LÝ CHỌN TỈNH/PHƯỜNG ---
    const listContainer = document.querySelector('.province-list');
    const steps = document.querySelectorAll('.step');
    const htmlDanhSachTinh = `<li><strong>Thành phố Hồ Chí Minh</strong></li><li><strong>Tỉnh An Giang</strong></li><li><strong>Thành phố Cần Thơ</strong></li>`;

    if (listContainer && steps.length >= 2) {
        const step1 = steps[0]; const step2 = steps[1];
        const originalStep1HTML = step1.innerHTML; const originalStep2HTML = step2.innerHTML;

        listContainer.addEventListener('click', function (e) {
            e.stopImmediatePropagation();
            const li = e.target.closest('li');
            if (!li) return;

            if (step1.classList.contains('active-step')) {
                const tenTinh = li.querySelector('strong').innerText;
                step1.className = 'step completed-step';
                step1.innerHTML = `<strong style="display:block; font-size:15px; color:#333;">${tenTinh}</strong>`;
                step2.className = 'step active-step';
                step2.innerHTML = `<strong style="display:block; font-size:15px; color:#333;">Chọn Phường/Xã</strong>`;

                if (tenTinh.includes("An Giang")) {
                    listContainer.innerHTML = `<li class="item-phuong"><strong>Phường Bình Đức</strong><span>Long Xuyên</span></li><li class="item-phuong"><strong>Phường Châu Đốc</strong><span>Châu Đốc</span></li>`;
                } else if (tenTinh.includes("Hồ Chí Minh")) {
                    listContainer.innerHTML = `<li class="item-phuong"><strong>Phường An Đông</strong><span>Quận 5</span></li>`;
                }
                document.getElementById('btnResetDiaChi').style.display = 'block';
            } else {
                if (!li.classList.contains('item-phuong')) return;
                step2.className = 'step completed-step';
                step2.innerHTML = `<strong style="display:block; font-size:15px; color:#333;">${li.querySelector('strong').innerText}</strong>`;
                listContainer.style.setProperty('display', 'none', 'important');
                document.getElementById('formSoNha').style.display = 'block';
            }
        });

        const btnResetDC = document.getElementById('btnResetDiaChi');
        if (btnResetDC) {
            btnResetDC.onclick = function (e) {
                e.preventDefault();
                step1.className = 'step active-step'; step1.innerHTML = originalStep1HTML;
                step2.className = 'step'; step2.innerHTML = originalStep2HTML;
                listContainer.style.display = 'block'; listContainer.innerHTML = htmlDanhSachTinh;
                document.getElementById('formSoNha').style.display = 'none';
                this.style.display = 'none';
            };
        }
    }

// ==========================================
// XỬ LÝ ẨN/HIỆN BỘ LỌC
// ==========================================
  
    const btnToggleLoc = document.getElementById('btnMoBoLoc');
    const btnDongLoc   = document.getElementById('btnDongBoLoc');
    const khungLoc     = document.getElementById('khungBoLocHienTai');

    if (btnToggleLoc && khungLoc) {
        const toggleFilter = () => {
            khungLoc.classList.toggle('is-show');
            btnToggleLoc.classList.toggle('active');
        };
        btnToggleLoc.addEventListener('click', toggleFilter);
        if (btnDongLoc) {
            btnDongLoc.addEventListener('click', () => {
                khungLoc.classList.remove('is-show');
                btnToggleLoc.classList.remove('active');
            });
        }
    }



    // --- THANH TRƯỢT GIÁ KÉP ---
    const truotTrai = document.getElementById('truotTrai');
    const truotPhai = document.getElementById('truotPhai');
    const thanhTruotMau = document.getElementById('thanhTruotMau');
    const oGiaTu = document.getElementById('giaTu');
    const oGiaDen = document.getElementById('giaDen');
    const maxGia = 65000000;

    function capNhatThanhTruot() {
        let valTrai = parseInt(truotTrai.value);
        let valPhai = parseInt(truotPhai.value);
        if (valTrai >= valPhai - 500000) {
            if (this === truotTrai) truotTrai.value = valPhai - 500000;
            else truotPhai.value = valTrai + 500000;
        }
        if (oGiaTu) oGiaTu.value = truotTrai.value > 0 ? truotTrai.value : '';
        if (oGiaDen) oGiaDen.value = truotPhai.value < maxGia ? truotPhai.value : '';
        if (thanhTruotMau) {
            thanhTruotMau.style.left = (truotTrai.value / maxGia) * 100 + '%';
            thanhTruotMau.style.right = 100 - (truotPhai.value / maxGia) * 100 + '%';
        }
    }

    if (truotTrai && truotPhai) {
        truotTrai.addEventListener('input', capNhatThanhTruot);
        truotPhai.addEventListener('input', capNhatThanhTruot);
        capNhatThanhTruot();
    }

    // --- BẤM RADIO 2 LẦN ĐỂ BỎ CHỌN ---
    document.querySelectorAll('.nhan-nut-loc input[type="radio"]').forEach(radio => {
        radio.dataset.checked = radio.checked ? 'true' : 'false';
        radio.addEventListener('click', function () {
            if (this.dataset.checked === 'true') {
                this.checked = false; this.dataset.checked = 'false';
            } else {
                document.querySelectorAll(`input[name="${this.name}"]`).forEach(r => r.dataset.checked = 'false');
                this.checked = true; this.dataset.checked = 'true';
            }
        });
    });

    // -- BANNER TRƯỢT TỰ ĐỘNG ---
    const track = document.getElementById('sliderTrack');
    if (track) {
        const slides = track.querySelectorAll('.slide');
        if (slides.length > 0) {
            let currentIndex = 0;
            let autoRun = setInterval(() => {
                currentIndex = (currentIndex + 1) % slides.length;
                track.style.transition = "transform 0.5s ease-in-out";
                track.style.transform = `translateX(-${currentIndex * 100}%)`;
            }, 3000);
        }
    }

}); // KẾT THÚC DOMContentLoaded