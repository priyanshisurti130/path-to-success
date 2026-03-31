<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>After 10th Form</title>
<style>
body {
    font-family: 'Arial', sans-serif;
    background: url('choose.png') no-repeat center/cover;
    height: 100vh;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
}
.container {
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(15px);
    border-radius: 20px;
    padding: 40px 50px;
    width: 600px; /* increased width */
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    color: #111;
}
h2 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 28px; /* slightly larger */
}
label {
    font-weight: bold;
    margin-top: 12px;
    display: block;
    font-size: 15px;
}
input, textarea, select {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    margin-bottom: 18px;
    border-radius: 10px;
    border: 1px solid #ccc;
    background: rgba(255,255,255,0.6);
    font-size: 15px;
}
input[type="radio"] {
    width: auto;
    margin-right: 6px;
}
button {
    width: 100%;
    padding: 14px;
    background: #ff7f50;
    border: none;
    border-radius: 10px;
    color: white;
    font-size: 18px;
    cursor: pointer;
}
button:hover {
    background: #ff5722;
}
.section-title {
    margin-top: 20px;
    font-size: 18px;
    text-decoration: underline;
}
::-webkit-scrollbar {
    width: 6px;
}
::-webkit-scrollbar-thumb {
    background-color: rgba(0,0,0,0.2);
    border-radius: 3px;
}
</style>
<script>
// STATE → CITY DATA
const stateCity = {
    "Maharashtra": ["Mumbai","Pune","Nagpur","Nashik","Thane","Aurangabad","Solapur","Kolhapur","Amravati","Nanded"],
    "Uttar Pradesh": ["Lucknow","Kanpur","Ghaziabad","Noida","Varanasi","Agra","Prayagraj","Meerut","Aligarh","Bareilly"],
    "Tamil Nadu": ["Chennai","Coimbatore","Madurai","Tiruchirappalli","Salem","Tirunelveli","Erode","Vellore","Thoothukudi","Dindigul"],
    "Karnataka": ["Bengaluru","Mysuru","Mangaluru","Hubballi","Belagavi","Davanagere","Ballari","Shivamogga","Tumakuru","Udupi"],
    "Gujarat": ["Ahmedabad","Surat","Vadodara","Rajkot","Gandhinagar","Bhavnagar","Jamnagar","Junagadh","Anand","Bharuch"],
    "West Bengal": ["Kolkata","Howrah","Durgapur","Asansol","Siliguri","Darjeeling","Haldia","Kharagpur","Bardhaman","Malda"],
    "Rajasthan": ["Jaipur","Jodhpur","Udaipur","Kota","Ajmer","Bikaner","Alwar","Bharatpur","Sikar","Pali"],
    "Madhya Pradesh": ["Indore","Bhopal","Jabalpur","Gwalior","Ujjain","Sagar","Satna","Rewa","Ratlam","Dewas"],
    "Telangana": ["Hyderabad","Warangal","Karimnagar","Nizamabad","Khammam","Ramagundam","Mahbubnagar","Adilabad","Suryapet","Siddipet"],
    "Andhra Pradesh": ["Visakhapatnam","Vijayawada","Guntur","Nellore","Kurnool","Tirupati","Rajahmundry","Kadapa","Anantapur","Eluru"]
};

function updateCities() {
    let state = document.getElementById("state").value;
    let citySelect = document.getElementById("city");
    citySelect.innerHTML = "<option value=''>Select City</option>";
    if(stateCity[state]){
        stateCity[state].forEach(city => {
            let opt = document.createElement("option");
            opt.value = city;
            opt.text = city;
            citySelect.appendChild(opt);
        });
    }
}
</script>
</head>
<body>

<form action="ai_result10.php" method="POST">
<div class="container">
<h2>AFTER 10th FORM</h2>

<div class="section-title">PERSONAL DETAILS</div>
<label>Full Name:</label>
<input type="text" name="name" required>

<label>Number (Phone):</label>
<input type="text" name="number">

<label>Email Address:</label>
<input type="email" name="email">

<label>School Last Attended:</label>
<input type="text" name="school">

<div class="section-title">INTERESTS & GOALS</div>
<label>Hobbies:</label>
<textarea name="hobbies"></textarea>

<label>Skills:</label>
<textarea name="skills"></textarea>

<label>Career Goal:</label>
<input type="text" name="goal">

<div class="section-title">PREFERENCES & PLANS</div>
<label>Location Preference:</label>
<input type="radio" name="location" value="India"> India
<input type="radio" name="location" value="Abroad"> Abroad

<label>Without Graduation Path:</label>
<input type="radio" name="without_grad" value="Yes"> Yes
<input type="radio" name="without_grad" value="No"> No

<label>Percentage:</label>
<input type="number" name="percentage" placeholder="Enter your %" required>

<div class="section-title">CITY</div>
<label>State:</label>
<select id="state" name="state" onchange="updateCities()" required>
<option value="">Select State</option>
<option>Maharashtra</option>
<option>Uttar Pradesh</option>
<option>Tamil Nadu</option>
<option>Karnataka</option>
<option>Gujarat</option>
<option>West Bengal</option>
<option>Rajasthan</option>
<option>Madhya Pradesh</option>
<option>Telangana</option>
<option>Andhra Pradesh</option>
</select>

<label>City:</label>
<select id="city" name="city" required>
<option value="">Select City</option>
</select>

<button type="submit">SUBMIT ↑</button>
</div>
</form>

</body>
</html>