<?php
// Simple session-less demo page
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Security Breach Simulation</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: "Orbitron", "Segoe UI", sans-serif;
}

body{
    height:100vh;
    background: radial-gradient(circle at top, #1a1a1a, #000);
    color:#00ffae;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
}

/* Glitch background lines */
.lines{
    position:absolute;
    width:100%;
    height:100%;
    background: repeating-linear-gradient(
        to bottom,
        rgba(0,255,174,0.03),
        rgba(0,255,174,0.03) 1px,
        transparent 1px,
        transparent 4px
    );
    animation: scan 6s linear infinite;
}

@keyframes scan{
    0%{background-position:0 0;}
    100%{background-position:0 100%;}
}

.panel{
    position:relative;
    width:90%;
    max-width:900px;
    background:rgba(0,0,0,0.75);
    border:1px solid #00ffae;
    border-radius:14px;
    padding:30px;
    box-shadow:0 0 40px rgba(0,255,174,0.2);
    z-index:2;
}

.panel h1{
    text-align:center;
    font-size:28px;
    margin-bottom:10px;
    color:#ff4d4d;
    letter-spacing:1px;
}

.panel h2{
    text-align:center;
    font-size:14px;
    color:#aaa;
    margin-bottom:30px;
}

.grid{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    gap:20px;
}

.card{
    border:1px solid #00ffae;
    border-radius:10px;
    padding:15px;
    background:rgba(0,255,174,0.05);
}

.card h3{
    font-size:14px;
    margin-bottom:10px;
    color:#00ffae;
}

.card p{
    font-size:13px;
    color:#ccc;
    line-height:1.5;
}

.footer{
    margin-top:30px;
    text-align:center;
    font-size:12px;
    color:#888;
}

.warning{
    margin-top:15px;
    padding:10px;
    border:1px dashed #ff4d4d;
    color:#ff4d4d;
    font-size:12px;
    text-align:center;
}
</style>
</head>

<body>

<div class="lines"></div>

<div class="panel">
    <h1>⚠ SECURITY BREACH SIMULATION ⚠</h1>
    <h2>Educational Demonstration — No Real Data Accessed</h2>

    <div class="grid">
        <div class="card">
            <h3>Access Vector</h3>
            <p>
                • Improper authentication handling<br>
                • Weak credential protection<br>
                • Predictable login flow
            </p>
        </div>

        <div class="card">
            <h3>Exposed Data (Demo)</h3>
            <p>
                • Usernames list<br>
                • Login logic behavior<br>
                • Application structure
            </p>
        </div>

        <div class="card">
            <h3>Attacker Capability</h3>
            <p>
                • Authentication bypass<br>
                • Brute force testing<br>
                • Response analysis
            </p>
        </div>

        <div class="card">
            <h3>Recommended Fixes</h3>
            <p>
                • Prepared statements<br>
                • Password hashing<br>
                • Rate limiting<br>
                • Session hardening
            </p>
        </div>
    </div>

    <div class="warning">
        ⚠ This page is a <b>SIMULATION</b> for cybersecurity education.<br>
        No systems were hacked. No real data is accessed or stored.
    </div>

    <div class="footer">
        Cybersecurity Demonstration • Ethical Hacking Lab
    </div>
</div>

</body>
</html>
