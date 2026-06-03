# 🎓 Student Management System — Mini PHP Project

## What is a Student Management System?
A Student Management System (SMS) is a web application used by schools/colleges 
to manage student information digitally. Instead of paper registers, you can:
- Add new students
- View all student records
- Edit/update student details
- Delete students
- Search by name, roll number, or class

---

## 📁 Project Structure
```
sms/
├── index.php       ← Main file (all-in-one: form + table + logic)
└── students.json   ← Auto-created to store data (no MySQL needed!)
```

---

## ✅ Features
| Feature        | Description                        |
|----------------|------------------------------------|
| Add Student    | Name, Roll No, Class, Email, Phone |
| View Students  | Table with all records             |
| Edit Student   | Update any field                   |
| Delete Student | Remove a student (with confirm)    |
| Search         | Filter by name, roll, or class     |
| Stats          | Total count shown in header        |

---

## 🚀 How to Run

### Option 1 — PHP Built-in Server (Recommended)
```bash
cd sms/
php -S localhost:8000
```
Then open: http://localhost:8000

### Option 2 — XAMPP / WAMP
1. Copy the `sms/` folder to `htdocs/` (XAMPP) or `www/` (WAMP)
2. Start Apache
3. Open: http://localhost/sms/

---

## 💾 Data Storage
This project uses a **JSON file** (`students.json`) instead of MySQL.
No database setup needed — just run and use!

---

## 🛠 Requirements
- PHP 7.4 or higher
- No database required
- No frameworks — pure PHP!
