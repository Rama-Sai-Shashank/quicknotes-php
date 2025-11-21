# 📝 QuickNotes – Simple PHP Notes App (PHP + MySQL)

QuickNotes is a lightweight and clean notes application built using **Core PHP**, **MySQL**, and **vanilla HTML/CSS**.  
It allows users to **create, edit, delete, and view notes** in a simple interface — perfect for learning PHP CRUD operations and backend logic.

This project is developed as part of my PHP + Testing learning journey and deployed live using **InfinityFree hosting**.

---

## 🚀 Features

- ➕ Add new notes  
- 📝 Edit existing notes  
- ❌ Delete notes  
- 📄 View all notes in a grid layout  
- 🎨 Modern and responsive UI  
- 🔒 Secure database operations using prepared statements  
- 🧪 Clean structure suitable for testing CRUD functionality  

---

## 🛠️ Tech Stack

- **PHP (Core PHP – No frameworks)**
- **MySQL** (InfinityFree MySQL database)
- **HTML5 & CSS3**
- **InfinityFree Hosting**
- **phpMyAdmin** for DB management

---

## 📂 Project Structure

quicknotes/
│── index.php
│── create.php
│── edit.php
│── update.php
│── delete.php
│── db.php
│── style.css
└── README.md


---

## 🗄️ Database Setup

Create a MySQL database and run this table:

```sql
CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

⚙️ Configuration

Update your db.php with your hosting/local DB details:

$host = "YOUR_HOST";
$user = "YOUR_USERNAME";
$pass = "YOUR_PASSWORD";
$db   = "YOUR_DATABASE";


🌐 Live Demo

🔗 Live Website: https://quicknotes.infinityfree.me/

(Deployed using InfinityFree free PHP hosting)

🧪 Testing Notes

This project is designed with testing in mind:

Valid and invalid input tests

CRUD flow testing

UI behavior checks

Database connectivity tests

Edge case validation

Perfect foundation for QA/Test Engineer portfolio and PHP backend learning.

👤 Author

Rama Sai Shashank Natukula