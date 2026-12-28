# DCIT 201 Assignment 2 (PHP)

**Name:** Chris Mawuko Tuffour
**Student ID:** 22462421
Link to repo: https://github.com/ichigo233tecno/dcit201-assignment-php-22462421/tree/main/dcit201-assignment2-php-22462421
## How to run

Requires PHP 8.1 or later.

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Q1: Encapsulation

`private` controls **who can access** a property: only code inside the class. `readonly` controls **whether it can change**: it is set once and cannot be modified afterwards.

`$studentId` is `public readonly` because other code needs to read it, but a student's ID should never change. `$scores` is `private` because it does change, but only through `addScore()`, which checks the course code, the score range and duplicates. If it were public, anyone could bypass those checks.

## Q2: Inheritance

`$name` is `protected`, so `Product` and all its subclasses, including `SmartPhone`, can use `$this->name`. `$sku` is `private`, so only code written inside `Product` can use `$this->sku`. `SmartPhone` still has a SKU, but it must read it through `getSku()`.

### Overriding `getSku()`

Adding this method to `FoodItem`:

```php
public function getSku(): string { return "X"; }
```

gives:

```
PHP Fatal error:  Cannot override final method Product::getSku() in .../q2-inheritance/FoodItem.php on line 17
```

`getSku()` is declared `final` in `Product`, so no subclass may replace it. This guarantees that every product returns its real SKU in the same way.

## Q3: Polymorphism

`checkout()` accepts any `PaymentMethod` and only calls `getName()` and `getFee()`. PHP runs the version belonging to the actual object passed in, so each payment type gives a different result without any type checks.

To support a gift voucher, I would **add** a `GiftVoucher` class that implements `PaymentMethod` with its own `getName()` and `getFee()`, then create one where it is needed. I would **not change** `checkout()`, the interface or the other payment classes.

## Q4: Abstraction

`export()` is `final` because every report must follow the same steps: header, rows, then footer. Subclasses cannot change that order. `formatHeader()` and `formatRow()` are `abstract` because each format writes them differently, so each subclass must supply its own.

- **Interface (`Exportable`)**: a contract saying what an exporter can do, with no implementation. `saveReport()` depends only on this.
- **Abstract class (`ReportExporter`)**: a partly built base class holding shared data and logic, leaving the format details to subclasses. It cannot be instantiated.
- **Trait (`Timestampable`)**: reusable code that can be added to any class, related or not, without inheritance.
