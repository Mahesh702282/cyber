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
<title>Cyber Crime Reporting Portal</title>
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
<h2>Cyber Crime Reporting Portal</h2>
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

<button onclick="showPage('adminLogin')">Admin</button>

<button onclick="logout()">Logout</button>
</nav>

<!-- LOGIN -->
<section id="login" class="active">

<div class="login-left">

<h2 id="formTitle">Login</h2>

<input type="text" id="username" placeholder="Username">
<input type="password" id="password" placeholder="Password">

<button class="login-btn" id="mainBtn" onclick="loginUser()">Login</button>

<p style="text-align:center; margin-top:10px;">
    <a href="forgot_password.php" style="color:#f97316;">
        Forgot Password?
    </a>
</p>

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

<h2>Welcome to cyber crime reporting Portal</h2>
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
<p>Phishing is a cyber crime where attackers send fake emails, SMS, or links pretending to be trusted companies or banks.<br><br>
Never click unknown links or share OTP, passwords, or card details.</p>
</div>

<div class="card">
<img src="https://th.bing.com/th/id/OIP.kaUXGNUlmRv0reEzX4L-XgHaEf?w=258&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
style="width:100%; height:160px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
<h3>🔐 Data Theft</h3>
<p>Data theft means stealing personal or confidential information such as photos, documents, passwords, or bank details.<br><br>
Use strong passwords and avoid sharing personal data on unknown websites.</p>
</div>

<div class="card">
<img src="https://th.bing.com/th/id/OIP.efEHGReVf2F9BsM8ZRAH2wHaEK?w=327&h=184&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
style="width:100%; height:160px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
<h3>💻 Hacking</h3>
<p>Hacking means unauthorized access to accounts, mobiles, computers, or websites.<br><br>
Keep your software updated and enable two-factor authentication for safety.</p>
</div>

<div class="card">
<img src="https://th.bing.com/th/id/OIP.bYRYJsqAR-b62eF2LV8T4wHaFj?w=205&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
style="width:100%; height:160px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
<h3>💰 Online Fraud</h3>
<p>Online fraud happens when criminals cheat people through fake shopping sites, payment links, calls, or investment offers.<br><br>
Verify websites and sellers before making payments.</p>
</div>

<div class="card">
<img src="https://th.bing.com/th/id/OIP.L2MVFaJ6JCYcoGSUeQ7B7QHaE8?w=260&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
style="width:100%; height:160px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
<h3>😟 Cyber Bullying</h3>
<p>Cyber bullying includes online abuse, threats, insults, harassment, or spreading harmful messages on social media.<br><br>
Do not reply. Block, save proof, and report the offender.</p>
</div>

<div class="card">
<img src="https://th.bing.com/th/id/OIP.-aGtK-9a3gMVE67cvWfNIQAAAA?w=152&h=350&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
style="width:100%; height:160px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
<h3>🪪 Identity Theft</h3>
<p>Identity theft happens when someone uses your personal details like Aadhaar, PAN, email, or bank details without permission.<br><br>
Never share sensitive documents with unknown people.</p>
</div>

