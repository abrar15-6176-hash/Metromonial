<?php
// bio_functions.php
require_once __DIR__ . '/config.php';

function initDB() {
    $pdo = getConnection();
    $sql = "CREATE TABLE IF NOT EXISTS biodata (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fullname VARCHAR(255) NOT NULL,
        photo VARCHAR(255) NULL,
        gender VARCHAR(20),
        birthdate DATE,
        birthplace VARCHAR(255),
        religion VARCHAR(50),
        country VARCHAR(100),
        height VARCHAR(50),
        blood VARCHAR(20),
        complexion VARCHAR(50),
        education VARCHAR(255),
        occupation VARCHAR(255),
        father VARCHAR(255),
        foccupation VARCHAR(255),
        mother VARCHAR(255),
        brothers VARCHAR(50),
        sisters VARCHAR(50),
        phone VARCHAR(30),
        address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $pdo->exec($sql);
    return $pdo;
}

function createBioData($data) {
    $pdo = getConnection();
    $sql = "INSERT INTO biodata (fullname, photo, gender, birthdate, birthplace, religion, country, height, blood, complexion, education, occupation, father, foccupation, mother, brothers, sisters, phone, address) VALUES (:fullname, :photo, :gender, :birthdate, :birthplace, :religion, :country, :height, :blood, :complexion, :education, :occupation, :father, :foccupation, :mother, :brothers, :sisters, :phone, :address)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    return $pdo->lastInsertId();
}

function getAllBioData() {
    $pdo = getConnection();
    $stmt = $pdo->query('SELECT * FROM biodata ORDER BY id DESC');
    return $stmt->fetchAll();
}

function getBioDataById($id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare('SELECT * FROM biodata WHERE id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->fetch();
}

function updateBioData($id, $data) {
    $pdo = getConnection();
    $sql = "UPDATE biodata SET fullname = :fullname, photo = :photo, gender = :gender, birthdate = :birthdate, birthplace = :birthplace, religion = :religion, country = :country, height = :height, blood = :blood, complexion = :complexion, education = :education, occupation = :occupation, father = :father, foccupation = :foccupation, mother = :mother, brothers = :brothers, sisters = :sisters, phone = :phone, address = :address WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $data['id'] = $id;
    return $stmt->execute($data);
}

function deleteBioData($id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare('DELETE FROM biodata WHERE id = :id');
    return $stmt->execute(['id' => $id]);
}
