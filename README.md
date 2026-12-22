# Object-Oriented Programming in PHP

**Name:** Darko Gideon  
**Student ID:** 22446185

## How to run

PHP 8.1 or newer is needed. Start each set of commands from the top-level folder.

```
cd q1-encapsulation
php index.php
```
```
cd q2-inheritance
php index.php
```
```
cd q3-polymorphism
php index.php
```
```
cd q4-abstraction
php index.php
```

## Question 1: Encapsulation (Student Academic Record)

### Output
```
Record: 11012345, Ama Mensah
Average with no scores: 0
DCIT 201, 85: added
DCIT 203, 72.5: added
MATH 223, 44: added
DCIT 205, 105 (above 100): rejected
DCIT 205, -1 (below 0): rejected
DCIT 201, 90 (duplicate): rejected
dcit201, 60 (bad code): rejected
Courses: 3
Score for DCIT 201: 85
Average: 67.17
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: F
Grade for STAT 111: N/A
Caught: Name cannot be empty
Caught: Student ID must be exactly 8 digits
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### private and readonly

`private` controls who can access a property: only code inside the class can read or change it. The class itself may change it many times.

`readonly` controls how often a property can be written: it is set once and can never be changed, not even by the class.

`$studentId` is `public readonly` because other code needs to read it, but it must never change. `$scores` is `private` so scores can only be added through the checks in `addScore()`. It cannot be `readonly` because new scores are added later.

## Question 2: Inheritance (Campus Shop Products)

### Output
```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128 GB
FD-001 expired: No
FD-002 expired: Yes
After 10% discount:
Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128 GB
SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is `protected`, so the class that declares it and all its subclasses can use it. `SmartPhone` is a subclass of `Product` through `ElectronicItem`.

`$sku` is `private`, so only code written inside `Product` can use it. `SmartPhone` objects still have a SKU, but must read it with `getSku()`.

### Overriding getSku() in FoodItem

I added this method to `FoodItem` and then removed it:

```php
public function getSku(): string
{
    return "FOOD";
}
```

Error:
```
[PASTE YOUR ERROR HERE]
```

`getSku()` is declared `final` in `Product`, so a subclass cannot override it.

## Question 3: Polymorphism (Checkout Payment Methods)

### Output
```
Amount: GHS 200.00 | Method: MTN Mobile Money (0244123567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### How checkout() gives different results

`checkout()` accepts any object that implements `PaymentMethod`, and calls `getName()` and `getFee()` on it. PHP runs the version that belongs to the object's actual class, so the function needs no `if`, `switch` or `instanceof`.

### Adding a gift voucher

I would add a `GiftVoucher` class that implements `PaymentMethod`, then pass an object of it to `checkout()`. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction (Report Exporters)

### Output
```
Student ID,Name,Score
11012345,Ama Mensah,85
11012346,Kofi Boateng,72
11012347,Efua Sam,64
Records: 3 | Generated on 2026-12-22

Saved: output/lab-scores.csv

# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 11012345 | Ama Mensah | 85 |
| 11012346 | Kofi Boateng | 72 |
| 11012347 | Efua Sam | 64 |

Records: 3 | Generated on 2026-12-22

Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### Why export() is final but the format methods are abstract

The steps of an export are the same for every format, so `export()` is `final` and no subclass can change or skip them. The layout depends on the format, so `formatHeader()` and `formatRow()` are `abstract`, and each subclass must provide its own.

### Interface, abstract class and trait

- **Interface (`Exportable`):** says what an exporter can do. `saveReport()` depends only on this.
- **Abstract class (`ReportExporter`):** holds the shared title, date, footer and export steps.
- **Trait (`Timestampable`):** a reusable method that any class can include.

## AI tool statement

I used Claude, to explain the work and use it to run it.