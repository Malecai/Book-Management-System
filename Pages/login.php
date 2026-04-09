<?php
require_once __DIR__ . '/../Helpers/session_helper.php';
if (get_session_root('user_id')) { header("Location: index.php"); exit(); }
?>
<h2>Login</h2>
<?php if(isset($_GET['error'])) echo "<p style='color:red'>".$_GET['error']."</p>"; ?>
<form action="../Helpers/auth_process.php?action=login" method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>
<a href="register.php">Click here to sign up and create an account</a>
