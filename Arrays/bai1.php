<?php
// $student = [
//     "name" => "Minh",
//     "age" => 20,
//     "class" => "PNV28A"
// ];

// foreach ($student as $key => $value) {
//     echo "<p>$key: $value</p>";
// }

// echo $student["age"];



// $students = [
//     ["Minh", 20],
//     ["Nam", 21],
//     ["An", 19]
// ];

// echo $students[0][1];

// $colors = array("red", "green", "blue");
// foreach ($colors as $color) {
//     echo "<span style='color: $color;'>$color</span><br>";
// }


// $courses = array(
//     "frontend" => array(
//                     "title" => "Lập trình Frontend",
//                     "fee" => 5000000
//     ),

//     "php-mysql" => array(
//                     "title" => "Lập trình PHP & MySQL",
//                     "fee" => 6000000
//     )
// );

// foreach($courses as $key => $value) {
//     echo "{$key} <br>";
//     echo "Tên khóa học: {$value['title']} <br>";
//     echo "Học phí: {$value['fee']} <br>";
// }


// $products = array(
//     "product1" => array(
//         "name" => "Áo dài theo họa tiết vtc",
//         "price" => 122000,
//         "image" => "https://bizweb.dktcdn.net/100/236/196/products/eb7891d01566a038f9774.jpg?v=1748498249450"
//     ),
//     "product2" => array(
//         "name" => "Áo dài truyền thống",
//         "price" => 400000,
//         "image" => "https://product.hstatic.net/200000037048/product/d824__1__455d374400de432084c083923c82860d.png"
//     ),
//     "product3" => array(
//         "name" => "Áo dài",
//         "price" => 350000,
//         "image" => "https://bizweb.dktcdn.net/100/236/196/products/fa550d4f-2f36-4c49-a436-99c91f623960.jpg?v=1744702572433"
//     ),
//     "product4" => array(
//         "name" => "Áo dài hiện đại",
//         "price" => 564000,
//         "image" => "https://bizweb.dktcdn.net/thumb/1024x1024/100/415/253/products/msg-1002120365857-119.jpg?v=1706088093717"
//     )
// );

// $tenSanPham = isset($_POST['name']) && is_string($_POST['name'])
//     ? trim($_POST['name'])
//     : '';
// $giaSanPham = isset($_POST['price']) && is_string($_POST['price'])
//     ? trim($_POST['price'])
//     : '';
// $anhSanPham = isset($_POST['image']) && is_string($_POST['image'])
//     ? trim($_POST['image'])
//     : '';
// $thongBao = '';
// $loi = '';

// if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['them_san_pham'])) {
//     $schemeAnh = strtolower((string) parse_url($anhSanPham, PHP_URL_SCHEME));

//     if ($tenSanPham === '') {
//         $loi = 'Vui lòng nhập tên sản phẩm.';
//     } elseif ($giaSanPham === '' || !is_numeric($giaSanPham) || (float) $giaSanPham < 0) {
//         $loi = 'Giá sản phẩm phải là số lớn hơn hoặc bằng 0.';
//     } elseif (!filter_var($anhSanPham, FILTER_VALIDATE_URL) || !in_array($schemeAnh, ['http', 'https'], true)) {
//         $loi = 'Vui lòng nhập URL hình ảnh hợp lệ (http hoặc https).';
//     } else {
//         $products['product' . (count($products) + 1)] = array(
//             'name' => $tenSanPham,
//             'price' => (float) $giaSanPham,
//             'image' => $anhSanPham
//         );
//         $thongBao = 'Đã thêm sản phẩm thành công.';
//         $tenSanPham = '';
//         $giaSanPham = '';
//         $anhSanPham = '';
//     }
// }


// function sapxep($array){
//     sort($array);
//     return $array;
// }

function Search($array, $value){
    return (array_search($value, $array));

}

$array = array (
    "PHP",
    "HTML",
    "CSS",
    "JS",
    "SQL"
);
$value = "HTML";
print_r(Search($array, $value));
?>