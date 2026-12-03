<?php
$chieuDai="";
$chieuRong="";
$dienTich="";
if (isset($_POST["tinh_dien_tich"])) {
    $chieuDai = $_POST["chieu_dai"];
    $chieuRong = $_POST["chieu_rong"];
    $dienTich = $chieuDai * $chieuRong;
    echo "<h2>Diện tích hình chữ nhật là: $dienTich  </h2>";
    // if($dienTich > 90) {
    //     echo "<p>Bạn thật xuất sắc</p>";
    // } elseif($dienTich > 80) {
    //     echo "<p>Bạn thật giỏi</p>";
    // } elseif ($dienTich > 70) {
    //     echo "<p>Bạn thật khá</p>";
    // } elseif ($dienTich > 60) {
    //     echo "<p>Bạn thật trung bình</p>";
    // } else {
    //     echo "<p>Bạn thật yếu</p>";
    // }

    switch (true) {
        case ($dienTich > 90):
            echo "<p>Bạn thật xuất sắc</p>";
            break;
        case ($dienTich > 80):
            echo "<p>Bạn thật giỏi</p>";
            break;
        case ($dienTich > 70):
            echo "<p>Bạn thật khá</p>";
            break;
        case ($dienTich > 60):
            echo "<p>Bạn thật trung bình</p>";
            break;
        default:
            echo "<p>Bạn thật yếu</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

</head>
<body>

    <form action="hinhchunhat.php" method="post">
        <label for="chieu_dai">Chiều dài:</label>
        <input type="number" id="chieu_dai" name="chieu_dai" required>
        <br>
        <label for="chieu_rong">Chiều rộng:</label>
        <input type="number" id="chieu_rong" name="chieu_rong" required>
        <br>
        <label for="dien_tich">Diện tích:</label>
        <input type="number" id="dien_tich" name="dien_tich" value="<?php echo $dienTich; ?>" readonly>
        <br>
        <button type="submit" name="tinh_dien_tich">Tính diện tích</button>
        <!-- <p name="ket_qua">Kết quả: <?php echo $dienTich; ?></p> -->
    </form>
</body>
</html>