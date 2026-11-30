# GearShare — Camera Equipment Borrowing System (Group 05)

**Course:** CS06: Object-Oriented Programming
**Group 05 Members:**

- CANAS, Hilary Kiera G.
- DAGDAS, Mazin S.
- UMBAY, Josef Adrian

## Overview

GearShare is a web-based camera equipment borrowing system built with **Laravel**, **MySQL/MariaDB**, **Blade**, and **Tailwind CSS**. It manages the whole borrowing process, from requesting and approving equipment to issuing, returning, and tracking overdue items and penalties, for administrators, staff, and borrowers. It enforces borrowing rules inside domain and service classes while demonstrating the core OOP principles (interfaces, abstract classes, inheritance, and polymorphism) in executed application logic.

## Problem Statement

Local schools and small equipment rooms often rely on notebooks or spreadsheets instead of a system that automates borrowing. This causes recurring problems:

- **Overlapping and Unchecked Borrowing:** staff cannot easily tell which equipment is available, so items get lent out more than once.
- **Inconsistent Penalty Tracking:** late fees and damage charges follow different rules for students and faculty, leading to miscalculated amounts, unrecorded unpaid penalties, and unnoticed overdue items.
- **Lack of Action Accountability:** without an audit trail, anyone can approve, edit, or delete records with no proof of who did it or when.
- **Slow Reporting and Record Lookup:** compiling activity over a period, listing overdue equipment, and finding a transaction with a lost reference number are tedious.

## Objectives

| # | Objective | Solves |
|---|-----------|--------|
| a | **Prevent Overlapping and Unchecked Borrowing:** check available stock and due date on every request so equipment cannot be lent out more than once. | Problem a |
| b | **Ensure Consistent Penalty Tracking:** automatically flag overdue items and compute late and damage penalties with separate limits and rules for students and faculty, and keep a record of unpaid penalties. | Problem b |
| c | **Provide Action Accountability:** record every approval, issuance, return, and edit in an audit log showing who did it and when, with role-based access. | Problem c |
| d | **Enable Fast Reporting and Record Lookup:** generate borrowing and overdue reports for a chosen period and find a transaction by its reference number. | Problem d |

## Core Modules

1. **User Management (`admin` only):** Create/edit users, assign roles (`admin`, `staff`, `borrower`), activate/deactivate accounts.
2. **Equipment & Categories:** CRUD, search, category filtering, and stock monitoring.
3. **Borrower Portal:** Browse available equipment, submit requests with a purpose and due date, view borrowing history and penalties, and cancel requests while still pending.
4. **Request Approval & Issuance:** Stock and borrower-limit checks, approve/reject requests, issue equipment, and record returns. Students and faculty have different item limits and loan periods.
5. **Overdue & Penalties:** Automatic overdue flagging, late and damage penalty computation, and unpaid penalty tracking (settled in person and marked as paid by staff).
6. **Operational Reports:** Borrowing and Overdue reports for a chosen period, plus transaction lookup by reference number.
7. **Audit Trail (`admin` only):** Immutable log of approvals, issuances, returns, and edits showing the user and timestamp.

## OOP Mapping

> Replace the file and method names below with the exact ones from your codebase.

| Principle | Exact File / Class / Method | Purpose |
|-----------|-----------------------------|---------|
| **Encapsulation** | `app/Models/Equipment.php` — `Equipment::decreaseStock()`, `Equipment::increaseStock()`, `Equipment::isAvailable()`<br>`app/Models/BorrowRequest.php` — `BorrowRequest::approve()`, `BorrowRequest::reject()`, `BorrowRequest::cancel()`<br>`app/Models/User.php` — `User::hasRole()` | Protects stock and request state; rejects over-borrowing and invalid status transitions. |
| **Inheritance** | `app/Domain/Borrowers/Borrower.php` (`abstract class`) extended by `StudentBorrower.php` & `FacultyBorrower.php`<br>`app/Domain/Penalties/Penalty.php` (`abstract class`) extended by `LatePenalty.php` & `DamagePenalty.php` | Shares common validation and contracts across concrete borrower and penalty types. |
| **Polymorphism** | `StudentBorrower` & `FacultyBorrower` implementing `EligibilityRuleInterface::canBorrow()`<br>`LatePenalty` & `DamagePenalty` implementing `PenaltyInterface::calculate()`<br>`BorrowingReport.php` & `OverdueReport.php` implementing `ReportGeneratorInterface::generate()` | `BorrowService` and `ReportController` execute concrete implementations interchangeably behind interfaces. |
| **Abstraction** | `app/Domain/Borrowers/EligibilityRuleInterface.php`<br>`app/Domain/Penalties/PenaltyInterface.php`<br>`app/Domain/Reports/ReportGeneratorInterface.php` | Hides eligibility, penalty, and reporting computation details behind clean contracts. |

## Local Installation (Laragon / XAMPP)

1. Ensure MySQL (or MariaDB) is running and create a database named `gearshare`.
2. Copy `.env.example` to `.env` and configure `DB_*` credentials.
3. Install dependencies and build assets (if not already present):

   ```bash
   composer install
   npm install && npm run build
   ```

4. Generate app key, run migrations, and seed sample data:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

5. Run automated tests:

   ```bash
   php artisan test
   ```

6. Serve locally:

   ```bash
   php artisan serve
   ```

## Seeded Demo Accounts

- **Admin:** `admin@gearshare.local` / `password`
- **Staff:** `staff@gearshare.local` / `password`
- **Borrower (Student):** `student@gearshare.local` / `password`
- **Borrower (Faculty):** `faculty@gearshare.local` / `password`

## Limitations

- No online payments; penalties are settled in person and marked as paid by staff.
- No barcode or QR scanning.
- No email or SMS reminders.
- Web application only.
- Borrowing rules and penalty rates are set in the code.
- Built for a single equipment room (no multiple locations).
