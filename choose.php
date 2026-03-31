<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Path To Success</title>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, Helvetica, sans-serif;
}

.hero{
height:100vh;
background:url('background.png') no-repeat center center/cover;
position:relative;
}

.overlay{
width:100%;
height:100%;
background:rgba(0,0,0,0.7);
display:flex;
align-items:center;
justify-content:center;
}

.content{
text-align:center;
color:white;
max-width:1000px;
padding:20px;

/* Animation */
animation:fadeIn 2s ease;
}

/* LOGO */
.logo{
width:90px;
margin-bottom:10px;
animation:zoomIn 1.5s ease;
}

h1{
font-size:32px;
margin-bottom:5px;
animation:slideDown 1.2s ease;
}

h2{
font-size:20px;
margin-bottom:15px;
color:#ddd;
animation:slideUp 1.5s ease;
}

p{
font-size:14px;
margin-bottom:30px;
color:#ccc;
line-height:1.6;
animation:fadeIn 2.5s ease;
}

/* CARDS */
.cards{
display:flex;
gap:20px;
justify-content:center;
flex-wrap:wrap;
}

/* INDIVIDUAL CARD */
.card{
background:white;
color:#111;
width:280px;
padding:20px;
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
transition:0.4s;

/* Animation */
opacity:0;
transform:translateY(40px);
animation:cardAnim 1s ease forwards;
}

/* Delay for each card */
.card:nth-child(1){animation-delay:0.5s;}
.card:nth-child(2){animation-delay:0.8s;}
.card:nth-child(3){animation-delay:1.1s;}

.card h3{
margin-bottom:10px;
color:#2563eb;
}

.card p{
font-size:13px;
margin-bottom:15px;
color:#333;
}

/* BUTTON */
.btn{
display:inline-block;
padding:10px 20px;
background:#2563eb;
color:white;
text-decoration:none;
border-radius:25px;
transition:0.3s;
}

.btn:hover{
background:#1e40af;
transform:scale(1.1);
box-shadow:0 0 15px #2563eb;
}

/* CARD HOVER EFFECT */
.card:hover{
transform:translateY(-10px) scale(1.03);
box-shadow:0 15px 30px rgba(0,0,0,0.4);
}

/* ===== ANIMATIONS ===== */

@keyframes fadeIn{
from{opacity:0;}
to{opacity:1;}
}

@keyframes slideUp{
from{opacity:0; transform:translateY(40px);}
to{opacity:1; transform:translateY(0);}
}

@keyframes slideDown{
from{opacity:0; transform:translateY(-40px);}
to{opacity:1; transform:translateY(0);}
}

@keyframes zoomIn{
from{transform:scale(0); opacity:0;}
to{transform:scale(1); opacity:1;}
}

@keyframes cardAnim{
to{
opacity:1;
transform:translateY(0);
}
}

</style>
</head>

<body>

<section class="hero">

<div class="overlay">
<div class="content">

<img src="mainlogo.png" class="logo" alt="Path To Success">

<h1>Path To Success</h1>
<h2>Your Career. Your Direction. Your Success.</h2>

<p>
Path To Success helps students choose the right career path with confidence.
We provide the best career guidance based on aptitude tests, interests, and skills.
Our goal is to remove confusion and guide students towards a successful future.
</p>

<div class="cards">

<div class="card">
<h3>After 10th Students</h3>
<p>
Not sure which stream to choose after 10th?
This test helps you find the best stream based on your skills and interests.
</p>
<a href="after10.php" class="btn">Start Test</a>
</div>

<div class="card">
<h3>After 12th Students</h3>
<p>
Confused about the right course after 12th?
This test helps you choose the best course and career path for your future.
</p>
<a href="after12.php" class="btn">Start Test</a>
</div>

<div class="card">
<h3>After Graduation</h3>
<p>
Not sure whether to choose a job, higher studies, or business?
This test guides you towards the right career direction for long-term success.
</p>
<a href="aftergrad.php" class="btn">Start Test</a>
</div>

</div>

</div>
</div>

</section>

</body>
</html>