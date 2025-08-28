<?php
class Student {
    private string $studentName;
    private array $studentCourses = [];
    private float $courseFee = 1450;

    public function __construct(string $studentName){ 
        $this->studentName = $studentName;
    }
    public function addCourse(string $courseName) {
        if(!in_array($courseName, $this->studentCourses)){
            $this->studentCourses[] = $courseName; 
            echo "Course '{$courseName}' added successfully.<br>"; 
        } else 
            { echo "Course '{$courseName}' is already added.<br>"; }
    } 

    
    public function deleteCourse(string $courseName) {
        $key = array_search($courseName, $this->studentCourses); 

        if ($key !== false) { 
            unset($this->studentCourses[$key]);
            $this->studentCourses = array_values($this->studentCourses);}
    }

    public function getStudentEnrollmentFee (): float {
        return count($this->studentCourses) * ($this->courseFee);
    }

    public function listStudentCourses(){
         echo "Courses enrolled by {$this->studentName}:<br>";
        foreach ($this->studentCourses as $course) {
            echo "- {$course}<br>";}
    }

}

$student = new Student("Ysabella");
$student->addCourse("Software Engineering");
$student->addCourse("Computer Networks");
$student->addCourse("Data Analysis");
$student->deleteCourse("Computer Networks");

echo "<br> <br>";
$student->listStudentCourses();
echo "Total Enrollment Fee: ₱" . $student->getStudentEnrollmentFee() . "<br>";

?>

