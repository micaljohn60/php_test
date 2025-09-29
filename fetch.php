<?php
include "connection.php";

function fetchUsers($conn) {
    $data = [];
    $stmt = $conn->prepare("SELECT * FROM users ORDER BY id DESC");
    $stmt->execute();

    // Fetch all rows as associative array
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}
?>
