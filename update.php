<?php
require_once __DIR__ . '/bio_functions.php';

if (empty($_GET['id'])) {
    header('Location: read.php');
    exit;
}
$id = (int)$_GET['id'];
$record = getBioDataById($id);
if (!$record) {
    header('Location: read.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $photoPath = $record['photo'];

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $folder = __DIR__ . '/uploads';
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }
        $fileName = time() . '_' . basename($_FILES['photo']['name']);
        $targetPath = $folder . '/' . $fileName;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
            $photoPath = 'uploads/' . $fileName;
        }
    }

    $birthdate = null;
    if (!empty($_POST['birthdate'])) {
        $parts = explode('/', trim($_POST['birthdate']));
        if (count($parts) === 3) {
            $birthdate = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
        }
    }

    $data = [
        'fullname' => trim($_POST['fullname'] ?? ''),
        'photo' => $photoPath,
        'gender' => trim($_POST['gender'] ?? ''),
        'birthdate' => $birthdate,
        'birthplace' => trim($_POST['birthplace'] ?? ''),
        'religion' => trim($_POST['religion'] ?? ''),
        'country' => trim($_POST['country'] ?? ''),
        'height' => trim($_POST['height'] ?? ''),
        'blood' => trim($_POST['blood'] ?? ''),
        'complexion' => trim($_POST['complexion'] ?? ''),
        'education' => trim($_POST['education'] ?? ''),
        'occupation' => trim($_POST['occupation'] ?? ''),
        'father' => trim($_POST['father'] ?? ''),
        'foccupation' => trim($_POST['foccupation'] ?? ''),
        'mother' => trim($_POST['mother'] ?? ''),
        'brothers' => trim($_POST['brothers'] ?? ''),
        'sisters' => trim($_POST['sisters'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
    ];

    updateBioData($id, $data);
    header('Location: read.php?msg=updated');
    exit;
}

function formatDateForForm($date) {
    if (empty($date) || $date === '0000-00-00') return '';
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d ? $d->format('d/m/Y') : '';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Bio-Data #<?php echo $id; ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="biodata-box">
<h1>Edit Bio-Data</h1>
<p><a href="read.php">Back to list</a></p>

<form id="biodataForm" action="update.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data" novalidate>

<div class="header">
<div class="field">
<label>Full Name</label>
<input type="text" name="fullname" value="<?php echo htmlspecialchars($record['fullname']); ?>">
</div>

<div class="field">
<label>Photo</label>
<input type="file" id="photo" name="photo">
<?php if (!empty($record['photo'])): ?>
    <img id="preview" src="<?php echo htmlspecialchars($record['photo']); ?>" style="display:block;width:120px;margin-top:10px;">
<?php else: ?>
    <img id="preview" style="display:none;width:120px;margin-top:10px;">
<?php endif; ?>
</div>
</div>

<div class="section">
<h2>Personal Details</h2>

<div class="row">
<label>Gender</label>
<select name="gender">
<option value="">Select</option>
<option <?php echo $record['gender']==='Male' ? 'selected':''; ?>>Male</option>
<option <?php echo $record['gender']==='Female' ? 'selected':''; ?>>Female</option>
</select>
</div>

<div class="row">
<label>Birth Date</label>
<input type="text" name="birthdate" placeholder="DD/MM/YYYY" value="<?php echo htmlspecialchars(formatDateForForm($record['birthdate'])); ?>">
</div>

<div class="row">
<label>Birth Place</label>
<input type="text" name="birthplace" value="<?php echo htmlspecialchars($record['birthplace']); ?>">
</div>

<div class="row">
<label>Religion</label>
<select name="religion">
<option value="">Select</option>
<option <?php echo $record['religion']==='Islam' ? 'selected':''; ?>>Islam</option>
<option <?php echo $record['religion']==='Hindu' ? 'selected':''; ?>>Hindu</option>
<option <?php echo $record['religion']==='Christian' ? 'selected':''; ?>>Christian</option>
</select>
</div>

<div class="row">
<label>Country</label>
<input type="text" name="country" value="<?php echo htmlspecialchars($record['country']); ?>">
</div>

<div class="row">
<label>Height</label>
<input type="text" name="height" value="<?php echo htmlspecialchars($record['height']); ?>">
</div>

<div class="row">
<label>Blood Group</label>
<select name="blood">
<option value="">Select</option>
<option <?php echo $record['blood']==='A+' ? 'selected':''; ?>>A+</option>
<option <?php echo $record['blood']==='B+' ? 'selected':''; ?>>B+</option>
<option <?php echo $record['blood']==='O+' ? 'selected':''; ?>>O+</option>
<option <?php echo $record['blood']==='AB+' ? 'selected':''; ?>>AB+</option>
</select>
</div>

<div class="row">
<label>Complexion</label>
<select name="complexion">
<option value="">Select</option>
<option <?php echo $record['complexion']==='Fair' ? 'selected':''; ?>>Fair</option>
<option <?php echo $record['complexion']==='Medium' ? 'selected':''; ?>>Medium</option>
<option <?php echo $record['complexion']==='Dark' ? 'selected':''; ?>>Dark</option>
</select>
</div>

<div class="row">
<label>Education</label>
<input type="text" name="education" value="<?php echo htmlspecialchars($record['education']); ?>">
</div>

<div class="row">
<label>Occupation</label>
<input type="text" name="occupation" value="<?php echo htmlspecialchars($record['occupation']); ?>">
</div>
</div>

<div class="section">
<h2>Family Background</h2>

<div class="row">
<label>Father Name</label>
<input type="text" name="father" value="<?php echo htmlspecialchars($record['father']); ?>">
</div>

<div class="row">
<label>Father Occupation</label>
<input type="text" name="foccupation" value="<?php echo htmlspecialchars($record['foccupation']); ?>">
</div>

<div class="row">
<label>Mother Name</label>
<input type="text" name="mother" value="<?php echo htmlspecialchars($record['mother']); ?>">
</div>

<div class="row">
<label>Brothers</label>
<input type="text" name="brothers" value="<?php echo htmlspecialchars($record['brothers']); ?>">
</div>

<div class="row">
<label>Sisters</label>
<input type="text" name="sisters" value="<?php echo htmlspecialchars($record['sisters']); ?>">
</div>
</div>

<div class="section">
<h2>Contact Details</h2>

<div class="row">
<label>Contact Number</label>
<input type="tel" name="phone" value="<?php echo htmlspecialchars($record['phone']); ?>">
</div>

<div class="row">
<label>Address</label>
<textarea name="address"><?php echo htmlspecialchars($record['address']); ?></textarea>
</div>
</div>

<div class="submit">
<button type="submit">Update Bio-Data</button>
</div>

</form>
</div>
<script src="script.js"></script>
</body>
</html>