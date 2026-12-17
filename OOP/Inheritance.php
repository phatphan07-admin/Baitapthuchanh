<?php
class Person {
    protected string $name;
    protected int $age;

    public function __construct(string $name, int $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function showinfo(): void {
        echo "Họ và tên: " . $this->name . "<br>";
        echo "Tuổi: " . $this->age . "<br>";

    }
    }
class Student extends Person {
    private string $studentId;

    public function __construct(string $name, int $age, string $studentId) {
        parent::__construct($name, $age);
        $this->studentId = $studentId;
    }

    public function showinfo(): void {
        parent::showinfo();
        echo "Mã sinh viên: " . $this->studentId . "<br>";
    }
}

$student = new Student("Phan Xuân Phát", 20, "S001");
$student->showinfo();

?>