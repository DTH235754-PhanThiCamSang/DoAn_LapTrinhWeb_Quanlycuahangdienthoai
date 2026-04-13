<?php
session_start();

// CHỈ XÓA CÁC BIẾN LIÊN QUAN ĐẾN ĐĂNG NHẬP
unset($_SESSION['HoTen']);
unset($_SESSION['MaQuyen']);

//về trang chủ sau khi đăng xuất
header("Location: index.php");
exit();
?>