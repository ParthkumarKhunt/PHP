<?php

// Define Department class
class Department {
    public $departmentId;   // Department ID
    public $departmentName; // Department Name

    // Method to set department details
    public function setDetails($id, $name) {
        $this->departmentId = $id;
        $this->departmentName = $name;
    }

    // Method to get department details
    public function getDetails() {
        return "Department ID: " . $this->departmentId . "<br>" .
               "Department Name: " . $this->departmentName . "<br>";
    }
}

// Create IT Department object
$itDepartment = new Department();
$itDepartment->setDetails("IT001", "IT Department");
echo $itDepartment->getDetails();

echo "<br>"; // Separator for better readability

// Create Sales Department object
$salesDepartment = new Department();
$salesDepartment->setDetails("SL001", "Sales Department");
echo $salesDepartment->getDetails();

?>
