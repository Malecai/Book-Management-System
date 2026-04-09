<?php
require_once __DIR__ . '/../Helpers/session_helper.php';
if (get_session_root('user_id')) { header("Location: index.php"); exit(); }
?>
<h2>Register Account</h2>
<?php if(isset($_GET['error'])) echo "<p style='color:red'>".$_GET['error']."</p>"; ?>
<form action="../Helpers/auth_process.php?action=register" method="POST">
    <input type="text" name="full_name" placeholder="Full Name" required><br>
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password (min 8 chars)" required><br>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required><br>
    <button type="submit">Register</button>
</form>
<a href="login.php">Already have an account? Login</a>
