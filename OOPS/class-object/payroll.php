<?php

// 👤 Employee Class
class Employee {
    public $id;
    public $name;
    public $designation;
    public $department;
}

// 🏢 Department Class
class Department {
    public $name;
}

// 📝 LeaveRequest Class
class LeaveRequest {
    public $employee;
    public $leaveType;
    public $status;
}

// 💰 Payroll Class (Uses Employee, Department, LeaveRequest)
class Payroll {
    public $employee;
    public $month;
    public $netSalary;
    public $leavesTaken = [];

    // Calculate salary based on leaves
    public function calculateSalary() {
        $deduction = count($this->leavesTaken) * 1000; // ₹1000 per leave
        return $this->netSalary - $deduction;
    }

    // Generate salary slip
    public function generateSlip() {
        $employeeName = $this->employee->name;
        $departmentName = $this->employee->department->name;
        $salary = $this->calculateSalary();
        $leaves = count($this->leavesTaken);

        return "Salary Slip for $employeeName (Dept: $departmentName) for $this->month<br>" .
               "Leaves Taken: $leaves<br>" .
               "Net Salary: ₹$salary";
    }
}

// ======================= Usage Example =======================

// Create Department Object
$itDepartment = new Department();
$itDepartment->name = "IT Department";

// Create Employee Object
$employee1 = new Employee();
$employee1->id = 101;
$employee1->name = "Parth Khunt";
$employee1->designation = "Laravel Developer";
$employee1->department = $itDepartment;

// Create Leave Requests
$leave1 = new LeaveRequest();
$leave1->employee = $employee1;
$leave1->leaveType = "Sick Leave";
$leave1->status = "Approved";

$leave2 = new LeaveRequest();
$leave2->employee = $employee1;
$leave2->leaveType = "Casual Leave";
$leave2->status = "Approved";

$leavesTaken = [$leave1, $leave2];

// Create Payroll Object
$payroll1 = new Payroll();
$payroll1->employee = $employee1;
$payroll1->month = "January 2026";
$payroll1->netSalary = 65000;
$payroll1->leavesTaken = $leavesTaken;

// Generate Salary Slip
echo $payroll1->generateSlip();
