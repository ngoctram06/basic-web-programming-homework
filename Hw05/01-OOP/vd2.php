
<?php
class Student {
    public function __construct(
        public String $id,
        public String $name,
        public int $age
    ) {
        if ($this->age < 0) {
            throw new Exception("Age must be a positive number");
        }
    }
}

$student1 = new Student("SV001", "Nguyen Van A", 20);

echo "Sinh vien co ma: " . $student1->id .
     " va ten: " . $student1->name .
     " va tuoi: " . $student1->age;

echo "<br>";

$student2 = new Student("SV002", "Nguyen Van B", 15);

echo "Sinh vien co ma: " . $student2->id .
     " va ten: " . $student2->name .
     " va tuoi: " . $student2->age;
?>
