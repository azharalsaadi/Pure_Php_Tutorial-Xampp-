<?php
    require_once 'config/_db.php';
    if (isset($_POST['title'])) {
        $title = $_POST['title'];
        $stmt = $pdo->prepare("INSERT INTO todos (title) VALUES (:title)");
        $stmt->bindParam(':title', $title);
        $stmt->execute();
        header("Location: index.php");
    }