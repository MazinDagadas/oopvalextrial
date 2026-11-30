Members: Hilary Kiera G. Canas
         Mazin S. Dagdas
         Josef Adrian Umbay
Introduction
	GearShare is a web-based camera equipment borrowing system built with Laravel for our CS06 Object-Oriented Programming final project. It manages the whole borrowing process, from requesting and approving equipment to issuing, returning, and tracking overdue items and penalties, for administrators, staff, and borrowers. The project also applies core object-oriented principles, using interfaces, abstract classes, inheritance, and polymorphism to model eligibility rules, penalties, and reports.
 Problem Statement
Local schools and small equipment rooms often rely on manual logging in notebooks or spreadsheets rather than using a system that automates the process. These setups create recurring problems listed below:
a. Overlapping and Unchecked Borrowing – staff often have a hard time finding out which equipment is available and which items are already borrowed. Without carefully checking the remaining stock and the due dates, items get lent out more than once, and a simple task takes too much time.
b. Inconsistent Penalty Tracking – Tracking returns and fines by hand, especially when late fees and damage charges follow different rules for students and faculty, often leads to miscalculated amounts, unrecorded unpaid penalties, and overdue items that go unnoticed.
c. Lack of Action Accountability – Without an audit trail, anyone can approve, edit, or delete borrowing records with no proof of who did it or when.
d. Slow Reporting and Record Lookup – Compiling borrowing activity over a period of time, listing overdue equipment, and finding a borrower's transaction when the reference number is lost are all tedious and time-consuming.

Objectives
The main objective of this project is to develop GearShare, a web-based equipment borrowing system that automates the borrowing process and solves the problems listed above. Specifically, the system aims to:
a. Prevent Overlapping and Unchecked Borrowing – check the available stock and the due date of every request, so equipment cannot be lent out more than once, and staff can see right away which items are available and which are borrowed.
b. Ensure Consistent Penalty Tracking – automatically flag overdue items and calculate late and damage penalties, with separate borrowing limits and rules for students and faculty and keep a record of unpaid penalties.
c. Provide Action Accountability – record every approval, issuance, return, and edit in an audit log that shows who did it and when, and limit what each role (administrator, staff, borrower) can do.
d. Enable Fast Reporting and Record Lookup – generate reports on borrowing activity and overdue equipment for a chosen period and let users find a transaction quickly using its reference number.
Each objective answers the problem with the same letter, so your panel can match them one to one. If your instructor wants a different format, such as a single general objective with no list, I can rewrite it.

Scope and Limitations
For this project, GearShare focuses on the borrower portal, where students and faculty can browse available equipment and submit borrowing requests with a purpose and a due date. The system checks each request against the available stock and the borrower's limits, with different item limits and loan periods for students and faculty. Registered borrowers can also review their borrowing history and penalties and cancel a request while it is still pending.
GearShare also gives administrators and staff their own dashboard to approve or reject requests, issue equipment, and record returns. It lets them manage equipment, categories, and user accounts. The system flags overdue items, calculates late and damage penalties, and keeps an audit log of important actions. Administrators can also generate borrowing and overdue reports for a chosen period and look up a transaction by its reference number.
The system is limited in some advanced features. It does not process online payments, so penalties are settled in person and marked as paid by staff. It has no barcode or QR scanning and no email or SMS reminders. It is a web application only, its rules and penalty rates are set in the code, and it does not handle multiple locations, as it is built for a single equipment room.

Accounts: admin@valex.test
          staff@valex.test
          student@valex.test
Paasword: password
