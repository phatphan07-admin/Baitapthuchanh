<?php
class xe {
    public $mau;
    public $tocdo;

    public function chay() {
        echo "Xe đang chạy với tốc độ: " . $this->tocdo . " km/h";
    }
}

$xe1 = new xe();
$xe1->mau = "Đỏ";
$xe1->tocdo = 100;

$xe1->chay(); // dòng 16 có thể thay cho dòng 15.
// echo "Xe màu: " . $xe1->mau . ", Tốc độ: " . $xe1->tocdo . " km/h";
?>