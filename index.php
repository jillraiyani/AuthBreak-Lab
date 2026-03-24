<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM Login_pass WHERE id = ? AND pass = ?"
    );

    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) === 1) {
        // ✅ REAL REDIRECT
        header("Location: dashboard.php");
        exit;
    }

    $message = "Invalid Username or Password";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Secure Login Demo</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* ---------------- GLOBAL RESET ---------------- */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
}

/* ---------------- BACKGROUND ---------------- */
body {
    height: 100vh;
    background: radial-gradient(circle at top left, #6a85ff, #1a1a40);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

/* Animated floating shapes */
.bg-shape {
    position: absolute;
    width: 280px;
    height: 280px;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.6;
    animation: float 12s infinite ease-in-out;
}

.shape1 {
    background: #7f5cff;
    top: -60px;
    left: -60px;
}

.shape2 {
    background: #00d4ff;
    bottom: -80px;
    right: -80px;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-40px); }
}

/* ---------------- GLASS CARD ---------------- */
.login-glass {
    position: relative;
    width: 380px;
    padding: 35px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border-radius: 18px;
    border: 1px solid rgba(255,255,255,0.25);
    box-shadow: 0 30px 60px rgba(0,0,0,0.35);
    animation: fadeUp 0.9s ease;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ---------------- HEADER ---------------- */
.login-glass h2 {
    color: #fff;
    text-align: center;
    font-weight: 600;
    margin-bottom: 8px;
}

.login-glass p {
    color: rgba(255,255,255,0.8);
    text-align: center;
    font-size: 14px;
    margin-bottom: 30px;
}

/* ---------------- INPUTS ---------------- */
.input-group {
    position: relative;
    margin-bottom: 18px;
}

.input-group input {
    width: 100%;
    padding: 14px 42px 14px 14px;
    border-radius: 10px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.9);
    font-size: 14px;
}

.input-group input:focus {
    box-shadow: 0 0 0 2px #7f5cff;
}

/* Show/Hide Button */
.toggle-pass {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    font-size: 13px;
    color: #555;
    user-select: none;
}

/* ---------------- BUTTON ---------------- */
button {
    width: 100%;
    padding: 14px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(135deg, #7f5cff, #00d4ff);
    color: white;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.35);
}

/* ---------------- MESSAGE ---------------- */
.message {
    margin-top: 18px;
    text-align: center;
    font-weight: 500;
    color: <?php echo ($message === "Login Successful") ? "#00ffae" : "#ff6b6b"; ?>;
}

/* ---------------- FOOTER NOTE ---------------- */
.demo-note {
    margin-top: 25px;
    text-align: center;
    font-size: 12px;
    color: rgba(255,255,255,0.65);
}
</style>
</head>

<body>

<div class="bg-shape shape1"></div>
<div class="bg-shape shape2"></div>

<div class="login-glass">
    <h2>Secure Login</h2>
    <p>Glassmorphism Demo • Cybersecurity Lab</p>

    <form method="POST">
        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" id="password" placeholder="Password" required>
            <span class="toggle-pass" onclick="togglePassword()">Show</span>
        </div>

        <button type="submit">Sign In</button>
    </form>

    <?php if ($message != "") { ?>
        <div class="message"><?php echo $message; ?></div>
    <?php } ?>

    <div class="demo-note">
        ⚠️ Vulnerable demo site — for educational testing only
    </div>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById("password");
    const toggle = document.querySelector(".toggle-pass");

    if (pass.type === "password") {
        pass.type = "text";
        toggle.textContent = "Hide";
    } else {
        pass.type = "password";
        toggle.textContent = "Show";
    }
}
</script>

</body>
</html>
