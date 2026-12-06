<?php

require_once '/var/www/lamp-config/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid name and email address.';
    } else {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (name, email) VALUES (:name, :email)'
            );

            $stmt->execute([
                ':name' => $name,
                ':email' => $email
            ]);

            $message = 'User added successfully!';

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $message = 'This email address already exists.';
            } else {
                error_log($e->getMessage());
                $message = 'Unable to add user.';
            }
        }
    }
}

$stmt = $pdo->query(
    'SELECT id, name, email, created_at FROM users ORDER BY id DESC'
);

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAMP Stack Application</title>
</head>
<body>

    <h1>LAMP Stack Application</h1>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <h2>Add New User</h2>

    <form method="POST">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>

        <br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <br><br>

        <button type="submit">Add User</button>
    </form>

    <h2>Registered Users</h2>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Created At</th>
        </tr>

        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars((string)$user['id'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($user['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
