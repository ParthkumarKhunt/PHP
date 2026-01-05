# Class & Object Description

## 📌 What is a Class?

In application, a **class** represents a blueprint or structure of a business entity. It defines **what data an entity can have** and **what actions it can perform**, but it does not represent any real data by itself.

For example, in HRMS:

* Employee
* Department
* Leave Request
* Payroll

Each of these is designed as a **class** that describes the properties and behavior of that entity.

---

## 📌 What is an Object?

An **object** is a real instance of a class. It represents **actual data** stored and used in the system.

In HRMS:

* One specific employee (e.g., Employee ID 101)
* One leave request submitted by an employee
* One salary record for a month

Each of these is treated as an **object** created from its respective class.

---

## 📌 Class & Object Relationship in HRMS

* A **class** defines the structure (template)
* An **object** represents real-world data following that structure
* One class can create **multiple objects**

For example:

* Employee → Class
* Parth, Rohit, Amit → Objects of Employee class

---

## 📌 HRMS Real-World Mapping

| HRMS Module | Class Purpose                | Object Meaning         |
| ----------- | ---------------------------- | ---------------------- |
| Employee    | Defines employee details     | A real employee record |
| Department  | Defines department structure | IT or HR department    |
| Leave       | Defines leave rules          | Employee leave request |
| Payroll     | Defines salary structure     | Monthly salary slip    |
| Attendance  | Defines attendance logic     | Daily attendance entry |

---

## 📌 Interview-Ready Explanation

> "In our HRMS application, entities such as Employee, Leave, and Payroll are designed as classes, and each real record in the system is treated as an object. This object-oriented approach helps us maintain clean and scalable code."

---