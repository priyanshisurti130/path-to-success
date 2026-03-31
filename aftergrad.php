<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>After Graduation Career | Path To Success</title>

<style>
body {
    font-family: Arial, sans-serif;
    min-height:100vh;
    background:url('choose.png') no-repeat center center/cover;
    margin: 0;
}

.container{
    max-width:900px;
    margin:40px auto;
    padding:25px;
    background:rgba(255,255,255,0.35);
    backdrop-filter:blur(12px);
    border-radius:15px;
}

label{font-weight:bold;margin-top:12px;display:block}

input,select,textarea{
    width:100%;
    padding:10px;
    margin-top:5px;
    border-radius:6px;
}

button{
    margin-top:20px;
    width:100%;
    padding:12px;
    background:#1976d2;
    color:#fff;
    border:none;
    border-radius:8px;
}

.result{
    display:none;
    margin-top:25px;
    padding:20px;
    background:rgba(255,255,255,0.45);
    border-radius:12px;
}
</style>
</head>

<body>

<div class="container">

<h2>After Graduation Career Guidance</h2>

<!-- ✅ FORM START -->
 <form action="ai_resultgrad.php" method="POST">


<label>Name</label>
<input type="text" name="name" required>

<label>Mobile</label>
<input type="text" name="number" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Degree</label>
<input type="text" name="degree">

<label>Skills</label>
<textarea name="skills" rows="2"></textarea>

<label>Career Preference</label>
<select name="preference" id="pref">
<option value="">Select</option>
<option value="job">Job</option>
<option value="study">Higher Study</option>
<option value="business">Business</option>
</select>



<label>City</label>
<select name="city" id="city" required>
<option value="">Select City</option>
<option value="Ahmedabad">Ahmedabad</option>
<option value="Surat">Surat</option>
<option value="Vadodara">Vadodara</option>
<option value="Rajkot">Rajkot</option>
<option value="Gandhinagar">Gandhinagar</option>
<option value="Bhavnagar">Bhavnagar</option>
<option value="Jamnagar">Jamnagar</option>
<option value="Junagadh">Junagadh</option>
<option value="Anand">Anand</option>
<option value="Nadiad">Nadiad</option>
<option value="Mehsana">Mehsana</option>
<option value="Patan">Patan</option>
<option value="Navsari">Navsari</option>
<option value="Valsad">Valsad</option>
<option value="Bharuch">Bharuch</option>
<option value="Morbi">Morbi</option>
<option value="Surendranagar">Surendranagar</option>
<option value="Porbandar">Porbandar</option>
<option value="Godhra">Godhra</option>
<option value="Palanpur">Palanpur</option>

</select>
</select>

<!-- 🔥 IMPORTANT: type="submit" -->
<button type="submit">Submit</button>

</form>
<!-- ✅ FORM END -->

<!-- RESULT UI (same) -->
<div class="result" id="res">
<h3>Recommended Paths</h3>
<div id="out"></div>
</div>

</div>

<script>
function show(){
let p=document.getElementById("pref").value;
let c=document.getElementById("city").value;
let o=document.getElementById("out");
let r=document.getElementById("res");

if(p==""||c==""){alert("Select options");return;}

if(c=="surat" && p=="job"){
o.innerHTML="<ul><li>MNC Jobs</li><li>IT Companies</li></ul>";
}
if(c=="surat" && p=="study"){
o.innerHTML="<ul><li>MBA Colleges</li><li>MTech Institutes</li></ul>";
}
if(c=="surat" && p=="business"){
o.innerHTML="<ul><li>Startup Incubation</li><li>Business Courses</li></ul>";
}
r.style.display="block";
}
</script>

</body>
</html>