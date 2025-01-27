<?php
$title = 'Login';
?>

<h2>Login</h2>
<?php if (!empty($error)): ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php endif; ?>
<form method="POST" action="/login">
    <label for="email">Email:</label>
    <input type="email" name="email" id="email" value="test@example.com" required>

    <label for="password">Password:</label>
    <input type="password" name="password" id="password" value="secret" required>

    <button type="submit">Login</button>
</form>
