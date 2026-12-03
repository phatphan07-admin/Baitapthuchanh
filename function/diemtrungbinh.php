<?php include 'diemtrungbinh2.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính điểm trung bình</title>
</head>
<body>
    <h2>BẢNG ĐIỂM HỌC SINH</h2>

    <form id="form-diem" method="post">
        <label>Điểm HK1:</label>
        <input type="number" name="diem1" min="<?= $diemMin ?>" max="<?= $diemMax ?>" step="<?= $diemStep ?>" value="<?= htmlspecialchars($diem1) ?>" required>
        <br><br>

        <label>Điểm HK2:</label>
        <input type="number" name="diem2" min="<?= $diemMin ?>" max="<?= $diemMax ?>" step="<?= $diemStep ?>" value="<?= htmlspecialchars($diem2) ?>" required>
        <br><br>

        <div id="khung-hk3" style="<?= $hienHK3 ? '' : 'display: none;' ?>">
            <label>Điểm HK3 (dùng cho Năm 2):</label>
            <input type="number" id="diem3" name="diem3" min="<?= $diemMin ?>" max="<?= $diemMax ?>" step="<?= $diemStep ?>" value="<?= htmlspecialchars($diem3) ?>" <?= $hienHK3 ? 'required' : '' ?>>
            <br><br>
        </div>

        <label>Năm học:</label>
        <select id="namhoc" name="namhoc" onchange="this.form.submit()">
            <option value="1" <?= $namhoc == '1' ? 'selected' : '' ?>>Năm 1</option>
            <option value="2" <?= $namhoc == '2' ? 'selected' : '' ?>>Năm 2</option>
        </select>
        <br><br>

        <label>Điểm trung bình:</label>
        <input type="text" value="<?= $dtb !== '' ? number_format($dtb, 2) : '' ?>" readonly>
        <br><br>

        <button type="submit" name="tinh">Tính điểm</button>
    </form>

    <?php if ($nhanxet !== ''): ?>
        <p>Nhận xét: <?= htmlspecialchars($nhanxet) ?></p>
    <?php endif; ?>
    <?php if ($loi !== ''): ?>
        <p><?= htmlspecialchars($loi) ?></p>
    <?php endif; ?>
</body>
</html>