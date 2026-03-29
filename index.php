<?php
// index.php
// Optional: initialize DB table if not already
require_once __DIR__ . '/bio_functions.php';
initDB();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Matrimonial Bio-Data</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="biodata-box">
<div class="top-line">|| Personal Information ||</div>
<h1>Bio-Data</h1>

<div style="margin-bottom:15px;"><a href="read.php">View All Records</a></div>

<form id="biodataForm" action="create.php" method="post" enctype="multipart/form-data" novalidate>

<div class="header">
<div class="field">
<label>Full Name</label>
<input type="text" name="fullname">
</div>

<div class="field">
<label>Photo</label>
<input type="file" id="photo" name="photo">
<img id="preview" style="display:none;width:120px;margin-top:10px;">
</div>
</div>

<div class="section">
<h2>Personal Details</h2>

<div class="row">
<label>Gender</label>
<select name="gender">
<option value="">Select</option>
<option>Male</option>
<option>Female</option>
</select>
</div>

<div class="row">
<label>Birth Date</label>
<input type="text" name="birthdate" placeholder="DD/MM/YYYY">
</div>

<div class="row">
<label>Birth Place</label>
<input type="text" name="birthplace">
</div>

<div class="row">
<label>Religion</label>
<select name="religion">
<option value="">Select</option>
<option>Islam</option>
<option>Hindu</option>
<option>Christian</option>
</select>
</div>

<div class="row">
<label>Country</label>
<input type="text" name="country">
</div>

<div class="row">
<label>Height</label>
<input type="text" name="height">
</div>

<div class="row">
<label>Blood Group</label>
<select name="blood">
<option value="">Select</option>
<option>A+</option><option>B+</option>
<option>O+</option><option>AB+</option>
</select>
</div>

<div class="row">
<label>Complexion</label>
<select name="complexion">
<option value="">Select</option>
<option>Fair</option><option>Medium</option><option>Dark</option>
</select>
</div>

<div class="row">
<label>Education</label>
<input type="text" name="education">
</div>

<div class="row">
<label>Occupation</label>
<input type="text" name="occupation">
</div>
</div>

<div class="section">
<h2>Family Background</h2>

<div class="row">
<label>Father Name</label>
<input type="text" name="father">
</div>

<div class="row">
<label>Father Occupation</label>
<input type="text" name="foccupation">
</div>

<div class="row">
<label>Mother Name</label>
<input type="text" name="mother">
</div>

<div class="row">
<label>Brothers</label>
<input type="text" name="brothers">
</div>

<div class="row">
<label>Sisters</label>
<input type="text" name="sisters">
</div>
</div>

<div class="section">
<h2>Contact Details</h2>

<div class="row">
<label>Contact Number</label>
<input type="tel" name="phone">
</div>

<div class="row">
<label>Address</label>
<textarea name="address"></textarea>
</div>
</div>

<div class="submit">
<button type="submit">Save Bio-Data</button>
</div>

</form>
</div>

<script src="script.js"></script>

</body>
</html>