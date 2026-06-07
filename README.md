# 🎨 Artify — Social Media Platform

[![PHP Version](https://img.shields.io/badge/PHP-8.x-777bb4.svg?style=flat-square&logo=php)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-Database-4479a1.svg?style=flat-square&logo=mysql)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952b3.svg?style=flat-square&logo=bootstrap)](https://getbootstrap.com/)
[![jQuery](https://img.shields.io/badge/jQuery-3.6.0-0769ad.svg?style=flat-square&logo=jquery)](https://jquery.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=flat-square)](LICENSE)

**Artify** is a complete, feature-rich, and fully responsive social media web application built using PHP, MySQL, Bootstrap 5, and AJAX/jQuery. It features user authentication, email verification, posting capabilities, like/comment engines, real-time messaging, notifications, profile customization, user blocking, and a dedicated administration panel.

---

## 🌟 Core Features

### 👤 User Authentication & Profiles
*   **Secure Sign Up & Log In**: Standard registration and login with encrypted passwords.
*   **Email Verification**: OTP/verification code sent via SMTP (using PHPMailer) during sign-up to prevent spam accounts.
*   **Password Reset**: Self-service "Forgot Password" flow using verified email codes.
*   **Interactive Profile Page**: Custom profile pictures, cover/banner images, user biography, and lists of followers & following.
*   **Profile Settings**: Editable account information, including first name, last name, phone number, and gender.

### 💬 Social Interactions
*   **Dynamic Feed (Wall)**: View posts shared by accounts you follow.
*   **Create Posts**: Upload images alongside textual captions.
*   **Likes & Comments**: Like/unlike posts and leave comments dynamically without page reloads (via AJAX).
*   **Follow System**: Follow or unfollow users to customize your feed. A follow suggestion list helps you find new users.
*   **User Blocking**: Restrict annoying users by blocking them, disabling direct messaging and mutual wall interactions.

### ✉️ Real-Time Communication
*   **Direct Messaging (DM)**: Chat with followed/following users. The chatbox supports instant message exchange powered by AJAX.
*   **Live Notifications**: Receive visual cues and inline notifications for likes, comments, new followers, and incoming direct messages.

### 🛠️ Admin Dashboard
*   **Total Overview**: Real-time statistics displaying the total count of users, posts, comments, and likes.
*   **User Management**: View the complete user directory list.
*   **Account Moderation**: Block or unblock users from the platform with a single click.
*   **User Impersonation**: Securely log in as any user directly from the admin dashboard to assist in debugging or support.
*   **Admin Settings**: Secure credentials update screen for the administrator account.

---

## 💻 Tech Stack

| Component | Technology | Description |
| :--- | :--- | :--- |
| **Backend** | PHP 8.x | Server-side execution, routing, and REST API handlers |
| **Database** | MySQL / MariaDB | Relational storage for user accounts, posts, likes, DMs, etc. |
| **Frontend** | HTML5, CSS3, JS | Core document structures and custom layout scripts |
| **CSS Framework** | Bootstrap 5.3.2 | Responsive layout design, grid systems, and component UI |
| **Icons** | Bootstrap Icons | User interface typography and icons |
| **JS Library** | jQuery 3.6.0 | AJAX requests and DOM manipulation (e.g. chats, comments) |
| **Timestamps** | jQuery Timeago | Automatic formatting of relative time indicators (e.g., *5 mins ago*) |
| **Email Delivery** | PHPMailer | Secure SMTP-based email handler for Gmail integration |

---

## 📂 Project Structure

```text
artify-main/
├── admin/                         # Administration Panel files
│   ├── build/                     # Compiled administrative resources
│   ├── dist/                      # Theme distributions
│   ├── pages/                     # Admin page templates (dashboard, user list, etc.)
│   ├── php/                       # Admin backend scripts (actions, DB helpers)
│   ├── plugins/                   # Additional admin dashboard dependencies
│   └── index.php                  # Main entry point for the Admin dashboard
├── assets/                        # Platform-wide assets
│   ├── css/                       # CSS files (e.g., custom.css)
│   ├── images/                    # Image assets (e.g., profiles, posts, banners)
│   ├── js/                        # JavaScript libraries (jQuery, custom.js)
│   ├── pages/                     # Core PHP page components (login, signup, wall)
│   └── php/                       # Core PHP business logic (functions, actions)
│       └── PHPMailer/             # PHPMailer source files
├── database.sql                   # MySQL schema definition and initial data
├── index.php                      # Main routing and landing page
└── README.md                      # Project documentation
```

---

## 🚀 Installation & Local Setup

To set up **Artify** on your local machine using a stack like XAMPP, WampServer, or Laragon, follow these steps:

### 📋 Prerequisites
*   **PHP**: Version 8.0 or higher is recommended.
*   **Database**: MySQL / MariaDB database server.
*   **Web Server**: Apache or Nginx.

---

### 📥 Step-by-Step Installation

#### 1. Clone the Repository
Clone this repository to your web server's root directory (e.g., `htdocs` for XAMPP, `www` for WampServer):
```bash
git clone https://github.com/your-username/artify.git
```

#### 2. Import the Database Schema
1. Open your database administration tool (e.g., **phpMyAdmin** at `http://localhost/phpmyadmin`).
2. Create a new database named `Artify` (use `utf8mb4_general_ci` collation).
3. Select the `Artify` database, click the **Import** tab.
4. Choose the `database.sql` file from the root directory of this project and click **Go**.

#### 3. Configure Database Credentials
Open the database configuration file located at `assets/php/config.php` and update the constants to match your database settings:
```php
// assets/php/config.php

const DB_NAME = 'Artify';
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = ''; // Your database password (empty by default on XAMPP)
```

#### 4. Configure SMTP for Email Verification
This project uses **PHPMailer** to send verification codes during sign-up. Open `assets/php/send_code.php` and update it with your Gmail SMTP settings:
```php
// assets/php/send_code.php

$mail->Host       = 'smtp.gmail.com';                     // SMTP server
$mail->Username   = 'your-email@gmail.com';               // Your Gmail address
$mail->Password   = 'your-gmail-app-password';            // Your Gmail App Password
$mail->Port       = 465;                                  // SMTP port (usually 465 for SSL)
$mail->setFrom('your-email@gmail.com', 'Artify');
```
> ⚠️ **Note:** For security reasons, do not use your primary Gmail password. Go to your Google Account settings, enable **2-Step Verification**, and generate an **App Password** to use here.

#### 5. Run the Application
Start your Apache and MySQL servers, then navigate to the following URL in your web browser:
```text
http://localhost/artify/
```

---

## 🔑 Default Credentials

### 👥 User Login
You can register a new account on the sign-up page. To complete verification, ensure your SMTP settings in step 4 are correctly configured.

### 🛡️ Admin Dashboard Login
Navigate to the administration panel:
```text
http://localhost/artify/admin
```
*   **Default Username/Email**: `admin@gmail.com`
*   **Default Password**: `14271427`

*(You can update the email and password once logged into the admin dashboard.)*

---

## 🔒 Security Recommendations for Production
If you plan to deploy Artify to a production server, consider the following security enhancements:
1.  **Password Hashing**: Currently, user passwords use `md5()`. We strongly recommend updating the code in `assets/php/functions.php` to use PHP's modern `password_hash()` (using `PASSWORD_DEFAULT` / Bcrypt) and validating logins using `password_verify()`.
2.  **Prepared Statements**: Ensure MySQL input variables are properly escaped or use PDO/Prepared Statements to prevent potential SQL injection attacks.
3.  **Environment Variables**: Move sensitive credentials (like DB password and SMTP credentials) out of the codebase and into a protected `.env` file or environment variables.

---

## 🤝 Contributing
Contributions are what make the open source community such an amazing place to learn, inspire, and create. Any contributions you make are **greatly appreciated**.
1. Fork the Project.
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`).
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`).
4. Push to the Branch (`git push origin feature/AmazingFeature`).
5. Open a Pull Request.

---

## 📄 License
Distributed under the MIT License. See `LICENSE` for more information.
