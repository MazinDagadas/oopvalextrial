Members: Hilary Kiera G. Canas
         Mazin S. Dagdas
         Josef Adrian Umbay
GearShare is a web-based camera equipment borrowing system built with Laravel for our CS06 Object-Oriented Programming final project. It replaces the manual notebook and spreadsheet logging used by local schools and small equipment rooms, which leads to double-booked items, miscalculated or unrecorded penalties, no record of who approved or edited a transaction, and slow reporting and record lookup. To solve these problems, GearShare checks stock and due dates so equipment cannot be lent out twice, automatically flags overdue items and calculates late and damage penalties with separate limits and rules for students and faculty, records every approval, issuance, return, and edit in an audit log restricted by role (administrator, staff, borrower), and generates borrowing and overdue reports and reference-number lookups. Borrowers can browse available equipment, submit requests with a purpose and due date, review their history and penalties, and cancel pending requests, while administrators and staff approve or reject requests, issue equipment, record returns, and manage equipment, categories, and user accounts. The system applies interfaces, abstract classes, inheritance, and polymorphism to model eligibility rules, penalties, and reports. It is limited to a single equipment room as a web application only, with no online payments (penalties are settled in person and marked paid by staff), no barcode or QR scanning, no email or SMS reminders, and rules and penalty rates fixed in the code.

Accounts: admin@valex.test
          staff@valex.test
          student@valex.test
Paasword: password
