
<?php
require 'config/init.php';

$username = 'admin';
$password = 'ChangeMe-123!';

try {
    $stmt = $pdo->prepare(
        "INSERT INTO admins (username, password_hash)
         VALUES (?, ?)"
    );

    $stmt->execute([
        $username,
        password_hash($password, PASSWORD_DEFAULT)
    ]);

    echo "Admin account created successfully!";

} catch (PDOException $e) {
    echo "Admin account may already exist: " . $e->getMessage();
}
?>