<div class="card">
<img src="data:image/webp;base64,UklGRoQeAABXRUJQVlA4IHgeAACQeQCdASoOAe0APp1GnUqlo6KiJ5YrwLATiU3IaSarL2E3mvXlPBuvty/7Zzu+t3Nr7HiUbC8zro/zq/7r1mf2ndseZ/zbPxy96n9j35b0Uf1J66GvuPzH5QejPmt9Te0f9t+db8wzL9mGpf2v/pv7l7iv5b/o+E/yv/xvUI9h/6nvve4Htj6AvsB9J/3n5ue+B+B/yPRX7L/8z3AP5f/V/9169f8nxHvuf+59gH+U/1f/Z/4b8tvqG/tv/P/mf9H6gPpH/tf6b/MfIV/Mv69/1f8B7Z3/29uv7Vf/r3Mf2B/7pzOl4FtBaocboXyY126f5L7QLq4EKUEcjWhwuLKDbQOVtolttvu8TLgmsuNGag6jJt3AvZF1vThLx5UTO3s3ZxB873LHiTI8jFn9vBujG6/8we5ATpxgDiUzMO/gz8mqDSO/Q9DFVQikK0rUenzNAWcbzblz+qmywOPKfvyYEBhnUdPuLTi2T3CHev9woTFBkHE+2gEZ7V9QnvHX3v9j0XGxxaAqGE9R0iDws7QGlPs9w69sH1/IxP1cZS/u/EBGgtXU+YwHpp0MeV2+QBNiUC2q0wK4PewBrbSFHiH/5ar+ygW4M9ye7KsLDEu7eWGKwX/TavTmh/ashC8Jpf5Bc9HFxfiUSvBfvorjpcQLtEW6z0kEeEGrw+S2Ll+3hwCgy5UufcBu3nWUhBi3PwpGpivTRRZPdMvjGX1MziG4oeBSt8LHy44mR1eF1AlmGFbwETo+Kpjbk55N+lYpE7gRkq+xQvVS5c48m+FU8EI2q3Va61qv5lfD7KyQJoD+xadMMbTOgpBA52UHHj2CRZ/SNAMH1ptRn9z3n8VzOtSJ7OsaEXmMBriLD4JXdNDMNIPFRo3uwfoavk159gYhY1WBuOS6yhXLBxVhpYqBApFJgDdlKFyAz/DRUDSCr6QTs9TRDgqUW2kJQlO4D09FalNgZ1J4rnoBX9SbhqF93NnU7h0gJ1MINQPXK8mEuPJ0N/D/wOrpsiWtyoBsi00gVaxWH/yegTpC/nn/qZV7+J3JEROG4MHuxOuCc+0hNbHclvAezxtDYAEPvRfZE9O5FHs+eyO2Q97fn/GdCZY/pPqLXnFJ/43iWP5S9OqeWRLz/SRxBcKmQQny+OkZ7/OrTaImxuCBqA/ixs+NN8242ztNxdCR1IGNZHyHjHYi6LRc/pbcuQ3kc7hvljh4nwQXWHxHtdRKVqDP1AuOlt5+C13rog3V29GrOEasWIKW6aFT+pST3PvpoaJTjFnF3eVVn09Vq1Xcq3REgQI9HiKstBB/LRaLUAAA/vAGaxWUzD/iRxQmCcgMUm+zX6QR+rj13SLvPLJdjP0VvR/BWsOZejEMPrPJ14cu8bCf4F2U3KlOg0+BnxGeSIxXBYGDxVg8qtPwKcto4EtPsHZfw7gG8Bz5qRl1DjI3YuFqrPMhv+AhkEX/Giu/6/60zNW7dUYV11rsYRAfbA8oVB5VJ5JnGZ9r+Cm8UG+EHbhGcBqKbG+HVxNT4LVPNhf/uakjpaqUgMfBxb8SxFBtn8JS9RwYCd2GKalXkkrA4YJaoQG3L6UpX/Q4/+0WkaGTQYJKEHzfIqX8RewTY07Q+ERI9Cq6RNVqbJnL1gKo2UMRSY3pNL2ZGdpTWGZzDm2fvYpm8JFDL8mK+nieYmLHEsrajTBDB0UG5NIoMUWweTr5NSJw4my+wwX/MIhPX2mqHjRywn8xgAC2lphhLamF43pVnUHFMP5//Wjk3nx+rTnqMq2eaBi5HuiZryagUeQTfrfsZFMPt/3ZAvxo8ACUM7J4UjTyCQG9MadEAzmAKK91SQV3J/u+p1ShnDXvdgXUPdXXx5Qr0d90NEZVxF+u9dgHImB0WR0dbB/eLBkSQhM8KDGbVKH4wpZzZZKtCIFe/SMqoBcw8F0stdcNq65SIrxzR6H3YbD1VlLTlD7O3Vmozvy2VdtlAiLza3diER7yfQWEigx2ewJ25ZzIqxtqe+AR7fGgVbvNk4YrGQmrOm/HJK657+g01p2LJMbqRwPOdDYdlopHUbqaIaBW4fDoGg93YtH8uBaPIj3ph+/o61T4uTe8NV5UhIfQpn8KprQWg2bQ8s2osRI6EO2WYSWQfMhWvsvSOKlcuUZb24xTB5eMLfYTKKdi2I/4o51u0k2rZSy6KrgKu7rrHsGopHBPxJHXfzSWv3lGJdnwsABNSFYknj/EvrcpxsDBWFuHjd/E7FCv7auDeBOFnVpwq0OaUYaZ4THLdk4yeHuTw7qQxrDnXntzsZC6agi9WJbCeszDQPq1/DFF7Z/8VWK0Rtxjtii8dIURm5gYadCqRcXbe1DUtNIcmATtVZM8AZFlPKs6GSVDLQPigrmNJoy2cf9ie46LelhkzFnF4E9KDfDoz/+spJ4DqiyWuRupGHelYiiOst+mI8DvNfHwvLrvC5npKe4WIqVuDghfaoYuKeomrnSLG9OmQcsyQCcqSOcvxGe41YT2pln2xrD6667ngOy/7k0EC5ZBetWVlqnF3U0SCU/gn+wvxOwYC0wEKjzsTnpSGGYuWMxyz9q0cYFcLy520XSs5WehSC5az0XPH69UrhYiSJGSfljk0Lf9qkjfF84KpikXfBiyyHJExXeOBoVcatcriO71/YzSWe9K7uvRT0EsxKqT/DUwA68VMe+nMIb+6/n4nYaP0iKLgfz56NGXuBtiaYUxh/ulGaFGT7M1lMb2g8+esBjp3MfKxTgs8OwC30bhTZjAnXECGifQkFNWMOvxhHo1U3r1NZiLld2GK2naAMowmFRkYs2a/kMyV7mr6k7llm0z+NLFprYr1A4JWwQ8Vj7KFwcoczFZ9K1EOmqaOJa+f9+gN8hr1tbTl6yDcsiWs0cR3mYDF+cM4TM6F822vFWYMfaYbPR70KuXefNs5zhhqhTWi+QTa5Y0jkfC7mC9eRo6sCs14JrR51IFJE5EdkgbsOvyeiTB6+sV0Xh7pbvlEzksx//N21pbzSUF3ja9rucA78LXlPQ7f8QPrKcmO/mkzIc6CFSSMbenN/HAETuj+1eLPaFvFAfDZmUfNI6RnrgHinxewp43TCnVizMyF1Hs75mTxsFrbXXEOrlp8IPOnkGwxcyFNx4ILGm0xcPqxUWcjHmP1nmhRm88jYvtvh1SYGd89H0i571la0pQ5nH+ZpvZLXx/Hz8G+pSAtE/iozAnOBxfmg5XaGy0140eXCmyU4NFev5hfeOsbO+P2fyXk0wPSHXsLbX6AgpoEkvhbzhMXxogeqj+ATgF1DEw3xPfmLjqzeUjQ6ubBijoq1L2W/epjWb7sat/cE1A12Gh4RJq/59rXToqPmqtq7RLQrHwKcCKzlVcBtFqo+CxiEYw/eLTPgK82F7yZnDMGePsmF+fYHku3gRiRSY54n0811TEOigCOF+iGh+ufSu1P3r7Z7hl8JecaSjn9lhPF0ViG3i8XK3f90/5bVqRs8cpR28HJa9Pl1LX3hSgQJq5NtESCUYc6MSTjx3DUH6RwbikrbFb26KEpuW7isoT9Nl2+gqQQlrvn9qNlhaJTpuwaN9TX5t1G/miB8mUDswu+5/y4TTT9DnxrX5o5kHpszaDfMjZrxzGmGsie/qrvbEByLMca2iJ5Kwlpa6Aq+krFwKbHpZHiLtzVArg/UomOMSR2y2bDrqrUkXP8jqphurObvVkqrzB+rgp79HxT35XZ+gmZMflzOG2y1lWK4/4Gen63qq6O7IaZSuQeMqncvvvvozxqqzwzDywcP7DNWvl0obG8qtv5OCze65mn3W42LGDaP1EQ25Qtv304wocEbGqzmT/28QMwdz+mw5jqslYJmuAf2fEPW3iwUpectgMxzLvwNvBXe6hRwFPg2v3Xg69U6ZjFm2m0J+PWrIBzsmMMSaD/Y/v4JHuOJMM5hCXkqEPPUcmZcVA02klxSgazUUeq14gUmtDx5KAROCNziRVWpbTzAHHS3hLRGhL6smMkqjkcyvgBtz4tz/+jnJKJ6iSkj0GE9PMeU7mVp1xQpcf7nyX6og7h443xTdajDVQd+F4mjlqgAcFjD07r5CE/X6iM6CJ4779EgIJYaiCZFfj1iaGXA5hMZyi8DKXy9okgiBtTm107ifIEwQ3xROMBSp6PKZ8fyBNqOpAUBvi7LhEYKIKjutqsQBCHp3iCj31hjwV5XsbJQWSIZpE9wIsCX8a6+pLTtljLbeicBU/s8tYOOJN6v7W+FK1pveNuWvBY0bjUxZn+hndzulbHT+RksmFnxYRTO8Iwfr0NMvnAJqIEHYfSNqS0FaN7RWuO9Zmq9YE1+bLAevdgLC/Dc0XaqMPvod4guYAWJQyz5Bv7h9Do4tERpeMPmyRku4qaIByNyvGwZ00Q8zb5ZyNkol1sBDUL6PfOVX8hc9G2R6MY/TqeKCCargNCD73t3dDPLRGECEz9YmGpkCzla2KSDsGO0rpXXY97zMxIEptzWIVLJ9CxyoDl9n5pjaeJbWVLmzE8Fa/CO5Y32J9irZwXUb3qNdTkeG4s4b/k2UyDvcuAFyXBQc2MpLs+QPhGuN86RjL5FaZfQ0Xc6r2dBRxu03rfPDeFJ9h5q44YBzUTF7/imm2gw4Fy3Qa9wcc/cORpTbLUo+OWd4bmaC60kPrA+MM/M8Tbdb6eSRGy3FOZRtRRiGTql7Dlft/yXk+unu3oGI8y3SKWvUAGuE1R5K9NDEiMYca/XVZu0LhBqAO+Rr4h6sbJkD0WvC+8/yJHj8ucdgHkPas7Q1aidXV0ZpESaUOz9jK2ArSHNvDCimfh6gszIIZBhSKqX1V0VX8vM7/P4LddImpKWP40El/o8o7Z559Bx2R+ytuZkiDt/A8YZrhxW4ffkOjBGRh7C5LUGTRZAoqMJtyanZN/jcDP1Oc9mzkdhAhM/JgBU6gwEeoMGHHMffsi49KlH0XmiM6XonumJrXm4f2xNXhX7mzFmjthDcnSEY15JzO9vF54zTt5k7qHOFjqYcZ2tNPksuXn80mcz4l+LT/FxdZLlWSU/UfccE17pPEhft0BffFo79E5mUWlEK5wFTO/okdrnIda7TQBcc+DChNhNqFbGatuO1NU+zyVvTCziGDmC6U/CyDiN6PuumiwIeqpBkllGHdCgoC0a3Pi3JkRLkun2u/O4qzCfYjFqpPETpRTJw22LyBA3vBydr9k27PUPcEuq/VPBUp0wES6rkURHTREBrh3b6/zlxf6Dyxzwc6s1W/AZhbmVL0f76xqXf4BikR5uGwFtSRVLaFbUQtXjVqJsE3KusFftRIqMpkHyQjJGEFN8xjM1+4ghoGp1oRoVekrLbG0xtBd0ZQWIU8ZinqptGxBv9qZFI0STgSfNEL7xnDg+m8z2+MnVFeGHxNu8OiTjBb0h2xCE7Ic/b0yJEfswc87gMs5ghB1icn+9+6cbBRYbpxUd15OhbygV4I+E7Eh780ODVx4xgvNfSfMP2W5JY2uxeputJBKZv0CHjzch1H4ajf506HKvfiDTjD4l+jU6KpP/oidm9Q2jYrEUJMI2bvFCSTCiQ5fkizOVYdpiF/NQ8AMNd9YeKvhI5s8L39pfzdxbpJEUrmUf9fpISaAlu3LVnFsBQ3EX9negAYzjXsuaYeP+fo294S777MxyqViJQBCinQ1qZE7Wjo3XDMsTk+ER3a6LhmeZByDiR/Q/u/wmySYYBHAj5V9pmxZeO2viPpkC63xwqX5zLgxLv9c5NjGuVcjzIuNZuldvnBQ4RCH1tVFkSWy1PsFozYnU9V0uViwcL3HuWXxLYsBxmuRT2lU6WPGTxae1/I/V8uFIev/KE1OV5Kn8yO6IVknm/s448EyqExUO87TapX87Q89gmCfAalRN57iHqh6OS6A/TiqUiUpz+NxkRnul7ZM/0XnzhN3+dFQXaUZfDgxGwNNhrhH0qJuj0R8jLVWbkECr6lfcna73/4wVvGZigENGqp9T5FdWC5mmaYijP+7jCJJsOm0A5RpXtd+ylgMjNeM54zGmhpAPOG+zTQlebuMi/unf5MMU+V2YhiOJZG8azglc5hDTyW364lm9JzwWdmUSyjsGGXOSO+dsvu1wIJ+n4rXm7knRSSbqH+NBmH65tjrdoVs10C+mXJVZV0Ioxlxkzs9RMLM7f5VxRngv0AYVK4+9BcrllV2SZCDac6IeKITxKqGv8OUMbQuFO+rVhueYzpWeuzDSw/ccgLihoQPo3FHRNxsUh5bjg2zcgN76jwSzKJ6VaPRtbkcS3IE4DMAD/5iXSgFswvawO9iJWQrjqLU5JLdfYqoiQ0OiczgVVCbvugql/BTstAfrgfQ5Z+exwalOR5orsx4QzrA0aH6TqewySe8JKtgJXAINHNLvfhu+/+Z4f5+yijeULwjiE/XohZf9RrIB26wPSlhNw7qtcORq2+quX2zRxvpqLEJpw8ndwKoKRodrImCjDU1jT4K6EgOQTMmCcIUaVDFcY6c7GPKwlvRlCBcDuIwPEQTELoymLMDGh/QT0WC+XrYOEDN3kRFV4NlHVLbah8GK/gzvYCYxQscPQB7bTZ8wcrtkQI/b1saEGRO1H6/FBudXKexHgJ/j6ZpySenfND/04VvS9nPQSeqRATun/YFTx1sCce6BY7SgstG6UBQKBbDbQ+uaVWRtwrmcR1PXq7Ued6dwnGePlfVQuQE4EYFHRHRczZe6UpyYC4tYrlAbG9B2fHoZLIJ2S3Cg0C/t/HlR/i45LRyf4v40b7SXLfjtH9ExMSVC/1ukd47R/RDi5athnryNwOt1O0qKoCgJ4+8v1yW5+Q0lYou4K4Wtl0EFrL5QZcLsk2oUsKE5fLACzKkca5H029ESUUQqW61Nl7pXAyPdBUOHDJvqGNZghKUdbRlIdWB52HZ1MSA65T4i1ZPXqmqBP6Sj6dSbsV492AW2eFuSfO3APGDDLe0nKXoTq7S4rfVfIdV+WdOxksVztDF0tCQ/aKMcn+enxA+67NiYp+Umxj8AiNbICUtOOgQpWqhmfNL+6/fuKUDuRlzKeS6MntQTu4Sm3nSMLrnj+OyjsCP5VgnbRKGl/fn+Ee7n13FjM8oy0SboRcy/m9AwIXRwqVwDR7viqjFFeFHtqEqQGkuQ0l1zk74PXLx0x3UmqZli8yKddiN8ffs+OOUpqBbn0BSZ5BXpA1wO/ZjD1EoDcf4iv7temhJ6DcX4Pvtw/QJNBNiBo+h91DnYInHw6SzidQJTL++YVzLKhRCaqFGIVAuCIN8huAUfSQpSQwAxDWjZpVaIPiKy/RP/YBe9N9Bf4ac+/D8O2adAmWgchkBNZeZcUSGuTsPny6n+BXbaTF8r2+mrx2KRf0ds7sBCyNVpgYxEusp/zWoRztpwbqLvbYBS71czNyHOQmq719KYr8W5GclVWnGsiqn/4hmO5++eciiYyBDDiMl7zcJzwFFvWIK1SC/2GG57Wa1QbiF9lJAsWW9rugyOy/RRyNlvqZW7LG1Pd9qGPQzI3LhVkM+sPEHcnXFRTpLI+n+h4Jyr4po4+Q/VHT0Ndn6f3V8hW/oLsdcmb8ATy8bkciC0ny1CeSZDcS0GyVsUImMAdyWiZpbEwDoIpNUT7OaR41O9VVjUIpTyM6xavi0B78zmrTGEGZ+50xf1p6Y5iBRXZJ+s4Rqbg5v2/h6+TOyiMbj9/DhofCSMKCNCZCk0dm8G6fZ6uPVrQLJx2qPmR+PWW9qBBb2nDWCcUj0PSNTnceIE6n/3Ls7CdRaofMQAcRt9nbw7t1Jpr7D22haA3Ty+C6ejhNrDBozB0ndCa8gIGzWn+hXCEgvqM1NamZ8zwFcvLlDzfQWbbMsHkjVSPRNefi/EsFgTw5kLOCt/uxSrDUF1zeCm5vY+ufaXo+UAaBKYPUr5PUxmEi4Kvvt05v6E/8ZJ16DR4LPhi2PmjqR4xf5Ot+o5d+RcLcZaJHav0c5d/8tzoIZHS/emR4jKh2nyEjBGpcNNcgKO/RKkU5NVFtZtpZS4TRIDoHu9ioRX6pe+lfQAnHfJcdROgLcVRzX8C1TGVB7bsWprGPHlzUj706DnfBGBrxch+HOKgNC/W+EcviMIgL2Eh8nc+DE0RtxjDG9UfZOYlU5aIMX3RpzEjy4MwlwqHzWDNj20fUZrFMPiLBlEQyME7auwRATMy7vMlRa8fDEflIx2QdEA4hcSrrDkzziGi0ZVNlWeZwOt46Lz62CkKUBR/mPstHfADx/w8n8MzTrfO1w0/0FCUgZUO6gBD1yc8y8O/YGR4pwmI6RG4M/HYh/LOY4ym6tTAT1gA1y8gJp6pkyLeoHKLYz5Q0YCIHqBRktG1t71WQOUrd/qJqBp4ph/7oq0PwH/f5dK16rCKrMEPSoGVGR5PziXPECt1sKn7bMWYJOaGk9zADmYF7h07S7c/+f6b5TAhOycFCfND7c80H+MJGkuxemtprl2VkyAuW8Yhw0OGdruLmsI0tCOnjNX2J7Pkcf/9gG760/8evgnHDoWJITBmHhg28ZW0QEQPYghQq1hV60jz6u9wUIl4ZVtJIq5sUtj+IBa+dNSikMQJBPi8iJ7/AeyDz/nZcLkSLSgCw1fcdIU9ahGN+Wsl9GYViNsnWiQDJFsC0yH1sHJQeIioobomPewyYvO3bRld8V7SdeonIoFMPhJMIayY2z6HErqT7TUwnxhEV3Jk14vF+q3iY0QOmm5F3fFKfDPWwpWyS+53bGSf3sz8goeV/+J0mC4SY6LgdqqBAG/iXGDM1sB/0Wjm9c/kuhES6PGFgcyct9kGVSwFcdX+CwDCqzZ/2S97TLr3YuslB91ib1MNH/l5W7xBB2MbeL2ht0C2lz3Blh24e1I9/iNxVYw5mkMmqudQdNDXTwidveMuhBjddsFvd5Mxh6TfLJ8RGUyukgLoVE58Pb7NwZm998KCE5dY99FA5ikUyqPAxavyAiu2pduXF1j7Hwpduxh/2INrUz0jQgXBT4JPojAOJ1MoajN4F5z9jtf/8A7AiDHQQbXxHhN9xitTmPguJ5ZUqQPd9EF8VQD1fuDU5s/akYMj/18/vnpolIF+NJYmzCUp3R9eAhen+wnCFiQzHAU3eFVErf+jOpVCnheDbLoLsG2r2ldO70rAxB3fU9Q+0F2BH/Soh8mlqStLIi0Rwuz/eOOfrexBNbem6nf5YSnVEG0vhbJaF40Sm69Y/Ols6v18RgDE44z635JGKyGABwK1akP/JKdDfC8JoGf+39gx4VpaEDPr5VC5A9sxWcOvUrhcPPi0/4PtRMvsvVP9+/gaCCarwiChIIc5AcT6sBfRyVulDEPCFPEMaLz1jWlnEaTOBkojNxXrEX2khCGon+eB+n9btkyzk00jZikgAsuAeiqcHqaGbbA3q/5Vyicf7dOGBKm6j0Ka64yamvQRTEQ6aoSplx4VuVC9oPYA4j8w/AJx/9DOlWRiq58BrdidKY05gKEM0vtGdRRuPFNqPkdpBRjrtQIJmK6vG1bk6Qg0wp4wstp3byTHLYP6jsefzIJ+xeL2N9HOPm5sHbjpLiwPlJlXsWxcMjMbJFYlggXYtxBWGixtX9eGJOoLAuM6OkJmMrZvmHDZJwUpqvVIBWI4FA+zBl603itzOQ0ErzQ2G7+isRy4o+GkKIVUySfyt6nmzGoA254AMP55Ty9Wkw2q64pYoA9wtJsq7TZigC5qcCzUYkjDb/IBZ5b5sr1aoZhdF4NHC2GmzXU/TVvIWZyEe7NZe6YzAxxSAJT7CD/9eYN45gdIfWiylO9oeGxn2bx/LM2jgH68Z3YMWn2I5Kkd4u8Sk9GzyvmbwOh0b8NAWp1KGnYhzmxaFuFAmcX06MG61O3UNC2nw8EuLj5zDWgOdJuUZDm4930CJ7n9VzKfejNH+hOnHcI6YRk6noXwu6g1cGle9Y4nL/xev42neRhDc+mDcpXW3yK345Z13VW/patWtnZoXTHulIKcw/VfV1ugkV9btNayIeg339g0p0sUCUnLKn/f4nvFb6vRh34bDNsEoP6amKMAVVyAauGAAAGGEC9g9r121lcuLTnITNCgPO28roMdHhPUwydf/Nih6LDitNAPE+EQ7gyTKhNlPbSjUSVQv2qCweLzm3agEiGr9jc7lKZSvz8jOh0TPRUz+DQTeY8ZdvIB10DwN68Sx/gIG/eXOLss89cDjnVgkPuQrw7pfG9mBkt9pB5UZlYQmKk5jfmdyyE20xy2ocU27X+jd9EWAvFTg0ww8RXX9QbuWFI8rBkeDIz5SKPiXONfXgMJb+D788PBOvyByAvHfqggJTi6yRqkX5IVzPbkJOCD6oE4kuXI9Jg/UX5VNwJJxbyczG5lGO4gxKpHa0DwNA9teRm4h2J5Cb08UJXImg2Lai8W3oxGIhNnHLwRZtCDmoeIwBQ7MXOM3ifad6SoAReWOf6/FWQqjNdkF4/wxgAA="
style="width:100%; height:160px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
<h3>👤 Fake Profile</h3>
<p>Fake profile crime happens when someone creates a false social media account using another person’s name or photo.<br><br>
Report fake accounts and avoid accepting unknown friend requests.</p>
</div>

