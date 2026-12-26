# DCIT 201 Assignment 2: OOP Principles in PHP

**Name:** Manaf Sulemani  
**Student ID:** 22446194  
**Repository:** https://github.com/kimifocous-create/dcit201-assignment2-php-22446194

## How to run

PHP 8.1 or later is needed. From the top folder of the repository:

```bash
cd q1-encapsulation && php index.php
cd ../q2-inheritance && php index.php
cd ../q3-polymorphism && php index.php
cd ../q4-abstraction && php index.php
```

## Question 1: Encapsulation

### Output

```text
Record: 22446194 - Manaf Sulemani
DCIT 201 (85): added
MATH 223 (72.5): added
CBAS 210 (64): added
DCIT 203 (105): rejected
DCIT 201 (90): rejected
dcit205 (60): rejected
Courses: 3
Score for DCIT 201: 85
Average: 73.83
Grade for DCIT 201: A
Grade for MATH 223: B
Grade for CBAS 210: C
Grade for STAT 111: N/A
Error: Name cannot be empty.
Error: Student ID must be exactly 8 digits.
Error: Cannot access private property StudentRecord::$scores
Error: Cannot modify readonly property StudentRecord::$studentId
```

### In your README

`private` controls **who** can access a property: only code inside the class. `readonly` controls **whether it can change**: it is set once and cannot be changed afterwards, even by the class itself.

`$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` has to change when courses are added, so it cannot be readonly. It is private so that every score must go through `addScore()`, which checks it.

## Question 2: Inheritance

### Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-08-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 2,000.00, 24-month warranty, 128GB storage
FD-001 expired on 2026-12-26? No
FD-002 expired on 2026-12-26? Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1,800.00, 24-month warranty, 128GB storage
SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
Error: Discount must be between 0 and 100.
Error: Cannot access protected property SmartPhone::$name
```

### In your README

`$name` is `protected`, so `Product` and all its subclasses, including `SmartPhone`, can use it. `$sku` is `private`, so only code written in `Product` can use it. A subclass reads it through `getSku()`.

Overriding `getSku()` in `FoodItem` gives this error:

```text
Fatal error: Cannot override final method Product::getSku() in products.php on line 45
```

`getSku()` is declared `final` in `Product`, which forbids any subclass from replacing it. This guarantees that the SKU is returned the same way for every product.

## Question 3: Polymorphism

### Output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Error: Phone number must be 10 digits starting with 0.
```

### In your README

`checkout()` only knows that it receives a `PaymentMethod`, so it can call `getName()` and `getFee()`. PHP runs the version belonging to the actual object at run time, so each object gives its own result.

To support a gift voucher, I would add one class, for example `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### Output

```text
Student ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Efua Owusu,91
Records: 3. Generated on 2026-12-26
Saved to output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Efua Owusu | 91 |

Records: 3. Generated on 2026-12-26
Saved to output/lab-scores.md

Error: Cannot instantiate abstract class ReportExporter
```

### In your README

`export()` is `final` because the order of the steps (header, rows, footer) must be the same for every exporter. `formatHeader()` and `formatRow()` are `abstract` because the formatting differs, so each subclass must supply its own.

- The **interface** `Exportable` says what an exporter can do. `saveReport()` depends only on this.
- The **abstract class** `ReportExporter` holds the shared data and steps. It cannot be instantiated.
- The **trait** `Timestampable` is a reusable method that any class can include, whether or not it is related to `ReportExporter`.

## AI statement

I used Claude (an AI tool by Anthropic) to write the code, the test programs and the draft of this README, including the written answers.
