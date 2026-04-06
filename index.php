<?php
$conn = mysqli_connect("localhost","root","","cyber",3308);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NCRP - National Cyber Crime Reporting Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:Segoe UI, Arial;
    background:#f1f5f9;
}

/* HEADER */
header{
    background:linear-gradient(90deg,#1e3a8a,#2563eb,#1e40af);
    color:white;
    text-align:center;
    padding:25px 10px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
}

/* Title Style */
header h2{
    margin:0;
    font-size:30px;
    font-weight:700;
    letter-spacing:1px;
    text-shadow:0 0 8px rgba(255,255,255,0.3);
}

/* Subtitle Style */
header p{
    margin-top:8px;
    font-size:15px;
    opacity:0.9;
}

/* NAV */
nav{
    display:flex;
    justify-content:center;
    background:#0f172a;
    flex-wrap:wrap;
}
nav button{
    padding:14px 18px;
    border:none;
    background:none;
    color:white;
    cursor:pointer;
}
nav button:hover{background:#2563eb;}

/* SECTIONS */
section{
    display:none;
    padding:30px;
    max-width:1100px;
    margin:auto;
    animation:fade 0.5s ease;
}
section.active{display:block;}

@keyframes fade{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

/* BANNER SLIDER */
.banner{
    position:relative;
    height:350px;
    border-radius:12px;
    overflow:hidden;
    margin-bottom:30px;
}
.slide{
    position:absolute;
    width:100%;
    height:100%;
    background-size:cover;
    background-position:center;
    opacity:0;
    transition:opacity 1s ease;
}
.slide.active{opacity:1;}

.banner-text{
    position:absolute;
    bottom:30px;
    left:30px;
    color:white;
    background:rgba(0,0,0,0.6);
    padding:15px;
    border-radius:8px;
}

/* CARDS */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:20px;
    margin-top:20px;
}
.card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}
.card:hover{transform:translateY(-6px);}

/* FORM */
input,textarea{
    width:100%;
    padding:12px;
    margin-top:10px;
    border-radius:6px;
    border:1px solid #ccc;
}
button.submit{
    margin-top:18px;
    padding:12px;
    width:100%;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
button.submit:hover{background:#1e40af;}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
}
th,td{
    padding:12px;
    border:1px solid #ddd;
}
th{
    background:#1e40af;
    color:white;
}

footer{
    background:#0f172a;
    color:white;
    text-align:center;
    padding:14px;
    margin-top:40px;
}
/* MODERN LOGIN PAGE */
#login{
    padding:0;
}
#login.active{
    display:flex;
    height:100vh;
}

