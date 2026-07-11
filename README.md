# University LOR Generation System 🎓📄

A role-based PHP CRUD portal for automated university Letter of Recommendation (LOR) generation, featuring secure OTP authentication, automated PDF creation, and email notifications.

## 📸 Preview

### Login Portal
![Login Screen](./assets/login_preview.png)

### Admin Dashboard
![Admin Dashboard](./assets/admin_dashboard.png)

## 🚀 Key Features
* **Multi-Role Access Control:** Custom dashboards tailored for Admins (system management), Faculty (reviewing and drafting), and Students (applying and tracking).
* **Two-Factor Security:** Integrated OTP-based signup and verification system using PHPMailer to ensure authenticated academic accounts.
* **Automated PDF Engine:** Generates officially formatted LORs dynamically using a PHP PDF class upon faculty approval.
* **Real-time Tracking:** End-to-end CRUD capabilities allowing seamless tracking of approved, pending, and rejected application states.

## 🛠️ Tech Stack
* **Backend:** PHP
* **Database:** MySQL / SQL
* **Frontend:** HTML5, CSS3, JavaScript
* **Libraries:** PHPMailer, PHP PDF Class

## 📁 Repository Structure
* **Admin/** - Dashboard and CRUD logic for administrators
* **Faculty/** - Dashboard and recommendation tools for professors/faculty
* **Student/** - Application forms and request status tracker for students
* **PHPMailer/** - Mailing library for sending verification OTPs
* **assets/** - Images, logos, and UI walkthrough screenshots
* **lor_portal.sql** - Database schema blueprint (structure-only)

## 💻 How to Setup and Run Locally
1. Ensure you have a local server environment installed like **XAMPP** (includes Apache & MySQL).
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and import the `lor_portal.sql` file.
3. Clone or download this repository into your root directory (e.g., `C:/xampp/htdocs/`).
4. Open `Admin/config.php` and replace the database and SMTP connection configuration placeholders with your own local setup values.
5. Start Apache and MySQL modules in XAMPP, then head to your browser: `http://localhost/YOUR_PROJECT_FOLDER_NAME/`.
