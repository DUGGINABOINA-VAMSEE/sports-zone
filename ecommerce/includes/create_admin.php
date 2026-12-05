
<?php

require_once __DIR__ . '/db.php';

$username = "Super Admin";
$email = "admin2@example.com";
$password = "Admin@12345";

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {

    $stmt = $conn->prepare(
        "INSERT INTO users (username, email, password, role)
         VALUES (?, ?, ?, 'admin')"
    );

    $stmt->execute([
        $username,
        $email,
        $hashed_password
    ]);

    echo "Admin account created successfully!";

} catch (PDOException $e) {

    echo "Error: " . $e->getMessage();

}

?>