<div class="card">
<img src="https://th.bing.com/th/id/OIP.3z9xCBIXVWnUVVnAC20gEQHaEO?w=287&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
style="width:100%; height:160px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
<h3>📲 UPI Fraud</h3>
<p>UPI fraud happens when scammers trick users into entering UPI PIN, sharing OTP, or clicking fake payment links.<br><br>
Remember: receiving money never requires entering UPI PIN.</p>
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

<select id="crime" required>
    <option value="">Select Crime Type</option>
    <option value="Phishing">Phishing</option>
    <option value="Data Theft">Data Theft</option>
    <option value="Hacking">Hacking</option>
    <option value="Online Fraud">Online Fraud</option>
    <option value="Cyber Bullying">Cyber Bullying</option>
    <option value="Identity Theft">Identity Theft</option>
    <option value="Fake Profile">Fake Profile</option>
    <option value="UPI Fraud">UPI Fraud</option>
</select>

<textarea id="description" placeholder="Describe Incident" required></textarea>

<button class="submit">Submit Complaint</button>

</form>
</section>

<!-- VIEW -->
<section id="view">
<h2>All Complaints</h2>
<table>
<thead>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Crime</th>
    <th>Status</th>
    <th>Date & Time</th>
</tr>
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

<!-- ADMIN LOGIN -->
<section id="adminLogin">

