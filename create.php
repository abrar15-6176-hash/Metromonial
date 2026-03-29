<?php
require_once __DIR__ . '/bio_functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $photoPath = null;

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

    createBioData($data);

    header('Location: read.php?msg=created');
    exit;
}

header('Location: index.php');
exit;
