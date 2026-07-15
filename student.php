<?php

class Student {

    private $name;
    private $email;
    private $age;


    public function __construct($name, $email, $age) {
        $this->name = $name;
        $this->email = $email;
        $this->age = $age;
    }


    public function displayInfo() {
        echo "<h3> بيانات الطالب:</h3>";
        echo " <strong>الاسم:</strong> " . $this->name . "<br>";
        echo " <strong>البريد الإلكتروني:</strong> " . $this->email . "<br>";
        echo " <strong>العمر:</strong> " . $this->age . " سنة<br>";
        echo "------------------------------------<br>";
    }
}


$student1 = new Student("أحمد المنصور", "ahmed@example.com", 21);


$student2 = new Student("سارة الشريف", "sara@example.com", 20);


$student1->displayInfo();
$student2->displayInfo();

?>