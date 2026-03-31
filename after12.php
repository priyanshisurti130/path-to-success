<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>After 12th Career Guidance Form</title>
<style>
    body {
        font-family: 'Arial', sans-serif;
        background: url('choose.png') no-repeat center center fixed;
        background-size: cover;
        margin: 0;
        padding: 20px;
        display: flex;
        justify-content: center;
    }

    .container {
        width: 100%;
        max-width: 600px;
        background: rgba(255, 255, 255, 0.3); /* Glassmorphism effect */
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }

    h1 {
        text-align: center;
        text-transform: uppercase;
        font-size: 24px;
        margin-bottom: 30px;
        color: #000;
    }

    h3 {
        text-decoration: underline;
        font-size: 18px;
        margin-top: 25px;
        margin-bottom: 10px;
        color: #000;
    }

    label {
        display: block;
        font-weight: bold;
        font-size: 14px;
        margin-top: 15px;
    }

    input[type="text"],
    input[type="number"],
    input[type="email"],
    textarea,
    select {
        width: 100%;
        padding: 12px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 8px;
        box-sizing: border-box;
        background: rgba(255, 255, 255, 0.8);
        font-size: 14px;
    }

    textarea {
        height: 80px;
        resize: vertical;
    }

    .radio-group {
        margin-top: 10px;
    }

    .radio-group input {
        margin-right: 5px;
    }

    .radio-group label {
        display: inline;
        font-weight: normal;
        margin-right: 15px;
    }

    button {
        width: 100%;
        padding: 15px;
        margin-top: 30px;
        background-color: #ff8c61; /* Orange color from image */
        border: none;
        border-radius: 10px;
        color: white;
        font-size: 18px;
        font-weight: bold;
        text-transform: uppercase;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background-color: #f07a4d;
    }
</style>
</head>
<body>

<div class="container">
    <form action="save_after12.php" method="POST">
        <h1>AFTER 12th FORM</h1>

        <h3>PERSONAL DETAILS</h3>
        
        <label>Full Name:</label>
        <input type="text" name="name" required>

        <label>Number (Phone):</label>
        <input type="number" name="number" required>

        <label>Email Address:</label>
        <input type="email" name="email" required>

        <label>School Last Attended:</label>
        <input type="text" name="school">

        <h3>INTERESTS & GOALS</h3>
        
        <label>Hobbies:</label>
        <textarea name="hobbies"></textarea>

        <label>Skills:</label>
        <textarea name="skills"></textarea>

        <label>Career Goal:</label>
        <input type="text" name="goal">

        <h3>PREFERENCES & PLANS</h3>
        
        <label>Location Preference:</label>
        <div class="radio-group">
            <input type="radio" name="location" value="India" id="india" checked> <label for="india">India</label>
            <input type="radio" name="location" value="Abroad" id="abroad"> <label for="abroad">Abroad</label>
        </div>

        <label>Without Graduation Path:</label>
        <div class="radio-group">
            <input type="radio" name="without_grad" value="Yes" id="yes"> <label for="yes">Yes</label>
            <input type="radio" name="without_grad" value="No" id="no" checked> <label for="no">No</label>
        </div>

        <label>12th Stream:</label>
        <select name="stream" required>
            <option value="">Select Stream</option>
            <option value="Science">Science</option>
            <option value="Commerce">Commerce</option>
            <option value="Arts">Arts</option>
        </select>

        <label>Percentage:</label>
        <input type="number" name="percentage" step="0.01" placeholder="Enter your %" required>

        <h3>CITY</h3>
        
        <label>State:</label>
        <select name="state" required>
            <option value="">Select State</option>
            <option>Gujarat</option>
            <option>Maharashtra</option>
            <option>Rajasthan</option>
            </select>

        <label>City:</label>
        <select name="city" required>
            <option value="">Select City</option>
            <option value="Surat">Surat</option>
            <option value="Ahmedabad">Ahmedabad</option>
            <option value="Vadodara">Vadodara</option>
            <option value="Rajkot">Rajkot</option>
        </select>

        <button type="submit">SUBMIT ↑</button>
    </form>
</div>

</body>
</html>