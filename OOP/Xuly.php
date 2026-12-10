<?php
class Student {
    public $name;
    public $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function showInfo() {
        echo "<div class=\"card p-3 shadow-sm\">";
        echo "<h5 class=\"text-primary\">Thông tin sinh viên</h5>";
        echo "<p><strong>Tên:</strong> " . htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p><strong>Tuổi:</strong> " . htmlspecialchars((string) $this->age, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "</div>";
    }
}
?>