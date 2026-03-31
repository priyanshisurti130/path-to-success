<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Path to Success</title>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, Helvetica, sans-serif;
}

/* ===== HERO SECTION ===== */

.hero{
height:100vh;
background:url('background.png') no-repeat center center/cover;
position:relative;
display:flex;
align-items:center;
justify-content:center;
overflow:hidden;
}

/* DARK OVERLAY */
.overlay{
position:absolute;
width:100%;
height:100%;
background:rgba(0,0,0,0.6);
}

/* CONTENT */
.content{
position:relative;
text-align:center;
color:white;
max-width:700px;

/* Animation */
animation:fadeIn 2s ease;
}

/* LOGO */
.logo img{
width:100px;
margin-bottom:10px;
animation:zoomIn 1.5s ease;
}

.logo h1{
font-size:28px;
letter-spacing:2px;
margin-bottom:20px;
animation:slideDown 1.5s ease;
}

/* HEADINGS */
h2{
font-size:32px;
margin-bottom:15px;
line-height:1.4;
animation:slideUp 1.5s ease;
}

p{
font-size:16px;
margin-bottom:25px;
color:#ddd;
animation:fadeIn 2.5s ease;
}

/* BUTTON */
.btn{
display:inline-block;
padding:12px 25px;
background:#2563eb;
color:white;
text-decoration:none;
border-radius:30px;
font-weight:bold;
transition:0.3s;

/* Animation */
animation:slideUp 2s ease;
}

.btn:hover{
background:#1e40af;
transform:scale(1.1);
box-shadow:0 0 15px #2563eb;
}

/* ===== ANIMATIONS ===== */

@keyframes fadeIn{
from{opacity:0;}
to{opacity:1;}
}

@keyframes slideUp{
from{
opacity:0;
transform:translateY(40px);
}
to{
opacity:1;
transform:translateY(0);
}
}

@keyframes slideDown{
from{
opacity:0;
transform:translateY(-40px);
}
to{
opacity:1;
transform:translateY(0);
}
}

@keyframes zoomIn{
from{
transform:scale(0);
opacity:0;
}
to{
transform:scale(1);
opacity:1;
}
}

</style>
</head>

<body>

<section class="hero">
<div class="overlay"></div>

<div class="content">
<div class="logo">
<img src="mainlogo.png" alt="Path to Success Logo">
<h1>PATH TO SUCCESS</h1>
</div>

<h2>Find Your Best Career Path<br>with Expert Guidance!</h2>

<p>
Get personalized career suggestions after 10th, 12th, and Graduation  
based on your interests and skills.
</p>

<a href="choose.php" class="btn">Learn More</a>
</div>

</section>

</body>
</html>