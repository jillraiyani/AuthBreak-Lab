# AuthBreak-Lab
🌐 Live Demo

This vulnerable demo application is hosted for educational cybersecurity testing:

👉 https://cyberproject.infinityfreeapp.com/

📌 Project Overview

This project is an intentionally vulnerable web login system built using PHP and MySQL to demonstrate common web security issues and authentication weaknesses.

It is designed for:

Ethical hacking practice
Bug bounty learning
Vulnerability testing demonstrations
Cybersecurity portfolio showcasing

⚠️ This application does not contain real user data and is created purely for educational purposes.

🧠 Learning Objectives

This project helps in understanding:

Authentication logic flaws
Brute force testing scenarios
Input validation weaknesses
Session handling concepts
Secure coding best practices
Database interaction security
⚙️ Technology Stack
PHP (Procedural)
MySQL Database
HTML / CSS (Glassmorphism UI)
Hosted on InfinityFree
🧪 Features
Login authentication system
Dashboard simulation page
Security breach simulation interface
Database credential validation
Prepared statement usage
Simple redirect-based session flow
🔐 Known Security Weaknesses (Intentional)

This application is intentionally designed with vulnerabilities such as:

Weak authentication flow logic
No session management hardening
No password hashing
No rate limiting
Predictable login response behavior
Possible brute force attack surface
Basic input validation

These vulnerabilities make the project suitable for:

Recon automation testing
Burp Suite practice
SQLi / logic bypass learning
Manual pentesting exercises
🗄️ Database Configuration (Example)

⚠️ Real production credentials are not shared.

Example configuration:

$host = "localhost";
$user = "root";
$password = "your_password";
$database = "login_demo";

Create a table:

CREATE TABLE Login_pass (
    id VARCHAR(50),
    pass VARCHAR(50)
);
🚀 Setup Instructions
Clone the repository
Setup local PHP server (XAMPP / WAMP / LAMP)
Import database structure
Update database credentials in db.php
Run the project via browser
🎯 Educational Use Only

This project is created strictly for:

Ethical hacking learning
Cybersecurity experimentation
Academic demonstration

Do NOT use techniques learned here on systems without permission.

👨‍💻 Author

Jill Raiyani
MSc Cyber Security Student
Cybersecurity & Bug Bounty Enthusiast

⭐ Future Improvements
Password hashing (bcrypt)
Session token implementation
CSRF protection
Login rate limiting
Logging & monitoring
Secure authentication architecture
Advanced vulnerability simulation modules
