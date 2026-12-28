# dcit201-assignment2-java-22477134-


Name: Kwabena Apea Essah
ID: 22477134

Public repository: https://github.com/K-Essah/dcit201-assignment2-php-22477134-

To run each code, open the folder containing the files in the terminal, and type "php index.php".

Question outputs
=============================================================
Q1.
Student ID: 12345678
Student Name: Yaw Frimpong

Adding scores:
bool(true)
bool(true)
bool(true)
bool(true)

Testing invalid scores:
bool(false)
bool(false)
bool(false)

Course count: 4
Average: 67.75

Grades:
DCIT 201: A
DCIT 202: B+
DCIT 203: C+
DCIT 204: F
DCIT 299: N/A

Testing empty name:
Name cannot be empty

Testing private scores:
Cannot access private scores from outside the 
class.

Testing readonly student ID:
Cannot change the student ID.
=============================================================
Q2.
PRODUCT SUMMARIES:
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-12-20
Milk 1L (FD-002) - GHS 35.00 | Expiry Date: 2027-06-30
Wireless Headphones (EL-001) - GHS 450.00 | Warranty: 12 months
Samsung Galaxy (SP-001) - GHS 3,500.00 | Warranty: 24 months | Storage: 256GB

EXPIRY CHECK:
Rice expired: bool(true)
Milk expired: bool(false)

SMARTPHONE DISCOUNT:
Original price: GHS 3,500.00
Price after 10% discount: GHS 3,150.00
Samsung Galaxy (SP-001) - GHS 3,150.00 | Warranty: 24 months | Storage: 256GB

INHERITANCE TESTS:
Is smartphone a Product? bool(true)
Is smartphone an ElectronicItem? bool(true)
Is smartphone a SmartPhone? bool(true)
SmartPhone parent class: ElectronicItem
=============================================================
Q3.
CHECKOUT RESULTS:
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 3456 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer - GCB Bank | Fee: GHS 3.50 | Total: GHS 203.50

TOTAL FEES: GHS 10.50

TESTING INVALID PHONE NUMBER:
Rejected: Phone number must be 10 digits starting with 0.
=============================================================
Q4.
CSV REPORT:
"Student Scores Report"
"Student ID",Name,Score
22477100,Oliver,85
22477101,Yaw,76
22477102,Kofi,92
Records,3,"Generated on 2026-12-28"

MARKDOWN REPORT:
# Student Scores Report
| Student ID | Name | Score |
| --- | --- | --- |
| 22477100 | Oliver | 85 |
| 22477101 | Yaw | 76 |
| 22477102 | Kofi | 92 |

**Total Records:** 3
**Generated on 2026-12-28**

SAVING REPORTS:
CSV saved to: output\student-scores.csv
Markdown saved to: output\student-scores.md

TESTING ABSTRACT CLASS:
ReportExporter cannot be instantiated directly.
=============================================================

Answers

Q1.
Private means that a property can only be accessed directly from inside the class it was declared.
Readonly means a property can be assigned values only once and not again.
$StudentId is public and readonly because other parts of the program need to access it, but should not be allowed to change it.
$scores is private because scores should only be added with addScore(), which validates the score


Q2.
$name is declared as protected in the Product class, so it can be accessed by both Product class and its subclasses.
$sku is declared as private, meaning it can only be accessed by the Product class.
However, SmartPhone can access the SKU throu the public getSku() method

Fatal error: Cannot override final method Product::getSku()

This happens because a final method cannot be overridden by a child class



Q3.
The checkout() acceps any object that implements the PayoutMethod interface. Even though all classes have the same getName() and getFree() methods, each class provides its own implementation. The checkout() function does not need to know the specific class of the object. It simply calls the methods defined by the interface


Q4.
export() is final because the general export process should remain general for every exporter.
formatHeader() and formatRow() are abstract because different exporters need different formatting.

Interface: The interface defines the methods that an exporting class must implement. It specifies export()
Abstract class: The abstract class provides the common export process and stores shared information such as the report title and date. It also requires the child classes implement their own formatting methods.
Trait: The trait provides reusable functionality through the stamp() method. It  generates a timestamp message that can be used by different classes without requiring inheritance.


AI usage
Q1.
Help with throw InvalidArguementException and check the course code format

Q4.
Help with the export function
Help with the csvLine function
Help with saving of reports