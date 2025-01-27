<?php
$title = 'Register';
?>

<h2>Resister</h2>
<?php if (!empty($errors)): ?>
    <ul style="color: red;">
        <?php foreach ($errors as $field => $messages): ?>
            <?php foreach ($messages as $message): ?>
                <li><?= htmlspecialchars($message) ?></li>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST" action="/register">
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" name="name" class="form-control" id="name">
    </div>
    <div class="mb-3">
        <label for="email-address" class="form-label">Email address</label>
        <input type="email" name="email" class="form-control" id="email-address" aria-describedby="email-help">
        <div id="email-help" class="form-text">We'll never share your email with anyone else.</div>
    </div>
    <div class="mb-3">
        <select class="form-select" name="role" aria-label="Select Role">
            <option selected>Select Role</option>
            <option value="admin">Admin</option>
            <option value="dev">Developer</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" class="form-control" id="password">
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
</form>