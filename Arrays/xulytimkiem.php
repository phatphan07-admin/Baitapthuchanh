<?php
$arr = array("phat", "minh", "nam", "an", "hieu");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search = $_POST["search"];
    $found = false;
    foreach ($arr as $value) {
        if (in_array($search, $arr)) {
           echo "tìm thấy: " . $search;
            $found = true;
            break;
        }
    }
    if (!$found) {
        echo "không tìm thấy: " . $search;
    }}
?>
