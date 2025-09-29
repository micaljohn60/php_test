<?php
include "connection.php";

if (isset($_POST['submit'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];

    try {
        $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (:name, :email)");
        $stmt->execute(['name' => $name, 'email' => $email]);

        header("Location: index.php?msg=User added successfully");
        exit();
    } catch (PDOException $e) {
        echo "Insert failed: " . $e->getMessage();
    }
}
?>
