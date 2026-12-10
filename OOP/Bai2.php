<?php
class Student{
    public function __construct(
        public string $id,
        public string $name,
        public int $age){

        if ($age < 0) {
            throw new invalidArgumentException("Age cannot be negative.");
        }
    }
}

$student1 = new Student("S001", "Nguyen Van A", 20);
echo "Student ID: " . $student1->id . ", Name: " . $student1->name . ", Age: " . $student1->age;
?>