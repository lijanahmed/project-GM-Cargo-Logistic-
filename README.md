# 🌍 GM Cargo & Logistics

### Delivering Trust across borders!!

**Beyond Cargo, Connecting Opportunities!**

GM Cargo & Logistics is a web-based logistics management platform designed to simplify international shipping between China and Bangladesh. The platform provides cargo tracking, customer registration, email verification, shipment management, and logistics service information.

---

## 🚀 About the Project

GM Cargo & Logistics aims to make international cargo shipping easier, safer, and more convenient.

From cargo transportation and product sourcing to business opportunities in China, we help connect businesses and customers across borders.

## ✨ Features

### 👤 User Management
- User Registration
- Secure Login & Logout
- Email Verification
- Welcome Email Notification
- Customer Dashboard

### 📦 Cargo & Shipment Management
- Shipment Tracking
- Shipment Information Management
- Admin Dashboard
- Create and Edit Shipments
- Customer Shipment Information

### 🌏 Our Services
- Express Cargo
- Air Cargo
- Sea Cargo
- China Product Sourcing
- Door-to-Door Delivery
- Student Admission Support in China
- Business Tour Packages in China

### 📧 Email System
- Brevo SMTP Integration
- Email Verification Codes
- Automated Welcome Emails
- Secure SMTP Configuration Using `.env`

---

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website Structure |
| CSS3 | Website Design |
| JavaScript | Frontend Interaction |
| PHP | Backend Development |
| MySQL | Database Management |
| PHPMailer | Email Sending |
| Brevo SMTP | Email Delivery |
| Git & GitHub | Version Control |

---

## 📁 Project Structure

```text
project_GM_cargo/
│
├── admin/
│   ├── create-shipment.php
│   ├── dashboard.php
│   ├── edit-shipment.php
│   └── shipments.php
│
├── api/
│   └── track-shipment.php
│
├── assets/
│   ├── css/
│   ├── images/
│   └── js/
│
├── classes/
│   ├── Database.php
│   ├── Mail.php
│   └── User.php
│
├── customer/
│   └── dashboard.php
│
├── PHPMailer/
│
├── index.php
├── about.php
├── services.php
├── contact.php
├── tracking.php
├── login.php
├── register.php
├── verify-email.php
├── logout.php
├── database.sql
├── .env
└── .gitignore
```

---

## ⚙️ Installation Guide

### 1. Clone the Repository

```bash
git clone https://github.com/lijanahmed/project-GM-Cargo-Logistic-.git
```

### 2. Move Project to XAMPP

Place the project folder inside:

```text
C:\xampp\htdocs\
```

### 3. Start XAMPP

Start the following services:

- Apache
- MySQL

### 4. Create Database

Open phpMyAdmin and create a database named:

```text
gm_cargo
```

Make sure the database tables required by the application are created.

### 5. Configure Database

Open:

```text
classes/Database.php
```

Configure your local database credentials.

### 6. Configure Email (Brevo SMTP)

Create a `.env` file in the project root directory.

Add the following configuration:

```env
BREVO_SMTP_HOST=smtp-relay.brevo.com
BREVO_SMTP_USERNAME=YOUR_BREVO_SMTP_LOGIN
BREVO_SMTP_PASSWORD=YOUR_BREVO_SMTP_KEY
BREVO_SMTP_PORT=587
```

Replace the placeholder values with your own Brevo SMTP credentials.

**Important:** Never upload your `.env` file or SMTP credentials to GitHub.

### 7. Run the Project

Open your browser and visit:

```text
http://localhost/project_GM_cargo/
```

---

## 🔐 Security

- SMTP credentials are stored in `.env`.
- `.env` is excluded from Git using `.gitignore`.
- Never expose private credentials in public repositories.
- Use secure credentials when deploying to production.

---

## 📞 Contact Information

**GM Cargo & Logistics**

🌐 Website: https://gmlogisticsbd.com

📧 Email: gm.cargo.logistics@gmail.com

📱 WhatsApp (Bangladesh): +8801720481734

📱 WhatsApp (China): +86 131 2829 6807

📘 Facebook: https://www.facebook.com/gmcargologistics

📍 Office: Uttara, Dhaka, Bangladesh

---

## 👨‍💻 Developer

**Developed by Lijan Ahmed**

GitHub: [@lijanahmed](https://github.com/lijanahmed)

---

### 🌍 GM Cargo & Logistics

**Delivering Trust across borders!**

*Beyond Cargo, Connecting Opportunities!*