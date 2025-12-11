# UM CCE Login & Registration System

A simple and secure user authentication system built with PHP, HTML, and CSS. This project features user registration, login functionality, and session management without requiring a database.

## Features

- User Registration with validation
- Secure Login System
- Password hashing for security
- Session management
- Error and success notifications
- Form input persistence on errors
- No database required (uses JSON file storage)

## 📋 Prerequisites

Before running this project, make sure you have:

- **XAMPP** (or any PHP server environment)
- **PHP 7.4+** installed
- A modern web browser

## 🛠️ Installation & Setup

### Step 1: Install XAMPP
Download and install XAMPP from [https://www.apachefriends.org](https://www.apachefriends.org)

### Step 2: Clone/Download the Project
Place the project folder in your XAMPP `htdocs` directory:
```
C:\xampp\htdocs\Murillo_LeanAdrian_LabExam\
```

### Step 3: Project Structure
```
Murillo_LeanAdrian_LabExam/
├── register.php           # Registration page
├── login.php             # Login page
├── dashboard.php         # User dashboard (after login)
├── logout.php            # Logout handler
├── styles.css            # Stylesheet
├── cce_logo.png          # Logo image
├── users.json            # User data storage (auto-generated)
└── php-handlers/
    ├── register.php      # Registration logic
    └── login.php         # Login logic
```

### Step 4: Start Apache Server
1. Open **XAMPP Control Panel**
2. Click **Start** next to **Apache**
3. Wait for Apache to turn green

### Step 5: Access the Application
Open your browser and navigate to:
```
http://localhost/Murillo_LeanAdrian_LabExam/register.php
```

## 🎯 How to Use

### Registration
1. Navigate to `http://localhost/Murillo_LeanAdrian_LabExam/register.php`
2. Fill in the registration form:
   - Full Name (required)
   - Username (required, must be unique)
   - Email (required, must be valid and unique)
   - Password (required, minimum 6 characters)
3. Click **Submit**
4. Upon successful registration, you'll be redirected to the login page

### Login
1. Navigate to `http://localhost/Murillo_LeanAdrian_LabExam/login.php`
2. Enter your registered email and password
3. Click **Submit**
4. You'll be redirected to the dashboard upon successful login

### Dashboard
- View your account information
- Click **Logout** to end your session

## 🔒 Security Features

- **Password Hashing**: Passwords are hashed using PHP's `password_hash()` function
- **Input Validation**: All user inputs are validated and sanitized
- **Session Management**: Secure session handling for authenticated users
- **XSS Protection**: Output escaping with `htmlspecialchars()`
- **Email Validation**: Server-side email format validation

## 📸 Screenshots

### Login Page
<img width="1906" height="1012" alt="Login Page" src="https://github.com/user-attachments/assets/ec8857ea-af52-48f8-8ab2-f0f2c40f8d97" />

### Register Page
<img width="1899" height="1011" alt="Register Page" src="https://github.com/user-attachments/assets/32b646d8-90bc-4361-b253-9c89c3f5a342" />

## 🎨 Design

The UI/UX design was created using Figma. View the design file here:

[Figma Design Link](https://www.figma.com/design/tC1on30MuIjdDMWQK1bvQ6/CS15L?node-id=0-1&t=hRkjglNOnZ233Rx4-1)

## ⚠️ Troubleshooting

### "Not Found" Error
- Ensure Apache is running in XAMPP
- Check that files are in the correct `htdocs` folder
- Access via `http://localhost/` not `file:///`

### Form Submission Not Working
- Verify all form inputs have `name` attributes
- Check that form `action` points to correct PHP files
- Ensure `method="POST"` is set in forms

### Session Issues
- Make sure `session_start()` is at the top of PHP files
- Check that cookies are enabled in your browser

## 📝 Validation Rules

### Registration
- **Full Name**: Required, cannot be empty
- **Username**: Required, must be unique
- **Email**: Required, must be valid format, must be unique
- **Password**: Required, minimum 6 characters

### Login
- **Email**: Required
- **Password**: Required

## 🔧 Technical Details

- **Frontend**: HTML5, CSS3
- **Backend**: PHP 7.4+
- **Data Storage**: JSON file (`users.json`)
- **Session Handling**: PHP Sessions
- **Security**: Password hashing, input sanitization


## 👤 Author

**Lean Adrian Murillo**

---

**Note**: This system uses file-based storage (JSON) and is suitable for development/learning purposes. For production use, consider implementing a proper database system (MySQL, PostgreSQL, etc.).