<h2>Admin Login</h2>

<input type="text" id="adminUser" placeholder="Admin Username">

<input type="password" id="adminPass" placeholder="Admin Password">

<button class="submit" onclick="adminLogin()">
Login as Admin
</button>

</section>

<!-- ADMIN PANEL -->
<section id="adminPanel">

<h2>Admin Complaint Panel</h2>

<h3>All Complaints</h3>

<table>

<thead>

<tr>
<th>ID</th>
<th>Name</th>
<th>Crime</th>
<th>Description</th>
<th>Status</th>
<th>Date & Time</th>
<th>Admin Message</th>
</tr>

</thead>

<tbody id="adminTableData"></tbody>

</table>

<br><hr><br>

<h3>Update Complaint</h3>

<input type="text"
id="adminComplaintId"
placeholder="Enter Complaint ID">

<select id="adminStatus">

<option>Pending</option>

<option>Under Investigation</option>

<option>Resolved</option>

<option>Rejected</option>

</select>

<textarea id="adminNote"
placeholder="Write Admin Message"></textarea>

<button class="submit"
onclick="updateComplaint()">

Update Complaint

</button>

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
    Cyber Crime Reporting Portal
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
    Cyber Security Coordinator (NCSC)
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
<p>© 2026 Cyber Crime Reporting Portal | Ministry of Home Affairs | Government of India</p>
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

    if(id === ""){
        alert("Enter Complaint ID");
        return;
    }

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
            return;
        }

        let result = JSON.parse(data);

        let color = "black";

        if(result.status === "Pending") color = "orange";
        else if(result.status === "Resolved") color = "green";
        else if(result.status === "Rejected") color = "red";

       resultDiv.innerHTML = `
    <h3>Complaint Details</h3>
    <table border="1" cellpadding="8">
        <tr><th>ID</th><td>${result.complaint_id}</td></tr>
        <tr><th>Name</th><td>${result.name}</td></tr>
        <tr><th>Crime</th><td>${result.crime}</td></tr>
        <tr><th>Description</th><td>${result.description}</td></tr>
        <tr><th>Date & Time</th><td>${result.created_at}</td></tr>

        <tr>
            <th>Status</th>
            <td style="color:${color}; font-weight:bold;">
                ${result.status}
            </td>
        </tr>

        <!-- ✅ ADD THIS -->
        <tr>
            <th>Authority Update</th>
            <td style="background:#f1f5f9; padding:10px;">
                ${result.admin_note ? result.admin_note : "No update yet"}
            </td>
        </tr>

    </table>
`; 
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
    fetch("fetch_complaint.php")
    .then(response => response.json())
    .then(data => {

        let table = document.getElementById("tableData");
        table.innerHTML = "";

        if(data.length === 0){
            table.innerHTML = "<tr><td colspan='4'>No complaints found</td></tr>";
            return;
        }

        data.forEach(row => {

            let color = "black";

            if(row.status === "Pending") color = "orange";
            else if(row.status === "Resolved") color = "green";
            else if(row.status === "Rejected") color = "red";

            table.innerHTML += `
                <tr>
                    <td>${row.complaint_id}</td>
                    <td>${row.name}</td>
                    <td>${row.crime}</td>
                    <td style="color:${color}; font-weight:bold;">
                        ${row.status}
                    </td>
                    <td>${row.created_at}</td>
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

function adminLogin(){

    let user =
    document.getElementById("adminUser").value.trim();

    let pass =
    document.getElementById("adminPass").value.trim();

    if(user === "mahesh" && pass === "mr360"){

        alert("Admin Login Success");

        showPage("adminPanel");

        loadAdminComplaints();

    }else{

        alert("Invalid Admin Login");

    }
}

function loadAdminComplaints(){

    fetch("fetch_complaint.php")

    .then(response => response.json())

    .then(data => {

        let table =
        document.getElementById("adminTableData");

        table.innerHTML = "";

        if(data.length === 0){

            table.innerHTML =
            "<tr><td colspan='5'>No complaints found</td></tr>";

            return;
        }

        data.forEach(row => {

            table.innerHTML += `
                <tr>

                    <td>${row.complaint_id}</td>

                    <td>${row.name}</td>

                    <td>${row.crime}</td>
                
                    <td>${row.description}</td>

                    <td>${row.status}</td>

                    <td>${row.created_at}</td>

                    <td style="
                        color:${row.admin_note ? 'green' : 'red'};
                        font-weight:bold;
                    ">

                    ${row.admin_note ? row.admin_note : "No update yet"}

                    </td>

                </tr>
            `;
        });

    })

    .catch(error => console.error(error));
}

function updateComplaint(){

    let id =
    document.getElementById("adminComplaintId").value.trim();

    let status =
    document.getElementById("adminStatus").value;

    let note =
    document.getElementById("adminNote").value.trim();

    if(id === "" || note === ""){

        alert("Enter Complaint ID and Message");

        return;
    }

    fetch("update_status.php", {

        method: "POST",

        headers: {
            "Content-Type":
            "application/x-www-form-urlencoded"
        },

        body:
        "id=" + encodeURIComponent(id) +

        "&status=" + encodeURIComponent(status) +

        "&admin_note=" + encodeURIComponent(note)

    })

    .then(res => res.text())

    .then(data => {

        data = data.trim();

        if(data === "success"){

            alert("Complaint Updated");

            loadAdminComplaints();

        }else{

            alert("Update Failed");

        }

    });
}
</script>

</body>
</html>