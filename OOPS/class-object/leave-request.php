<?php 

// Define LeaveRequest class
class LeaveRequest {
    public $requestId;       // Leave Request ID
    public $employeeName;    // Name of the employee
    public $leaveType;       // Type of leave (e.g., Annual, Sick)
    public $startDate;       // Leave start date
    public $endDate;         // Leave end date
    public $reason;          // Reason for leave
    public $status;          // Leave status (Pending, Approved, Rejected)

    // Constructor to initialize leave request details
    public function __construct($requestId, $employeeName, $leaveType, $startDate, $endDate, $reason, $status) {
        $this->requestId = $requestId;
        $this->employeeName = $employeeName;
        $this->leaveType = $leaveType;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->reason = $reason;
        $this->status = $status;
    }

    // Method to get leave request details in a formatted string
    public function getDetails() {
        return "Request ID: " . $this->requestId . "<br>" .
               "Employee Name: " . $this->employeeName . "<br>" .
               "Leave Type: " . $this->leaveType . "<br>" .
               "Start Date: " . $this->startDate . "<br>" .
               "End Date: " . $this->endDate . "<br>" .
               "Reason: " . $this->reason . "<br>" .
               "Status: " . $this->status . "<br><br>"; // extra <br> to separate multiple requests
    }
}

// Create first leave request
$firstLeaveRequest = new LeaveRequest(1, "Alice Johnson", "Annual Leave", "2024-07-01", "2024-07-10", "Family Vacation", "Pending");
echo $firstLeaveRequest->getDetails();   

// Create second leave request
$secondLeaveRequest = new LeaveRequest(2, "Bob Smith", "Sick Leave", "2024-06-15", "2024-06-20", "Medical Treatment", "Approved");
echo $secondLeaveRequest->getDetails();  

?>
