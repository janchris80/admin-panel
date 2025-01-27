<?php
$title = 'Login';
?>

<h1>Login</h1>
<?php if (!empty($errors)): ?>
    <ul style="color: red;">
        <?php foreach ($errors as $messages): ?>
            <?php foreach ($messages as $message): ?>
                <li><?= htmlspecialchars($message) ?></li>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST" action="/login">
    <div class="mb-3">
        <label for="email-address" class="form-label">Email address</label>
        <input type="email" name="email" class="form-control" id="email-address" aria-describedby="emailHelp">
        <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" class="form-control" id="password">
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="remember">
        <label class="form-check-label" for="remember">Remember</label>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
</form>