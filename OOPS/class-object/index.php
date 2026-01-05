<?php 

// Define Employee class
class Employee {
    public $employeeId;       // Employee ID
    public $employeeName;     // Employee Name
    public $designation;      // Employee Designation / Job Title

    // Method to return employee details as a formatted string
    public function getDetails() {
        return "ID: " . $this->employeeId . "<br>" .
               "Name: " . $this->employeeName . "<br>" .
               "Designation: " . $this->designation . "<br><br>"; // extra <br> to separate employees
    }
}

// Create first Employee object
$firstEmployee = new Employee();
$firstEmployee->employeeId = 101;
$firstEmployee->employeeName = "Parth Khunt";
$firstEmployee->designation = "Laravel Developer";

// Display first employee
echo $firstEmployee->getDetails();

// Create second Employee object
$secondEmployee = new Employee();
$secondEmployee->employeeId = 102;
$secondEmployee->employeeName = "John Doe";
$secondEmployee->designation = "Python Developer";

// Display second employee
echo $secondEmployee->getDetails();

?>
