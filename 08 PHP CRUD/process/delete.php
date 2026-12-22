<?php

require_once '../config/database.php';

$field_id = $_POST['field_id'] ?? '';

if (empty($field_id)) {
    header('Location: ../app/index.php');
    exit;
}

try {
    if (!$con) {
        throw new Exception("Database connection failed");
    }

    $sql = '
        DELETE FROM users
        WHERE user_id = :id
    ';

    $stmt = $con->prepare($sql);

    $stmt->bindValue(':id', (int)$field_id, PDO::PARAM_INT);

    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo "User deleted successfully";
    } else {
        echo "User not found";
    }

    header('Location: ../app/index.php');
    exit;
} catch (PDOException $e) {

    echo "Query failed: " . $e->getMessage();
} catch (Exception $e) {
    echo "<p>Connected failed: " . $e->getMessage() . "</p>";
}
