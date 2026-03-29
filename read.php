<?php
require_once __DIR__ . '/bio_functions.php';
$rows = getAllBioData();
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Matrimonial Bio-Data</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="biodata-box">
<h1>All Bio-Data Records</h1>
<p><a href="index.php">Add New Record</a></p>
<?php if ($msg): ?>
    <div style="color: green; margin-bottom: 10px;">Record <?php echo htmlspecialchars($msg); ?> successfully.</div>
<?php endif; ?>
<table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse: collapse;">
    <thead>
        <tr>
            <th>ID</th><th>Name</th><th>Photo</th><th>Gender</th><th>Birthdate</th><th>Phone</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($rows)): ?>
            <tr><td colspan="7" style="text-align:center;">No records found.</td></tr>
        <?php else: ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                    <td>
                        <?php if (!empty($row['photo'])): ?>
                            <img src="<?php echo htmlspecialchars($row['photo']); ?>" style="width:80px;" alt="photo">
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['gender']); ?></td>
                    <td><?php echo htmlspecialchars($row['birthdate']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td>
                        <a href="update.php?id=<?php echo $row['id']; ?>">Edit</a> |
                        <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete record?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
</div>
</body>
</html>