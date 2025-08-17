<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
</head>
<body>
    <h1>Edit User</h1>
    <form method="post" action="">
        <input type="hidden" name="id" value="<?= htmlspecialchars((string)$user['id']) ?>">
        
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required><br><br>
        
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br><br>
        
        <label>Password:</label>
        <input type="password" name="password"><br><small>Leave blank if not changing</small><br><br>
        
        <button type="submit">Update</button>
    </form>
</body>
</html>