.login-left{
    width:50%;
    background:linear-gradient(135deg,#1f2937,#111827);
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    padding:60px;
}

.login-left h2{
    font-size:32px;
    margin-bottom:30px;
}

.login-left input{
    background:transparent;
    border:none;
    border-bottom:2px solid #aaa;
    color:white;
    margin-bottom:25px;
    font-size:16px;
}

.login-left input:focus{
    outline:none;
    border-bottom:2px solid #f97316;
}

.login-btn{
    padding:12px;
    border:none;
    border-radius:25px;
    background:linear-gradient(90deg,#f97316,#ea580c);
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.login-btn:hover{
    opacity:0.85;
}

.login-right{
    width:50%;
    background:linear-gradient(135deg,#7c2d12,#ea580c);
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    padding:40px;
    text-align:center;
}

.login-right img{
    width:150px;
    margin-bottom:20px;
}

.login-right h3{
    font-size:28px;
    margin-bottom:15px;
}

.login-right p{
    max-width:400px;
    line-height:1.6;
}
/* LOGIN ANIMATION */
.login-left{
    width:50%;
    background:linear-gradient(135deg,#1f2937,#111827);
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    padding:60px;

    /* animation */
    animation:slideLeft 1s ease forwards;
}

.login-right{
    width:50%;
    background:linear-gradient(135deg,#7c2d12,#ea580c);
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    padding:40px;
    text-align:center;

    /* animation */
    animation:slideRight 1s ease forwards;
}

/* Start positions */
@keyframes slideLeft{
    from{
        transform:translateX(-100%);
        opacity:0;
    }
    to{
        transform:translateX(0);
        opacity:1;
    }
}

@keyframes slideRight{
    from{
        transform:translateX(100%);
        opacity:0;
    }
    to{
        transform:translateX(0);
        opacity:1;
    }
}
/* EMERGENCY HELPLINE BAR */
.emergency-bar{
    background:linear-gradient(90deg,#b91c1c,#ef4444);
    color:white;
    font-weight:bold;
    padding:10px;
    font-size:15px;
    letter-spacing:0.5px;
}
.emergency-card{
    transition:0.4s;
    position:relative;
}

.emergency-card:hover{
    transform:translateY(-10px) scale(1.02);
    box-shadow:0 12px 25px rgba(0,0,0,0.2);
}

.emergency-card h3{
    color:#1e40af;
}

.emergency-card button{
    margin-top:12px;
}
</style>
</head>

<body>

<header>
<h2>National Cyber Crime Reporting Portal</h2>
<p>Ministry of Home Affairs | Government of India</p>
</header>

<div class="emergency-bar">
    <marquee behavior="scroll" direction="left">
        🚨 Emergency Helpline: 1930 for Immediate Financial Fraud Assistance |
        ⚠️ Never Share OTP / Bank Details with Anyone |
        📢 Report Cyber Crime at the Earliest to Prevent Further Loss |
        🔐 Stay Alert • Stay Safe
    </marquee>
</div>

<nav id="mainNav" style="display:none;">
<button onclick="showPage('home')">Home</button>
<button onclick="showPage('about')">About</button>
<button onclick="showPage('awareness')">Awareness</button>
<button onclick="showPage('emergency')">Emergency</button>
<button onclick="showPage('complaint')">File Complaint</button>
<button onclick="showPage('view')">View</button>
<button onclick="showPage('search')">Search</button>
<button onclick="logout()">Logout</button>
</nav>

<!-- LOGIN -->
<section id="login" class="active">

<div class="login-left">

<h2 id="formTitle">Login</h2>

<input type="text" id="username" placeholder="Username">
<input type="password" id="password" placeholder="Password">

<button class="login-btn" id="mainBtn" onclick="loginUser()">Login</button>

<p style="margin-top:20px;" id="toggletext">
Don't have an account?
<a href="#" onclick="showRegister(); return false;" style="color:#f97316;">Create Account</a>
</p>

</div>

<div class="login-right">

<img src="https://upload.wikimedia.org/wikipedia/commons/5/55/Emblem_of_India.svg" alt="Gov Logo">

<h3>National Cyber Crime Reporting Portal</h3>

<p>
Securely report cyber crimes including financial fraud, phishing,
identity theft and social media abuse.
<br><br>
📞 Emergency Helpline: 1930  
<br>
🔐 Your data is protected under IT Act 2000.
</p>

</div>

</section>

<!-- HOME -->
<section id="home">

<div class="banner">
<div class="slide active" style="background-image:url('https://www.nhbr.com/content/uploads/2023/04/r/f/cybersecurity.jpg');"></div>
<div class="slide" style="background-image:url('https://redsquid.co.uk/wp-content/plugins/phastpress/phast.php/c2VydmljZT1pbWFnZXMmc3JjPWh0dHBzJTNBJTJGJTJGcmVkc3F1aWQuY28udWslMkZ3cC1jb250ZW50JTJGdXBsb2FkcyUyRjIwMjMlMkYwMyUyRkhvdy1Uby1Qcm9tb3RlLUN5YmVyLVNlY3VyaXR5LUF3YXJlbmVzcy0xLmpwZyZjYWNoZU1hcmtlcj0xNjgwMDk1MjExLTM2NzA0MCZ0b2tlbj00YTY1MjM2ODNlODZiZDA3.q.jpg');"></div>
<div class="slide" style="background-image:url('https://images.wallpapersden.com/image/download/cybersecurity-core_bmdrZ2mUmZqaraWkpJRmbmdsrWZlbWU.jpg');"></div>
<div class="banner-text">
<h2>Report Cyber Crime Securely</h2>
<p>Protecting Citizens in Digital India</p>
</div>
</div>

<h2>Welcome to NCRP Portal</h2>
<p>This portal allows citizens to report cyber crimes including financial fraud, social media abuse, phishing attacks, identity theft and more.</p>

<div class="grid">
<div class="card">
<h3>🚨 24/7 Helpline</h3>
<p>Dial 1930 immediately for financial fraud cases.</p>
</div>
<div class="card">
<h3>🔐 Secure Reporting</h3>
<p>Your complaint information is confidential and encrypted.</p>
</div>
<div class="card">
<h3>⚖ Legal Support</h3>
<p>Cyber crimes are handled under IT Act 2000 & IPC laws.</p>
</div>
</div>
</section>

<!-- ABOUT -->
<section id="about">
<h2>About the Portal</h2>
<img 
  src="https://pakistanhouse.net/wp-content/uploads/2022/07/is-cybersecurity-hard-scaled-1.jpg"
  alt="Cyber Security"
  style="width:100%; max-height:350px; object-fit:cover; border-radius:12px; margin:20px 0;">
<p>The National Cyber Crime Reporting Portal is an initiative by the Government of India to provide a platform for victims to report cyber crimes online.</p>
<p>In today’s digital world, your website is more than just an online presence—it’s a gateway to your business, data, and reputation. Web Cyber Security is the shield that protects this gateway from cyber threats, data breaches, and malicious attacks.

We focus on securing websites, web applications, and online platforms against vulnerabilities such as hacking, malware, phishing, SQL injection, and unauthorized access. Our approach combines advanced security technologies with proactive monitoring to ensure your web assets remain safe, reliable, and always available.

Cyber threats evolve every day—and so do we. By staying ahead of attackers, we help businesses build trust with their users, protect sensitive information, and maintain uninterrupted digital operations. Whether you run a small website or a large-scale web application, strong cyber security isn’t optional—it’s essential.

What We Protect</p>

<p>🔐 User data and sensitive information

🌐 Websites and web applications

🛡️ Servers, databases, and APIs

⚡ Performance, uptime, and brand reputation

Secure your web. Protect your future.</p>
</section>

<!-- AWARENESS -->
<section id="awareness">
<h2>Cyber Crime Awareness</h2>
<div class="grid">

<div class="card">
<img src="https://as2.ftcdn.net/v2/jpg/04/75/89/23/1000_F_475892326_G6zGC4pBpxYdq6cIuSvw4Gk8q2PzH3Rj.jpg"
     style="width:100%; height:160px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
<h3>🎣 Phishing</h3>
<p>
Phishing is a cyber crime where attackers send fake emails, SMS, or messages
pretending to be banks, government agencies, or trusted companies.
<br><br>
Victims are tricked into sharing OTPs, passwords, card details, or clicking
malicious links that steal personal and financial information.
<br><br>
<strong>Awareness guidance by the Indian Computer Emergency Response Team (CERT-In).</strong>
</p>
</div>

<div class="card">
<img src="https://static.digit.in/Online-Investment-Scam-News.png"
     style="width:100%; height:160px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
<h3>📈 Online Investment Scam</h3>
<p>
Fraudsters lure people through fake trading apps, social media ads, and WhatsApp
groups promising guaranteed high returns in a short time.
<br><br>
Once money is invested, victims are blocked or asked to pay more fees, resulting
in heavy financial loss.
<br><br>
<strong>Investor alerts issued by the Securities and Exchange Board of India (SEBI).</strong>
</p>
</div>

<div class="card">
<img src="https://miro.medium.com/v2/da:true/resize:fit:1200/0*HdakWQoXg3C4WVRD"
     style="width:100%; height:160px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
<h3>📱 Social Media Crime</h3>
<p>
Criminals create fake profiles to impersonate individuals, spread misinformation,
or gain trust for blackmail and fraud.
<br><br>
This includes account hacking, identity theft, online harassment, and misuse of
personal photos or videos.
<br><br>
<strong>Safety recommendations by the Indian Computer Emergency Response Team (CERT-In).</strong>
</p>
</div>

</div>
</section>

<!-- EMERGENCY -->
<section id="emergency">
<h2>Emergency & Help</h2>

<div class="grid">

<!-- HELPLINE -->
<div class="card emergency-card">
<img src="https://www.the420.in/wp-content/uploads/2024/01/Report-cyber-crime-in-India-dial-1930-1024x614.jpg"
style="width:100%; height:160px; object-fit:cover; border-radius:10px; margin-bottom:10px;">

<h3>📞 National Helpline 1930</h3>

<p>
If you experience financial cyber fraud such as UPI scams,
credit card fraud, or online payment theft, call the national
cyber crime helpline immediately.
</p>
<h2>Emergency Help</h2>
<a href="tel:1930">📞 Call Cyber Crime Helpline 1930</a>
<a href="https://cybercrime.gov.in" target="_blank">
<button class="submit">Visit Official Portal</button>
</a>

</div>


<!-- POLICE -->
<div class="card emergency-card">

<img src="https://wallpapers.com/images/hd/indian-police-patrolling-v164u1myjej21v19.jpg"
style="width:100%; height:160px; object-fit:cover; border-radius:10px; margin-bottom:10px;">

<h3>🏢 Cyber Crime Police</h3>

<p>
Serious cyber crimes like identity theft, cyber stalking,
or harassment should be reported to the nearest
Cyber Crime Police Station.
</p>

<a href="https://cybercrime.gov.in/Webform/Crime_AuthoLogin.aspx" target="_blank">
<button class="submit">Find Cyber Police</button>
</a>

</div>


<!-- EMAIL -->
<div class="card emergency-card">

<img src="https://cdn3.vectorstock.com/i/1000x1000/50/72/technical-email-support-service-with-man-online-vector-7335072.jpg"
style="width:100%; height:160px; object-fit:cover; border-radius:10px; margin-bottom:10px;">

<h3>📧 Email Support</h3>

<p>
For queries or follow-ups, you can contact the
Ministry of Home Affairs cyber crime support.
</p>
<a href="mailto:ccps@kar.nic.in?subject=Cyber Crime Complaint&body=Please describe your issue here">
📧 Report Cyber Crime via Email
</a>
<a href="mailto:cybercrime-mha@gov.in">
<button class="submit">Send Email</button>
</a>

</div>

</div>
</section>

<!-- FILE -->
<section id="complaint">
<h2>File Complaint</h2>
<form onsubmit="submitComplaint(event)">
<input type="text" id="name" placeholder="Full Name" required>
<input type="text" id="crime" placeholder="Type of Crime" required>
<textarea id="description" placeholder="Describe Incident" required></textarea>
<button class="submit">Submit Complaint</button>
</form>
</section>

<!-- VIEW -->
<section id="view">
<h2>All Complaints</h2>
<table>
<thead>
<tr><th>ID</th><th>Name</th><th>Crime</th></tr>
</thead>
<tbody id="tableData"></tbody>
</table>
</section>

<!-- SEARCH -->
<section id="search">
<h2>Search Complaint by ID</h2>
<input type="text" id="searchId" placeholder="Enter Complaint ID">
<button class="submit" onclick="searchComplaint()">Search</button>
<div id="result" style="margin-top:20px;"></div>
</section>

<footer class="gov-footer">

<div class="footer-top" style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:30px; padding:20px;">

<!-- LEFT SIDE -->
<div class="footer-column" style="flex:1; min-width:260px; text-align:left;">
<h3>National Cyber Crime Reporting Portal</h3>
<p>An initiative of Ministry of Home Affairs, Government of India.</p>
<p>
This portal is dedicated to reporting cyber crimes related to women,
children, and financial fraud.
</p>
</div>

<!-- RIGHT SIDE -->
<div class="footer-column" style="flex:1; min-width:260px; text-align:right;">

<h3>Quick Links</h3>
<p>
  <a href="https://cybercrime.gov.in" target="_blank" style="color:white; text-decoration:none;">
    National Cyber Crime Reporting Portal
  </a>
</p>

<p>
  <a href="https://www.cert-in.org.in" target="_blank" style="color:white; text-decoration:none;">
    CERT-In (Indian Computer Emergency Response Team)
  </a>
</p>

<p>
  <a href="https://www.dscsi.in" target="_blank" style="color:white; text-decoration:none;">
    Data Security Council of India (DSCI)
  </a>
</p>

<p>
  <a href="https://www.mygov.in/cyber-surakshit-bharat" target="_blank" style="color:white; text-decoration:none;">
    Cyber Surakshit Bharat Initiative
  </a>
</p>

<p>
  <a href="https://www.ncsc.gov.in" target="_blank" style="color:white; text-decoration:none;">
    National Cyber Security Coordinator (NCSC)
  </a>
</p>

<!-- SOCIAL MEDIA -->
<div style="margin-top:15px;">
<a href="#" title="Twitter">
<img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" width="28" style="margin-left:8px;">
</a>

<a href="#" title="Facebook">
<img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" width="28" style="margin-left:8px;">
</a>

<a href="#" title="Instagram">
<img src="https://cdn-icons-png.flaticon.com/512/733/733558.png" width="28" style="margin-left:8px;">
</a>

<a href="#" title="YouTube">
<img src="https://cdn-icons-png.flaticon.com/512/733/733646.png" width="28" style="margin-left:8px;">
</a>
</div>

</div>

</div>

<div class="footer-bottom" style="border-top:1px solid #334155; padding-top:10px;">
<p>© 2026 National Cyber Crime Reporting Portal | Ministry of Home Affairs | Government of India</p>
<p>Last Updated: January 2026 | Best Viewed in Modern Browsers</p>
</div>

</footer>


<script>
function showPage(page){
    document.querySelectorAll("section").forEach(s => s.classList.remove("active"));
    document.getElementById(page).classList.add("active");
    if(page === "view") loadData();
}

function showRegister(){
    document.getElementById("formTitle").innerText = "Register";
    document.getElementById("mainBtn").innerText = "Register";
    document.getElementById("mainBtn").setAttribute("onclick","registerUser()");

    document.getElementById("toggletext").innerHTML = `
    Already have an account?
    <a href="#" onclick="showLogin(); return false;" style="color:#f97316;">Login</a>
    `;
}

function showLogin(){
    document.getElementById("formTitle").innerText = "Login";
    document.getElementById("mainBtn").innerText = "Login";
    document.getElementById("mainBtn").setAttribute("onclick","loginUser()");

    document.getElementById("toggletext").innerHTML = `
    Don't have an account?
    <a href="#" onclick="showRegister(); return false;" style="color:#f97316;">Create Account</a>
    `;
}
function registerUser(){
    let user = document.getElementById("username").value.trim();
    let pass = document.getElementById("password").value.trim();

    fetch("register.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `username=${encodeURIComponent(user)}&password=${encodeURIComponent(pass)}`
    })
    .then(res => res.text())
    .then(data => {
        data = data.trim();
        if(data == "exists"){
            alert("Username already exists");
        } else if(data == "success"){
            alert("Account created successfully. Please login.");
            showLogin(); // This switches back to login form
        }
    });
}
function loginUser(){
    let user = document.getElementById("username").value.trim();
    let pass = document.getElementById("password").value.trim();

    if(!user || !pass){
        alert("Please enter username and password");
        return;
    }

    fetch("login.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `username=${encodeURIComponent(user)}&password=${encodeURIComponent(pass)}`
    })
    .then(res => res.text())
    .then(data => {
        data = data.trim();
        if(data === "success"){
            document.getElementById("login").classList.remove("active");
            document.getElementById("mainNav").style.display = "flex";
            showPage("home");
        } else {
            alert("Invalid username or password");
        }
    })
    .catch(err => console.error(err));
}
function logout(){
    window.location.href = "logout.php";
}
function searchComplaint(){

    let id = document.getElementById("searchId").value.trim();

    fetch("search.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "complaint_id=" + encodeURIComponent(id)
    })
    .then(res => res.text())
    .then(data => {

        let resultDiv = document.getElementById("result");

        if(data === "not_found"){
            resultDiv.innerHTML = "<p style='color:red;'>Complaint Not Found</p>";
        }
        else{
            let result = JSON.parse(data);

            resultDiv.innerHTML = `
                <h3>Complaint Details</h3>
                <table border="1" cellpadding="8">
                    <tr>
                        <th>Complaint ID</th>
                        <td>${result.complaint_id}</td>
                    </tr>
                    <tr>
                        <th>Name</th>
                        <td>${result.name}</td>
                    </tr>
                    <tr>
                        <th>Crime</th>
                        <td>${result.crime}</td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td>${result.description}</td>
                    </tr>
                </table>
            `;
        }

    })
    .catch(err => console.error(err));
}
function submitComplaint(e){
    e.preventDefault(); // prevents page reload

    let name = document.getElementById("name").value.trim();
    let crime = document.getElementById("crime").value.trim();
    let description = document.getElementById("description").value.trim();

    fetch("submit_complaint.php", {
        method: "POST",
        headers: {"Content-Type":"application/x-www-form-urlencoded"},
        body: `name=${encodeURIComponent(name)}&crime=${encodeURIComponent(crime)}&description=${encodeURIComponent(description)}`
    })
    .then(res => res.text())
    .then(data => {
        data = data.trim();
        if(data === "login"){
            alert("Please login first");
        } else {
            alert("Complaint Submitted. ID: " + data);
            e.target.reset(); // reset form
        }
    })
    .catch(err => console.error(err));
}
function loadData(){
    fetch("fetch_complaint.php")   // ✅ correct file name
    .then(response => response.json())
    .then(data => {

        let table = document.getElementById("tableData");
        table.innerHTML = "";

        if(data.length === 0){
            table.innerHTML = "<tr><td colspan='3'>No complaints found</td></tr>";
            return;
        }

        data.forEach(row => {
            table.innerHTML += `
                <tr>
                    <td>${row.complaint_id}</td>
                    <td>${row.name}</td>
                    <td>${row.crime}</td>
                </tr>
            `;
        });

    })
    .catch(error => console.error("Error:", error));
}
/* Banner Slider */
let slides = document.querySelectorAll(".slide");
let index = 0;
setInterval(() => {
    slides[index].classList.remove("active");
    index = (index + 1) % slides.length;
    slides[index].classList.add("active");
}, 4000);
</script>

</body>
</html>