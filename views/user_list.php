<!DOCTYPE html>
<html>

<head>
    <title>User List</title>
</head>

<body>
    <h2>All Users</h2>
    <ul>
        <?php foreach ($users as $user): ?>
            <li><?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['email']) ?>)</li>
        <?php endforeach; ?>
    </ul>

    <form action="routes/insert_user.php" method="POST">
        <input type="hidden" name="action" value="insert" />
        <input type="text" name="name" />
        <input type="text" name="email" />
       <button type="submit" name="submit" value="submit">Insert</button>
    </form>
    
</body>

</html>