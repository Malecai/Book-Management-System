<?php
require_once __DIR__ . '/../Helpers/authentication.php';
require_once __DIR__ . '/../Config/db.php';
check_login();

$user = get_current_user_data();
if ($user['role'] !== 'admin') {
    header("Location: index.php?error=Access Denied");
    exit();
}

$users = $connection->query("SELECT * FROM users")->fetch_all(MYSQLI_ASSOC);
?>
<h2>User Management</h2>
<a href="index.php">Back to Books</a>
<table border="1">
    <tr>
        <th>Name</th>
        <th>Username</th>
        <th>Role</th>
        <th>Created</th>
        <th>Action</th>
    </tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?php echo $u['full_name']; ?></td>
        <td><?php echo $u['username']; ?></td>
        <td><?php echo $u['role']; ?></td>
        <td><?php echo $u['created_at']; ?></td>
        <td>
            <?php if ($u['id'] != $user['id']): ?>
            <form action="../Function/update_role.php" method="POST">
                <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                <select name="new_role">
                    <option value="staff" <?php if($u['role']=='staff') echo 'selected'; ?>>Staff</option>
                    <option value="admin" <?php if($u['role']=='admin') echo 'selected'; ?>>Admin</option>
                </select>
                <button type="submit">Update</button>
            </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
