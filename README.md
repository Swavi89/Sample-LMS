📚 Sample Library Management System (LMS)
A sample Library Management System built using PHP (OOP), MySQL, and AJAX with jQuery.
This project demonstrates clean object-oriented architecture along with real-time interactions for managing books, members, and borrowing operations.

🚀 Features

1. Object-Oriented PHP structure
2. Manage Books
    i. Add, update, remove books
    ii. Track availability status
3. Manage Members
    i. Register members
    ii. View member details & borrowed books
4. Borrowing System
    i. Borrow books (availability check included)
    ii. Return books
    iii. Auto-update availability
5. AJAX-based operations
6. MySQL Database Integration

🛠 Tech Stack

- PHP (OOP)
- MySQL
- jQuery + AJAX
- HTML / CSS

📁 Project Structure Overview
/project-root
│── /classes
│    ├── Book.php
│    ├── Member.php
│    └── Library.php
│── /ajax
│    ├── borrow.php
│    ├── return.php
│    └── fetch-data.php
│── index.php
│── db.php
└── README.md

⚙️ Setup Instructions
1. Clone the repository
git clone <repo-url>
2. Import the provided SQL file into MySQL.
3. Update your database credentials in db.php.
4. Run the project in a local server environment (XAMPP/WAMP/Laragon).
5. Open in browser:
    http://localhost/your-folder/

🎯 Purpose

- This project is created as a learning-focused LMS to understand:
- How to design systems using Object-Oriented PHP
- How to build interactive web apps using AJAX and jQuery
- How to structure MySQL-driven backend systems