<?php
require_once __DIR__ . '/bio_functions.php';

if (!empty($_GET['id'])) {
    $id = (int)$_GET['id'];
    $record = getBioDataById($id);
    if ($record) {
        if (!empty($record['photo']) && file_exists(__DIR__ . '/' . $record['photo'])) {
            @unlink(__DIR__ . '/' . $record['photo']);
        }
        deleteBioData($id);
    }
}

header('Location: read.php?msg=deleted');
exit;
