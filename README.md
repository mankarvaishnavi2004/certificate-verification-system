Certificate Verification System

A web-based **Certificate Verification System** developed using **HTML, CSS, Bootstrap, JavaScript, PHP, and MySQL**.
This system allows users to register, log in, generate certificates, and verify them using a unique certificate ID.

---

 🚀 Features
 🔐 User Registration & Login System
 🆔 Automatic Certificate ID Generation
 📤 Admin Certificate Upload
 🔍 Certificate Verification by ID
 📄 PDF Certificate Generation (FPDF)
 📥 Download Certificate Option
 🛡️ Secure Session Management
 🎨 Clean UI with Background Images & Dashboard



Tech Stack

Frontend:** HTML, CSS, Bootstrap, JavaScript
Backend:** PHP
Database:** MySQL
Server:** XAMPP
Library:** FPDF (for PDF generation)



Project Structure
certificate-system/
│
├── login.php
├── register.php
├── dashboard.php
├── upload.php
├── verify.php
├── download.php
├── logout.php
├── db.php
├── fpdf.php
├── font/
└── assets/
    ├── css/
    ├── js/
    └── images/
Installation & Setup

Install XAMPP

Download and install XAMPP
Start **Apache** and **MySQL**

Manually create project into:

C:\xampp\htdocs\

Setup Database

* Open **phpMyAdmin**
* Create database:

```
certificate_db
```

* Create table:

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100),
    password VARCHAR(255),
    cert_id VARCHAR(50)
);
```

---

Add FPDF Library

* Download from: https://www.fpdf.org
* Copy:

  * `fpdf.php`
  * `font/` folder

Into project root folder

Run Project

Open browser:
http://localhost/certificate-system/

How It Works

1. User registers and logs in
2. System generates a unique Certificate ID
3. Admin uploads certificate data
4. User can verify certificate using ID
5. Certificate can be downloaded as PDF

Future Enhancements

 QR Code Verification
 Email Certificate Delivery
 Admin Analytics Dashboard
 Role-based Access Control
