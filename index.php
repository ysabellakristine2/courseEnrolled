<?php
// make class for student simulation
// OMG sir I just realized I should've been using classes all this time im so sorry
class Student {
    private string $studentName;
    private array $studentCourses = []; // use array to store multiple courses
    private float $courseFee = 1450;

    // sir how did i survive barely using a constructor in my past activities??? this is so clean what the heck
    public function __construct(string $studentName){ // setting data type so that there's no confusion
        $this->studentName = $studentName;
    }

    //method to add courses to the student
    public function addCourse(string $courseName) {

        // in_array(needle, haystack) = PHP function that checks to see if this exists in an array, ! is for negation
        if(!in_array($courseName, $this->studentCourses)){
            $this->studentCourses[] = $courseName; 
            echo "Course '{$courseName}' added successfully.<br>"; 
        } else 
            { echo "Course '{$courseName}' is already added.<br>"; }
    } 

    
    public function deleteCourse(string $courseName) {
        //key is position of this course in the array or list
        $key = array_search($courseName, $this->studentCourses); 

        if ($key !== false) {  // use this instead of true since if the key is the first, it will fail
            // use unset to remove the course
            unset($this->studentCourses[$key]);
            
            /* but, unsetting will not fix the arrangement so I have to rearrange it using this
            array_values is a PHP function to reorganize the array */
            $this->studentCourses = array_values($this->studentCourses);}
    }

    // method to get total enrollment fee   
    public function getStudentEnrollmentFee (): float {
        return count($this->studentCourses) * ($this->courseFee);
    }

    // extra method to list courses
    public function listStudentCourses(){
         echo "Courses enrolled by {$this->studentName}:<br>";
        // use foreach to list all courses
        foreach ($this->studentCourses as $course) {
            echo "- {$course}<br>";}
    }

}

// Testing if it works:
$student = new Student("Ysabella");
$student->addCourse("Software Engineering");
$student->addCourse("Computer Networks");
$student->addCourse("Data Analysis");
$student->deleteCourse("Computer Networks");

echo "<br> <br>";
$student->listStudentCourses();
echo "Total Enrollment Fee: ₱" . $student->getStudentEnrollmentFee() . "<br>";

?>

