# DCIT 201 Assignment 2 - Object-Oriented Programming in PHP

## Student Information

**Full Name:** DORIS AGYEI

**Student ID:** 22487766

**Course:** DCIT 201 - Programming I

**GitHub Repository:**
https://github.com/Akoto123dot/dcit201-assignment2-php-22487766

## Assignment Overview

This assignment demonstrates four Object-Oriented Programming
principles in PHP:

1. Encapsulation - Student Academic Record
2. Inheritance - Campus Shop Products
3. Polymorphism - Checkout Payment Methods
4. Abstraction - Report Exporters

## How to Run Each Question

Each question can be executed independently using PHP.

### Question 1: Encapsulation

```bash
cd q1-encapsulation
php index.php
```

### Question 2: Inheritance

```bash
cd q2-inheritance
php index.php
```

### Question 3: Polymorphism

```bash
cd q3-polymorphism
php index.php
```

### Question 4: Abstraction

```bash
cd q4-abstraction
php index.php
```

Run each set of commands from the main repository folder.

---

## Question 1: Encapsulation (Student Academic Record)

### 1. Difference Between private and readonly

In PHP, private is an access modifier that restricts access
to a property within the class where it is declared.

Readonly prevents a property from being modified after
it has been initialized.

Therefore, private controls accessibility, while readonly
controls reassignment.

### 2. Why Is studentId Public and Readonly?

The student ID is public because other parts of the program
may need to read it.

It is readonly because a student's ID should remain unchanged
after the academic record has been created.

This protects the identity of the student.

### 3. Why Is scores Private?

The scores array is private because course scores must not
be accessed or modified directly from outside the class.

Scores should only be added through the addScore() method,
which checks the course code, score range and duplicates.

This ensures that invalid scores cannot be added directly.

### Question 1 Program Output

```text
STUDENT ACADEMIC RECORD
-----------------------------
Student ID: 22487766
Student Name: Doris Agyei

Add DCIT 201: Success
Add DCIT 203: Success
Add MATH 121: Success
Score above 100: Rejected
Duplicate course: Rejected
Invalid course code: Rejected

COURSE RESULTS
-----------------------------
DCIT 201: 85 | Grade: A
DCIT 203: 76 | Grade: B+
MATH 121: 68 | Grade: C+
Missing course grade: N/A

Course Count: 3
Average Score: 76.33
Empty name rejected: Student name cannot be empty.
Private scores access rejected: Cannot access private property StudentRecord::$scores
Readonly student ID change rejected: Cannot modify readonly property StudentRecord::$studentId
Invalid student ID rejected: Student ID must contain exactly 8 digits.
```

---

## AI Usage Declaration

I used Microsoft Copilot to help me understand the assignment
requirements, learn PHP concepts, develop code examples,
troubleshoot errors and review my test programs.

I reviewed the explanations and tested the programs to
understand their functionality.
## Question 2: Inheritance (Campus Shop Products)

### 1. Why can SmartPhone use $this->name but not $this->sku?

SmartPhone can access $this->name because the name property
is declared protected in the Product class.

In PHP, protected properties can be accessed within the
parent class and its subclasses.

However, $sku is declared private in Product.

Private properties cannot be accessed directly by subclasses.
Therefore, SmartPhone cannot access $this->sku directly.

Instead, SmartPhone can use the inherited getSku() method
to retrieve the SKU.

### 2. Attempting to Override getSku() in FoodItem

I attempted to override the getSku() method in the FoodItem
class using the following code:

```php
public function getSku(): string
{
    return "TEST";
}
```

### Actual Compiler Error

```text
Fatal error: Cannot override final method Product::getSku() in /workspace/FoodItem.php on line 42
```

### 3. Explanation of the Compiler Error

The error occurred because the getSku() method is declared
final in the Product class.

In PHP, a final method cannot be overridden by a subclass.

Therefore, when FoodItem attempts to override getSku(),
PHP produces a fatal error.

The final keyword ensures that subclasses use the original
getSku() implementation inherited from Product.
### Question 2 Program Output

```text
CAMPUS SHOP PRODUCTS
-----------------------------
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry: 2027-06-30
Fresh Milk (FD-002) - GHS 25.00 | Expiry: 2026-01-15
HP Laptop (EL-001) - GHS 4500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3000.00 | Warranty: 12 months | Storage: 128GB

FOOD EXPIRY CHECK
-----------------------------
Jasmine Rice expired: No
Fresh Milk expired: Yes

SMARTPHONE DISCOUNT
-----------------------------
Before discount: Samsung Galaxy (SP-001) - GHS 3000.00 | Warranty: 12 months | Storage: 128GB
After 10% discount: Samsung Galaxy (SP-001) - GHS 2700.00 | Warranty: 12 months | Storage: 128GB

INHERITANCE CHECK
-----------------------------
SmartPhone instanceof Product: Yes
SmartPhone instanceof ElectronicItem: Yes
Direct parent class: ElectronicItem
Invalid discount rejected: Discount must be between 0 and 100.
```
## Question 3: Polymorphism (Checkout Payment Methods)

### 1. How Does checkout() Produce Different Results?

The checkout() function accepts an object that implements
the PaymentMethod interface.

Each payment class provides its own implementation of
getName() and getFee().

When checkout() calls these methods, PHP executes the
implementation belonging to the actual payment object.

This is called runtime polymorphism.

Therefore, checkout() can handle different payment methods
without changing its code or checking the object's class.

### 2. How Would I Add a Gift Voucher Payment Method?

To support gift vouchers, I would create a new class
called GiftVoucher that implements PaymentMethod.

The class would provide its own getName() and getFee()
methods.

I would also add a GiftVoucher object to the payment
methods array when testing it.

I would not need to change the checkout() function
or the existing payment classes because they all use
the same PaymentMethod interface.

### Question 3 Program Output
```text
CHECKOUT PAYMENT METHODS
-----------------------------
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
-----------------------------
Total Fees: GHS 10.50
Invalid mobile money rejected: Invalid mobile money phone number.
```
---

## Question 4: Abstraction (Report Exporters)

### 1. Why Is export() Final?

The export() method is declared final because it defines
the common steps used to export reports.

These steps include generating the header, formatting
the rows and adding the footer.

Making export() final prevents subclasses from changing
the overall export process.

### 2. Why Are formatHeader() and formatRow() Abstract?

The formatHeader() and formatRow() methods are abstract
because CSV and Markdown reports require different
formatting.

Each subclass must implement these methods according
to its output format.

This allows the general export process to remain
unchanged while the formatting differs.

### 3. Roles of the Interface, Abstract Class and Trait

The Exportable interface defines the methods that
all exporters must provide: export() and
getFileExtension().

The ReportExporter abstract class provides shared
properties, abstract formatting methods and the
common export process.

The Timestampable trait provides reusable timestamp
functionality through the stamp() method.

Together, they demonstrate abstraction and code reuse.

### Question 4 Program Output

```text
CSV REPORT
-----------------------------
Student ID,Course,Score
22487766,DCIT 201,85
22487767,DCIT 203,76
22487768,MATH 121,68
Records: 3 | Generated on 2026-12-26

MARKDOWN REPORT
-----------------------------
# Student Lab Scores

| Student ID | Course | Score |
| --- | --- | --- |
| 22487766 | DCIT 201 | 85 |
| 22487767 | DCIT 203 | 76 |
| 22487768 | MATH 121 | 68 |
Records: 3 | Generated on 2026-12-26

SAVED REPORTS
-----------------------------
/workspace/output/lab_scores.csv
/workspace/output/lab_scores.md
Abstract class rejected: Cannot instantiate abstract class ReportExporter
```
