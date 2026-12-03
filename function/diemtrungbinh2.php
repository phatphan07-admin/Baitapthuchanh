
<?php
$diem1 = $_POST['diem1'] ?? '';
$diem2 = $_POST['diem2'] ?? '';
$diem3 = $_POST['diem3'] ?? '';
$namhoc = $_POST['namhoc'] ?? '1';

$diemMin = 0;
$diemMax = 10;
$diemStep = '0.1';
$hienHK3 = $namhoc === '2';

if (!$hienHK3) {
    $diem3 = '';
}

$dtb = '';
$nhanxet = '';
$loi = '';

// Kiểm tra khi nhấn nút tính
if (isset($_POST['tinh'])) {

    // Validate năm học
    if (!in_array($namhoc, ['1', '2'], true)) {
        $loi = 'Năm học không hợp lệ.';
    }

    // Validate điểm HK1
    elseif ($diem1 === '' || !is_numeric($diem1)
        || $diem1 < 0 || $diem1 > 10) {
        $loi = 'Điểm HK1 phải là số từ 0 đến 10.';
    }

    // Validate điểm HK2
    elseif ($diem2 === '' || !is_numeric($diem2)
        || $diem2 < 0 || $diem2 > 10) {
        $loi = 'Điểm HK2 phải là số từ 0 đến 10.';
    }

    // Nếu học năm 2 thì kiểm tra HK3
    elseif ($namhoc == '2' &&
        ($diem3 === '' || !is_numeric($diem3)
        || $diem3 < 0 || $diem3 > 10)) {
        $loi = 'Điểm HK3 phải là số từ 0 đến 10.';
    }

    // Nếu không có lỗi thì tính điểm
    else {
        if ($namhoc == '1') {
            $dtb = ($diem1 + $diem2) / 2;
        } else {
            $dtb = ($diem1 + $diem2 + $diem3) / 3;
        }

        // Xếp loại
        if ($dtb >= 9) {
            $nhanxet = 'Xuất sắc';
        } elseif ($dtb >= 8) {
            $nhanxet = 'Giỏi';
        } elseif ($dtb >= 6.5) {
            $nhanxet = 'Khá';
        } elseif ($dtb >= 5) {
            $nhanxet = 'Trung bình';
        } else {
            $nhanxet = 'Dưới trung bình';
        }
    }
}
?>
